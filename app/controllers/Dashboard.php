<?php
class Dashboard extends Controller
{
    private $userModel;
    private $adModel;

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            redirect('users/login');
        }

        $this->userModel = $this->model('User');
        $this->adModel = $this->model('Ad');

        // Access Control: Check for active subscription
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if ($user->role !== 'admin') {
            $subscriptionModel = $this->model('Subscription');
            $subscription = $subscriptionModel->getUserSubscription($_SESSION['user_id']);

            if (!$subscription || !in_array($subscription->status, ['active', 'trial'])) {
                flash('pricing_msg', 'Please subscribe to a plan to access the dashboard and spy tools.', 'alert alert-info');
                redirect('pages/pricing');
            }
        }
    }

    public function index()
    {
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        $stats = $this->adModel->getCounts();

        // Determine limit
        $limit = 12; // Default dashboard limit
        if ($user->role !== 'admin' && ($user->price_monthly == 0 || $user->price_monthly == null)) {
            $limit = (int) get_setting('preview_limit');
        }

        $ads = $this->adModel->getPublicAds($limit);

        $data = [
            'user' => $user,
            'stats' => $stats,
            'ads' => $ads,
            'active_menu' => 'dashboard',
            'limit_reached' => ($user->role !== 'admin' && ($user->price_monthly == 0 || $user->price_monthly == null) && count($ads) >= $limit)
        ];

        $this->view('dashboard/index', $data);
    }

    public function search()
    {
        $platform = $_GET['platform'] ?? '';
        $keyword = $_GET['keyword'] ?? '';

        $user = $this->userModel->getUserById($_SESSION['user_id']);

        $ads = $this->adModel->searchAds([
            'platform' => $platform,
            'keyword' => $keyword
        ]);

        // Enforce preview limit for free users
        if ($user->role !== 'admin' && ($user->price_monthly == 0 || $user->price_monthly == null)) {
            $limit = (int) get_setting('preview_limit');
            $ads = array_slice($ads, 0, $limit);
            $data['limit_reached'] = count($ads) >= $limit;
        }

        $data = [
            'ads' => $ads,
            'platform' => $platform,
            'keyword' => $keyword,
            'active_menu' => 'search',
            'limit_reached' => $data['limit_reached'] ?? false
        ];

        $this->view('dashboard/search', $data);
    }
}
