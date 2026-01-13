<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 10px;">Social Media Management</h1>
        <p style="color: var(--text-muted); margin: 0;">Control your brand's presence across all platforms dynamically.</p>
    </div>
    <a href="<?php echo URLROOT; ?>/admin/social_add" class="btn btn-primary" style="padding: 12px 25px; border-radius: 12px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-plus"></i> Add New Media
    </a>
</div>

<?php flash('social_message'); ?>

<div style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #27272a; border-bottom: 1px solid #333;">
                <th style="padding: 20px; text-align: left; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Platform (Icon)</th>
                <th style="padding: 20px; text-align: left; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">URL / Link</th>
                <th style="padding: 20px; text-align: left; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Status</th>
                <th style="padding: 20px; text-align: right; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($data['links'] as $link): ?>
            <tr style="border-bottom: 1px solid #27272a; transition: background 0.3s;" onmouseover="this.style.background='#1d1d21'" onmouseout="this.style.background='transparent'">
                <td style="padding: 20px;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 45px; height: 45px; background: rgba(37, 99, 235, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="<?php echo $link->icon_class; ?>" style="font-size: 20px; color: var(--primary-color);"></i>
                        </div>
                        <span style="font-weight: 700; font-size: 16px;"><?php echo $link->name; ?></span>
                    </div>
                </td>
                <td style="padding: 20px;">
                    <a href="<?php echo $link->url; ?>" target="_blank" style="color: #a1a1aa; text-decoration: none; font-family: monospace; font-size: 14px;"><?php echo $link->url; ?></a>
                </td>
                <td style="padding: 20px;">
                    <?php if($link->is_active): ?>
                        <div style="display: flex; align-items: center; gap: 8px; color: #10b981;">
                            <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981;"></div>
                            <span style="font-size: 14px; font-weight: 600;">Active</span>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; align-items: center; gap: 8px; color: #ef4444;">
                            <div style="width: 8px; height: 8px; background: #ef4444; border-radius: 50%;"></div>
                            <span style="font-size: 14px; font-weight: 600;">Disabled</span>
                        </div>
                    <?php endif; ?>
                </td>
                <td style="padding: 20px; text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <a href="<?php echo URLROOT; ?>/admin/social_edit/<?php echo $link->id; ?>" class="btn" style="background: rgba(37, 99, 235, 0.1); color: var(--primary-color); padding: 8px 15px; border-radius: 8px; font-size: 13px; text-decoration: none;">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="<?php echo URLROOT; ?>/admin/social_delete/<?php echo $link->id; ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this platform?');">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 8px 15px; border-radius: 8px; font-size: 13px; border: none; cursor: pointer;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>