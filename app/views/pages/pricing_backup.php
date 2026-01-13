<?php require APPROOT . '/views/inc/header.php'; ?>

<main style="padding: 120px 0 80px;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <span class="hero-badge">Transparent Pricing</span>
            <h1 style="font-size: 48px; font-weight: 800; margin-bottom: 20px;">The Right Plan for Your
                <br><span>Scaling Goals</span>
            </h1>
            <p>Choose a plan that fits your
                business. All plans include access to our core platform features and real-time ad monitoring.</p>
        </div>

        <div style="display: flex; justify-content: center; margin-bottom: 50px;">
            <div
                style="background: var(--bg-card); padding: 5px; border-radius: 12px; border: 1px solid var(--border-color); display: flex; gap: 5px;">
                <button class="cycle-btn active" data-cycle="1">Monthly</button>
                <?php if ($data['billing']['billing_cycle_3m_enabled'] == '1'): ?>
                    <button class="cycle-btn" data-cycle="3">3 Months <span
                            class="discount-pill"><?php echo $data['billing']['discount_3m_percent']; ?>%
                            OFF</span></button>
                <?php endif; ?>
                <?php if ($data['billing']['billing_cycle_12m_enabled'] == '1'): ?>
                    <button class="cycle-btn" data-cycle="12">12 Months <span
                            class="discount-pill"><?php echo $data['billing']['discount_12m_percent']; ?>%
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
                $p12m = ($plan->price_yearly > 0) ? $plan->price_yearly : ($p1m * 12 * (1 - $data['billing']['discount_12m_percent'] / 100));

                // Month equivalent
                $m3m = $p3m / 3;
                $m12m = $p12m / 12;
                ?>
                <div class="pricing-card <?php echo $plan->is_popular ? 'featured' : ''; ?>"
                    data-p1m="<?php echo number_format($p1m, 2, '.', ''); ?>"
                    data-p3m="<?php echo number_format($p3m, 2, '.', ''); ?>"
                    data-p12m="<?php echo number_format($p12m, 2, '.', ''); ?>"
                    data-m3m="<?php echo number_format($m3m, 2, '.', ''); ?>"
                    data-m12m="<?php echo number_format($m12m, 2, '.', ''); ?>"
                    data-currency="<?php echo $plan->currency; ?>">

                    <?php if ($plan->is_popular): ?>
                        <span class="pricing-badge">MOST POPULAR</span>
                    <?php endif; ?>

                    <h3><?php echo $plan->name; ?></h3>

                    <div class="trial-info"
                        style="font-size: 11px; color: var(--primary-color); font-weight: 700; text-transform: uppercase; margin-bottom: 10px;">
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
                        style="font-size: 13px; color: var(--text-muted); margin-top: -10px; margin-bottom: 20px; opacity: 0;">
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

                    <?php if ($plan->price_monthly > 0): ?>
                        <a href="<?php echo URLROOT; ?>/payments/checkout/<?php echo $plan->id; ?>?cycle=1"
                            class="btn <?php echo $plan->is_popular ? 'btn-primary' : 'btn-outline'; ?> signup-link"
                            style="width: 100%; text-align: center;">
                            <?php echo $plan->button_text; ?>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo URLROOT; ?>/users/register/<?php echo $plan->id; ?>?cycle=1"
                            class="btn <?php echo $plan->is_popular ? 'btn-primary' : 'btn-outline'; ?> signup-link"
                            style="width: 100%; text-align: center;">
                            <?php echo $plan->button_text; ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- FAQ or Support CTA -->
        <div
            style="margin-top: 100px; text-align: center; background: var(--bg-card); padding: 40px; border-radius: 20px; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 15px;">Need a custom solution?</h3>
            <p style="color: var(--text-muted); margin-bottom: 25px;">Contact our team for enterprise-grade API access
                and bulk data solutions.</p>
            <a href="#" class="btn btn-outline" onclick="openContactModal(); return false;">Talk to an Expert</a>
        </div>
    </div>
</main>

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
                        priceVal.innerText = formatPrice(card.dataset.p1m);
                        totalHint.style.opacity = '0';
                    } else if (cycle === '3') {
                        priceVal.innerText = formatPrice(card.dataset.m3m);
                        totalHint.style.opacity = '1';
                        totalVal.innerText = currency + formatPrice(card.dataset.p3m);
                        totalDur.innerText = '3 months';
                    } else if (cycle === '12') {
                        priceVal.innerText = formatPrice(card.dataset.m12m);
                        totalHint.style.opacity = '1';
                        totalVal.innerText = currency + formatPrice(card.dataset.p12m);
                        totalDur.innerText = 'year';
                    }

                    // Update signup link with cycle param
                    const baseHref = signupLink.getAttribute('href').split('?')[0];
                    const isPaidPlan = baseHref.includes('/payments/checkout/');
                    signupLink.setAttribute('href', `${baseHref}?cycle=${cycle}`);
                });
            });
        });
    });
</script>

<?php require APPROOT . '/views/inc/footer.php'; ?>< ? p h p   r e q u i r e   A P P R O O T   .   ' / v i e w s / i n c / c o n t a c t _ m o d a l . p h p ' ;   ? >  
 