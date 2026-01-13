<?php
class Blogs extends Controller
{
    private $blogModel;

    public function __construct()
    {
        $this->blogModel = $this->model('Blog');
    }

    public function index()
    {
        $posts = $this->blogModel->getPosts();

        // If empty, inject demo posts for professional look
        if (empty($posts)) {
            $posts = $this->getDemoPosts();
        }

        $data = [
            'title' => 'AdsSpy Blog - Advertising Insights & Trends',
            'posts' => $posts
        ];
        $this->view('blog/index', $data);
    }

    public function post($slug = '')
    {
        // Redirect to blog index if no slug provided
        if (empty($slug)) {
            redirect('blogs');
        }

        $post = $this->blogModel->getPostBySlug($slug);

        // Check if it's a demo post
        if (!$post) {
            $demos = $this->getDemoPosts();
            foreach ($demos as $demo) {
                if ($demo->slug === $slug) {
                    $post = $demo;
                    break;
                }
            }
        }

        if (!$post) {
            redirect('blogs');
        }

        $data = [
            'title' => $post->meta_title ? $post->meta_title : $post->title,
            'post' => $post
        ];
        $this->view('blog/post', $data);
    }

    public function search()
    {
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';

        if (empty($query)) {
            redirect('blogs');
        }

        // Search DB
        $posts = $this->blogModel->searchPosts($query);

        // Filter and add Demo posts to results if they match
        $demoResults = [];
        $demos = $this->getDemoPosts();
        foreach ($demos as $demo) {
            if (
                stripos($demo->title, $query) !== false ||
                stripos($demo->excerpt, $query) !== false ||
                stripos($demo->content, $query) !== false
            ) {
                $demoResults[] = $demo;
            }
        }

        // Merge results
        $allResults = array_merge($posts, $demoResults);

        // If no results at all, redirect to custom 404 search page
        if (empty($allResults)) {
            redirect('pages/notFound');
        }

        $data = [
            'title' => 'Search Results for "' . htmlspecialchars($query) . '"',
            'posts' => $allResults,
            'query' => $query
        ];

        $this->view('blog/search', $data);
    }

    /**
     * Helper to provide high-quality demo content
     */
    private function getDemoPosts()
    {
        return [
            (object) [
                'id' => 1001,
                'title' => '5 Winning Meta Ads Strategies for 2026',
                'slug' => 'winning-meta-ads-strategies-2026',
                'excerpt' => 'Discover the latest algorithm shifts and how to optimize your ad spend for maximum ROI in the current landscape.',
                'content' => '<p>In 2026, Meta ads have evolved significantly. The key to winning is no longer just high budgets, but smart creative testing and AI-driven audience expansion.</p><h2>1. Creative First Approach</h2><p>Static images are losing ground to interactive, short-form video content that feels native to the platform.</p><h2>2. Advantage+ Mastery</h2><p>Leveraging Meta\'s AI tools correctly can save hours of manual tweaking while finding more profitable segments.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1000&auto=format&fit=crop', // External HQ image
                'created_at' => date('Y-m-d H:i:s'),
                'meta_title' => '5 Winning Meta Ads Strategies for 2026',
                'meta_description' => 'Learn the best Meta ads strategies for 2026.',
                'status' => 'published',
                'is_demo' => true
            ],
            (object) [
                'id' => 1002,
                'title' => 'Decoding Competitor Funnels with AdsSpy',
                'slug' => 'decoding-competitor-funnels',
                'excerpt' => 'A step-by-step guide on using our spy tool to uncover the landing pages and offers that drive your competitors revenue.',
                'content' => '<p>Ever wondered why your competitors are outranking you? The secret usually lies in their backend funnel. With AdsSpy, you can see the whole journey.</p><h2>The Landing Page Hook</h2><p>Competitors often use high-converting hooks that speak directly to pain points. Analyze their headlines carefully.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1000&auto=format&fit=crop',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'meta_title' => 'Decoding Competitor Funnels',
                'meta_description' => 'How to use AdsSpy to see competitor funnels.',
                'status' => 'published',
                'is_demo' => true
            ],
            (object) [
                'id' => 1003,
                'title' => 'The Future of SaaS Growth Marketing',
                'slug' => 'future-of-saas-growth',
                'excerpt' => 'How product-led growth and community building are replacing traditional broad-market advertising.',
                'content' => '<p>The SaaS landscape is more crowded than ever. Generic ads are no longer enough to sustain growth in a competitive market.</p><h2>Product-Led Growth</h2><p>Allowing users to experience the value of your product before paying is the strongest competitive advantage.</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=1000&auto=format&fit=crop',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'meta_title' => 'The Future of SaaS Growth Marketing',
                'meta_description' => 'SaaS marketing trends for 2026.',
                'status' => 'published',
                'is_demo' => true
            ]
        ];
    }
}
