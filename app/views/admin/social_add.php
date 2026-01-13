<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div style="margin-bottom: 30px;">
    <a href="<?php echo URLROOT; ?>/admin/social"
        style="color: var(--text-muted); text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px; margin-bottom: 15px;">
        <i class="fas fa-arrow-left"></i> Back to Social Links
    </a>
    <h1 style="font-size: 28px; font-weight: 800; margin: 0;">Add New Social Platform</h1>
</div>

<div class="row">
    <div class="col-md-7">
        <div style="background: #18181b; border-radius: 20px; border: 1px solid #27272a; padding: 40px;">
            <form action="<?php echo URLROOT; ?>/admin/social_add" method="POST">
                <?php echo csrf_field(); ?>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; font-size: 14px;">Platform
                        Name</label>
                    <input type="text" name="name"
                        class="form-control <?php echo (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>"
                        placeholder="e.g. Threads, YouTube, Pinterest" value="<?php echo $data['name']; ?>"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                    <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">
                        <?php echo $data['name_err']; ?>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; font-size: 14px;">Icon Class
                        (Font Awesome)</label>
                    <div style="display: flex; gap: 15px;">
                        <input type="text" name="icon_class" id="icon_input"
                            class="form-control <?php echo (!empty($data['icon_class_err'])) ? 'is-invalid' : ''; ?>"
                            placeholder="e.g. fab fa-youtube" value="<?php echo $data['icon_class']; ?>"
                            style="flex: 1; background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                        <div id="icon_preview"
                            style="width: 50px; height: 50px; background: #27272a; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--primary-color);">
                            <i class="fas fa-question"></i>
                        </div>
                    </div>
                    <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">
                        <?php echo $data['icon_class_err']; ?>
                    </div>
                    <p style="color: var(--text-muted); font-size: 12px; margin-top: 8px;">Use <a
                            href="https://fontawesome.com/icons" target="_blank"
                            style="color: var(--primary-color);">Font Awesome</a> classes like
                        <code>fab fa-youtube</code>
                    </p>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 600; font-size: 14px;">Platform
                        URL</label>
                    <input type="url" name="url" class="form-control" placeholder="https://..."
                        value="<?php echo $data['url']; ?>"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 12px; color: #fff;">
                </div>

                <div style="margin-bottom: 30px;">
                    <div
                        style="display: flex; align-items: center; gap: 12px; padding: 15px; background: rgba(37, 99, 235, 0.05); border-radius: 12px; border: 1px dashed rgba(37, 99, 235, 0.2);">
                        <input type="checkbox" name="is_active" id="isActive"
                            style="width: 20px; height: 20px; cursor: pointer;" checked>
                        <label for="isActive" style="font-weight: 500; cursor: pointer;">Enable this platform
                            immediately on frontend</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block"
                    style="padding: 15px; border-radius: 12px; font-weight: 700; width: 100%;">
                    Publish Platform
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div
            style="background: rgba(37, 99, 235, 0.05); border-radius: 20px; border: 1px solid rgba(37, 99, 235, 0.1); padding: 30px;">
            <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 20px; color: var(--primary-color);">Help & Tips
            </h4>
            <ul style="color: #a1a1aa; font-size: 14px; padding-left: 20px; line-height: 1.8;">
                <li>Dynamic Management allows you to add <b>unlimited</b> social channels.</li>
                <li>Icons are powered by Font Awesome. Common classes start with <code>fab fa-</code> (e.g.,
                    <code>fab fa-discord</code>).
                </li>
                <li>Ensure URLs start with <code>https://</code> for security.</li>
                <li>You can re-edit or disable the link anytime from the dashboard.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    const iconInput = document.getElementById('icon_input');
    const iconPreview = document.getElementById('icon_preview');

    iconInput.addEventListener('input', (e) => {
        const val = e.target.value;
        if (val.trim() === '') {
            iconPreview.innerHTML = '<i class="fas fa-question"></i>';
        } else {
            iconPreview.innerHTML = `<i class="${val}"></i>`;
        }
    });
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>