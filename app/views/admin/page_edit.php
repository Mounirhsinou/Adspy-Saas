<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div style="margin-bottom: 30px;">
    <a href="<?php echo URLROOT; ?>/admin/pages"
        style="color: var(--text-muted); text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px; margin-bottom: 15px;">
        <i class="fas fa-arrow-left"></i> Back to Pages
    </a>
    <h1 style="font-size: 28px; font-weight: 800; margin: 0;">Edit Page</h1>
</div>

<form action="<?php echo URLROOT; ?>/admin/page_edit/<?php echo $data['id']; ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="row">
        <div class="col-md-8">
            <div
                style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; padding: 30px; margin-bottom: 20px;">
                <div class="mb-4">
                    <label class="form-label font-weight-bold">Page Title</label>
                    <input type="text" name="title"
                        class="form-control <?php echo (!empty($data['title_err'])) ? 'is-invalid' : ''; ?>"
                        value="<?php echo $data['title']; ?>"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                    <div class="invalid-feedback">
                        <?php echo $data['title_err']; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label font-weight-bold">URL Slug</label>
                    <div class="input-group">
                        <span class="input-group-text"
                            style="background: #27272a; border: 1px solid #333; color: #a1a1aa; border-radius: 12px 0 0 12px;">
                            <?php echo URLROOT; ?>/
                        </span>
                        <input type="text" name="slug"
                            class="form-control <?php echo (!empty($data['slug_err'])) ? 'is-invalid' : ''; ?>"
                            value="<?php echo $data['slug']; ?>"
                            style="background: #09090b; border: 1px solid #27272a; border-radius: 0 12px 12px 0; padding: 12px; color: #fff;">
                    </div>
                    <div class="invalid-feedback">
                        <?php echo $data['slug_err']; ?>
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label font-weight-bold">Page Content</label>
                    <textarea name="content" id="editor" class="form-control"><?php echo $data['content']; ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div
                style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; padding: 30px; margin-bottom: 20px;">
                <h5 style="font-size: 18px; font-weight: 700; margin-bottom: 20px;">Settings</h5>

                <div class="mb-4">
                    <label class="form-label font-weight-bold">Footer Section</label>
                    <select name="section" class="form-select"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                        <option value="None" <?php echo $data['section'] == 'None' ? 'selected' : ''; ?>>Don't show in
                            footer</option>
                        <option value="Product" <?php echo $data['section'] == 'Product' ? 'selected' : ''; ?>>Product
                        </option>
                        <option value="Company" <?php echo $data['section'] == 'Company' ? 'selected' : ''; ?>>Company
                        </option>
                        <option value="Legal" <?php echo $data['section'] == 'Legal' ? 'selected' : ''; ?>>Legal</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label font-weight-bold">Display Order</label>
                    <input type="number" name="display_order" class="form-control"
                        value="<?php echo $data['display_order']; ?>"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                </div>

                <div class="mb-0">
                    <div class="form-check form-switch p-3"
                        style="background: rgba(37, 99, 235, 0.05); border-radius: 12px; border: 1px dashed rgba(37, 99, 235, 0.2);">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?php echo $data['is_active'] ? 'checked' : ''; ?> style="margin-left: 0;">
                        <label class="form-check-label font-weight-bold" for="isActive"
                            style="padding-left: 35px; color: #fff;">Published</label>
                    </div>
                </div>
            </div>

            <div style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; padding: 30px;">
                <h5 style="font-size: 18px; font-weight: 700; margin-bottom: 20px;">SEO Settings</h5>

                <div class="mb-4">
                    <label class="form-label font-weight-bold">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control" value="<?php echo $data['meta_title']; ?>"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                </div>

                <div class="mb-0">
                    <label class="form-label font-weight-bold">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="4"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;"><?php echo $data['meta_description']; ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-4"
                style="padding: 15px; border-radius: 12px; font-weight: 700;">Update Page</button>
        </div>
    </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.7.0/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#editor',
        height: 500,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic underline | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | code | fullscreen',
        skin: 'oxide-dark',
        content_css: 'dark',
        content_style: 'body { font-family:Inter,Helvetica,Arial,sans-serif; font-size:16px; background-color: #09090b; color: #fff; padding: 20px; }',
        branding: false,
        promotion: false
    });
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>