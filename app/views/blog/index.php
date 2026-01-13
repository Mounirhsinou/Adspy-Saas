<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="blog-bg">
    <div class="bg-glow"></div>
</div>

<style>
    /* Modern Background System (Synced with Features/Pricing) */
    .blog-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .blog-bg::after {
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
        left: 20%;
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

    /* Hero Refinement */
    .hero-badge {
        background: rgba(37, 99, 235, 0.1);
        color: var(--primary-color);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 24px;
        display: inline-block;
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
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.5),
            0 0 20px rgba(37, 99, 235, 0.1) !important;
    }

    .blog-media {
        height: 240px;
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
        padding: 32px !important;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-content h3 {
        font-size: 22px !important;
        font-weight: 700 !important;
        line-height: 1.4 !important;
        margin-bottom: 16px !important;
        transition: color 0.3s;
    }

    .blog-card:hover h3 {
        color: #fff;
    }

    .blog-content p {
        color: var(--text-muted);
        font-size: 15px !important;
        line-height: 1.6 !important;
        margin-bottom: 30px !important;
    }

    .read-more-btn {
        margin-top: auto;
        border-radius: 12px !important;
        padding: 12px !important;
        text-align: center;
        background: rgba(255, 255, 255, 0.04) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #fff !important;
        transition: all 0.3s !important;
    }

    .blog-card:hover .read-more-btn {
        background: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
</style>

<main>
    <section class="hero" style="padding: 120px 0 60px;">
        <div class="container text-center reveal">
            <span class="hero-badge">Knowledge Hub</span>
            <h1 style="font-size: 56px; font-weight: 800; margin-bottom: 24px; letter-spacing: -2px;">AdsSpy
                <span>Blog</span></h1>
            <p style="color: var(--text-muted); font-size: 18px; max-width: 600px; margin: 0 auto;">Insights, trends,
                and strategies to help you master social media advertising.</p>
        </div>
    </section>

    <section class="blog-list" style="padding: 60px 0 100px;">
        <div class="container">
            <div class="ad-grid">
                <?php if (empty($data['posts'])): ?>
                    <div class="reveal"
                        style="text-align: center; width: 100%; background: rgba(255,255,255,0.02); padding: 80px; border-radius: 24px; border: 1px dashed rgba(255,255,255,0.1);">
                        <i class="fas fa-feather-alt"
                            style="font-size: 40px; color: rgba(255,255,255,0.1); margin-bottom: 20px;"></i>
                        <p style="color: var(--text-muted); font-size: 16px;">No blog posts found yet. Check back soon for
                            fresh insights!</p>
                    </div>
                <?php else: ?>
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
                                        <i class="fas fa-newspaper" style="font-size: 48px; color: rgba(255,255,255,0.1);"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="blog-content">
                                <h3><?php echo $post->title; ?></h3>
                                <p><?php echo $post->excerpt ? $post->excerpt : substr(strip_tags($post->content), 0, 150) . '...'; ?>
                                </p>
                                <a href="<?php echo URLROOT; ?>/blogs/post/<?php echo $post->slug; ?>"
                                    class="btn read-more-btn">Read More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = {
            threshold: 0.1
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