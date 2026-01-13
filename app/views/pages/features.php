<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="features-bg">
    <div class="bg-glow"></div>
</div>

<style>
    /* Modern Background System */
    .features-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .features-bg::after {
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

    /* Professional UI Animations */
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

    /* Premium Features Cards */
    .feature-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        padding: 40px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(37, 99, 235, 0.3);
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5),
            0 0 20px rgba(37, 99, 235, 0.1);
    }

    .feature-card .platform-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 24px;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .feature-card:hover .platform-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .feature-card h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 16px;
        transition: color 0.3s;
    }

    .feature-card:hover h3 {
        color: #fff;
    }

    .feature-card p {
        color: var(--text-muted);
        line-height: 1.6;
        font-size: 15px;
    }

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
</style>

<main style="padding: 120px 0 80px;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 80px;" class="reveal">
            <span class="hero-badge">Core Capabilities</span>
            <h1 style="font-size: 56px; font-weight: 800; margin-bottom: 24px; letter-spacing: -2px;">Powerful Features
                to <span>Beat
                    Competition</span></h1>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto; font-size: 18px;">Everything you need
                to find winning
                products, analyze competitor strategies, and scale your ads with confidence.</p>
        </div>

        <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr); gap: 30px;">
            <div class="feature-card reveal" style="transition-delay: 0.1s;">
                <div class="platform-icon icon-fb"><i class="fas fa-search"></i></div>
                <h3>Advanced AI Filters</h3>
                <p>Filter through millions of ads with precision.
                    Sort by engagement, duration, platform, and even hidden creative tags to find exactly what works.
                </p>
            </div>
            <div class="feature-card reveal" style="transition-delay: 0.2s;">
                <div class="platform-icon icon-tt"><i class="fas fa-chart-line"></i></div>
                <h3>Real-Time Trend Tracking</h3>
                <p>Our crawlers work 24/7 to index the latest ads.
                    Be the first to see new products scaling on TikTok and Instagram before they go viral.</p>
            </div>
            <div class="feature-card reveal" style="transition-delay: 0.3s;">
                <div class="platform-icon icon-ig"><i class="fas fa-layer-group"></i></div>
                <h3>Multi-Platform Intelligence</h3>
                <p>A unified dashboard for Facebook, Instagram, and
                    TikTok. Compare strategies across networks and see how the big brands localize their message.</p>
            </div>
            <div class="feature-card reveal" style="transition-delay: 0.4s;">
                <div class="platform-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;"><i
                        class="fas fa-shield-alt"></i></div>
                <h3>Secure API Access</h3>
                <p>Connect your own tools via our robust API. Scale
                    your internal data analysis with the same raw data that powers AdsSpy.</p>
            </div>
        </div>

        <!-- CTA -->
        <div style="margin-top: 120px; text-align: center;" class="reveal">
            <h2 style="font-size: 36px; margin-bottom: 32px;">Ready to see it in action?</h2>
            <div style="display: flex; justify-content: center; gap: 20px;">
                <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-primary">Choose a Plan</a>
                <a href="<?php echo URLROOT; ?>/users/register" class="btn btn-outline"
                    style="background: rgba(255,255,255,0.05);">Free Trial Access</a>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = {
            threshold: 0.15
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    // Optional: stop observing once revealed
                    // observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.reveal').forEach(el => {
            observer.observe(el);
        });
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>