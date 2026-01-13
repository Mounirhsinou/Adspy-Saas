<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Edit Pricing Plan</h1>
        <p style="color: var(--text-muted);">Modify plan details and features.</p>
    </div>
</div>

<div class="container" style="max-width: 800px; margin: 0;">
    <div class="stat-card">
        <form action="<?php echo URLROOT; ?>/admin/pricing_edit/<?php echo $data['id']; ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Plan Name</label>
                    <input type="text" name="name" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="e.g. Pro Plan"
                        value="<?php echo $data['name']; ?>">
                    <span style="color: #ef4444; font-size: 12px;">
                        <?php echo $data['name_err']; ?>
                    </span>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Currency</label>
                    <input type="text" name="currency" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="$"
                        value="<?php echo $data['currency']; ?>">
                </div>
            </div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Price (Monthly)</label>
                    <input type="number" step="0.01" name="price_monthly" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="29.00"
                        value="<?php echo $data['price_monthly']; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Price (3 Months)</label>
                    <input type="number" step="0.01" name="price_quarterly" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="79.00"
                        value="<?php echo $data['price_quarterly']; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Price (6 Months)</label>
                    <input type="number" step="0.01" name="price_6m" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="149.00"
                        value="<?php echo $data['price_6m']; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Price (Yearly)</label>
                    <input type="number" step="0.01" name="price_yearly" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="290.00"
                        value="<?php echo $data['price_yearly']; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Price (2 Years)</label>
                    <input type="number" step="0.01" name="price_24m" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;" placeholder="490.00"
                        value="<?php echo $data['price_24m']; ?>">
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Features (Comma separated)</label>
                <textarea name="features" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px; height: 100px; resize: vertical;"
                    placeholder="Feature 1, Feature 2, Feature 3..."><?php echo $data['features']; ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Button Text</label>
                    <input type="text" name="button_text" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px;"
                        value="<?php echo $data['button_text']; ?>">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-size: 14px;">Status</label>
                    <select name="status" class="hero-search"
                        style="width: 100%; border-radius: 8px; padding: 12px; appearance: auto;">
                        <option value="active" <?php echo ($data['status'] == 'active') ? 'selected' : ''; ?>>Active
                        </option>
                        <option value="inactive" <?php echo ($data['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive
                        </option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_popular" <?php echo ($data['is_popular']) ? 'checked' : ''; ?>
                        style="width: 18px; height: 18px;">
                    <span style="font-size: 14px;">Mark as Popular / Recommended</span>
                </label>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary">Update Plan</button>
                <a href="<?php echo URLROOT; ?>/admin/pricing" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>