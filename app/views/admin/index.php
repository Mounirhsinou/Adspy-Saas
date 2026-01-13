<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Dashboard Overview</h1>
        <p style="color: var(--text-muted);">Welcome back,
            <?php echo $_SESSION['user_username']; ?>
        </p>
    </div>
    <div class="nav-auth" style="display: flex; align-items: center; gap: 15px;">
        <div style="display: flex; flex-direction: column; align-items: flex-end; margin-right: 5px;">
            <span
                style="font-size: 13px; font-weight: 600; color: white; line-height: 1.2;"><?php echo $_SESSION['user_username']; ?></span>
            <span style="font-size: 11px; color: var(--text-muted);"><?php echo get_setting('contact_email'); ?></span>
        </div>
        <div
            style="width: 40px; height: 40px; border-radius: 50%; background: #27272a; display: flex; align-items: center; justify-content: center; border: 1px solid #3f3f46;">
            <i class="fas fa-user-circle" style="font-size: 18px; color: #3b82f6;"></i>
        </div>
    </div>
</div>

<?php if (empty($data['keys'])): ?>
    <div
        style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); padding: 15px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px;">
        <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i>
        <div>
            <h4 style="font-size: 14px; margin: 0;">No API connected</h4>
            <p style="color: var(--text-muted); font-size: 12px; margin: 0;">Add an API key to activate monitoring and
                statistics.</p>
        </div>
        <a href="<?php echo URLROOT; ?>/admin/api_keys" class="btn btn-primary"
            style="margin-left: auto; padding: 6px 15px; font-size: 12px;">Connect API</a>
    </div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card" style="<?php echo empty($data['keys']) ? 'opacity: 0.7;' : ''; ?>">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <p style="color: var(--text-muted); font-size: 14px;">API UPTIME</p>
            <i class="fas fa-signal" style="color: <?php echo empty($data['keys']) ? '#71717a' : '#10b981'; ?>;"></i>
        </div>
        <h3 style="font-size: 32px; margin-bottom: 5px;"><?php echo $data['uptime']; ?></h3>
        <div style="width: 100%; height: 4px; background: #27272a; border-radius: 2px;">
            <div
                style="width: <?php echo $data['uptime']; ?>; height: 100%; background: #10b981; border-radius: 2px; transition: width 0.5s ease;">
            </div>
        </div>
    </div>
    <div class="stat-card" style="<?php echo empty($data['keys']) ? 'opacity: 0.7;' : ''; ?>">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <p style="color: var(--text-muted); font-size: 14px;">TOTAL ADS FETCHED</p>
            <i class="fas fa-chart-bar" style="color: <?php echo empty($data['keys']) ? '#71717a' : '#3b82f6'; ?>;"></i>
        </div>
        <h3 style="font-size: 32px; margin-bottom: 5px;"><?php echo $data['total_ads_formatted']; ?></h3>
        <p style="color: var(--text-muted); font-size: 12px;">
            <?php echo empty($data['keys']) ? 'Monitoring inactive' : 'Average fetches per hour: 0'; ?>
        </p>
    </div>
    <div class="stat-card">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <p style="color: var(--text-muted); font-size: 14px;">ACTIVE TOKENS</p>
            <i class="fas fa-key" style="color: #f59e0b;"></i>
        </div>
        <h3 style="font-size: 32px; margin-bottom: 5px;"><?php echo $data['active_keys_count']; ?> / 50</h3>
        <div style="display: flex; gap: 5px;">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <div
                    style="flex: 1; height: 4px; background: <?php echo ($data['active_keys_count'] >= ($i * 12)) ? '#3b82f6' : '#27272a'; ?>; border-radius: 2px;">
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>

<div class="stat-card" style="margin: 25px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="font-size: 20px;">Token Inventory</h2>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-outline" style="padding: 6px 15px;">Filter</button>
            <button class="btn btn-outline" style="padding: 6px 15px;">Export CSV</button>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: var(--text-muted); font-size: 12px; text-transform: uppercase;">
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Platform</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Key ID</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Status</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Encryption</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['keys'])): ?>
                <tr>
                    <td colspan="5" style="padding: 40px; text-align: center; color: var(--text-muted);">No active tokens
                        found.</td>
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
                            <?php else: ?>
                                <span style="color: #ef4444; font-size: 14px;">● <?php echo ucfirst($key->status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td
                            style="padding: 20px 0; border-bottom: 1px solid #27272a; color: var(--text-muted); font-size: 14px;">
                            <i class="fas fa-lock" style="margin-right: 5px;"></i> AES-256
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

<div
    style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.2); padding: 20px; border-radius: 12px; margin-top: 25px; display: flex; gap: 15px; align-items: center;">
    <div
        style="width: 40px; height: 40px; border-radius: 10px; background: rgba(37, 99, 235, 0.1); color: #3b82f6; display: flex; align-items: center; justify-content: center;">
        <i class="fas fa-shield-alt"></i>
    </div>
    <div>
        <h4 style="margin-bottom: 5px;">Enhanced Security Active</h4>
        <p style="color: var(--text-muted); font-size: 13px;">All API keys are encrypted at rest using AES-256-GCM.
            Decryption only occurs in-memory during fetch requests.</p>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_header.php'; ?>