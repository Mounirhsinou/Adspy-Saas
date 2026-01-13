<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Edit User Profile</h1>
        <p style="color: var(--text-muted);">Update status and subscription parameters for
            <strong><?php echo $data['user']->username; ?></strong>.</p>
    </div>
    <div class="nav-auth">
        <a href="<?php echo URLROOT; ?>/admin/users" class="btn btn-outline"
            style="background: #27272a; border-color: #3f3f46;">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="stat-card" style="padding: 32px;">
            <form action="<?php echo URLROOT; ?>/admin/user_edit/<?php echo $data['user']->id; ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                    <div class="mb-3">
                        <label class="form-label"
                            style="display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: #a1a1aa;">Username</label>
                        <input type="text" class="form-control" value="<?php echo $data['user']->username; ?>" disabled
                            style="width: 100%; padding: 10px; border-radius: 8px; background: #18181b; border: 1px solid #27272a; color: #52525b;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"
                            style="display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: #a1a1aa;">Email
                            Address</label>
                        <input type="email" class="form-control" value="<?php echo $data['user']->email; ?>" disabled
                            style="width: 100%; padding: 10px; border-radius: 8px; background: #18181b; border: 1px solid #27272a; color: #52525b;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label"
                        style="display: block; margin-bottom: 12px; font-size: 14px; font-weight: 600; color: white;">Account
                        Configuration</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">Account
                                Status</label>
                            <select name="status" class="form-control"
                                style="width: 100%; padding: 10px; border-radius: 8px; background: #27272a; border: 1px solid #3f3f46; color: white;">
                                <option value="active" <?php echo $data['user']->status == 'active' ? 'selected' : ''; ?>>
                                    Active</option>
                                <option value="suspended" <?php echo $data['user']->status == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                        </div>
                        <div>
                            <label
                                style="display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 6px;">Pricing
                                Plan</label>
                            <select name="plan_id" class="form-control"
                                style="width: 100%; padding: 10px; border-radius: 8px; background: #27272a; border: 1px solid #3f3f46; color: white;">
                                <option value="">No Plan</option>
                                <?php foreach ($data['plans'] as $plan): ?>
                                    <option value="<?php echo $plan->id; ?>" <?php echo $data['user']->plan_id == $plan->id ? 'selected' : ''; ?>>
                                        <?php echo $plan->name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div
                    style="background: rgba(59, 130, 246, 0.05); border: 1px solid rgba(59, 130, 246, 0.1); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <i class="fas fa-shield-alt" style="color: #3b82f6; margin-top: 4px;"></i>
                        <div>
                            <h4 style="font-size: 14px; font-weight: 600; color: white; margin-bottom: 5px;">
                                Administrative Override</h4>
                            <p style="font-size: 12px; color: var(--text-muted); line-height: 1.5; margin: 0;">
                                Changing a user's plan will instantly grant them access to the associated features.
                                Suspending an account will block all login attempts immediately.
                            </p>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; justify-content: flex-end;">
                    <a href="<?php echo URLROOT; ?>/admin/users" class="btn"
                        style="background: transparent; color: #a1a1aa; padding: 12px 24px;">Cancel</a>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-weight: 600;">Save
                        Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>