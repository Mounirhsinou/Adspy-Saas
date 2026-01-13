<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Blog Management</h1>
        <p style="color: var(--text-muted);">Create and manage SEO-optimized blog posts.</p>
    </div>
    <div class="nav-auth">
        <a href="<?php echo URLROOT; ?>/admin/blog_add" class="btn btn-primary"><i class="fas fa-plus"></i> Create New
            Post</a>
    </div>
</div>

<div style="margin-bottom: 20px;">
    <?php flash('admin_message'); ?>
</div>

<?php if (!empty($data['posts']) && isset($data['posts'][0]->is_demo) && $data['posts'][0]->is_demo): ?>
    <div style="background: rgba(251, 191, 36, 0.1); border: 1px solid rgba(251, 191, 36, 0.3); border-radius: 12px; padding: 15px 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
        <i class="fas fa-info-circle" style="color: #fbbf24; font-size: 20px;"></i>
        <div>
            <p style="margin: 0; color: #fbbf24; font-weight: 600; font-size: 14px;">Showing Demo Content</p>
            <p style="margin: 5px 0 0 0; color: var(--text-muted); font-size: 13px;">These are placeholder posts visible on your frontend. Create your first real post to replace them automatically.</p>
        </div>
    </div>
<?php endif; ?>

<div class="stat-card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; color: var(--text-muted); font-size: 12px; text-transform: uppercase;">
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Post Title</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Status</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Date</th>
                <th style="padding: 15px 0; border-bottom: 1px solid #27272a;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['posts'])): ?>
                <tr>
                    <td colspan="4" style="padding: 40px; text-align: center; color: var(--text-muted);">
                        <i class="fas fa-pen-fancy" style="font-size: 48px; color: #3f3f46; margin-bottom: 15px;"></i>
                        <p style="margin: 0; font-size: 16px;">No blog posts found.</p>
                        <p style="margin: 10px 0 0 0; font-size: 14px;">Create your first post to replace the demo content!</p>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($data['posts'] as $post): ?>
                    <tr>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <div style="font-weight: 500; display: flex; align-items: center; gap: 10px;">
                                <?php echo $post->title; ?>
                                <?php if (isset($post->is_demo) && $post->is_demo): ?>
                                    <span
                                        style="background: rgba(251, 191, 36, 0.1); color: #fbbf24; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">DEMO</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 12px; color: var(--text-muted);">/blogs/
                                <?php echo $post->slug; ?>
                            </div>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <?php if ($post->status == 'published'): ?>
                                <span
                                    style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Published</span>
                            <?php else: ?>
                                <span
                                    style="background: rgba(113, 113, 122, 0.1); color: #71717a; padding: 4px 8px; border-radius: 4px; font-size: 12px;">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td
                            style="padding: 20px 0; border-bottom: 1px solid #27272a; color: var(--text-muted); font-size: 14px;">
                            <?php echo date('M d, Y', strtotime($post->created_at)); ?>
                        </td>
                        <td style="padding: 20px 0; border-bottom: 1px solid #27272a;">
                            <a href="<?php echo URLROOT; ?>/blogs/post/<?php echo $post->slug; ?>" target="_blank"
                                style="color: #3b82f6; margin-right: 15px; text-decoration: none;" title="View Live">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if (!isset($post->is_demo) || !$post->is_demo): ?>
                                <a href="<?php echo URLROOT; ?>/admin/blog_edit/<?php echo $post->id; ?>"
                                    style="background: none; border: none; color: white; cursor: pointer; margin-right: 10px; text-decoration: none;"
                                    title="Edit Post"><i class="fas fa-edit"></i></a>

                                <form action="<?php echo URLROOT; ?>/admin/blog_delete/<?php echo $post->id; ?>" method="POST"
                                    style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;"
                                        onclick="return confirm('Delete this post forever?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 12px; font-style: italic;">Demo content</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>