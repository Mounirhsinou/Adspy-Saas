<?php
class Pages extends Controller
{
    private $adModel;
    private $pricingModel;
    private $pageModel;
    private $contactModel;

    public function __construct()
    {
        $this->adModel = $this->model('Ad');
        $this->pricingModel = $this->model('PricingPlan');
        $this->pageModel = $this->model('Page');
        $this->contactModel = $this->model('Contact');
    }

    public function index()
    {
        $ads = $this->adModel->getPublicAds(8);
        $plans = $this->pricingModel->getActivePlans();

        // Filter free plan if disabled
        if (get_setting('free_plan_enabled') !== '1') {
            $plans = array_filter($plans, function ($plan) {
                return $plan->price_monthly > 0;
            });
        }

        $data = [
            'title' => 'AdsSpy - Most Advanced Ads Spy Tool',
            'ads' => $ads,
            'plans' => $plans,
            'billing' => [
                'billing_cycle_3m_enabled' => get_setting('billing_cycle_3m_enabled'),
                'billing_cycle_6m_enabled' => get_setting('billing_cycle_6m_enabled'),
                'billing_cycle_12m_enabled' => get_setting('billing_cycle_12m_enabled'),
                'billing_cycle_24m_enabled' => get_setting('billing_cycle_24m_enabled'),
                'discount_3m_percent' => get_setting('discount_3m_percent'),
                'discount_6m_percent' => get_setting('discount_6m_percent'),
                'discount_12m_percent' => get_setting('discount_12m_percent'),
                'discount_24m_percent' => get_setting('discount_24m_percent'),
                'trial_days' => get_setting('trial_days')
            ]
        ];

        $this->view('pages/index', $data);
    }

    public function features()
    {
        $data = [
            'title' => 'Features - AdsSpy'
        ];

        $this->view('pages/features', $data);
    }

    public function pricing()
    {
        $plans = $this->pricingModel->getActivePlans();

        // Filter free plan if disabled
        if (get_setting('free_plan_enabled') !== '1') {
            $plans = array_filter($plans, function ($plan) {
                return $plan->price_monthly > 0;
            });
        }

        $data = [
            'title' => 'Pricing - AdsSpy',
            'plans' => $plans,
            'billing' => [
                'billing_cycle_3m_enabled' => get_setting('billing_cycle_3m_enabled'),
                'billing_cycle_6m_enabled' => get_setting('billing_cycle_6m_enabled'),
                'billing_cycle_12m_enabled' => get_setting('billing_cycle_12m_enabled'),
                'billing_cycle_24m_enabled' => get_setting('billing_cycle_24m_enabled'),
                'discount_3m_percent' => get_setting('discount_3m_percent'),
                'discount_6m_percent' => get_setting('discount_6m_percent'),
                'discount_12m_percent' => get_setting('discount_12m_percent'),
                'discount_24m_percent' => get_setting('discount_24m_percent'),
                'trial_days' => get_setting('trial_days')
            ]
        ];

        $this->view('pages/pricing', $data);
    }

    // Dynamic Page Loader
    public function show($slug)
    {
        $page = $this->pageModel->getPageBySlug($slug);

        if (!$page) {
            redirect('');
        }

        $data = [
            'page' => $page,
            'title' => $page->meta_title ?: $page->title,
            'description' => $page->meta_description
        ];

        $this->view('pages/show', $data);
    }

    public function bottom($slug)
    {
        $db = new Database();
        $db->query('SELECT * FROM footer_bottom_links WHERE slug = :slug AND is_active = 1');
        $db->bind(':slug', $slug);
        $page = $db->single();

        if (!$page || empty($page->link_content)) {
            redirect('');
        }

        $data = [
            'page' => (object) [
                'title' => $page->link_text,
                'content' => $page->link_content,
                'updated_at' => $page->created_at // Use created_at as fallback
            ],
            'title' => $page->link_text . ' - ' . get_setting('site_name'),
            'description' => ''
        ];

        $this->view('pages/show', $data);
    }

    /**
     * Handle AJAX contact form submission
     */
    public function submit_contact()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'message' => trim($_POST['message'])
            ];

            // Validate
            if (empty($data['name']) || empty($data['email']) || empty($data['message'])) {
                echo json_encode(['status' => 'error', 'message' => 'Please fill in all fields']);
                return;
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address']);
                return;
            }

            // Save to DB
            if ($this->contactModel->saveMessage($data)) {
                echo json_encode(['status' => 'success', 'message' => 'Message sent successfully!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Something went wrong. Please try again later.']);
            }
        } else {
            // If not POST, redirect back to home
            redirect('');
        }
    }

    public function notFound()
    {
        $this->view('pages/404');
    }
}
