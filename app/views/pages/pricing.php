<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="pricing-bg">
    <div class="bg-glow"></div>
</div>

<style>
    /* Modern Background System (Synced with Features) */
    .pricing-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        background: radial-gradient(circle at 50% 50%, #0f172a 0%, #020617 100%);
        overflow: hidden;
    }

    .pricing-bg::after {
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
        top: 15%;
        right: 20%;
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

    /* Reveal Animation Logic */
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

    /* Premium Pricing UI */
    .pricing-card {
        background: rgba(255, 255, 255, 0.03) !important;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 24px !important;
        padding: 40px !important;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1) !important;
        animation: cardFloat 6s infinite ease-in-out;
    }

    .pricing-card:nth-child(2) {
        animation-delay: -1s;
    }

    .pricing-card:nth-child(3) {
        animation-delay: -2s;
    }

    @keyframes cardFloat {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .pricing-card:hover {
        transform: translateY(-12px) !important;
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(37, 99, 235, 0.3) !important;
        box-shadow: 0 40px 80px -15px rgba(0, 0, 0, 0.6),
            0 0 30px rgba(37, 99, 235, 0.1) !important;
        animation-play-state: paused;
    }

    .pricing-card.featured {
        border-color: rgba(37, 99, 235, 0.4) !important;
        background: rgba(37, 99, 235, 0.04) !important;
    }

    .pricing-card h3 {
        font-size: 24px;
        margin-bottom: 20px !important;
        font-weight: 700;
    }

    .price {
        font-size: 72px !important;
        font-weight: 800 !important;
        margin-bottom: 25px !important;
        display: flex;
        align-items: baseline;
        gap: 8px;
        letter-spacing: -2px;
        line-height: 1;
    }

    /* Target specific spans to override style.css:433 precisely */
    .pricing-card .price .price-val {
        font-size: 72px !important;
        -webkit-text-fill-color: #fff !important;
        background: none !important;
    }

    .pricing-card .price .currency-symbol {
        font-size: 32px !important;
        font-weight: 700 !important;
        opacity: 0.8;
        -webkit-text-fill-color: #fff !important;
        margin-right: 2px;
    }

    .pricing-card .price .duration {
        font-size: 18px !important;
        font-weight: 500 !important;
        color: var(--text-muted) !important;
        -webkit-text-fill-color: var(--text-muted) !important;
        letter-spacing: 0;
    }

    .pricing-badge {
        background: var(--primary-color) !important;
        color: white !important;
        font-size: 10px !important;
        font-weight: 800 !important;
        padding: 5px 12px !important;
        border-radius: 50px !important;
        top: -12px !important;
        right: 24px !important;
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

    /* Billing Switcher Refinement */
    .billing-switcher {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        padding: 6px !important;
        border-radius: 16px !important;
    }

    .cycle-btn {
        padding: 10px 24px !important;
        border-radius: 12px !important;
        font-size: 14px !important;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .cycle-btn.active {
        background: #fff !important;
        color: #020617 !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2) !important;
    }

    /* CTA Section Upgrade */
    .cta-reveal-container {
        margin-top: 120px;
        background: rgba(255, 255, 255, 0.02) !important;
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
        padding: 80px 40px !important;
    }

    .expert-btn:hover {
        background: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }
</style>

<main style="padding: 120px 0 80px;">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto 40px;">
            <?php flash('pricing_msg'); ?>
            <?php flash('register_error'); ?>
        </div>
        <div style="text-align: center; margin-bottom: 80px;" class="reveal">
            <span class="hero-badge">Transparent Pricing</span>
            <h1 style="font-size: 56px; font-weight: 800; margin-bottom: 24px; letter-spacing: -2px;">The Right Plan for
                Your
                <br><span>Scaling Goals</span>
            </h1>
            <p style="color: var(--text-muted); font-size: 18px; max-width: 600px; margin: 0 auto;">Choose a plan that
                fits your
                business. All plans include access to our core platform features and real-time ad monitoring.</p>
        </div>

        <div style="display: flex; justify-content: center; margin-bottom: 60px;" class="reveal">
            <div class="billing-switcher" style="display: flex; gap: 5px;">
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
                    <button class="cycle-btn" data-cycle="12">12 Months <span
                            class="discount-pill"><?php echo $data['billing']['discount_12m_percent']; ?>%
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
            <?php foreach ($data['plans'] as $index => $plan): ?>
                <?php
                $p1m = $plan->price_monthly;
                $p3m = ($plan->price_quarterly > 0) ? $plan->price_quarterly : ($p1m * 3 * (1 - $data['billing']['discount_3m_percent'] / 100));
                $p6m = ($plan->price_6m > 0) ? $plan->price_6m : ($p1m * 6 * (1 - $data['billing']['discount_6m_percent'] / 100));
                $p12m = ($plan->price_yearly > 0) ? $plan->price_yearly : ($p1m * 12 * (1 - $data['billing']['discount_12m_percent'] / 100));
                $p24m = ($plan->price_24m > 0) ? $plan->price_24m : ($p1m * 24 * (1 - $data['billing']['discount_24m_percent'] / 100));

                $m3m = $p3m / 3;
                $m6m = $p6m / 6;
                $m12m = $p12m / 12;
                $m24m = $p24m / 24;
                ?>
                <div class="pricing-card reveal <?php echo $plan->is_popular ? 'featured' : ''; ?>"
                    style="transition-delay: <?php echo ($index + 1) * 0.1; ?>s;"
                    data-p1m="<?php echo number_format($p1m, 2, '.', ''); ?>"
                    data-p3m="<?php echo number_format($p3m, 2, '.', ''); ?>"
                    data-p6m="<?php echo number_format($p6m, 2, '.', ''); ?>"
                    data-p12m="<?php echo number_format($p12m, 2, '.', ''); ?>"
                    data-p24m="<?php echo number_format($p24m, 2, '.', ''); ?>"
                    data-m3m="<?php echo number_format($m3m, 2, '.', ''); ?>"
                    data-m6m="<?php echo number_format($m6m, 2, '.', ''); ?>"
                    data-m12m="<?php echo number_format($m12m, 2, '.', ''); ?>"
                    data-m24m="<?php echo number_format($m24m, 2, '.', ''); ?>"
                    data-currency="<?php echo $plan->currency; ?>">

                    <?php if ($plan->is_popular): ?>
                        <span class="pricing-badge">MOST POPULAR</span>
                    <?php endif; ?>

                    <h3><?php echo $plan->name; ?></h3>

                    <div class="trial-info"
                        style="font-size: 11px; color: var(--primary-color); font-weight: 700; text-transform: uppercase; margin-bottom: 12px;">
                        <?php if ($data['billing']['trial_days'] > 0 && $plan->price_monthly > 0): ?>
                            <i class="fas fa-magic"></i> Includes <?php echo $data['billing']['trial_days']; ?> Day Free Trial
                        <?php endif; ?>
                    </div>

                    <div class="price">
                        <span class="currency-symbol"><?php echo $plan->currency; ?></span><span
                            class="price-val"><?php echo number_format($plan->price_monthly, 0); ?></span>
                        <span class="duration">/mo</span>
                    </div>

                    <div class="total-price-hint"
                        style="font-size: 13px; color: var(--text-muted); margin-top: -15px; margin-bottom: 25px; opacity: 0; min-height: 20px;">
                        Billed <span class="total-val">0</span> every <span class="total-dur">period</span>
                    </div>

                    <ul style="margin-top: 0; margin-bottom: 30px;">
                        <?php
                        $features = explode(',', $plan->features);
                        foreach ($features as $feature):
                            ?>
                            <li style="margin-bottom: 12px; font-size: 14px;"><i class="fas fa-check"
                                    style="color: #10b981; margin-right: 10px;"></i> <?php echo trim($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div style="margin-top: auto;">
                        <?php if ($plan->price_monthly > 0): ?>
                            <a href="<?php echo URLROOT; ?>/payments/checkout/<?php echo $plan->id; ?>?cycle=1"
                                class="btn <?php echo $plan->is_popular ? 'btn-primary' : 'btn-outline'; ?> signup-link"
                                style="width: 100%; text-align: center; border-radius: 12px; padding: 14px;">
                                <?php echo $plan->button_text; ?>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo URLROOT; ?>/users/register/<?php echo $plan->id; ?>?cycle=1"
                                class="btn <?php echo $plan->is_popular ? 'btn-primary' : 'btn-outline'; ?> signup-link"
                                style="width: 100%; text-align: center; border-radius: 12px; padding: 14px;">
                                <?php echo $plan->button_text; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- FAQ or Support CTA -->
        <div class="cta-reveal-container reveal" style="transition-delay: 0.2s;">
            <h3 style="margin-bottom: 15px; font-size: 32px;">Need a custom solution?</h3>
            <p style="color: var(--text-muted); margin-bottom: 32px; font-size: 17px;">Contact our team for
                enterprise-grade API access
                and bulk data solutions.</p>
            <a href="#" class="btn btn-primary expert-btn" style="padding: 16px 40px; border-radius: 14px;"
                onclick="openContactModal(); return false;">Talk to an Expert</a>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cycleButtons = document.querySelectorAll('.cycle-btn');
        const cards = document.querySelectorAll('.pricing-card');

        cycleButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const cycle = this.dataset.cycle;

                cycleButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                cards.forEach(card => {
                    const priceVal = card.querySelector('.price-val');
                    const totalHint = card.querySelector('.total-price-hint');
                    const totalVal = card.querySelector('.total-val');
                    const totalDur = card.querySelector('.total-dur');
                    const signupLink = card.querySelector('.signup-link');
                    const currency = card.dataset.currency;

                    const formatPrice = (val) => {
                        const num = parseFloat(val);
                        if (num % 1 === 0) return num.toLocaleString();
                        return num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    };

                    if (cycle === '1') {
                        priceVal.innerText = formatPrice(card.dataset.p1m);
                        totalHint.style.opacity = '0';
                    } else if (cycle === '3') {
                        priceVal.innerText = formatPrice(card.dataset.m3m);
                        totalHint.style.opacity = '1';
                        totalVal.innerText = currency + formatPrice(card.dataset.p3m);
                        totalDur.innerText = '3 months';
                    } else if (cycle === '6') {
                        priceVal.innerText = formatPrice(card.dataset.m6m);
                        totalHint.style.opacity = '1';
                        totalVal.innerText = currency + formatPrice(card.dataset.p6m);
                        totalDur.innerText = '6 months';
                    } else if (cycle === '12') {
                        priceVal.innerText = formatPrice(card.dataset.m12m);
                        totalHint.style.opacity = '1';
                        totalVal.innerText = currency + formatPrice(card.dataset.p12m);
                        totalDur.innerText = 'year';
                    } else if (cycle === '24') {
                        priceVal.innerText = formatPrice(card.dataset.m24m);
                        totalHint.style.opacity = '1';
                        totalVal.innerText = currency + formatPrice(card.dataset.p24m);
                        totalDur.innerText = '2 years';
                    }

                    const baseHref = signupLink.getAttribute('href').split('?')[0];
                    signupLink.setAttribute('href', `${baseHref}?cycle=${cycle}`);
                });
            });
        });

        // Reveal Animation Logic
        const observerOptions = {
            threshold: 0.15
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
<?php if (file_exists(APPROOT . '/views/inc/contact_modal.php'))
    require APPROOT . '/views/inc/contact_modal.php'; ?>