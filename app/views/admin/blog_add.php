<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="admin-header">
    <div>
        <h1 style="font-size: 28px; font-weight: 700;">Create New Blog Post</h1>
        <p style="color: var(--text-muted);">Share insights and platform updates with your users.</p>
    </div>
</div>

<div class="container" style="max-width: 1000px; margin: 0;">
    <div class="stat-card">
        <form action="<?php echo URLROOT; ?>/admin/blog_add" method="POST">
            <?php echo csrf_field(); ?>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Post Title</label>
                <input type="text" name="title" id="blog-title" placeholder="Enter post title" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px;" value="<?php echo $data['title']; ?>">
                <span style="color: #ef4444; font-size: 12px;">
                    <?php echo $data['title_err']; ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">URL Slug</label>
                <input type="text" name="slug" id="blog-slug" placeholder="post-url-slug" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px;" value="<?php echo $data['slug']; ?>">
                <span style="color: #ef4444; font-size: 12px;">
                    <?php echo $data['slug_err']; ?>
                </span>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Content (Professional
                    Editor)</label>
                <div id="editor-container">
                    <textarea name="content" id="blog-content"
                        style="display: none;"><?php echo $data['content']; ?></textarea>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Excerpt / Brief Summary</label>
                <textarea name="excerpt" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px; height: 80px; resize: vertical;"><?php echo $data['excerpt']; ?></textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-size: 14px;">Status</label>
                <select name="status" class="hero-search"
                    style="width: 100%; border-radius: 8px; padding: 12px; appearance: auto;">
                    <option value="draft" <?php echo ($data['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo ($data['status'] == 'published') ? 'selected' : ''; ?>>Published
                    </option>
                </select>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary">Save Post</button>
                <a href="<?php echo URLROOT; ?>/admin/blog" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    let editor;
    ClassicEditor
        .create(document.querySelector('#blog-content'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'uploadImage', 'undo', 'redo'],
            simpleUpload: {
                uploadUrl: '<?php echo URLROOT; ?>/admin/uploadImage',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo $_SESSION['csrf_token'] ?? ''; ?>'
                }
            }
        })
        .then(newEditor => {
            editor = newEditor;
        })
        .catch(error => {
            console.error(error);
        });

    // Simple slug generator
    const title = document.getElementById('blog-title');
    const slug = document.getElementById('blog-slug');

    title.addEventListener('input', () => {
        if (slug.value === '' || slug.dataset.auto === 'true') {
            slug.value = title.value.toLowerCase().trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slug.dataset.auto = 'true';
        }
    });

    slug.addEventListener('input', () => {
        slug.dataset.auto = 'false';
    });
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>