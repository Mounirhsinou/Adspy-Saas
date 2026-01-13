<?php
class Admin extends Controller
{
    private $keyModel;
    private $blogModel;
    private $pricingModel;
    private $socialModel;
    private $pageModel;
    private $settingModel;
    private $footerModel;
    private $adModel;
    private $userModel;
    private $contactModel;

    public function __construct()
    {
        if (!isLoggedIn()) {
            redirect('users/login');
        }
        $this->keyModel = $this->model('ApiKey');
        $this->blogModel = $this->model('Blog');
        $this->pricingModel = $this->model('PricingPlan');
        $this->socialModel = $this->model('Social');
        $this->pageModel = $this->model('Page');
        $this->settingModel = $this->model('Setting');
        $this->footerModel = $this->model('Footer');
        $this->adModel = $this->model('Ad');
        $this->userModel = $this->model('User');
        $this->contactModel = $this->model('Contact');
    }

    public function index()
    {
        $keys = $this->keyModel->getKeys();

        // Calculate real metrics
        $activeKeysCount = 0;
        foreach ($keys as $key) {
            if ($key->status == 'active')
                $activeKeysCount++;
        }

        // Logic-driven stats (will be 0 if no keys exist)
        $uptime = $activeKeysCount > 0 ? '99.9%' : '0%';
        $totalAds = 0; // Currently placeholder for future fetch logging
        $fetchedToday = 0;

        $data = [
            'title' => 'Admin Dashboard',
            'active_menu' => 'overview',
            'keys' => $keys,
            'active_keys_count' => $activeKeysCount,
            'uptime' => $uptime,
            'total_ads' => $totalAds,
            'total_ads_formatted' => number_format($totalAds)
        ];
        $this->view('admin/index', $data);
    }

    public function messages()
    {
        $messages = $this->contactModel->getMessages();
        $data = [
            'title' => 'Contact Messages',
            'active_menu' => 'messages',
            'messages' => $messages
        ];
        $this->view('admin/messages', $data);
    }

    public function api_keys()
    {
        $keys = $this->keyModel->getKeys();
        $data = [
            'title' => 'API & Token Management',
            'active_menu' => 'api_keys',
            'keys' => $keys
        ];
        $this->view('admin/api_keys', $data);
    }

    public function blog()
    {
        $posts = $this->blogModel->getPosts();

        // If no posts in database, show demo posts with clear labeling
        if (empty($posts)) {
            $posts = $this->getDemoPosts();
        }

        $data = [
            'title' => 'Blog Management',
            'active_menu' => 'blog',
            'posts' => $posts
        ];
        $this->view('admin/blog', $data);
    }

    /**
     * Get demo blog posts for display (same as frontend)
     */
    private function getDemoPosts()
    {
        return [
            (object) [
                'id' => 1001,
                'title' => '5 Winning Meta Ads Strategies for 2026',
                'slug' => 'winning-meta-ads-strategies-2026',
                'excerpt' => 'Discover the latest algorithm shifts and how to optimize your ad spend for maximum ROI in the current landscape.',
                'content' => '<p>In 2026, Meta ads have evolved significantly...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1000&auto=format&fit=crop',
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 'published',
                'is_demo' => true
            ],
            (object) [
                'id' => 1002,
                'title' => 'Decoding Competitor Funnels with AdsSpy',
                'slug' => 'decoding-competitor-funnels',
                'excerpt' => 'A step-by-step guide on using our spy tool to uncover the landing pages and offers that drive your competitors revenue.',
                'content' => '<p>Ever wondered why your competitors are outranking you?...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1000&auto=format&fit=crop',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'status' => 'published',
                'is_demo' => true
            ],
            (object) [
                'id' => 1003,
                'title' => 'The Future of SaaS Growth Marketing',
                'slug' => 'future-of-saas-growth',
                'excerpt' => 'How product-led growth and community building are replacing traditional broad-market advertising.',
                'content' => '<p>The SaaS landscape is more crowded than ever...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=1000&auto=format&fit=crop',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'status' => 'published',
                'is_demo' => true
            ]
        ];
    }

    // API Key Add
    public function api_key_add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!csrf_check($_POST['csrf_token'] ?? '')) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'platform' => trim($_POST['platform']),
                'key_name' => trim($_POST['key_name']),
                'api_token' => trim($_POST['api_token']),
                'status' => trim($_POST['status']),
                'platform_err' => '',
                'key_name_err' => '',
                'api_token_err' => ''
            ];

            if (empty($data['platform']))
                $data['platform_err'] = 'Platform is required';
            if (empty($data['key_name']))
                $data['key_name_err'] = 'Key name is required';
            if (empty($data['api_token']))
                $data['api_token_err'] = 'Token is required';

            if (empty($data['platform_err']) && empty($data['key_name_err']) && empty($data['api_token_err'])) {
                if ($this->keyModel->addKey($data)) {
                    flash('admin_message', 'API Key added successfully');
                    redirect('admin/api_keys');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'api_keys';
                $this->view('admin/api_keys_add', $data);
            }
        } else {
            $data = [
                'title' => 'Add API Key',
                'active_menu' => 'api_keys',
                'platform' => '',
                'key_name' => '',
                'api_token' => '',
                'status' => 'active',
                'platform_err' => '',
                'key_name_err' => '',
                'api_token_err' => ''
            ];
            $this->view('admin/api_keys_add', $data);
        }
    }

    // API Key Edit
    public function api_key_edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!csrf_check($_POST['csrf_token'] ?? '')) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'platform' => trim($_POST['platform']),
                'key_name' => trim($_POST['key_name']),
                'api_token' => trim($_POST['api_token']),
                'status' => trim($_POST['status']),
                'platform_err' => '',
                'key_name_err' => '',
                'api_token_err' => ''
            ];

            if (empty($data['platform']))
                $data['platform_err'] = 'Platform is required';
            if (empty($data['key_name']))
                $data['key_name_err'] = 'Key name is required';
            if (empty($data['api_token']))
                $data['api_token_err'] = 'Token is required';

            if (empty($data['platform_err']) && empty($data['key_name_err']) && empty($data['api_token_err'])) {
                if ($this->keyModel->updateKey($data)) {
                    flash('admin_message', 'API Key updated');
                    redirect('admin/api_keys');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'api_keys';
                $this->view('admin/api_keys_edit', $data);
            }
        } else {
            $key = $this->keyModel->getKeyById($id);
            if (!$key)
                redirect('admin/api_keys');

            $data = [
                'title' => 'Edit API Key',
                'active_menu' => 'api_keys',
                'id' => $id,
                'platform' => $key->platform,
                'key_name' => $key->key_name,
                'api_token' => $key->api_token,
                'status' => $key->status,
                'platform_err' => '',
                'key_name_err' => '',
                'api_token_err' => ''
            ];
            $this->view('admin/api_keys_edit', $data);
        }
    }

    // API Key Delete
    public function api_key_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!csrf_check($_POST['csrf_token'] ?? '')) {
                die('CSRF token mismatch');
            }
            if ($this->keyModel->deleteKey($id)) {
                flash('admin_message', 'API Key removed');
                redirect('admin/api_keys');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('admin/api_keys');
        }
    }

    // Blog Add
    public function blog_add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!csrf_check($_POST['csrf_token'] ?? '')) {
                die('CSRF token mismatch');
            }

            $contentRaw = $_POST['content']; // Preserve HTML from editor
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'title' => trim($_POST['title']),
                'slug' => trim($_POST['slug']),
                'content' => $contentRaw,
                'excerpt' => trim($_POST['excerpt']),
                'status' => trim($_POST['status']),
                'featured_image' => '',
                'meta_title' => trim($_POST['title']),
                'meta_description' => trim($_POST['excerpt']),
                'keywords' => '',
                'title_err' => '',
                'slug_err' => ''
            ];

            if (empty($data['title']))
                $data['title_err'] = 'Title is required';
            if (empty($data['slug']))
                $data['slug_err'] = 'Slug is required';

            if (empty($data['title_err']) && empty($data['slug_err'])) {
                if ($this->blogModel->addPost($data)) {
                    flash('admin_message', 'Post published');
                    redirect('admin/blog');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'blog';
                $this->view('admin/blog_add', $data);
            }
        } else {
            $data = [
                'title' => '',
                'active_menu' => 'blog',
                'slug' => '',
                'content' => '',
                'excerpt' => '',
                'status' => 'draft',
                'title_err' => '',
                'slug_err' => ''
            ];
            $this->view('admin/blog_add', $data);
        }
    }

    // Blog Edit
    public function blog_edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!csrf_check($_POST['csrf_token'] ?? '')) {
                die('CSRF token mismatch');
            }

            $contentRaw = $_POST['content']; // Preserve HTML from editor
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'title' => trim($_POST['title']),
                'slug' => trim($_POST['slug']),
                'content' => $contentRaw,
                'excerpt' => trim($_POST['excerpt']),
                'status' => trim($_POST['status']),
                'featured_image' => '',
                'meta_title' => trim($_POST['title']),
                'meta_description' => trim($_POST['excerpt']),
                'keywords' => '',
                'title_err' => '',
                'slug_err' => ''
            ];

            if (empty($data['title']))
                $data['title_err'] = 'Title is required';
            if (empty($data['slug']))
                $data['slug_err'] = 'Slug is required';

            if (empty($data['title_err']) && empty($data['slug_err'])) {
                if ($this->blogModel->updatePost($data)) {
                    flash('admin_message', 'Post updated');
                    redirect('admin/blog');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'blog';
                $this->view('admin/blog_edit', $data);
            }
        } else {
            $post = $this->blogModel->getPostById($id);
            if (!$post)
                redirect('admin/blog');

            $data = [
                'title' => 'Edit Post',
                'active_menu' => 'blog',
                'id' => $id,
                'post_title' => $post->title,
                'slug' => $post->slug,
                'content' => $post->content,
                'excerpt' => $post->excerpt,
                'status' => $post->status,
                'title_err' => '',
                'slug_err' => ''
            ];
            $this->view('admin/blog_edit', $data);
        }
    }

    // Blog Delete
    public function blog_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!csrf_check($_POST['csrf_token'] ?? '')) {
                die('CSRF token mismatch');
            }
            if ($this->blogModel->deletePost($id)) {
                flash('admin_message', 'Post deleted');
                redirect('admin/blog');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('admin/blog');
        }
    }

    // Users Management
    public function users()
    {
        $users = $this->userModel->getUsers();
        $data = [
            'title' => 'User Management',
            'active_menu' => 'users',
            'users' => $users
        ];
        $this->view('admin/users', $data);
    }

    public function user_edit($id)
    {
        $user = $this->userModel->getUserById($id);

        // Security: Block editing an admin via this path
        if ($user && $user->role == 'admin') {
            flash('admin_message', 'System Admin account cannot be modified here.', 'alert alert-danger');
            redirect('admin/users');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'status' => trim($_POST['status']),
                'plan_id' => trim($_POST['plan_id'])
            ];

            if ($this->userModel->updateUser($data)) {
                flash('admin_message', 'User updated successfully');
                redirect('admin/users');
            } else {
                die('Something went wrong');
            }
        } else {
            $user = $this->userModel->getUserById($id);
            $plans = $this->pricingModel->getPlans();

            $data = [
                'title' => 'Edit User',
                'active_menu' => 'users',
                'user' => $user,
                'plans' => $plans
            ];
            $this->view('admin/user_edit', $data);
        }
    }

    public function user_delete($id)
    {
        // Security: Block deleting an admin
        $user = $this->userModel->getUserById($id);
        if ($user && $user->role == 'admin') {
            flash('admin_message', 'System Admin account is permanent and cannot be deleted.', 'alert alert-danger');
            redirect('admin/users');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }
            if ($this->userModel->deleteUser($id)) {
                flash('admin_message', 'User deleted');
                redirect('admin/users');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function user_toggle()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_ajax()) {
            $id = $_POST['id'];
            $status = $_POST['status'] == '1' ? 'active' : 'suspended';

            $data = [
                'id' => $id,
                'status' => $status,
                'plan_id' => $_POST['plan_id'] ?? null
            ];

            // Better to have a specific toggleStatus method in model, but for now updateUser works if we pass everything
            // Let's check current user data first to not overwrite plan
            $user = $this->userModel->getUserById($id);
            $data['plan_id'] = $user->plan_id;

            if ($this->userModel->updateUser($data)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
        }
    }

    // Ads Management
    public function ads()
    {
        $ads = $this->adModel->getAllAds();
        $settings = $this->settingModel->getSettings();

        $data = [
            'title' => 'Ad Management',
            'active_menu' => 'ads',
            'ads' => $ads,
            'settings' => $settings
        ];
        $this->view('admin/ads', $data);
    }

    public function ad_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }
            if ($this->adModel->deleteAd($id)) {
                flash('admin_message', 'Ad successfully archived/removed');
                redirect('admin/ads');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function ad_toggle()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_ajax()) {
            $id = $_POST['id'];
            $status = $_POST['status'] == '1' ? 'active' : 'inactive';

            if ($this->adModel->toggleStatus($id, $status)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
        }
    }

    public function update_platform_setting()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_ajax()) {
            $key = $_POST['key'];
            $value = $_POST['value'];

            // Validate key to prevent unintended setting manipulation
            $allowed_keys = ['fb_enabled', 'tiktok_enabled', 'ig_enabled'];
            if (!in_array($key, $allowed_keys)) {
                echo json_encode(['success' => false]);
                exit;
            }

            if ($this->settingModel->updateSettings([$key => $value])) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
        }
    }

    // Settings
    public function settings()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            // Simple fields
            $settings_to_update = [
                'site_name' => trim($_POST['site_name']),
                'contact_email' => trim($_POST['contact_email']),
                'support_email' => trim($_POST['support_email']),
                'admin_email' => trim($_POST['admin_email'] ?? ''),
                'timezone' => trim($_POST['timezone']),
                'footer_copyright' => trim($_POST['footer_copyright']),
                'footer_description' => $_POST['footer_description'],
                'global_meta_title' => trim($_POST['global_meta_title']),
                'global_meta_description' => trim($_POST['global_meta_description']),
                'robots_enabled' => isset($_POST['robots_enabled']) ? '1' : '0',
                'sitemap_enabled' => isset($_POST['sitemap_enabled']) ? '1' : '0',
                'registration_enabled' => isset($_POST['registration_enabled']) ? '1' : '0',
                'free_plan_enabled' => isset($_POST['free_plan_enabled']) ? '1' : '0',
                'preview_limit' => trim($_POST['preview_limit']),
                'fb_enabled' => isset($_POST['fb_enabled']) ? '1' : '0',
                'tiktok_enabled' => isset($_POST['tiktok_enabled']) ? '1' : '0',
                'ig_enabled' => isset($_POST['ig_enabled']) ? '1' : '0',
                // Payment Gateway Settings
                'stripe_test_publishable_key' => trim($_POST['stripe_test_publishable_key'] ?? ''),
                'stripe_test_secret_key' => trim($_POST['stripe_test_secret_key'] ?? ''),
                'stripe_live_publishable_key' => trim($_POST['stripe_live_publishable_key'] ?? ''),
                'stripe_live_secret_key' => trim($_POST['stripe_live_secret_key'] ?? ''),
                'paypal_sandbox_client_id' => trim($_POST['paypal_sandbox_client_id'] ?? ''),
                'paypal_sandbox_secret' => trim($_POST['paypal_sandbox_secret'] ?? ''),
                'paypal_live_client_id' => trim($_POST['paypal_live_client_id'] ?? ''),
                'paypal_live_secret' => trim($_POST['paypal_live_secret'] ?? ''),
                'payment_live_mode' => isset($_POST['payment_live_mode']) ? '1' : '0'
            ];

            // Handle Logo Upload
            if (!empty($_FILES['site_logo']['name'])) {
                $logo = $this->upload_file('site_logo', 'assets/img/');
                if ($logo) {
                    $settings_to_update['site_logo'] = $logo;
                }
            } elseif (isset($_POST['remove_site_logo']) && $_POST['remove_site_logo'] == '1') {
                $settings_to_update['site_logo'] = '';
            }

            // Handle Favicon Upload
            if (!empty($_FILES['site_favicon']['name'])) {
                $favicon = $this->upload_file('site_favicon', 'assets/img/');
                if ($favicon) {
                    $settings_to_update['site_favicon'] = $favicon;
                }
            } elseif (isset($_POST['remove_site_favicon']) && $_POST['remove_site_favicon'] == '1') {
                $settings_to_update['site_favicon'] = '';
            }

            // Handle OG Image Upload
            if (!empty($_FILES['og_image']['name'])) {
                $og_image = $this->upload_file('og_image', 'assets/img/');
                if ($og_image) {
                    $settings_to_update['og_image'] = $og_image;
                }
            }

            if ($this->settingModel->updateSettings($settings_to_update)) {
                $active_tab = $_POST['active_tab'] ?? 'general';
                flash('settings_message', 'Settings updated successfully');
                redirect('admin/settings?tab=' . $active_tab);
            } else {
                die('Something went wrong');
            }
        } else {
            $settings = $this->settingModel->getSettings();
            $data = [
                'title' => 'Site Settings',
                'active_menu' => 'settings',
                'settings' => $settings
            ];
            $this->view('admin/settings', $data);
        }
    }

    private function upload_file($input_name, $subdirectory)
    {
        $targetDir = PUBROOT . '/' . $subdirectory;
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES[$input_name]['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp', 'ico');
        if (in_array(strtolower($fileType), $allowTypes)) {
            if (move_uploaded_file($_FILES[$input_name]['tmp_name'], $targetFilePath)) {
                return $fileName;
            }
        }
        return false;
    }

    // CKEditor Image Upload
    public function uploadImage()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['upload'])) {
            $targetDir = PUBROOT . '/assets/img/blog/';

            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $fileName = time() . '_' . basename($_FILES['upload']['name']);
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

            // Allow certain file formats
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
            if (in_array(strtolower($fileType), $allowTypes)) {
                // Upload file to server
                if (move_uploaded_file($_FILES['upload']['tmp_name'], $targetFilePath)) {
                    $url = URLROOT . '/assets/img/blog/' . $fileName;
                    echo json_encode(['uploaded' => true, 'url' => $url]);
                } else {
                    echo json_encode(['uploaded' => false, 'error' => ['message' => 'Error uploading file.']]);
                }
            } else {
                echo json_encode(['uploaded' => false, 'error' => ['message' => 'Invalid file type.']]);
            }
            exit;
        }
    }

    // Pricing Management
    public function pricing()
    {
        $plans = $this->pricingModel->getPlans();
        $settings = $this->settingModel->getSettings();
        $data = [
            'title' => 'Pricing Management',
            'active_menu' => 'pricing',
            'plans' => $plans,
            'settings' => $settings
        ];
        $this->view('admin/pricing', $data);
    }

    public function update_billing_settings()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $settings_to_update = [
                'billing_cycle_3m_enabled' => isset($_POST['billing_cycle_3m_enabled']) ? '1' : '0',
                'billing_cycle_6m_enabled' => isset($_POST['billing_cycle_6m_enabled']) ? '1' : '0',
                'billing_cycle_12m_enabled' => isset($_POST['billing_cycle_12m_enabled']) ? '1' : '0',
                'billing_cycle_24m_enabled' => isset($_POST['billing_cycle_24m_enabled']) ? '1' : '0',
                'discount_3m_percent' => is_numeric($_POST['discount_3m_percent']) ? trim($_POST['discount_3m_percent']) : '0',
                'discount_6m_percent' => is_numeric($_POST['discount_6m_percent']) ? trim($_POST['discount_6m_percent']) : '0',
                'discount_12m_percent' => is_numeric($_POST['discount_12m_percent']) ? trim($_POST['discount_12m_percent']) : '0',
                'discount_24m_percent' => is_numeric($_POST['discount_24m_percent']) ? trim($_POST['discount_24m_percent']) : '0',
                'trial_days' => is_numeric($_POST['trial_days']) ? trim($_POST['trial_days']) : '0'
            ];

            if ($this->settingModel->updateSettings($settings_to_update)) {
                flash('pricing_message', 'Billing settings updated successfully');
                redirect('admin/pricing');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function pricing_add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'name' => trim($_POST['name']),
                'price_monthly' => trim($_POST['price_monthly']),
                'price_quarterly' => trim($_POST['price_quarterly']),
                'price_6m' => trim($_POST['price_6m']),
                'price_yearly' => trim($_POST['price_yearly']),
                'price_24m' => trim($_POST['price_24m']),
                'currency' => trim($_POST['currency']),
                'features' => trim($_POST['features']),
                'button_text' => trim($_POST['button_text']),
                'is_popular' => isset($_POST['is_popular']) ? 1 : 0,
                'status' => trim($_POST['status']),
                'name_err' => '',
                'active_menu' => 'pricing'
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter a name';
            }

            if (!is_numeric($data['price_monthly']) || $data['price_monthly'] < 0) {
                $data['name_err'] = 'Invalid monthly price';
            }
            if (!is_numeric($data['price_quarterly']) || $data['price_quarterly'] < 0) {
                $data['name_err'] = 'Invalid quarterly price';
            }
            if (!is_numeric($data['price_yearly']) || $data['price_yearly'] < 0) {
                $data['name_err'] = 'Invalid yearly price';
            }

            if (empty($data['name_err'])) {
                if ($this->pricingModel->addPlan($data)) {
                    flash('pricing_message', 'Plan Added');
                    redirect('admin/pricing');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/pricing_add', $data);
            }
        } else {
            $data = [
                'name' => '',
                'price_monthly' => '',
                'price_quarterly' => '',
                'price_6m' => '',
                'price_yearly' => '',
                'price_24m' => '',
                'currency' => '$',
                'features' => '',
                'button_text' => 'Get Started',
                'is_popular' => 0,
                'status' => 'active',
                'active_menu' => 'pricing',
                'name_err' => ''
            ];
            $this->view('admin/pricing_add', $data);
        }
    }

    public function pricing_edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'price_monthly' => trim($_POST['price_monthly']),
                'price_quarterly' => trim($_POST['price_quarterly']),
                'price_6m' => trim($_POST['price_6m']),
                'price_yearly' => trim($_POST['price_yearly']),
                'price_24m' => trim($_POST['price_24m']),
                'currency' => trim($_POST['currency']),
                'features' => trim($_POST['features']),
                'button_text' => trim($_POST['button_text']),
                'is_popular' => isset($_POST['is_popular']) ? 1 : 0,
                'status' => trim($_POST['status']),
                'name_err' => '',
                'active_menu' => 'pricing'
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter a name';
            }

            if (!is_numeric($data['price_monthly']) || $data['price_monthly'] < 0) {
                $data['name_err'] = 'Invalid monthly price';
            }
            if (!is_numeric($data['price_quarterly']) || $data['price_quarterly'] < 0) {
                $data['name_err'] = 'Invalid quarterly price';
            }
            if (!is_numeric($data['price_yearly']) || $data['price_yearly'] < 0) {
                $data['name_err'] = 'Invalid yearly price';
            }

            if (empty($data['name_err'])) {
                if ($this->pricingModel->updatePlan($data)) {
                    flash('pricing_message', 'Plan Updated');
                    redirect('admin/pricing');
                } else {
                    die('Something went wrong');
                }
            } else {
                $this->view('admin/pricing_edit', $data);
            }
        } else {
            $plan = $this->pricingModel->getPlanById($id);
            $data = [
                'id' => $id,
                'name' => $plan->name,
                'price_monthly' => $plan->price_monthly,
                'price_quarterly' => $plan->price_quarterly,
                'price_6m' => $plan->price_6m,
                'price_yearly' => $plan->price_yearly,
                'price_24m' => $plan->price_24m,
                'currency' => $plan->currency,
                'features' => $plan->features,
                'button_text' => $plan->button_text,
                'is_popular' => $plan->is_popular,
                'status' => $plan->status,
                'active_menu' => 'pricing',
                'name_err' => ''
            ];
            $this->view('admin/pricing_edit', $data);
        }
    }

    public function pricing_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            if ($this->pricingModel->deletePlan($id)) {
                flash('pricing_message', 'Plan Removed');
                redirect('admin/pricing');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('admin/pricing');
        }
    }

    // Social Media Management
    public function social()
    {
        $links = $this->socialModel->getSocialLinks();
        $data = [
            'title' => 'Social Media Management',
            'active_menu' => 'social',
            'links' => $links
        ];
        $this->view('admin/social', $data);
    }

    public function social_edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'url' => trim($_POST['url']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->socialModel->updateSocialLink($data)) {
                flash('social_message', 'Social Link Updated');
                redirect('admin/social');
            } else {
                die('Something went wrong');
            }
        } else {
            $link = $this->socialModel->getSocialLinkById($id);
            if (!$link)
                redirect('admin/social');

            $data = [
                'title' => 'Edit Social Link',
                'active_menu' => 'social',
                'id' => $id,
                'name' => $link->name,
                'icon_class' => $link->icon_class,
                'url' => $link->url,
                'is_active' => $link->is_active
            ];
            $this->view('admin/social_edit', $data);
        }
    }

    public function social_add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'name' => trim($_POST['name']),
                'icon_class' => trim($_POST['icon_class']),
                'url' => trim($_POST['url']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'name_err' => '',
                'icon_class_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Name is required';
            }
            if (empty($data['icon_class'])) {
                $data['icon_class_err'] = 'Icon class is required';
            }

            if (empty($data['name_err']) && empty($data['icon_class_err'])) {
                if ($this->socialModel->addSocialLink($data)) {
                    flash('social_message', 'Social Platform Added');
                    redirect('admin/social');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'social';
                $data['title'] = 'Add Social Platform';
                $this->view('admin/social_add', $data);
            }
        } else {
            $data = [
                'title' => 'Add Social Platform',
                'active_menu' => 'social',
                'name' => '',
                'icon_class' => '',
                'url' => '',
                'is_active' => 1,
                'name_err' => '',
                'icon_class_err' => ''
            ];
            $this->view('admin/social_add', $data);
        }
    }

    public function social_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            if ($this->socialModel->deleteSocialLink($id)) {
                flash('social_message', 'Social Platform Removed');
                redirect('admin/social');
            } else {
                die('Something went wrong');
            }
        } else {
            redirect('admin/social');
        }
    }

    // Pages Management
    public function pages()
    {
        $pages = $this->pageModel->getPages();
        $data = [
            'title' => 'Pages Management',
            'active_menu' => 'pages',
            'pages' => $pages
        ];
        $this->view('admin/pages', $data);
    }

    public function page_add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            // Preserve HTML
            $content = $_POST['content'];
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'title' => trim($_POST['title']),
                'slug' => trim($_POST['slug']),
                'content' => $content,
                'section' => trim($_POST['section']),
                'meta_title' => trim($_POST['meta_title']),
                'meta_description' => trim($_POST['meta_description']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'display_order' => trim($_POST['display_order']),
                'title_err' => '',
                'slug_err' => ''
            ];

            if (empty($data['title']))
                $data['title_err'] = 'Please enter title';
            if (empty($data['slug']))
                $data['slug_err'] = 'Please enter slug';

            if (empty($data['title_err']) && empty($data['slug_err'])) {
                if ($this->pageModel->addPage($data)) {
                    flash('pages_message', 'Page Created');
                    redirect('admin/pages');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'pages';
                $this->view('admin/page_add', $data);
            }
        } else {
            $data = [
                'title' => '',
                'slug' => '',
                'content' => '',
                'section' => 'None',
                'meta_title' => '',
                'meta_description' => '',
                'is_active' => 1,
                'display_order' => 0,
                'title_err' => '',
                'slug_err' => '',
                'active_menu' => 'pages'
            ];
            $this->view('admin/page_add', $data);
        }
    }

    public function page_edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            // Preserve HTML
            $content = $_POST['content'];
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'title' => trim($_POST['title']),
                'slug' => trim($_POST['slug']),
                'content' => $content,
                'section' => trim($_POST['section']),
                'meta_title' => trim($_POST['meta_title']),
                'meta_description' => trim($_POST['meta_description']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'display_order' => trim($_POST['display_order']),
                'title_err' => '',
                'slug_err' => ''
            ];

            if (empty($data['title']))
                $data['title_err'] = 'Please enter title';
            if (empty($data['slug']))
                $data['slug_err'] = 'Please enter slug';

            if (empty($data['title_err']) && empty($data['slug_err'])) {
                if ($this->pageModel->updatePage($data)) {
                    flash('pages_message', 'Page Updated');
                    redirect('admin/pages');
                } else {
                    die('Something went wrong');
                }
            } else {
                $data['active_menu'] = 'pages';
                $this->view('admin/page_edit', $data);
            }
        } else {
            $page = $this->pageModel->getPageById($id);
            if (!$page)
                redirect('admin/pages');

            $data = [
                'id' => $id,
                'title' => $page->title,
                'slug' => $page->slug,
                'content' => $page->content,
                'section' => $page->section,
                'meta_title' => $page->meta_title,
                'meta_description' => $page->meta_description,
                'is_active' => $page->is_active,
                'display_order' => $page->display_order,
                'title_err' => '',
                'slug_err' => '',
                'active_menu' => 'pages'
            ];
            $this->view('admin/page_edit', $data);
        }
    }

    public function page_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            if ($this->pageModel->deletePage($id)) {
                flash('pages_message', 'Page Deleted');
                redirect('admin/pages');
            } else {
                die('Something went wrong');
            }
        }
    }

    // Footer Bottom Management
    public function footer()
    {
        $links = $this->footerModel->getLinks();
        $data = [
            'id' => '',
            'title' => 'Footer Management',
            'active_menu' => 'footer',
            'links' => $links
        ];
        $this->view('admin/footer_bottom', $data);
    }

    public function footer_add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'link_text' => trim($_POST['link_text']),
                'link_url' => trim($_POST['link_url']),
                'link_content' => $_POST['link_content'], // Do not trim to keep HTML structure
                'slug' => !empty($_POST['slug']) ? trim($_POST['slug']) : strtolower(str_replace(' ', '-', trim($_POST['link_text']))),
                'display_order' => trim($_POST['display_order']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->footerModel->addLink($data)) {
                flash('footer_message', 'Link added successfully');
                redirect('admin/footer');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function footer_edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'id' => $id,
                'link_text' => trim($_POST['link_text']),
                'link_url' => trim($_POST['link_url']),
                'link_content' => $_POST['link_content'],
                'slug' => !empty($_POST['slug']) ? trim($_POST['slug']) : strtolower(str_replace(' ', '-', trim($_POST['link_text']))),
                'display_order' => trim($_POST['display_order']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            if ($this->footerModel->updateLink($data)) {
                flash('footer_message', 'Link updated successfully');
                redirect('admin/footer');
            } else {
                die('Something went wrong');
            }
        } else {
            $link = $this->footerModel->getLinkById($id);
            $data = [
                'id' => $id,
                'title' => 'Edit Footer Link',
                'active_menu' => 'footer',
                'link' => $link
            ];
            $this->view('admin/footer_edit', $data);
        }
    }

    public function footer_delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!validate_csrf()) {
                die('CSRF token mismatch');
            }

            if ($this->footerModel->deleteLink($id)) {
                flash('footer_message', 'Link removed');
                redirect('admin/footer');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function footer_toggle()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_ajax()) {
            $id = $_POST['id'] ?? 0;
            $status = $_POST['status'] ?? 0;

            // We need a quick update method in model or just do it here
            $db = new Database();
            $db->query('UPDATE footer_bottom_links SET is_active = :status WHERE id = :id');
            $db->bind(':status', $status);
            $db->bind(':id', $id);

            if ($db->execute()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
            exit;
        }
    }

    // ===== Security Methods =====

    /**
     * Change admin password
     */
    public function change_password()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            redirect('admin/settings');
        }

        if (!validate_csrf()) {
            die('CSRF token mismatch');
        }

        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Validate inputs
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            flash('settings_message', 'All fields are required', 'alert alert-danger');
            redirect('admin/settings');
        }

        if ($new_password !== $confirm_password) {
            flash('settings_message', 'New passwords do not match', 'alert alert-danger');
            redirect('admin/settings');
        }

        if (strlen($new_password) < 8) {
            flash('settings_message', 'Password must be at least 8 characters', 'alert alert-danger');
            redirect('admin/settings');
        }

        // Verify current password
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if (!password_verify($current_password, $user->password)) {
            flash('settings_message', 'Current password is incorrect', 'alert alert-danger');
            redirect('admin/settings');
        }

        // Change password
        if ($this->userModel->changePassword($_SESSION['user_id'], $new_password)) {
            flash('settings_message', 'Password changed successfully. Please login again.');
            // Logout user for security
            session_destroy();
            redirect('users/login');
        } else {
            flash('settings_message', 'Failed to change password', 'alert alert-danger');
            redirect('admin/settings');
        }
    }

    /**
     * Generate 2FA secret and QR code
     */
    public function generate_2fa_secret()
    {
        require_once APPROOT . '/helpers/2fa_helper.php';

        $secret = generate_2fa_secret();
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        $qr_code_url = generate_qr_code_url($secret, $user->email);

        // Store secret temporarily in session
        $_SESSION['temp_2fa_secret'] = $secret;

        echo json_encode([
            'secret' => $secret,
            'qr_code_url' => $qr_code_url
        ]);
    }

    /**
     * Verify OTP and enable 2FA
     */
    public function verify_2fa()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            redirect('admin/settings');
        }

        if (!validate_csrf()) {
            die('CSRF token mismatch');
        }

        require_once APPROOT . '/helpers/2fa_helper.php';

        $otp_code = $_POST['otp_code'];
        $secret = $_POST['secret'] ?? $_SESSION['temp_2fa_secret'] ?? '';

        if (empty($secret) || empty($otp_code)) {
            flash('settings_message', 'Invalid 2FA setup', 'alert alert-danger');
            redirect('admin/settings');
        }

        // Verify OTP
        if (!verify_otp($secret, $otp_code)) {
            flash('settings_message', 'Invalid verification code. Please try again.', 'alert alert-danger');
            redirect('admin/settings');
        }

        // Save secret and enable 2FA
        $this->userModel->update2FASecret($_SESSION['user_id'], $secret);
        $this->userModel->enable2FA($_SESSION['user_id']);

        // Generate and store recovery codes
        $recovery_codes = generate_recovery_codes(10);
        $hashed_codes = hash_recovery_codes($recovery_codes);
        $this->userModel->storeRecoveryCodes($_SESSION['user_id'], $hashed_codes);

        // Clear temporary session
        unset($_SESSION['temp_2fa_secret']);

        flash('settings_message', '2FA enabled successfully! Save your recovery codes in a safe place.');
        redirect('admin/settings');
    }

    /**
     * Disable 2FA
     */
    public function disable_2fa()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            redirect('admin/settings');
        }

        if (!validate_csrf()) {
            die('CSRF token mismatch');
        }

        if ($this->userModel->disable2FA($_SESSION['user_id'])) {
            flash('settings_message', '2FA has been disabled');
            redirect('admin/settings');
        } else {
            flash('settings_message', 'Failed to disable 2FA', 'alert alert-danger');
            redirect('admin/settings');
        }
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerate_recovery_codes()
    {
        require_once APPROOT . '/helpers/2fa_helper.php';

        // Generate new recovery codes
        $recovery_codes = generate_recovery_codes(10);
        $hashed_codes = hash_recovery_codes($recovery_codes);

        if ($this->userModel->storeRecoveryCodes($_SESSION['user_id'], $hashed_codes)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }
}
