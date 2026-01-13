<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Edit API Key</h1>
        <p style="color: var(--text-muted);">Update existing connection details.</p>
    </div>
</div>

<div class="container" style="max-width: 800px; margin: 0;">
    <div class="stat-card">
        <form action="<?php echo URLROOT; ?>/admin/api_key_edit/<?php echo $data['id']; ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Platform</label>
                <select name="platform" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px; appearance: auto;">
                    <option value="facebook" <?php echo ($data['platform'] == 'facebook') ? 'selected' : ''; ?>>Facebook
                        / Meta</option>
                    <option value="tiktok" <?php echo ($data['platform'] == 'tiktok') ? 'selected' : ''; ?>>TikTok
                    </option>
                    <option value="instagram" <?php echo ($data['platform'] == 'instagram') ? 'selected' : ''; ?>
                        >Instagram</option>
                </select>
                <span style="color: #ef4444; font-size: 12px;">
                    <?php echo $data['platform_err']; ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Key Name / ID</label>
                <input type="text" name="key_name" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px;" value="<?php echo $data['key_name']; ?>">
                <span style="color: #ef4444; font-size: 12px;">
                    <?php echo $data['key_name_err']; ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">API Token / Secret</label>
                <textarea name="api_token" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px; height: 120px; resize: vertical;"><?php echo $data['api_token']; ?></textarea>
                <span style="color: #ef4444; font-size: 12px;">
                    <?php echo $data['api_token_err']; ?>
                </span>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Status</label>
                <select name="status" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px; appearance: auto;">
                    <option value="active" <?php echo ($data['status'] == 'active') ? 'selected' : ''; ?>>Active
                    </option>
                    <option value="inactive" <?php echo ($data['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive
                    </option>
                    <option value="rate_limited" <?php echo ($data['status'] == 'rate_limited') ? 'selected' : ''; ?>
                        >Rate Limited</option>
                </select>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary">Update Key</button>
                <a href="<?php echo URLROOT; ?>/admin/api_keys" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>