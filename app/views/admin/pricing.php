<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Pricing Management</h1>
        <p style="color: var(--text-muted);">Manage your subscription plans and features.</p>
    </div>
    <div class="nav-auth">
        <a href="<?php echo URLROOT; ?>/admin/pricing_add" class="btn btn-primary" style="text-decoration: none;">
            <i class="fas fa-plus"></i> Add New Plan
        </a>
    </div>
</div>

<?php flash('pricing_message'); ?>

<div class="stat-card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: var(--text-muted); font-size: 12px; text-transform: uppercase;">
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Plan Name</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Monthly</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">3 Months</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">6 Months</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Yearly</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">2 Years</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Popular</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Status</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['plans'])): ?>
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: var(--text-muted);">No pricing plans
                        found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data['plans'] as $plan): ?>
                    <tr>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <span style="font-weight: 600;">
                                <?php echo $plan->name; ?>
                            </span>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php echo $plan->currency . number_format($plan->price_monthly, 0); ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php echo $plan->currency . number_format($plan->price_quarterly, 0); ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php echo $plan->currency . number_format($plan->price_6m, 0); ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php echo $plan->currency . number_format($plan->price_yearly, 0); ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php echo $plan->currency . number_format($plan->price_24m, 0); ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php if ($plan->is_popular): ?>
                                <span
                                    style="background: rgba(37, 99, 235, 0.1); color: #3b82f6; padding: 4px 8px; border-radius: 4px; font-size: 11px;">POPULAR</span>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 11px;">-</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php if ($plan->status == 'active'): ?>
                                <span style="color: #10b981; font-size: 14px;">● Active</span>
                            <?php else: ?>
                                <span style="color: #ef4444; font-size: 14px;">● Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <a href="<?php echo URLROOT; ?>/admin/pricing_edit/<?php echo $plan->id; ?>"
                                style="background: none; border: none; color: white; cursor: pointer; margin-right: 15px; text-decoration: none;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo URLROOT; ?>/admin/pricing_delete/<?php echo $plan->id; ?>" method="POST"
                                style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;"
                                    onclick="return confirm('Remove this plan?')">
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

<!-- Billing Cycles & Free Trials -->
<div class="stat-card" style="margin-top: 30px;">
    <div style="padding: 20px 0; border-bottom: 1px solid #27272a; margin-bottom: 30px;">
        <h3 style="font-size: 20px; font-weight: 700;">Billing Cycles & Free Trials</h3>
        <p style="color: var(--text-muted); font-size: 13px;">Configure global subscription duration options and trial
            periods.</p>
    </div>

    <form action="<?php echo URLROOT; ?>/admin/update_billing_settings" method="POST">
        <?php echo csrf_field(); ?>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div style="background: #09090b; border: 1px solid #27272a; border-radius: 15px; padding: 25px;">
                <label style="display: block; margin-bottom: 15px; font-weight: 600;">Active Billing Options</label>
                <div class="form-check form-switch mb-3" style="display: flex; align-items: center; gap: 12px;">
                    <input class="form-check-input" type="checkbox" name="billing_cycle_3m_enabled" id="cycle3m" <?php echo $data['settings']['billing_cycle_3m_enabled'] == '1' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="cycle3m">Enable 3-Month Cycle</label>
                </div>
                <div class="form-check form-switch mb-3" style="display: flex; align-items: center; gap: 12px;">
                    <input class="form-check-input" type="checkbox" name="billing_cycle_6m_enabled" id="cycle6m" <?php echo $data['settings']['billing_cycle_6m_enabled'] == '1' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="cycle6m">Enable 6-Month Cycle</label>
                </div>
                <div class="form-check form-switch mb-3" style="display: flex; align-items: center; gap: 12px;">
                    <input class="form-check-input" type="checkbox" name="billing_cycle_12m_enabled" id="cycle12m" <?php echo $data['settings']['billing_cycle_12m_enabled'] == '1' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="cycle12m">Enable 12-Month Cycle</label>
                </div>
                <div class="form-check form-switch" style="display: flex; align-items: center; gap: 12px;">
                    <input class="form-check-input" type="checkbox" name="billing_cycle_24m_enabled" id="cycle24m" <?php echo $data['settings']['billing_cycle_24m_enabled'] == '1' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="cycle24m">Enable 2-Year Cycle</label>
                </div>
            </div>

            <div style="background: #09090b; border: 1px solid #27272a; border-radius: 15px; padding: 25px;">
                <label style="display: block; margin-bottom: 15px; font-weight: 600;">Free Trial Duration</label>
                <select name="trial_days" class="form-select"
                    style="background: #18181b; border: 1px solid #27272a; color: #fff; padding: 12px; border-radius: 8px; width: 100%;">
                    <option value="0" <?php echo $data['settings']['trial_days'] == '0' ? 'selected' : ''; ?>>No Free
                        Trial</option>
                    <option value="5" <?php echo $data['settings']['trial_days'] == '5' ? 'selected' : ''; ?>>5 Days Trial
                    </option>
                    <option value="7" <?php echo $data['settings']['trial_days'] == '7' ? 'selected' : ''; ?>>7 Days Trial
                    </option>
                    <option value="14" <?php echo $data['settings']['trial_days'] == '14' ? 'selected' : ''; ?>>14 Days
                        Trial</option>
                </select>
                <p style="color: var(--text-muted); font-size: 11px; margin-top: 15px;">Trial periods apply to all paid
                    plans before charging.</p>
            </div>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 40px;">
            <div>
                <label class="form-label" style="display: block; margin-bottom: 10px;">3-Month Discount (%)</label>
                <div class="input-group" style="display: flex;">
                    <input type="number" name="discount_3m_percent" class="form-control"
                        value="<?php echo $data['settings']['discount_3m_percent']; ?>"
                        style="flex: 1; border-radius: 8px 0 0 8px;">
                    <span class="input-group-text"
                        style="background: #27272a; border: 1px solid #3f3f46; color: #fff; padding: 0 15px; border-radius: 0 8px 8px 0; display: flex; align-items: center;">%</span>
                </div>
            </div>
            <div>
                <label class="form-label" style="display: block; margin-bottom: 10px;">6-Month Discount (%)</label>
                <div class="input-group" style="display: flex;">
                    <input type="number" name="discount_6m_percent" class="form-control"
                        value="<?php echo $data['settings']['discount_6m_percent'] ?? '0'; ?>"
                        style="flex: 1; border-radius: 8px 0 0 8px;">
                    <span class="input-group-text"
                        style="background: #27272a; border: 1px solid #3f3f46; color: #fff; padding: 0 15px; border-radius: 0 8px 8px 0; display: flex; align-items: center;">%</span>
                </div>
            </div>
            <div>
                <label class="form-label" style="display: block; margin-bottom: 10px;">12-Month Discount (%)</label>
                <div class="input-group" style="display: flex;">
                    <input type="number" name="discount_12m_percent" class="form-control"
                        value="<?php echo $data['settings']['discount_12m_percent']; ?>"
                        style="flex: 1; border-radius: 8px 0 0 8px;">
                    <span class="input-group-text"
                        style="background: #27272a; border: 1px solid #3f3f46; color: #fff; padding: 0 15px; border-radius: 0 8px 8px 0; display: flex; align-items: center;">%</span>
                </div>
            </div>
            <div>
                <label class="form-label" style="display: block; margin-bottom: 10px;">2-Year Discount (%)</label>
                <div class="input-group" style="display: flex;">
                    <input type="number" name="discount_24m_percent" class="form-control"
                        value="<?php echo $data['settings']['discount_24m_percent'] ?? '0'; ?>"
                        style="flex: 1; border-radius: 8px 0 0 8px;">
                    <span class="input-group-text"
                        style="background: #27272a; border: 1px solid #3f3f46; color: #fff; padding: 0 15px; border-radius: 0 8px 8px 0; display: flex; align-items: center;">%</span>
                </div>
            </div>
        </div>

        <div style="text-align: right; border-top: 1px solid #27272a; padding-top: 25px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                <i class="fas fa-save" style="margin-right: 8px;"></i> Save Billing Configurations
            </button>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>