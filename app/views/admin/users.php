<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">User Management</h1>
        <p style="color: var(--text-muted);">Manage registered users, their subscription plans, and account status.</p>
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

<div class="stat-card">
    <div style="padding: 20px; border-bottom: 1px solid #27272a; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 18px; font-weight: 600;">All Registered Users</h3>
        <span style="font-size: 12px; color: var(--text-muted);"><?php echo count($data['users']); ?> Total Users</span>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                    <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">User Profile</th>
                    <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Subscription Plan</th>
                    <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Status</th>
                    <th style="padding: 15px 20px; border-bottom: 1px solid #27272a;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['users'])): ?>
                    <tr>
                        <td colspan="5" style="padding: 60px; text-align: center;">
                            <i class="fas fa-users-slash" style="font-size: 40px; color: #3f3f46; margin-bottom: 15px; display: block;"></i>
                            <p style="color: var(--text-muted);">No registered users found.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['users'] as $user): ?>
                        <tr>
                            <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white;">
                                        <?php echo strtoupper(substr($user->username, 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div style="font-size: 14px; font-weight: 600;"><?php echo $user->username; ?></div>
                                        <div style="font-size: 12px; color: var(--text-muted);"><?php echo $user->email; ?></div>
                                    </div>
                                </div>
                            </td>
                             <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class="fas fa-crown" style="font-size: 12px; color: <?php echo $user->plan_id ? '#fbbf24' : '#52525b'; ?>;"></i>
                                    <span style="font-size: 13px; font-weight: 500;"><?php echo $user->plan_name ?? 'No Plan'; ?></span>
                                    <?php if ($user->plan_id): ?>
                                        <span style="font-size: 10px; background: rgba(255,255,255,0.05); padding: 2px 6px; border-radius: 4px; color: #a1a1aa; ml-2">
                                            <?php echo $user->billing_cycle; ?>m
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                                    <?php if ($user->plan_status == 'trial'): ?>
                                        <span style="color: #3b82f6;"><i class="fas fa-hourglass-half"></i> Trial ends <?php echo date('M d', strtotime($user->trial_ends_at)); ?></span>
                                    <?php else: ?>
                                        Joined <?php echo date('M Y', strtotime($user->created_at)); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                <div class="form-check form-switch">
                                    <input class="form-check-input user-status-toggle" type="checkbox" 
                                           data-id="<?php echo $user->id; ?>" 
                                           <?php echo $user->status == 'active' ? 'checked' : ''; ?>>
                                </div>
                            </td>
                            <td style="padding: 15px 20px; border-bottom: 1px solid #27272a;">
                                <div style="display: flex; gap: 10px;">
                                    <a href="<?php echo URLROOT; ?>/admin/user_edit/<?php echo $user->id; ?>" 
                                       style="color: white; padding: 6px; border-radius: 6px; background: #27272a; border: 1px solid #3f3f46;" title="Edit User">
                                        <i class="fas fa-user-cog" style="font-size: 14px;"></i>
                                    </a>
                                    <form action="<?php echo URLROOT; ?>/admin/user_delete/<?php echo $user->id; ?>" method="POST" style="display: inline;" onsubmit="return confirm('Permanently delete this user account?')">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #ef4444; padding: 6px; border-radius: 6px; cursor: pointer;" title="Delete User">
                                            <i class="fas fa-user-minus" style="font-size: 14px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.user-status-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            const status = this.checked ? '1' : '0';
            
            fetch('<?php echo URLROOT; ?>/admin/user_toggle', {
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
                    showToast('User status updated');
                } else {
                    this.checked = !this.checked;
                    showToast('Failed to update status', 'error');
                }
            });
        });
    });
});

function showToast(msg, type = 'success') {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #27272a;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: 1px solid ${type === 'success' ? '#3f3f46' : '#ef4444'};
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5);
        z-index: 9999;
        font-size: 14px;
        animation: slideUp 0.3s ease-out;
    `;
    toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}" style="color: ${type === 'success' ? '#10b981' : '#ef4444'}; margin-right: 8px;"></i> ${msg}`;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.5s';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}

const stylePopup = document.createElement('style');
stylePopup.textContent = `
    @keyframes slideUp {
        from { transform: translateY(100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
`;
document.head.appendChild(stylePopup);
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
