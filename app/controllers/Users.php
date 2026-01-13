<?php
class Users extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
    }

    public function register($plan_id = null)
    {
        // Check if registration is enabled
        if (get_setting('registration_enabled') !== '1') {
            flash('register_error', 'Registration is currently disabled by the administrator.', 'alert alert-error');
            redirect('users/login');
        }

        // Check for POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $data = [
                'username' => trim($_POST['username']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'terms' => isset($_POST['terms']),
                'plan_id' => !empty($_POST['plan_id']) ? $_POST['plan_id'] : $plan_id,
                'billing_cycle' => !empty($_POST['billing_cycle']) ? $_POST['billing_cycle'] : 1,
                'username_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'terms_err' => ''
            ];

            // Terms validation
            if (!$data['terms']) {
                $data['terms_err'] = 'You must agree to the Terms of Service and Privacy Policy';
            }

            // Plan validation
            if (!empty($data['plan_id'])) {
                $plan = $this->model('PricingPlan')->getPlanById($data['plan_id']);
                if (!$plan || $plan->status !== 'active') {
                    flash('register_error', 'The selected plan is currently unavailable.', 'alert alert-error');
                    redirect('pages/pricing');
                }
                if ($plan->price_monthly == 0 && get_setting('free_plan_enabled') !== '1') {
                    flash('register_error', 'The Free Plan is currently unavailable.', 'alert alert-error');
                    redirect('pages/pricing');
                }
            }

            // Validate Email
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter email';
            } else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email is already taken';
                }
            }

            // Validate Username
            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter username';
            } else {
                if ($this->userModel->findUserByUsername($data['username'])) {
                    $data['username_err'] = 'Username is already taken';
                }
            }

            // Validate Password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            } elseif (strlen($data['password']) < 6) {
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            // Validate Confirm Password
            if (empty($data['confirm_password'])) {
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if ($data['password'] != $data['confirm_password']) {
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            // Make sure errors are empty
            if (empty($data['email_err']) && empty($data['username_err']) && empty($data['password_err']) && empty($data['confirm_password_err']) && empty($data['terms_err'])) {
                // Validated
                // Hash Password
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                // Handle Trials
                $trial_days = (int) get_setting('trial_days');
                if ($trial_days > 0 && !empty($data['plan_id'])) {
                    $plan = $this->model('PricingPlan')->getPlanById($data['plan_id']);
                    if ($plan && $plan->price_monthly > 0) {
                        $data['trial_ends_at'] = date('Y-m-d H:i:s', strtotime("+$trial_days days"));
                        $data['plan_status'] = 'trial';
                    } else {
                        $data['trial_ends_at'] = null;
                        $data['plan_status'] = 'active';
                    }
                } else {
                    $data['trial_ends_at'] = null;
                    $data['plan_status'] = 'active';
                }

                // Register User
                $userId = $this->userModel->register($data);
                if ($userId) {
                    // Auto login
                    $user = $this->userModel->getUserById($userId);
                    $this->setLoggedInUser($user);

                    // Redirection logic
                    if (!empty($data['plan_id'])) {
                        $plan = $this->model('PricingPlan')->getPlanById($data['plan_id']);
                        if ($plan && $plan->price_monthly > 0) {
                            // Redirect to checkout
                            redirect('payments/checkout/' . $data['plan_id'] . '?cycle=' . $data['billing_cycle']);
                        }
                    }

                    // If no plan or free plan, check if they selected nothing
                    if (empty($data['plan_id'])) {
                        redirect('pages/pricing');
                    }

                    // Default redirect
                    redirect('dashboard/index');
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $this->view('users/register', $data);
            }

        } else {
            // Plan validation for direct links
            if (!empty($plan_id)) {
                $plan = $this->model('PricingPlan')->getPlanById($plan_id);
                if (!$plan || $plan->status !== 'active') {
                    flash('register_error', 'The selected plan is currently unavailable.', 'alert alert-error');
                    redirect('pages/pricing');
                }
                if ($plan->price_monthly == 0 && get_setting('free_plan_enabled') !== '1') {
                    flash('register_error', 'The Free Plan is currently unavailable.', 'alert alert-error');
                    redirect('pages/pricing');
                }
            }

            // Init data
            $data = [
                'username' => '',
                'email' => '',
                'password' => '',
                'confirm_password' => '',
                'plan_id' => $plan_id,
                'billing_cycle' => $_GET['cycle'] ?? 1,
                'username_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'terms' => false,
                'terms_err' => ''
            ];

            // Load view
            $this->view('users/register', $data);
        }
    }

    private function setLoggedInUser($user)
    {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_username'] = $user->username;
        $_SESSION['user_role'] = $user->role;
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize POST data
            $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
            $password = trim($_POST['password'] ?? '');

            // Init data
            $data = [
                'username' => $username,
                'password' => $password,
                'username_err' => '',
                'password_err' => '',
            ];

            // Validate Username
            if (empty($data['username'])) {
                $data['username_err'] = 'Please enter username or email';
            }

            // Validate Password
            if (empty($data['password'])) {
                $data['password_err'] = 'Please enter password';
            }

            // Make sure errors are empty
            if (empty($data['username_err']) && empty($data['password_err'])) {
                // Validated
                // Check and set logged in user
                $loggedInUser = $this->userModel->login($data['username'], $data['password']);

                if ($loggedInUser) {
                    // Check if account is suspended
                    if ($loggedInUser->status == 'suspended') {
                        $data['username_err'] = 'Your account has been suspended. Please contact support.';
                        $this->view('users/login', $data);
                    } else {
                        // Check if 2FA is enabled
                        if ($this->userModel->has2FAEnabled($loggedInUser->id)) {
                            // Store user ID temporarily
                            $_SESSION['2fa_pending_user_id'] = $loggedInUser->id;
                            redirect('users/verify_2fa');
                        } else {
                            // Create Session normally
                            $this->createUserSession($loggedInUser);
                        }
                    }
                } else {
                    $data['password_err'] = 'Password incorrect or user not found';
                    $this->view('users/login', $data);
                }
            } else {
                // Load view with errors
                $this->view('users/login', $data);
            }

        } else {
            // Init data
            $data = [
                'username' => '',
                'password' => '',
                'username_err' => '',
                'password_err' => '',
            ];

            // Load view
            $this->view('users/login', $data);
        }
    }

    /**
     * 2FA Verification Page & Logic
     */
    public function verify_2fa()
    {
        // Must have a pending 2FA login
        if (!isset($_SESSION['2fa_pending_user_id'])) {
            redirect('users/login');
        }

        $user_id = $_SESSION['2fa_pending_user_id'];
        $user = $this->userModel->getUserById($user_id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $otp_code = trim($_POST['otp_code'] ?? '');

            require_once APPROOT . '/helpers/2fa_helper.php';

            $secret = $this->userModel->get2FASecret($user_id);

            // Verify OTP
            if (verify_otp($secret, $otp_code)) {
                // Success! Clear pending and create session
                unset($_SESSION['2fa_pending_user_id']);
                $this->createUserSession($user);
            } else {
                // Check if it's a recovery code
                $recovery_codes = $this->userModel->getRecoveryCodes($user_id);
                if (verify_recovery_code($otp_code, $recovery_codes)) {
                    // Recovery code used! (In a real app we'd mark it as used)
                    unset($_SESSION['2fa_pending_user_id']);
                    $this->createUserSession($user);
                } else {
                    $data = [
                        'user' => $user,
                        'otp_err' => 'Invalid verification code'
                    ];
                    $this->view('users/verify_2fa', $data);
                }
            }

        } else {
            $data = [
                'user' => $user,
                'otp_err' => ''
            ];
            $this->view('users/verify_2fa', $data);
        }
    }

    public function createUserSession($user)
    {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_username'] = $user->username;
        $_SESSION['user_role'] = $user->role;

        if ($user->role == 'admin' || $user->role == 'editor') {
            redirect('admin/index');
        } else {
            redirect('dashboard/index');
        }
    }

    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_username']);
        unset($_SESSION['user_role']);
        session_destroy();
        redirect('users/login');
    }

    public function isLoggedIn()
    {
        if (isset($_SESSION['user_id'])) {
            return true;
        } else {
            return false;
        }
    }
}
