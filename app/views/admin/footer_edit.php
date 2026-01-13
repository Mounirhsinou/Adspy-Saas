<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<style>
    :root {
        --card-bg: #111114;
        --border-color: #27272a;
        --input-bg: #09090b;
        --primary-glow: rgba(37, 99, 235, 0.3);
    }

    .edit-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }

    .form-control-pro {
        background: var(--input-bg) !important;
        border: 1px solid var(--border-color) !important;
        color: #fff !important;
        padding: 14px 18px !important;
        border-radius: 14px !important;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-control-pro:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 4px var(--primary-glow) !important;
    }

    .form-label-pro {
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #71717a;
        margin-bottom: 12px;
        display: block;
    }

    .type-tab {
        flex: 1;
        text-align: center;
        padding: 12px;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.2s;
        border: 1px solid transparent;
        color: #71717a;
    }

    .type-tab.active {
        background: rgba(37, 99, 235, 0.1);
        border-color: var(--primary-color);
        color: #fff;
    }
</style>

<div class="mb-5 d-flex justify-content-between align-items-center">
    <div>
        <h1 style="font-size: 32px; font-weight: 800; tracking: -0.05em; margin-bottom: 10px;">Refine Footer Link</h1>
        <p style="color: #a1a1aa; font-size: 16px;">Configure behavior and content for
            "<?php echo $data['link']->link_text; ?>".</p>
    </div>
    <a href="<?php echo URLROOT; ?>/admin/footer" class="btn btn-outline-secondary"
        style="border-radius: 12px; padding: 10px 20px;">
        <i class="fas fa-arrow-left me-2"></i> Back
    </a>
</div>

<form action="<?php echo URLROOT; ?>/admin/footer_edit/<?php echo $data['id']; ?>" method="POST" id="editFooterForm">
    <?php echo csrf_field(); ?>
    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="edit-card h-100">
                <h5 class="mb-4" style="font-weight: 800; color: #fff; font-size: 18px;">Basic Configuration</h5>

                <div class="mb-4">
                    <label class="form-label-pro">Link Label</label>
                    <input type="text" name="link_text" class="form-control-pro w-100"
                        value="<?php echo $data['link']->link_text; ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label-pro">Link Strategy</label>
                    <div class="d-flex gap-2 p-1"
                        style="background: #09090b; border-radius: 14px; border: 1px solid #27272a;">
                        <input type="hidden" name="link_strategy" id="linkStrategy"
                            value="<?php echo empty($data['link']->link_content) ? 'url' : 'cms'; ?>">
                        <div class="type-tab <?php echo empty($data['link']->link_content) ? 'active' : ''; ?>"
                            data-target="url">
                            <i class="fas fa-link me-2"></i> External URL
                        </div>
                        <div class="type-tab <?php echo !empty($data['link']->link_content) ? 'active' : ''; ?>"
                            data-target="cms">
                            <i class="fas fa-file-alt me-2"></i> CMS Page
                        </div>
                    </div>
                </div>

                <div id="urlInputGroup" class="<?php echo !empty($data['link']->link_content) ? 'd-none' : ''; ?>">
                    <div class="mb-4">
                        <label class="form-label-pro">Destination URL</label>
                        <input type="text" name="link_url" class="form-control-pro w-100"
                            value="<?php echo $data['link']->link_url; ?>" placeholder="https://...">
                    </div>
                </div>

                <div id="cmsInputGroup" class="<?php echo empty($data['link']->link_content) ? 'd-none' : ''; ?>">
                    <div class="mb-4">
                        <label class="form-label-pro">System Slug</label>
                        <input type="text" name="slug" class="form-control-pro w-100"
                            value="<?php echo $data['link']->slug; ?>" placeholder="e.g. support-center">
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 mb-4">
                        <label class="form-label-pro">Display Order</label>
                        <input type="number" name="display_order" class="form-control-pro w-100"
                            value="<?php echo $data['link']->display_order; ?>">
                    </div>
                    <div class="col-6 mb-4">
                        <label class="form-label-pro">Status</label>
                        <div class="form-check form-switch pt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?php echo $data['link']->is_active ? 'checked' : ''; ?> style="width: 40px; height: 20px;">
                        </div>
                    </div>
                </div>

                <button type="submit" id="saveBtn" class="btn btn-primary w-100 mt-2"
                    style="padding: 15px; border-radius: 14px; font-weight: 800;">
                    <i class="fas fa-check-circle me-2"></i> Save Link
                </button>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div id="editorContainer"
                class="edit-card h-100 <?php echo empty($data['link']->link_content) ? 'opacity-50' : ''; ?>"
                style="transition: opacity 0.3s;">
                <h5 class="mb-4"
                    style="font-weight: 800; color: #fff; font-size: 18px; display: flex; justify-content: space-between;">
                    CMS Page Builder
                    <span id="cmsBadge"
                        class="badge <?php echo !empty($data['link']->link_content) ? 'bg-primary' : 'bg-secondary'; ?>"
                        style="font-size: 10px; padding: 5px 10px; border-radius: 20px;">
                        <?php echo !empty($data['link']->link_content) ? 'Active' : 'Disabled'; ?>
                    </span>
                </h5>
                <div class="mb-3">
                    <textarea name="link_content"
                        id="footerEditor"><?php echo $data['link']->link_content; ?></textarea>
                </div>
                <p style="color: #52525b; font-size: 13px;">
                    <i class="fas fa-magic me-2"></i> Use this powerful editor to create rich internal pages. When CMS
                    mode is active, the link will point automatically to your custom content.
                </p>
            </div>
        </div>
    </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.7.0/tinymce.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.type-tab');
        const strategyInput = document.getElementById('linkStrategy');
        const urlGroup = document.getElementById('urlInputGroup');
        const cmsGroup = document.getElementById('cmsInputGroup');
        const editorContainer = document.getElementById('editorContainer');
        const cmsBadge = document.getElementById('cmsBadge');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const target = tab.dataset.target;
                strategyInput.value = target;

                if (target === 'url') {
                    urlGroup.classList.remove('d-none');
                    cmsGroup.classList.add('d-none');
                    editorContainer.classList.add('opacity-50');
                    cmsBadge.classList.replace('bg-primary', 'bg-secondary');
                    cmsBadge.textContent = 'Disabled';
                } else {
                    urlGroup.classList.add('d-none');
                    cmsGroup.classList.remove('d-none');
                    editorContainer.classList.remove('opacity-50');
                    cmsBadge.classList.replace('bg-secondary', 'bg-primary');
                    cmsBadge.textContent = 'Active';
                }
            });
        });

        // Initialize TinyMCE
        tinymce.init({
            selector: '#footerEditor',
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

        document.getElementById('editFooterForm').addEventListener('submit', function () {
            const btn = document.getElementById('saveBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Deploying...';
        });
    });
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>