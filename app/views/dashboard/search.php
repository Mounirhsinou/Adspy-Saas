<?php require APPROOT . '/views/inc/user_header.php'; ?>

<div style="margin-bottom: 40px;">
    <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 10px;">Ads Spy Library</h1>
    <p style="color: var(--text-muted);">Currently spying on <b>
            <?php echo count($data['ads']); ?>
        </b> winning ads match your search.</p>
</div>

<!-- Filters Sidebar + Grid Layout -->
<div style="display: grid; grid-template-columns: 300px 1fr; gap: 30px;">
    <!-- Filters -->
    <aside>
        <div
            style="background: #1d1d21; padding: 25px; border-radius: 15px; border: 1px solid #27272a; position: sticky; top: 30px;">
            <h4 style="margin-bottom: 20px; font-weight: 700;">Refine Results</h4>

            <form action="<?php echo URLROOT; ?>/dashboard/search" method="GET">
                <div style="margin-bottom: 20px;">
                    <label
                        style="display: block; margin-bottom: 8px; font-size: 13px; color: var(--text-muted);">Keyword</label>
                    <input type="text" name="keyword" value="<?php echo $data['keyword']; ?>"
                        style="width: 100%; background: #09090b; border: 1px solid #27272a; padding: 10px; border-radius: 8px; color: #fff;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label
                        style="display: block; margin-bottom: 8px; font-size: 13px; color: var(--text-muted);">Platform</label>
                    <select name="platform"
                        style="width: 100%; background: #09090b; border: 1px solid #27272a; padding: 10px; border-radius: 8px; color: #fff;">
                        <option value="">All Platforms</option>
                        <option value="facebook" <?php echo ($data['platform'] == 'facebook') ? 'selected' : ''; ?>>
                            Facebook</option>
                        <option value="tiktok" <?php echo ($data['platform'] == 'tiktok') ? 'selected' : ''; ?>>TikTok
                        </option>
                        <option value="instagram" <?php echo ($data['platform'] == 'instagram') ? 'selected' : ''; ?>>
                            Instagram</option>
                    </select>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-size: 13px; color: var(--text-muted);">Sort
                        By</label>
                    <select
                        style="width: 100%; background: #09090b; border: 1px solid #27272a; padding: 10px; border-radius: 8px; color: #fff;">
                        <option>Newest First</option>
                        <option>Most Engagement</option>
                        <option>Longest Running</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Apply Filters</button>
            </form>
        </div>
    </aside>

    <!-- Ad Grid -->
    <div>
        <?php if ($data['limit_reached']): ?>
            <div
                style="background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(37, 99, 235, 0.05) 100%); border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 12px; padding: 20px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div
                        style="width: 45px; height: 45px; background: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #fff;">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 16px; font-weight: 700;">Viewing Limit Reached</h4>
                        <p style="margin: 0; font-size: 13px; color: var(--text-muted);">As a Free Tier user, you only see
                            the first <?php echo get_setting('preview_limit'); ?> ads.</p>
                    </div>
                </div>
                <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-primary"
                    style="padding: 10px 20px; font-size: 13px;">Upgrade to Pro</a>
            </div>
        <?php endif; ?>

        <?php if (empty($data['ads'])): ?>
            <div
                style="text-align: center; padding: 100px 0; background: #121214; border-radius: 20px; border: 1px dashed #27272a;">
                <i class="fas fa-search" style="font-size: 48px; color: #27272a; margin-bottom: 20px;"></i>
                <h3>No ads found</h3>
                <p style="color: var(--text-muted);">Try broadening your search or switching platforms.</p>
            </div>
        <?php else: ?>
            <div class="ad-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                <?php foreach ($data['ads'] as $ad): ?>
                    <div class="ad-card" style="border: 1px solid #27272a;">
                        <div class="ad-media" style="height: 180px; background: #000;">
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
                                style="font-size: 13px; color: #a1a1aa; line-height: 1.5; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo $ad->text_snippet; ?>
                            </p>
                            <button class="btn btn-outline" style="width: 100%; padding: 8px; font-size: 12px;">See Ad
                                Details</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/views/inc/user_footer.php'; ?>