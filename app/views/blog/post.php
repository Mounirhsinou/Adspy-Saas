<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="post-bg">
    <div class="bg-glow"></div>
</div>

<style>
    /* Modern Background System (Synced across site) */
    .post-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .post-bg::after {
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
        top: 20%;
        right: 25%;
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

    /* Reveal Animations */
    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1),
            transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        will-change: opacity, transform;
    }

    .reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }

    /* Back Link Enhancement */
    .back-link {
        color: var(--primary-color) !important;
        text-decoration: none !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        margin-bottom: 32px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .back-link:hover {
        transform: translateX(-5px);
        color: #fff !important;
    }

    /* Article Glassmorphism */
    .blog-post-container {
        background: rgba(255, 255, 255, 0.02);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 32px;
        padding: 60px;
        box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.4);
    }

    @media (max-width: 768px) {
        .blog-post-container {
            padding: 30px 20px;
            border-radius: 20px;
        }
    }

    .blog-post h1 {
        font-size: 56px !important;
        font-weight: 800 !important;
        line-height: 1.1 !important;
        margin-bottom: 24px !important;
        letter-spacing: -2px !important;
    }

    .post-meta {
        color: var(--text-muted);
        font-size: 15px;
        margin-bottom: 48px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .post-meta i {
        color: var(--primary-color);
    }

    .featured-image-wrapper {
        margin-bottom: 48px;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.5);
    }

    .featured-image-wrapper img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .featured-image-wrapper:hover img {
        transform: scale(1.02);
    }

    .post-content {
        font-size: 19px !important;
        line-height: 1.8 !important;
        color: rgba(255, 255, 255, 0.8) !important;
    }

    .post-content h2,
    .post-content h3 {
        color: #fff !important;
        margin-top: 48px !important;
        margin-bottom: 24px !important;
        font-weight: 700 !important;
    }

    .post-content p {
        margin-bottom: 28px !important;
    }

    .post-content strong {
        color: #fff !important;
    }
</style>

<main style="padding: 120px 0;">
    <div class="container" style="max-width: 900px;">
        <a href="<?php echo URLROOT; ?>/blogs" class="back-link reveal">
            <i class="fas fa-arrow-left"></i> Back to Insights
        </a>

        <article class="blog-post-container reveal" style="transition-delay: 0.1s;">
            <header>
                <h1 class="reveal" style="transition-delay: 0.2s;">
                    <?php echo $data['post']->title; ?>
                </h1>
                <div class="post-meta reveal" style="transition-delay: 0.3s;">
                    <span><i class="fas fa-calendar-alt"></i>
                        <?php echo date('M d, Y', strtotime($data['post']->created_at)); ?>
                    </span>
                    <span style="opacity: 0.3;">|</span>
                    <span><i class="fas fa-clock"></i>
                        <?php echo ceil(str_word_count(strip_tags($data['post']->content)) / 200); ?> min read</span>
                </div>
            </header>

            <?php if ($data['post']->featured_image): ?>
                <?php
                $img_src = (filter_var($data['post']->featured_image, FILTER_VALIDATE_URL))
                    ? $data['post']->featured_image
                    : URLROOT . '/public/assets/img/blog/' . $data['post']->featured_image;
                ?>
                <div class="featured-image-wrapper reveal" style="transition-delay: 0.4s;">
                    <img src="<?php echo $img_src; ?>" alt="<?php echo $data['post']->title; ?>">
                </div>
            <?php endif; ?>

            <div class="post-content reveal" style="transition-delay: 0.5s;">
                <?php echo $data['post']->content; ?>
            </div>
        </article>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = {
            threshold: 0.05
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach(el => {
            observer.observe(el);
        });
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>