<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div style="margin-bottom: 30px;">
    <a href="<?php echo URLROOT; ?>/admin/social"
        style="color: var(--text-muted); text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px; margin-bottom: 15px;">
        <i class="fas fa-arrow-left"></i> Back to Social Links
    </a>
    <h1 style="font-size: 28px; font-weight: 800; margin: 0;">Edit <?php echo $data['name']; ?> Platform</h1>
</div>

<div class="row">
    <div class="col-md-7">
        <div style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; padding: 40px;">
            <form action="<?php echo URLROOT; ?>/admin/social_edit/<?php echo $data['id']; ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; font-size: 14px;">Platform Icon
                        (Preview)</label>
                    <div
                        style="display: flex; align-items: center; gap: 20px; padding: 15px; background: #27272a; border-radius: 12px; border: 1px solid #333;">
                        <div
                            style="width: 60px; height: 60px; background: rgba(37, 99, 235, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 32px; color: var(--primary-color);">
                            <i class="<?php echo $data['icon_class']; ?>"></i>
                        </div>
                        <div>
                            <span
                                style="display: block; font-weight: 700; font-size: 18px;"><?php echo $data['name']; ?></span>
                            <code
                                style="color: var(--text-muted); font-size: 13px;"><?php echo $data['icon_class']; ?></code>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; font-size: 14px;">Platform
                        URL</label>
                    <input type="url" name="url" class="form-control" placeholder="https://..."
                        value="<?php echo $data['url']; ?>"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;"
                        required>
                </div>

                <div style="margin-bottom: 30px;">
                    <div
                        style="display: flex; align-items: center; gap: 12px; padding: 15px; background: rgba(16, 185, 129, 0.05); border-radius: 12px; border: 1px dashed rgba(16, 185, 129, 0.2);">
                        <input type="checkbox" name="is_active" id="isActive"
                            style="width: 20px; height: 20px; cursor: pointer;" <?php echo $data['is_active'] ? 'checked' : ''; ?>>
                        <label for="isActive" style="font-weight: 500; cursor: pointer;">Platform is Active and
                            Visible</label>
                    </div>
                </div>

                <div style="display: flex; gap: 15px;">
                    <button type="submit" class="btn btn-primary"
                        style="flex: 2; padding: 15px; border-radius: 12px; font-weight: 700;">
                        Save Changes
                    </button>
                    <a href="<?php echo URLROOT; ?>/admin/social" class="btn"
                        style="flex: 1; padding: 15px; border-radius: 12px; font-weight: 700; background: #27272a; color: #fff; text-align: center; text-decoration: none;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>