<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 10px;">Pages Management</h1>
        <p style="color: var(--text-muted); margin: 0;">CMS for all your static and legal pages.</p>
    </div>
    <a href="<?php echo URLROOT; ?>/admin/page_add" class="btn btn-primary"
        style="padding: 12px 25px; border-radius: 12px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-plus"></i> Create New Page
    </a>
</div>

<?php flash('pages_message'); ?>

<div style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #27272a; border-bottom: 1px solid #333;">
                <th
                    style="padding: 20px; text-align: left; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                    Title / Slug</th>
                <th
                    style="padding: 20px; text-align: left; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                    Section</th>
                <th
                    style="padding: 20px; text-align: left; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                    Status</th>
                <th
                    style="padding: 20px; text-align: right; color: var(--text-muted); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                    Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['pages'] as $page): ?>
                <tr style="border-bottom: 1px solid #27272a; transition: background 0.3s;"
                    onmouseover="this.style.background='#1d1d21'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 20px;">
                        <span style="display: block; font-weight: 700; font-size: 16px;">
                            <?php echo $page->title; ?>
                        </span>
                        <code style="color: var(--text-muted); font-size: 12px;">/<?php echo $page->slug; ?></code>
                    </td>
                    <td style="padding: 20px;">
                        <span class="badge bg-primary text-white">
                            <?php echo $page->section; ?>
                        </span>
                    </td>
                    <td style="padding: 20px;">
                        <?php if ($page->is_active): ?>
                            <span class="text-success" style="font-weight: 600;">Active</span>
                        <?php else: ?>
                            <span class="text-danger" style="font-weight: 600;">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 20px; text-align: right;">
                        <div style="display: flex; justify-content: flex-end; gap: 10px;">
                            <a href="<?php echo URLROOT; ?>/admin/page_edit/<?php echo $page->id; ?>" class="btn"
                                style="background: rgba(37, 99, 235, 0.1); color: var(--primary-color); padding: 8px 15px; border-radius: 8px; font-size: 13px; text-decoration: none;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="<?php echo URLROOT; ?>/admin/page_delete/<?php echo $page->id; ?>" method="POST"
                                onsubmit="return confirm('Delete this page permanently?');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn"
                                    style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 8px 15px; border-radius: 8px; font-size: 13px; border: none; cursor: pointer;">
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