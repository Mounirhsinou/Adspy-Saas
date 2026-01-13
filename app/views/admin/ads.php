<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Ad Management</h1>
        <p style="color: var(--text-muted);">Monitor fetched ads and control platform-specific rules.</p>
    </div>
    <div class="nav-auth" style="display: flex; align-items: center; gap: 15px;">
        <div style="display: flex; flex-direction: column; align-items: flex-end; margin-right: 5px;">
            <span style="font-size: 13px; font-weight: 600; color: white; line-height: 1.2;"><?php echo $_SESSION['user_username']; ?></span>
            <span style="font-size: 11px; color: var(--text-muted);"><?php echo get_setting('contact_email'); ?></span>
        </div>
        <div style="width: 40px; height: 40px; border-radius: 50%; background: #27272a; display: flex; align-items: center; justify-content: center; border: 1px solid #3f3f46;">
            <i class="fas fa-user-circle" style="font-size: 18px; color: #3b82f6;"></i>
        </div>
    </div>
</div>

<div style="margin-bottom: 25px;">
    <?php flash('admin_message'); ?>
</div>

<div class="row" style="display: grid; grid-template-columns: 1fr 350px; gap: 24px; align-items: start;">
    <!-- Ads List -->
    <div class="stat-card">
        <div style="padding: 20px; border-bottom: 1px solid #27272a; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 18px; font-weight: 600;">Recent Fetched Ads</h3>
            <span style="font-size: 12px; color: var(--text-muted);"><?php echo count($data['ads']); ?> Total Ads</span>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                        <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Platform / Media</th>
                        <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Advertiser</th>
                        <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Content Snippet</th>
                        <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Status</th>
                        <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['ads'])): ?>
                        <tr>
                            <td colspan="5" style="padding: 60px; text-align: center;">
                                <i class="fas fa-layer-group" style="font-size: 40px; color: #3f3f46; margin-bottom: 15px; display: block;"></i>
                                <p style="color: var(--text-muted);">No ads fetched yet. Connect your APIs to start monitoring.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['ads'] as $ad): ?>
                            <tr>
                                <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 32px; height: 32px; border-radius: 6px; background: #27272a; display: flex; align-items: center; justify-content: center;">
                                            <?php if ($ad->platform == 'facebook'): ?>
                                                <i class="fab fa-facebook" style="color: #1877f2;"></i>
                                            <?php elseif ($ad->platform == 'tiktok'): ?>
                                                <i class="fab fa-tiktok" style="color: #000000; filter: invert(1);"></i>
                                            <?php elseif ($ad->platform == 'instagram'): ?>
                                                <i class="fab fa-instagram" style="color: #e4405f;"></i>
                                            <?php endif; ?>
                                        </div>
                                        <span style="font-size: 13px; font-weight: 500; text-transform: capitalize;"><?php echo $ad->platform; ?></span>
                                    </div>
                                </td>
                                <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                    <div style="font-size: 13px; font-weight: 600;"><?php echo $ad->advertiser_name; ?></div>
                                    <div style="font-size: 11px; color: var(--text-muted);"><?php echo date('M d, H:i', strtotime($ad->created_at)); ?></div>
                                </td>
                                <td style="padding: 15px 20px; border-bottom: 1px solid #27272a; max-width: 250px;">
                                    <p style="font-size: 12px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin: 0;">
                                        <?php echo strip_tags($ad->text_snippet); ?>
                                    </p>
                                </td>
                                <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input status-toggle" type="checkbox" 
                                               data-id="<?php echo $ad->id; ?>" 
                                               <?php echo $ad->status == 'active' ? 'checked' : ''; ?>>
                                    </div>
                                </td>
                                <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                    <form action="<?php echo URLROOT; ?>/admin/ad_delete/<?php echo $ad->id; ?>" method="POST" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px;" 
                                                onclick="return confirm('Archive this ad? It will no longer be visible to users.')" title="Archive Ad">
                                            <i class="fas fa-archive"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Controls Sidebar -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
        <!-- Platform Sync Rules -->
        <div class="stat-card" style="padding: 24px;">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px;">Platform Integration</h3>
            
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fab fa-facebook" style="color: #1877f2; font-size: 20px;"></i>
                        <span style="font-size: 14px;">Facebook Ads</span>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input platform-toggle" type="checkbox" data-platform="fb_enabled" 
                               <?php echo get_setting('fb_enabled') == '1' ? 'checked' : ''; ?>>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fab fa-tiktok" style="color: #ffffff; font-size: 20px;"></i>
                        <span style="font-size: 14px;">TikTok Ads</span>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input platform-toggle" type="checkbox" data-platform="tiktok_enabled" 
                               <?php echo get_setting('tiktok_enabled') == '1' ? 'checked' : ''; ?>>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fab fa-instagram" style="color: #e4405f; font-size: 20px;"></i>
                        <span style="font-size: 14px;">Instagram Ads</span>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input platform-toggle" type="checkbox" data-platform="ig_enabled" 
                               <?php echo get_setting('ig_enabled') == '1' ? 'checked' : ''; ?>>
                    </div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #27272a; margin: 20px 0;">
            
            <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 8px; padding: 12px;">
                <p style="font-size: 12px; color: #93c5fd; margin: 0; line-height: 1.5;">
                    <i class="fas fa-info-circle"></i> Disabling a platform will pause all automated fetching for that service.
                </p>
            </div>
        </div>

        <!-- Scraping Stats -->
        <div class="stat-card" style="padding: 24px; background: linear-gradient(135deg, #1e1b4b 0%, #000000 100%);">
            <h3 style="font-size: 14px; font-weight: 500; color: #a5b4fc; margin-bottom: 5px;">Storage Capacity</h3>
            <div style="font-size: 24px; font-weight: 700; color: #ffffff; margin-bottom: 15px;">84% Full</div>
            
            <div style="height: 6px; background: #312e81; border-radius: 3px; overflow: hidden; margin-bottom: 10px;">
                <div style="width: 84%; height: 100%; background: #6366f1;"></div>
            </div>
            
            <p style="font-size: 11px; color: #818cf8; margin: 0;">Automated cleanup is active. Daily logs are being compressed.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ad Status Toggles
    document.querySelectorAll('.status-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            const status = this.checked ? '1' : '0';
            
            fetch('<?php echo URLROOT; ?>/admin/ad_toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `id=${id}&status=${status}`
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showToast('Status updated');
                }
            });
        });
    });

    // Platform Toggles
    document.querySelectorAll('.platform-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const platform = this.dataset.platform;
            const value = this.checked ? '1' : '0';
            
            // Re-using setting update logic or specialized method
            fetch('<?php echo URLROOT; ?>/admin/update_platform_setting', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `key=${platform}&value=${value}`
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showToast('Platform synced');
                }
            });
        });
    });
});

function showToast(msg) {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #27272a;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: 1px solid #3f3f46;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5);
        z-index: 9999;
        font-size: 14px;
        animation: slideUp 0.3s ease-out;
    `;
    toast.innerHTML = `<i class="fas fa-check-circle" style="color: #10b981; margin-right: 8px;"></i> ${msg}`;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.5s';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}

const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from { transform: translateY(100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
`;
document.head.appendChild(style);
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>