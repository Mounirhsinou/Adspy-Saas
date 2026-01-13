<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="search-bg">
    <div class="bg-glow"></div>
</div>

<style>
    .search-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .search-bg::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: url('https://grainy-gradients.vercel.app/noise.svg');
        opacity: 0.05;
        filter: contrast(120%) brightness(120%);
        pointer-events: none;
    }

    .bg-glow {
        position: absolute;
        top: 25%;
        left: 30%;
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
        filter: blur(100px);
        animation: slowFloat 25s infinite alternate ease-in-out;
        will-change: transform;
    }

    @keyframes slowFloat {
        0% {
            transform: translate(-10%, -10%) scale(1);
        }

        100% {
            transform: translate(10%, 10%) scale(1.1);
        }
    }

    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }

    /* Premium Blog Cards */
    .blog-card {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 24px !important;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1) !important;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .blog-card:hover {
        transform: translateY(-12px) !important;
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(37, 99, 235, 0.3) !important;
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.5), 0 0 20px rgba(37, 99, 235, 0.1) !important;
    }

    .blog-media {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .blog-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .blog-card:hover .blog-media img {
        transform: scale(1.08);
    }

    .blog-content {
        padding: 24px !important;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-content h3 {
        font-size: 20px !important;
        font-weight: 700 !important;
        line-height: 1.4 !important;
        margin-bottom: 12px !important;
    }

    .blog-content p {
        color: var(--text-muted);
        font-size: 14px !important;
        line-height: 1.6 !important;
        margin-bottom: 24px !important;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .read-more-btn {
        margin-top: auto;
        border-radius: 10px !important;
        padding: 10px !important;
        text-align: center;
        background: rgba(255, 255, 255, 0.04) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #fff !important;
        transition: all 0.3s !important;
    }

    .blog-card:hover .read-more-btn {
        background: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }

    .shimmer-text {
        background: linear-gradient(to right, #3b82f6, #8b5cf6);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }
</style>

<main style="padding: 120px 0 80px;">
    <div class="container">
        <header style="margin-bottom: 60px;" class="reveal">
            <a href="<?php echo URLROOT; ?>/blogs"
                style="color: var(--primary-color); text-decoration: none; font-size: 14px; margin-bottom: 20px; display: inline-block;">
                <i class="fas fa-arrow-left"></i> Back to Insights
            </a>
            <h1 style="font-size: 48px; font-weight: 800; letter-spacing: -2px;">
                Results for <span class="shimmer-text">"
                    <?php echo htmlspecialchars($data['query']); ?>"
                </span>
            </h1>
            <p style="color: var(--text-muted); font-size: 18px; margin-top: 10px;">
                Found
                <?php echo count($data['posts']); ?> matching blog posts.
            </p>
        </header>

        <div class="ad-grid">
            <?php foreach ($data['posts'] as $index => $post): ?>
                <div class="blog-card reveal" style="transition-delay: <?php echo ($index + 1) * 0.1; ?>s;">
                    <div class="blog-media">
                        <?php if ($post->featured_image): ?>
                            <?php
                            $img_src = (filter_var($post->featured_image, FILTER_VALIDATE_URL))
                                ? $post->featured_image
                                : URLROOT . '/public/assets/img/blog/' . $post->featured_image;
                            ?>
                            <img src="<?php echo $img_src; ?>" alt="<?php echo $post->title; ?>">
                        <?php else: ?>
                            <div
                                style="width: 100%; height: 100%; background: #1e293b; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-newspaper" style="font-size: 40px; color: rgba(255,255,255,0.1);"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="blog-content">
                        <h3>
                            <?php echo $post->title; ?>
                        </h3>
                        <p>
                            <?php echo $post->excerpt ? $post->excerpt : substr(strip_tags($post->content), 0, 120) . '...'; ?>
                        </p>
                        <a href="<?php echo URLROOT; ?>/blogs/post/<?php echo $post->slug; ?>"
                            class="btn read-more-btn">Read Entry</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>