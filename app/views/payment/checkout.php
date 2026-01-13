<?php require APPROOT . '/views/inc/header.php'; ?>

<script src="https://js.stripe.com/v3/"></script>
<?php
$currency_map = ['$' => 'USD', '€' => 'EUR', '£' => 'GBP'];
$paypal_currency = $currency_map[$data['plan']->currency] ?? 'USD';
?>
<script
    src="https://www.paypal.com/sdk/js?client-id=<?php echo $data['paypal_client_id']; ?>&currency=<?php echo $paypal_currency; ?>"></script>

<div class="checkout-bg">
    <div class="bg-glow blob-1"></div>
    <div class="bg-glow blob-2"></div>
    <div class="bg-glow blob-3"></div>
</div>

<style>
    /* Modern Background System */
    .checkout-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #030712 0%, #020617 100%);
        overflow: hidden;
    }

    .checkout-bg::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url('https://grainy-gradients.vercel.app/noise.svg');
        opacity: 0.04;
        filter: contrast(150%) brightness(100%);
        pointer-events: none;
    }

    .bg-glow {
        position: absolute;
        width: 800px;
        height: 800px;
        filter: blur(140px);
        opacity: 0.15;
        animation: slowMove 25s infinite alternate ease-in-out;
        will-change: transform;
    }

    .blob-1 {
        top: -10%;
        left: -10%;
        background: radial-gradient(circle, #312e81 0%, transparent 70%);
    }

    .blob-2 {
        bottom: -10%;
        right: -10%;
        background: radial-gradient(circle, #1e1b4b 0%, transparent 70%);
        animation-delay: -12s;
    }

    .blob-3 {
        top: 20%;
        right: 20%;
        background: radial-gradient(circle, #581c87 0%, transparent 70%);
        animation-delay: -6s;
        opacity: 0.1;
    }

    @keyframes slowMove {
        0% {
            transform: translate(-5%, -5%) scale(1);
        }

        100% {
            transform: translate(5%, 5%) scale(1.1);
        }
    }

    /* Premium Checkout Elements */
    .checkout-card {
        background: rgba(15, 23, 42, 0.4) !important;
        backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 28px !important;
        padding: 40px !important;
        box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.5),
            0 0 50px rgba(37, 99, 235, 0.03) !important;
        transition: all 0.4s ease;
    }

    .checkout-card:hover {
        border-color: rgba(37, 99, 235, 0.2) !important;
        box-shadow: 0 50px 120px -20px rgba(0, 0, 0, 0.6),
            0 0 70px rgba(37, 99, 235, 0.05) !important;
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 24px;
        letter-spacing: -0.5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 16px;
        padding: 4px 0;
    }

    .summary-label {
        color: var(--text-muted);
        font-weight: 500;
    }

    .summary-value {
        font-weight: 600;
        color: #fff;
    }

    .total-section {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding-top: 24px;
        margin-top: 24px;
        margin-bottom: 30px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-label {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .total-amount {
        font-size: 28px;
        font-weight: 800;
        color: var(--primary-color);
        letter-spacing: -1px;
    }

    .features-list {
        background: rgba(37, 99, 235, 0.05);
        border: 1px solid rgba(37, 99, 235, 0.1);
        border-radius: 20px;
        padding: 24px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        font-size: 14px;
        color: var(--text-muted);
    }

    .feature-item i {
        color: #10b981;
        font-size: 11px;
    }

    .payment-btn {
        height: 58px;
        border-radius: 16px !important;
        font-weight: 700 !important;
        font-size: 16px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    #stripe-button {
        background: #fff !important;
        color: #020617 !important;
        border: none !important;
    }

    #stripe-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255, 255, 255, 0.1);
    }

    .paypal-placeholder {
        background: #ffc439 !important;
        color: #111 !important;
        border: none !important;
    }

    .trust-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: var(--text-muted);
        font-size: 13px;
        margin-top: 24px;
        font-weight: 500;
    }

    .trust-badge i {
        color: #10b981;
    }
</style>

<main style="padding: 120px 0 100px; min-height: 100vh; display: flex; align-items: center;">
    <div class="container" style="max-width: 1000px;">
        <div style="text-align: center; margin-bottom: 60px;">
            <div
                style="display: inline-block; background: rgba(37, 99, 235, 0.1); color: var(--primary-color); padding: 6px 16px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;">
                Secure Checkout
            </div>
            <h1 style="font-size: 48px; font-weight: 800; margin-bottom: 15px; letter-spacing: -2px;">Complete Your
                Purchase</h1>
            <p style="color: var(--text-muted); font-size: 17px;">Join thousands of professional advertisers today.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1.1fr 1fr; gap: 40px; align-items: start;">
            <!-- Order Summary -->
            <div class="checkout-card">
                <h3 class="section-title"><i class="fas fa-shopping-cart" style="color: var(--primary-color);"></i>
                    Order Summary</h3>

                <div style="margin-bottom: 30px;">
                    <div class="summary-item">
                        <span class="summary-label">Plan</span>
                        <span class="summary-value"><?php echo $data['plan']->name; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Billing Cycle</span>
                        <span class="summary-value">
                            <?php
                            switch ($data['cycle']) {
                                case 1:
                                    echo 'Monthly';
                                    break;
                                case 3:
                                    echo '3 Months';
                                    break;
                                case 6:
                                    echo '6 Months';
                                    break;
                                case 12:
                                    echo 'Yearly';
                                    break;
                                case 24:
                                    echo '2 Years';
                                    break;
                                default:
                                    echo 'Monthly';
                            }
                            ?>
                        </span>
                    </div>
                    <?php if ($data['billing_settings']['trial_days'] > 0 && $data['plan']->price_monthly > 0): ?>
                        <div class="summary-item">
                            <span class="summary-label">Free Trial</span>
                            <span class="summary-value" style="color: var(--primary-color);">
                                <?php echo $data['billing_settings']['trial_days']; ?> Days
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="total-section">
                    <div class="total-row">
                        <span class="total-label">Subtotal</span>
                        <span
                            class="total-amount"><?php echo $data['plan']->currency . number_format($data['price'], 2); ?></span>
                    </div>
                    <?php if ($data['billing_settings']['trial_days'] > 0 && $data['plan']->price_monthly > 0): ?>
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 15px; display: flex; gap: 8px;">
                            <i class="fas fa-info-circle" style="margin-top: 3px;"></i>
                            <span>You won't be charged until your <?php echo $data['billing_settings']['trial_days']; ?>-day
                                free trial ends.</span>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="features-list">
                    <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 16px; color: #fff;">Benefits of your
                        plan:</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0 20px;">
                        <?php
                        $features = explode(',', $data['plan']->features);
                        foreach ($features as $feature):
                            ?>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo trim($feature); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div style="display: grid; gap: 24px;">
                <div class="checkout-card">
                    <h3 class="section-title"><i class="fas fa-credit-card" style="color: var(--primary-color);"></i>
                        Payment Method</h3>

                    <!-- Stripe Payment -->
                    <button id="stripe-button" class="btn payment-btn" style="width: 100%; margin-bottom: 16px;">
                        <i class="fab fa-cc-stripe" style="font-size: 24px;"></i>
                        <span>Pay with Stripe</span>
                    </button>

                    <!-- PayPal Payment Placeholder -->
                    <div id="paypal-button-container" style="margin-bottom: 16px;">
                        <button class="btn payment-btn paypal-placeholder" style="width: 100%;">
                            <i class="fab fa-paypal" style="font-size: 22px;"></i>
                            <span>Pay with PayPal</span>
                        </button>
                    </div>

                    <div class="trust-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure SSL Encrypted Checkout</span>
                    </div>
                </div>

                <div style="text-align: center;">
                    <a href="<?php echo URLROOT; ?>/pages/pricing"
                        style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 600; transition: color 0.3s;"
                        onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--text-muted)'">
                        <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Back to pricing plans
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    // Initialize Stripe
    const stripeKey = '<?php echo $data['stripe_key']; ?>';
    let stripe = null;
    
    if (stripeKey) {
        try {
            stripe = Stripe(stripeKey);
        } catch (e) {
            console.error('Stripe initialization failed:', e);
        }
    }

    // Stripe click handler
    const stripeBtn = document.getElementById('stripe-button');
    if (stripeBtn) {
        stripeBtn.addEventListener('click', function () {
            if (!stripe) {
                alert('Stripe is not initialized. Please check your Stripe API keys in Admin Settings.');
                return;
            }

            const btn = this;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Initializing...';
            btn.disabled = true;

            fetch('<?php echo URLROOT; ?>/payments/stripe_create_session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'plan_id': '<?php echo $data['plan']->id; ?>',
                    'cycle': '<?php echo $data['cycle']; ?>'
                })
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.sessionId) {
                    return stripe.redirectToCheckout({ sessionId: data.sessionId });
                } else if (data.error) {
                    alert(data.error);
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred during payment initialization: ' + error.message);
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        });
    }

    // Initialize PayPal
    const paypalContainer = document.getElementById('paypal-button-container');
    if (paypalContainer && typeof paypal !== 'undefined') {
        paypal.Buttons({
            createOrder: function (data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '<?php echo number_format($data['price'], 2, '.', ''); ?>'
                        },
                        description: '<?php echo $data['plan']->name; ?> Subscription'
                    }]
                });
            },
            onApprove: function (data, actions) {
                // Show loading state
                paypalContainer.innerHTML = '<div class="btn payment-btn" style="width: 100%; background: #ffc439;"><i class="fas fa-spinner fa-spin"></i> Processing...</div>';
                
                // Redirect to capture endpoint
                window.location.href = '<?php echo URLROOT; ?>/payments/paypal_capture/' + data.orderID;
            },
            onError: function (err) {
                console.error('PayPal Error:', err);
                alert('PayPal initialization failed. Please check your PayPal credentials in Admin Settings.');
            }
        }).render('#paypal-button-container');
    } else if (paypalContainer) {
         // Show error if SDK failed to load
         const paypalPlaceholder = paypalContainer.querySelector('.paypal-placeholder');
         if (paypalPlaceholder) {
             paypalPlaceholder.addEventListener('click', function() {
                 alert('PayPal integration is not active. Please check your PayPal Client ID in Admin Settings.');
             });
         }
    }
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>