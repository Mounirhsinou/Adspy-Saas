<?php require APPROOT . '/views/inc/user_header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
    <div>
        <h1 style="font-size: 32px; font-weight: 800; margin: 0;">Welcome Back, <span
                style="color: var(--primary-color);">
                <?php echo $_SESSION['user_username']; ?>
            </span></h1>
        <p style="color: var(--text-muted);">Find your next winning ad across Facebook, TikTok, and Instagram.</p>
    </div>

    <div style="background: #1d1d21; padding: 10px 20px; border-radius: 12px; border: 1px solid #27272a;">
        <span style="font-size: 14px; color: var(--text-muted);">Current Plan:</span>
        <span style="font-weight: 700; color: var(--primary-color); margin-left: 5px; text-transform: uppercase;">
            <?php echo $data['user']->plan_name ?? 'Free'; ?>
        </span>
    </div>
</div>

<!-- Stats for User -->
<div class="stats-grid" style="margin-bottom: 40px; grid-template-columns: repeat(3, 1fr);">
    <div class="stat-card">
        <p>Your Total Searches</p>
        <h3>42 <span class="trend">+5 today</span></h3>
    </div>
    <div class="stat-card">
        <p>Global Ads Indexed</p>
        <h3>
            <?php echo number_format($data['stats']['total_ads'] / 1000000, 1); ?>M <span class="trend">Live Feed</span>
        </h3>
    </div>
    <div class="stat-card">
        <p>Scaling Products</p>
        <h3>
            <?php echo number_format($data['stats']['total_advertisers'] / 1000, 1); ?>K <span
                class="trend">+12.4%</span>
        </h3>
    </div>
</div>

<!-- Quick Search -->
<div style="background: #1d1d21; padding: 30px; border-radius: 20px; border: 1px solid #27272a; margin-bottom: 40px;">
    <h3 style="margin-bottom: 20px;">Quick Spy</h3>
    <form action="<?php echo URLROOT; ?>/dashboard/search" method="GET" style="display: flex; gap: 15px;">
        <input type="text" name="keyword" placeholder="Keywords, products, or brands..."
            style="flex: 1; background: #09090b; border: 1px solid #27272a; padding: 15px; border-radius: 12px; color: #fff;">
        <select name="platform"
            style="background: #09090b; border: 1px solid #27272a; padding: 15px; border-radius: 12px; color: #fff; min-width: 150px;">
            <option value="">All Platforms</option>
            <option value="facebook">Facebook</option>
            <option value="tiktok">TikTok</option>
            <option value="instagram">Instagram</option>
        </select>
        <button type="submit" class="btn btn-primary" style="padding: 0 40px;">Search Ads</button>
    </form>
</div>

<!-- Recent Winning Ads -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="font-size: 24px; font-weight: 700;">Recent Scaling Ads</h2>
    <a href="<?php echo URLROOT; ?>/dashboard/search"
        style="color: var(--primary-color); text-decoration: none; font-size: 14px;">View All Ads <i
            class="fas fa-arrow-right"></i></a>
</div>

<?php if ($data['limit_reached']): ?>
    <div
        style="background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(37, 99, 235, 0.05) 100%); border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 12px; padding: 20px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div
                style="width: 45px; height: 45px; background: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff;">
                <i class="fas fa-crown"></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 16px; font-weight: 700;">Viewing Limit Reached (Free Tier)</h4>
                <p style="margin: 0; font-size: 13px; color: var(--text-muted);">Upgrade to access our full database of
                    millions of scaling ads.</p>
            </div>
        </div>
        <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-primary"
            style="padding: 10px 20px; font-size: 13px;">Unlock All Ads</a>
    </div>
<?php endif; ?>

<div class="ad-grid">
    <?php foreach ($data['ads'] as $ad): ?>
        <div class="ad-card" style="border: 1px solid #27272a;">
            <div class="ad-media" style="height: 200px; background: #000;">
                <?php if ($ad->platform == 'facebook'): ?>
                    <i class="fab fa-facebook-f" style="font-size: 40px; color: #1877f2;"></i>
                <?php elseif ($ad->platform == 'tiktok'): ?>
                    <i class="fab fa-tiktok" style="font-size: 40px; color: #fff;"></i>
                <?php else: ?>
                    <i class="fab fa-instagram" style="font-size: 40px; color: #e1306c;"></i>
                <?php endif; ?>
            </div>
            <div class="ad-content" style="padding: 15px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span
                        style="font-size: 11px; text-transform: uppercase; color: var(--primary-color); font-weight: 700;">
                        <?php echo $ad->platform; ?>
                    </span>
                    <span style="font-size: 11px; color: var(--text-muted);">
                        <?php echo date('M d, Y', strtotime($ad->created_at)); ?>
                    </span>
                </div>
                <p
                    style="font-size: 13px; color: #a1a1aa; line-height: 1.5; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    <?php echo $ad->text_snippet; ?>
                </p>
                <div style="display: flex; gap: 10px;">
                    <button class="btn btn-outline" style="flex: 1; padding: 8px; font-size: 12px;">Preview</button>
                    <button class="btn" style="background: #27272a; padding: 8px 12px;"><i
                            class="fas fa-bookmark"></i></button>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require APPROOT . '/views/inc/user_footer.php'; ?>