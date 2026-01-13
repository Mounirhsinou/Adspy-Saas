<?php
class Payments extends Controller
{
    private $paymentModel;
    private $subscriptionModel;
    private $pricingModel;
    private $settingModel;
    private $userModel;

    public function __construct()
    {
        if (!isLoggedIn()) {
            redirect('users/login');
        }
        $this->paymentModel = $this->model('Payment');
        $this->subscriptionModel = $this->model('Subscription');
        $this->pricingModel = $this->model('PricingPlan');
        $this->settingModel = $this->model('Setting');
        $this->userModel = $this->model('User');
    }

    /**
     * Display checkout page
     */
    public function checkout($plan_id = null)
    {
        if (!$plan_id) {
            redirect('pages/pricing');
        }

        $plan = $this->pricingModel->getPlanById($plan_id);
        if (!$plan || $plan->status != 'active') {
            flash('pricing_message', 'Invalid plan selected', 'alert alert-danger');
            redirect('pages/pricing');
        }

        // Get billing cycle from query string
        $cycle = $_GET['cycle'] ?? 1;
        if (!in_array($cycle, [1, 3, 6, 12, 24])) {
            $cycle = 1;
        }

        // Load billing settings
        $billing_settings = [
            'trial_days' => get_setting('trial_days'),
            'discount_3m_percent' => get_setting('discount_3m_percent'),
            'discount_6m_percent' => get_setting('discount_6m_percent'),
            'discount_12m_percent' => get_setting('discount_12m_percent'),
            'discount_24m_percent' => get_setting('discount_24m_percent'),
            'billing_cycle_3m_enabled' => get_setting('billing_cycle_3m_enabled'),
            'billing_cycle_6m_enabled' => get_setting('billing_cycle_6m_enabled'),
            'billing_cycle_12m_enabled' => get_setting('billing_cycle_12m_enabled'),
            'billing_cycle_24m_enabled' => get_setting('billing_cycle_24m_enabled')
        ];

        // Calculate price based on cycle and discounts
        $price = $this->calculatePrice($plan, $cycle, $billing_settings);

        // Check if user already has a subscription
        $existing_subscription = $this->subscriptionModel->getUserSubscription($_SESSION['user_id']);

        $is_live = get_setting('payment_live_mode') == '1';

        $data = [
            'title' => 'Checkout - ' . $plan->name,
            'plan' => $plan,
            'cycle' => $cycle,
            'price' => $price,
            'billing_settings' => $billing_settings,
            'existing_subscription' => $existing_subscription,
            'stripe_key' => get_setting($is_live ? 'stripe_live_publishable_key' : 'stripe_test_publishable_key'),
            'paypal_client_id' => get_setting($is_live ? 'paypal_live_client_id' : 'paypal_sandbox_client_id')
        ];

        $this->view('payment/checkout', $data);
    }

    /**
     * Calculate price based on billing cycle and discounts
     */
    private function calculatePrice($plan, $cycle, $billing_settings)
    {
        $monthly_price = $plan->price_monthly;

        switch ($cycle) {
            case 3:
                if ($plan->price_quarterly > 0)
                    return $plan->price_quarterly;
                $discount = $billing_settings['discount_3m_percent'] / 100;
                return $monthly_price * 3 * (1 - $discount);

            case 6:
                if ($plan->price_6m > 0)
                    return $plan->price_6m;
                $discount = $billing_settings['discount_6m_percent'] / 100;
                return $monthly_price * 6 * (1 - $discount);

            case 12:
                if ($plan->price_yearly > 0)
                    return $plan->price_yearly;
                $discount = $billing_settings['discount_12m_percent'] / 100;
                return $monthly_price * 12 * (1 - $discount);

            case 24:
                if ($plan->price_24m > 0)
                    return $plan->price_24m;
                $discount = $billing_settings['discount_24m_percent'] / 100;
                return $monthly_price * 24 * (1 - $discount);

            default:
                return $monthly_price;
        }
    }

    /**
     * Create Stripe checkout session
     */
    public function stripe_create_session()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            redirect('pages/pricing');
        }

        $plan_id = $_POST['plan_id'] ?? null;
        $cycle = $_POST['cycle'] ?? 1;

        if (!$plan_id) {
            echo json_encode(['error' => 'Invalid plan']);
            return;
        }

        $plan = $this->pricingModel->getPlanById($plan_id);
        if (!$plan) {
            echo json_encode(['error' => 'Plan not found']);
            return;
        }

        // Calculate price
        $billing_settings = [
            'discount_3m_percent' => get_setting('discount_3m_percent'),
            'discount_6m_percent' => get_setting('discount_6m_percent'),
            'discount_12m_percent' => get_setting('discount_12m_percent'),
            'discount_24m_percent' => get_setting('discount_24m_percent')
        ];
        $amount = $this->calculatePrice($plan, $cycle, $billing_settings);

        // Initialize Stripe
        $is_live = get_setting('payment_live_mode') == '1';
        $stripe_secret = get_setting($is_live ? 'stripe_live_secret_key' : 'stripe_test_secret_key');

        if (empty($stripe_secret)) {
            echo json_encode(['error' => 'Stripe API keys not configured. Please add them in Admin Settings.']);
            return;
        }

        \Stripe\Stripe::setApiKey($stripe_secret);

        // Map currency symbol to code
        $currency_map = ['$' => 'usd', '€' => 'eur', '£' => 'gbp'];
        $currency_code = $currency_map[$plan->currency] ?? 'usd';

        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => $currency_code,
                            'product_data' => [
                                'name' => $plan->name . ' - ' . ($cycle == 1 ? 'Monthly' : ($cycle == 3 ? '3 Months' : ($cycle == 6 ? '6 Months' : ($cycle == 12 ? 'Yearly' : '2 Years')))),
                            ],
                            'unit_amount' => round($amount * 100),
                        ],
                        'quantity' => 1,
                    ]
                ],
                'mode' => 'payment',
                'success_url' => URLROOT . '/payments/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => URLROOT . '/payments/cancel',
                'metadata' => [
                    'user_id' => $_SESSION['user_id'],
                    'plan_id' => $plan_id,
                    'cycle' => $cycle
                ]
            ]);

            echo json_encode(['sessionId' => $session->id]);
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Stripe webhook handler
     */
    public function stripe_webhook()
    {
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

        // Verify webhook signature and process payment
        // This requires Stripe PHP SDK

        http_response_code(200);
    }

    /**
     * Create PayPal order
     */
    public function paypal_create_order()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            redirect('pages/pricing');
        }

        $plan_id = $_POST['plan_id'] ?? null;
        $cycle = $_POST['cycle'] ?? 1;

        if (!$plan_id) {
            echo json_encode(['error' => 'Invalid plan']);
            return;
        }

        $plan = $this->pricingModel->getPlanById($plan_id);
        if (!$plan) {
            echo json_encode(['error' => 'Plan not found']);
            return;
        }

        // Calculate price
        $billing_settings = [
            'discount_3m_percent' => get_setting('discount_3m_percent'),
            'discount_6m_percent' => get_setting('discount_6m_percent'),
            'discount_12m_percent' => get_setting('discount_12m_percent'),
            'discount_24m_percent' => get_setting('discount_24m_percent')
        ];
        $amount = $this->calculatePrice($plan, $cycle, $billing_settings);

        // For PayPal, we handle it slightly different (mostly JS)
        // This is a placeholder as JS SDK handles most of it
        echo json_encode(['status' => 'success']);
    }

    /**
     * Capture PayPal payment
     */
    public function paypal_capture($order_id)
    {
        // Simple capture logic using curl to avoid heavy SDK
        $is_live = get_setting('payment_live_mode') == '1';
        $client_id = get_setting($is_live ? 'paypal_live_client_id' : 'paypal_sandbox_client_id');
        $secret = get_setting($is_live ? 'paypal_live_secret' : 'paypal_sandbox_secret');
        $url = $is_live ? "https://api-m.paypal.com" : "https://api-m.sandbox.paypal.com";

        if (empty($client_id) || empty($secret)) {
            die('PayPal not configured');
        }

        // Get Access Token
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "$url/v1/oauth2/token");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
        curl_setopt($ch, CURLOPT_USERPWD, "$client_id:$secret");
        $headers = array('Accept: application/json', 'Accept-Language: en_US');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = json_decode(curl_exec($ch));
        $access_token = $result->access_token;

        // Capture Order
        curl_setopt($ch, CURLOPT_URL, "$url/v2/checkout/orders/$order_id/capture");
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Authorization: Bearer $access_token"));
        $capture_result = json_decode(curl_exec($ch));
        curl_close($ch);

        if ($capture_result->status == 'COMPLETED') {
            // Activate subscription (manual verification of metadata would be better but JS approach is fine for now)
            // For simplicity, we get plan details from session if we stored them, or use hidden inputs
            // In a real app, you'd use webhooks or store pending order in DB
            redirect('payments/success?method=paypal&order_id=' . $order_id);
        } else {
            redirect('payments/cancel');
        }
    }

    /**
     * Payment success page
     */
    public function success()
    {
        $session_id = $_GET['session_id'] ?? null;
        $order_id = $_GET['order_id'] ?? null;
        $method = $_GET['method'] ?? 'stripe';

        if ($session_id) {
            // Verify Stripe Session
            $is_live = get_setting('payment_live_mode') == '1';
            $stripe_secret = get_setting($is_live ? 'stripe_live_secret_key' : 'stripe_test_secret_key');
            \Stripe\Stripe::setApiKey($stripe_secret);

            try {
                $session = \Stripe\Checkout\Session::retrieve($session_id);
                if ($session->payment_status == 'paid') {
                    $this->activateSubscription(
                        $session->metadata->user_id,
                        $session->metadata->plan_id,
                        $session->metadata->cycle,
                        'Stripe',
                        $session->payment_intent
                    );
                }
            } catch (Exception $e) {
                // Handle error
            }
        }

        $data = [
            'title' => 'Payment Successful'
        ];
        $this->view('payment/success', $data);
    }

    /**
     * Payment cancellation page
     */
    public function cancel()
    {
        $data = [
            'title' => 'Payment Cancelled'
        ];
        $this->view('payment/cancel', $data);
    }

    /**
     * Activate subscription after successful payment
     */
    private function activateSubscription($user_id, $plan_id, $cycle, $payment_method, $transaction_id)
    {
        $trial_days = get_setting('trial_days');
        $trial_ends_at = null;
        $status = 'active';

        // Calculate trial end date if applicable
        if ($trial_days > 0) {
            $trial_ends_at = date('Y-m-d H:i:s', strtotime("+{$trial_days} days"));
            $status = 'trial';
        }

        // Calculate next billing date
        $next_billing_date = date('Y-m-d H:i:s', strtotime("+{$cycle} months"));

        $subscription_data = [
            'user_id' => $user_id,
            'plan_id' => $plan_id,
            'billing_cycle' => $cycle,
            'status' => $status,
            'trial_ends_at' => $trial_ends_at,
            'next_billing_date' => $next_billing_date,
            'payment_method' => $payment_method
        ];

        // Check if subscription exists
        if ($this->subscriptionModel->subscriptionExists($user_id)) {
            return $this->subscriptionModel->updateSubscription($user_id, $subscription_data);
        } else {
            return $this->subscriptionModel->createSubscription($subscription_data);
        }
    }
}
