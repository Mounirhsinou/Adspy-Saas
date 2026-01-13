<?php require APPROOT . '/views/inc/header.php'; ?>

<main>
    <div class="bg-glow-container">
        <div class="glow-blob blob-1"></div>
        <div class="glow-blob blob-2"></div>
        <div class="glow-blob blob-3"></div>
    </div>
    <style>
        .bg-glow-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        /* Premium Grain Overlay */
        .bg-glow-container::after {
            content: "";
            position: absolute;
            inset: -200%;
            background-image: url('https://grainy-gradients.vercel.app/noise.svg');
            opacity: 0.12;
            pointer-events: none;
            z-index: 1;
        }

        .glow-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.85;
            animation: blobMovement 40s infinite alternate ease-in-out;
            will-change: transform;
        }

        .blob-1 {
            top: -5%;
            left: -5%;
            width: 1200px;
            height: 1200px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.3) 0%, transparent 70%);
        }

        .blob-2 {
            bottom: -5%;
            right: -5%;
            width: 1400px;
            height: 1400px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.25) 0%, transparent 70%);
            animation-delay: -15s;
        }

        .blob-3 {
            top: 20%;
            left: 20%;
            width: 1000px;
            height: 1000px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, transparent 70%);
            animation-delay: -25s;
        }

        @keyframes blobMovement {
            0% {
                transform: translate(0, 0) scale(1) rotate(0deg);
            }

            33% {
                transform: translate(120px, 80px) scale(1.1) rotate(120deg);
            }

            66% {
                transform: translate(-80px, 150px) scale(0.9) rotate(240deg);
            }

            100% {
                transform: translate(0, 0) scale(1) rotate(360deg);
            }
        }

        .platform-icons {
            margin-top: 30px;
            color: var(--text-muted);
            font-size: 14px;
            display: flex;
            justify-content: center;
            gap: 25px;
            opacity: 0;
            transform: translateY(10px);
            animation: platformFadeIn 0.8s ease-out 0.5s forwards;
        }

        .platform-item {
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            cursor: default;
        }

        .platform-item i {
            font-size: 16px;
        }

        .platform-item:hover {
            color: #fff;
            transform: scale(1.1);
        }

        .platform-item:hover i.fa-facebook {
            color: #1877F2;
        }

        .platform-item:hover i.fa-tiktok {
            color: #ff0050;
        }

        .platform-item:hover i.fa-instagram {
            color: #E4405F;
        }

        @keyframes platformFadeIn {
            to {
                opacity: 0.7;
                /* Keeping it slightly muted as original */
                transform: translateY(0);
            }
        }

        .stat-card {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.1s ease-out;
            /* Fast transform for mouse moving, slow for reveal */
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            cursor: pointer;
            will-change: transform, opacity;
            transform-style: preserve-3d;
        }

        .stat-card.revealed {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.6s ease-out, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Continuous Ambient Glow */
        .stat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(37, 99, 235, 0.1), transparent 80%);
            opacity: 0;
            transition: opacity 0.4s;
            pointer-events: none;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .shimmer-effect {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.08),
                    transparent);
            transform: skewX(-20deg);
            pointer-events: none;
            transition: none;
        }

        .stat-card h3 {
            transition: color 0.3s ease;
        }

        .stat-card:hover h3 {
            color: #fff;
        }

        /* Modern Animated Gradient Text - Overriding static styles */
        .hero h1 span.animated-gradient-text {
            background: linear-gradient(to right,
                    #3b82f6,
                    #8b5cf6,
                    #60a5fa,
                    #3b82f6) !important;
            background-size: 200% auto !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
            color: transparent !important;
            animation: textGradient 4s linear infinite !important;
            display: inline-block !important;
            font-weight: 800 !important;
        }

        @keyframes textGradient {
            0% {
                background-position: 0% center;
            }

            100% {
                background-position: 200% center;
            }
        }
    </style>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <span class="hero-badge">NEW: TikTok Ads Integration</span>
            <h1>Unlock Your Competitors'<br><span class="animated-gradient-text">Winning Strategy</span></h1>
            <p>The most powerful Ads Spy tool for Facebook, TikTok, and Instagram. Find winning products, top-performing
                creatives, and scaling strategies in minutes.</p>

            <form action="<?php echo URLROOT; ?>/blogs/search" method="GET" class="hero-search">
                <input type="text" name="q" placeholder="Search keywords, domains, or advertisers..." required>
                <button type="submit" class="btn btn-primary">Start Searching</button>
            </form>

            <div class="platform-icons">
                <span class="platform-item"><i class="fab fa-facebook"></i> Facebook</span>
                <span class="platform-item"><i class="fab fa-tiktok"></i> TikTok</span>
                <span class="platform-item"><i class="fab fa-instagram"></i> Instagram</span>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" style="transition-delay: 0.1s;">
                    <div class="shimmer-effect"></div>
                    <p>Total Ads Indexed</p>
                    <h3><span class="counter" data-target="1000000" data-suffix="M" data-decimals="1">0</span> <span
                            class="trend">+7k/h</span></h3>
                </div>
                <div class="stat-card" style="transition-delay: 0.2s;">
                    <div class="shimmer-effect"></div>
                    <p>Active Advertisers</p>
                    <h3><span class="counter" data-target="4200" data-suffix="K" data-decimals="1">0</span> <span
                            class="trend">+2.4%</span></h3>
                </div>
                <div class="stat-card" style="transition-delay: 0.3s;">
                    <div class="shimmer-effect"></div>
                    <p>Winning Trends Today</p>
                    <h3><span class="counter" data-target="100000" data-suffix="k">0</span> <span class="trend">Live
                            Feed</span></h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Multi-Platform Intelligence -->
    <section class="platforms">
        <div class="container">
            <h2 style="font-size: 36px; margin-bottom: 10px;">Multi-Platform Intelligence</h2>
            <p style="color: var(--text-muted); margin-bottom: 40px;">Stop guessing and start scaling. Monitor
                high-performing ads across the world's<br>most popular social platforms and advertising networks.</p>

            <div class="stats-grid">
                <div class="platform-card">
                    <div class="platform-icon icon-fb"><i class="fab fa-facebook-f"></i></div>
                    <h3>Facebook Ads</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">Reveal the million-dollar
                        ads your competitors are running. Filter by niche, engagement, and duration.</p>
                </div>
                <div class="platform-card">
                    <div class="platform-icon icon-tt"><i class="fab fa-tiktok"></i></div>
                    <h3>TikTok Trends</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">The fastest-growing ad
                        network. Catch the viral trends and scaling products before everyone else.</p>
                </div>
                <div class="platform-card">
                    <div class="platform-icon icon-ig"><i class="fab fa-instagram"></i></div>
                    <h3>Instagram Insights</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">The home of premium brands.
                        Monitor influencer campaigns and lifestyle product creatives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Real-Time Ad Feed Preview -->
    <section class="ad-feed">
        <div class="container">
            <h2 style="text-align: center; font-size: 32px; margin-bottom: 40px;">Real-Time Ad Feed</h2>
            <div class="ad-grid">
                <!-- Ads Preview -->
                <?php foreach ($data['ads'] as $ad): ?>
                    <div class="ad-card">
                        <div class="ad-media">
                            <?php if ($ad->platform == 'facebook'): ?>
                                <i class="fab fa-facebook-f" style="font-size: 40px; color: #1877f2;"></i>
                            <?php elseif ($ad->platform == 'tiktok'): ?>
                                <i class="fab fa-tiktok" style="font-size: 40px; color: #fff;"></i>
                            <?php else: ?>
                                <i class="fab fa-instagram" style="font-size: 40px; color: #e1306c;"></i>
                            <?php endif; ?>
                        </div>
                        <div class="ad-content">
                            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 10px;">
                                <?php echo $ad->text_snippet; ?>
                            </p>
                            <button class="btn btn-outline"
                                style="width: 100%; font-size: 12px;"><?php echo $ad->cta_text; ?></button>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="ad-overlay">
                    <i class="fas fa-lock"
                        style="font-size: 48px; color: var(--primary-color); margin-bottom: 20px;"></i>
                    <h3 style="font-size: 24px; margin-bottom: 10px;">Unlock Premium Insights</h3>
                    <p style="color: var(--text-muted); margin-bottom: 30px; max-width: 400px;">Access millions of
                        high-performing ads, scaling strategies, and detailed analytics with a premium account.</p>
                    <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-primary">Free Trial Access</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing">
        <div class="container">
            <h2 style="font-size: 36px; margin-bottom: 10px;">Transparent Pricing</h2>
            <p style="color: var(--text-muted);">Choose the plan that's right for your scaling goals.</p>

            <div style="display: flex; justify-content: center; margin-bottom: 50px;">
                <div
                    style="background: var(--bg-card); padding: 5px; border-radius: 12px; border: 1px solid var(--border-color); display: flex; gap: 5px;">
                    <button class="cycle-btn active" data-cycle="1">Monthly</button>
                    <?php if ($data['billing']['billing_cycle_3m_enabled'] == '1'): ?>
                        <button class="cycle-btn" data-cycle="3">3 Months <span
                                class="discount-pill"><?php echo $data['billing']['discount_3m_percent']; ?>%
                                OFF</span></button>
                    <?php endif; ?>
                    <?php if ($data['billing']['billing_cycle_6m_enabled'] == '1'): ?>
                            <button class="cycle-btn" data-cycle="6">6 Months <span
                                    class="discount-pill"><?php echo $data['billing']['discount_6m_percent']; ?>%
                                    OFF</span></button>
                    <?php endif; ?>
                    <?php if ($data['billing']['billing_cycle_12m_enabled'] == '1'): ?>
                        <button class="cycle-btn" data-cycle="12">12 Months <span class="discount-pill"><?php echo $data['billing']['discount_12m_percent']; ?>%
                                    OFF</span></button>
                    <?php endif; ?>
                    <?php if ($data['billing']['billing_cycle_24m_enabled'] == '1'): ?>
                            <button class="cycle-btn" data-cycle="24">2 Years <span
                                    class="discount-pill"><?php echo $data['billing']['discount_24m_percent']; ?>%
                                OFF</span></button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pricing-grid">
                <?php foreach ($data['plans'] as $plan): ?>
                    <?php
                    // Calculate calculated prices if overrides aren't set
                    $p1m = $plan->price_monthly;
                    $p3m = ($plan->price_quarterly > 0) ? $plan->price_quarterly : ($p1m * 3 * (1 - $data['billing']['discount_3m_percent'] / 100));
                    $p6m = ($plan->price_6m > 0) ? $plan->price_6m : ($p1m * 6 * (1 - $data['billing']['discount_6m_percent'] / 100));
                    $p12m = ($plan->price_yearly > 0) ? $plan->price_yearly : ($p1m * 12 * (1 - $data['billing']['discount_12m_percent'] / 100));
                    $p24m = ($plan->price_24m > 0) ? $plan->price_24m : ($p1m * 24 * (1 - $data['billing']['discount_24m_percent'] / 100));

                    // Month equivalent
                    $m3m = $p3m / 3;
                    $m6m = $p6m / 6;
                    $m12m = $p12m / 12;
                    $m24m = $p24m / 24;
                    ?>
                    <div class="pricing-card <?php echo $plan->is_popular ? 'featured' : ''; ?>"
                        data-p1m="<?php echo number_format($p1m, 2, '.', ''); ?>" data-p3m="<?php echo number_format($p3m, 2, '.', ''); ?>"
                            data-p6m="<?php echo number_format($p6m, 2, '.', ''); ?>" data-p12m="<?php echo number_format($p12m, 2, '.', ''); ?>"
                            data-p24m="<?php echo number_format($p24m, 2, '.', ''); ?>"
                        data-m3m="<?php echo number_format($m3m, 2, '.', ''); ?>"
                        data-m6m="<?php echo number_format($m6m, 2, '.', ''); ?>"
                        data-m12m="<?php echo number_format($m12m, 2, '.', ''); ?>"
                        data-m24m="<?php echo number_format($m24m, 2, '.', ''); ?>"
                        data-currency="<?php echo $plan->currency; ?>">

                        <div
                            style="position: absolute; inset: 0; overflow: hidden; border-radius: inherit; pointer-events: none;">
                            <div class="shimmer-effect"></div>
                        </div>

                        <?php if ($plan->is_popular): ?>
                            <span class="pricing-badge">MOST POPULAR</span>
                        <?php endif; ?>

                        <h3><?php echo $plan->name; ?></h3>

                        <div class="trial-info"
                            style="font-size: 11px; color: var(--primary-color); font-weight: 700; text-transform: uppercase; margin-bottom: 10px;">
                            <?php if ($data['billing']['trial_days'] > 0 && $plan->price_monthly > 0): ?>
                                <i class="fas fa-magic"></i> Includes <?php echo $data['billing']['trial_days']; ?> Day Free
                                Trial
                            <?php endif; ?>
                        </div>

                        <div class="price" style="margin-bottom: 5px;">
                            <span class="currency-symbol"
                                style="font-size: 24px; vertical-align: super; font-weight: 600;"><?php echo $plan->currency; ?></span><span
                                class="price-val counter" data-target="<?php echo $plan->price_monthly; ?>"
                                data-decimals="0" style="font-size: 64px; font-weight: 800; letter-spacing: -2px;">0</span>
                            <span class="duration" style="font-size: 16px; color: var(--text-muted);">/mo</span>
                        </div>

                        <div class="total-price-hint"
                            style="font-size: 13px; color: var(--text-muted); margin-top: -10px; margin-bottom: 20px; opacity: 0; transition: opacity 0.3s;">
                            Billed <span class="total-val">0</span> every <span class="total-dur">period</span>
                        </div>

                        <ul style="margin-top: 0;">
                            <?php
                            $features = explode(',', $plan->features);
                            foreach ($features as $feature):
                                ?>
                                <li><i class="fas fa-check"></i> <?php echo trim($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="<?php echo URLROOT; ?>/users/register/<?php echo $plan->id; ?>?cycle=1"
                            class="btn <?php echo $plan->is_popular ? 'btn-primary' : 'btn-outline'; ?> btn-block signup-link">
                            <?php echo $plan->button_text; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <style>
        .cycle-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cycle-btn.active {
            background: var(--bg-body);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .discount-pill {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-color);
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 800;
        }

        /* Pro Pricing Animations */
        .pricing-card {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.1s ease-out !important;
            position: relative;
            overflow: visible;
            /* Changed from hidden to show badge */
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            cursor: pointer;
            will-change: transform, opacity;
            padding: 40px;
            border-radius: 20px;
            transform-style: preserve-3d;
        }

        .pricing-badge {
            position: absolute;
            top: -15px;
            right: 25px;
            background: var(--primary-color);
            color: #fff;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            z-index: 10;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
            pointer-events: none;
            transform: translateZ(60px);
        }

        .pricing-card.revealed {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.6s ease-out, transform 0.6s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        .pricing-card.featured {
            border-color: rgba(37, 99, 235, 0.3);
            box-shadow: 0 10px 40px -10px rgba(37, 99, 235, 0.2);
        }

        /* Continuous Ambient Glow */
        .pricing-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(37, 99, 235, 0.1), transparent 80%);
            opacity: 0;
            transition: opacity 0.4s;
            pointer-events: none;
        }

        .pricing-card:hover::before {
            opacity: 1;
        }

        .shimmer-effect {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.08),
                    transparent);
            transform: skewX(-20deg);
            pointer-events: none;
            transition: none;
            z-index: 1;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cycleButtons = document.querySelectorAll('.cycle-btn');
            const cards = document.querySelectorAll('.pricing-card');

            cycleButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const cycle = this.dataset.cycle;

                    // Update buttons
                    cycleButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    // Update cards
                    cards.forEach(card => {
                        const priceVal = card.querySelector('.price-val');
                        const totalHint = card.querySelector('.total-price-hint');
                        const totalVal = card.querySelector('.total-val');
                        const totalDur = card.querySelector('.total-dur');
                        const signupLink = card.querySelector('.signup-link');
                        const currency = card.dataset.currency;

                        const formatPrice = (val) => {
                            const num = parseFloat(val);
                            // If it's a whole number, don't show decimals
                            if (num % 1 === 0) return num.toLocaleString();
                            return num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        };

                        if (cycle === '1') {
                            priceVal.setAttribute('data-target', card.dataset.p1m);
                            totalHint.style.opacity = '0';
                        } else if (cycle === '3') {
                            priceVal.setAttribute('data-target', card.dataset.m3m);
                            totalHint.style.opacity = '1';
                            totalVal.innerText = currency + formatPrice(card.dataset.p3m);
                            totalDur.innerText = '3 months';
                        } else if (cycle === '6') {
                            priceVal.setAttribute('data-target', card.dataset.m6m);
                            totalHint.style.opacity = '1';
                            totalVal.innerText = currency + formatPrice(card.dataset.p6m);
                            totalDur.innerText = '6 months';
                        } else if (cycle === '12') {
                            priceVal.setAttribute('data-target', card.dataset.m12m);
                            totalHint.style.opacity = '1';
                            totalVal.innerText = currency + formatPrice(card.dataset.p12m);
                            totalDur.innerText = 'year';
                        } else if (cycle === '24') {
                            priceVal.setAttribute('data-target', card.dataset.m24m);
                            totalHint.style.opacity = '1';
                            totalVal.innerText = currency + formatPrice(card.dataset.p24m);
                            totalDur.innerText = '2 years';
                        }

                        // Re-trigger counter animation
                        if (typeof animateCounter === 'function') {
                            animateCounter(priceVal);
                        } else {
                            priceVal.innerText = formatPrice(priceVal.getAttribute('data-target'));
                        }

                        // Update signup link with cycle param
                        const signupBase = signupLink.getAttribute('href').split('?')[0];
                        signupLink.setAttribute('href', `${signupBase}?cycle=${cycle}`);
                    });
                });
            });
        });
    </script>

    <!-- CTA Section -->
    <section class="cta" style="padding: 100px 0;">
        <div class="container">
            <div style="background: var(--primary-color); padding: 60px; border-radius: 30px; text-align: center;">
                <h2 style="font-size: 40px; margin-bottom: 20px;">Ready to beat the competition?</h2>
                <p style="margin-bottom: 40px; opacity: 0.9;">Join 5,000+ advertisers who use AdsSpy to scale their
                    campaigns faster.</p>
                <div style="display: flex; justify-content: center; gap: 20px;">
                    <a href="<?php echo URLROOT; ?>/users/register" class="btn"
                        style="background: white; color: var(--primary-color);">Trial Access</a>
                    <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-outline"
                        style="border-color: white;">View Demo</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require APPROOT . '/views/inc/counter_script.php'; ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>