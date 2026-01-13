<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">API & Token Management</h1>
        <p style="color: var(--text-muted);">Monitor connectivity and manage secure access tokens for social platforms.
        </p>
    </div>
    <div class="nav-auth" style="display: flex; align-items: center; gap: 20px;">
        <a href="<?php echo URLROOT; ?>/admin/api_key_add" class="btn btn-primary" style="text-decoration: none;">
            <i class="fas fa-plus"></i> Generate New Token
        </a>
        <div style="display: flex; align-items: center; gap: 15px; padding-left: 20px; border-left: 1px solid #27272a;">
            <div style="display: flex; flex-direction: column; align-items: flex-end; margin-right: 5px;">
                <span
                    style="font-size: 13px; font-weight: 600; color: white; line-height: 1.2;"><?php echo $_SESSION['user_username']; ?></span>
                <span
                    style="font-size: 11px; color: var(--text-muted);"><?php echo get_setting('contact_email'); ?></span>
            </div>
            <div
                style="width: 40px; height: 40px; border-radius: 50%; background: #27272a; display: flex; align-items: center; justify-content: center; border: 1px solid #3f3f46;">
                <i class="fas fa-user-circle" style="font-size: 18px; color: #3b82f6;"></i>
            </div>
        </div>
    </div>
</div>

<div class="stat-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="font-size: 20px;">Token Inventory</h2>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-outline" style="padding: 6px 15px;">Filter</button>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: var(--text-muted); font-size: 12px; text-transform: uppercase;">
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Platform</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Key Name</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Status</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Last Sync</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['keys'])): ?>
                <tr>
                    <td colspan="5" style="padding: 40px; text-align: center; color: var(--text-muted);">No API keys found.
                        Add one to start fetching ads.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data['keys'] as $key): ?>
                    <tr>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <?php if ($key->platform == 'facebook'): ?>
                                    <i class="fab fa-facebook" style="color: #1877f2;"></i> Meta Graph API
                                <?php elseif ($key->platform == 'tiktok'): ?>
                                    <i class="fab fa-tiktok" style="color: #fff;"></i> TikTok Ads SDK
                                <?php else: ?>
                                    <i class="fab fa-instagram" style="color: #e1306c;"></i> Instagram Scraper
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;"><code
                                style="background: #27272a; padding: 2px 6px; border-radius: 4px;"><?php echo $key->key_name; ?></code>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php if ($key->status == 'active'): ?>
                                <span style="color: #10b981; font-size: 14px;">● Active</span>
                            <?php elseif ($key->status == 'inactive'): ?>
                                <span style="color: #71717a; font-size: 14px;">● Inactive</span>
                            <?php else: ?>
                                <span style="color: #ef4444; font-size: 14px;">● Rate Limited</span>
                            <?php endif; ?>
                        </td>
                        <td
                            style="padding: 20px 0; border-bottom: 1px solid #27272a; color: var(--text-muted); font-size: 14px;">
                            <?php echo $key->last_sync ? $key->last_sync : 'Never'; ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <a href="<?php echo URLROOT; ?>/admin/api_key_edit/<?php echo $key->id; ?>"
                                style="background: none; border: none; color: white; cursor: pointer; margin-right: 10px; text-decoration: none;"><i
                                    class="fas fa-edit"></i></a>

                            <form action="<?php echo URLROOT; ?>/admin/api_key_delete/<?php echo $key->id; ?>" method="POST"
                                style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;"
                                    onclick="return confirm('Scale back? This will remove this key forever.')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>