<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<style>
    :root {
        --card-bg: #111114;
        --border-color: #27272a;
        --input-bg: #09090b;
        --primary-glow: rgba(37, 99, 235, 0.3);
    }

    .footer-management-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.4);
        padding: 24px;
        height: 100%;
    }

    .badge-order {
        background: rgba(37, 99, 235, 0.15);
        color: #60a5fa;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
    }

    /* Table styling */
    .table-custom th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #71717a;
        padding: 16px;
        border-bottom: 1px solid var(--border-color) !important;
    }

    .table-custom td {
        padding: 16px;
        color: #e4e4e7;
        vertical-align: middle;
        border-bottom: 1px solid rgba(39, 39, 42, 0.5) !important;
    }

    .table-custom tr:last-child td {
        border-bottom: none !important;
    }

    /* Action Buttons */
    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border: 1px solid var(--border-color);
        background: #18181b;
        color: #a1a1aa;
        text-decoration: none;
    }

    .action-btn:hover {
        background: #27272a;
        color: #fff;
    }

    .action-btn-danger:hover {
        background: #450a0a;
        color: #ef4444;
        border-color: #7f1d1d;
    }

    /* Form UI */
    .form-section-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-control-pro {
        background: var(--input-bg) !important;
        border: 1px solid var(--border-color) !important;
        color: #fff !important;
        padding: 12px 16px !important;
        border-radius: 12px !important;
        font-size: 14px;
    }

    .form-control-pro:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 4px var(--primary-glow) !important;
    }

    /* Toggle Switch */
    .form-switch .form-check-input {
        width: 40px;
        height: 20px;
        cursor: pointer;
    }

    .toast-container {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 1060;
    }
</style>

<div class="toast-container"></div>

<div class="mb-4 d-flex justify-content-between align-items-end">
    <div>
        <h1 style="font-size: 30px; font-weight: 800; tracking: -0.025em; margin-bottom: 8px;">Footer Bottom Management
        </h1>
        <p style="color: #71717a; margin: 0; font-size: 15px;">Configure the links and status of your website's baseline
            navigation.</p>
    </div>
</div>

<?php flash('footer_message'); ?>

<div class="row g-4">
    <!-- Left: Links List -->
    <div class="col-xl-8 col-lg-7">
        <div class="footer-management-card">
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th width="80">Order</th>
                            <th>Link Text</th>
                            <th>Destination</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['links'])): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div style="color: #3f3f46; margin-bottom: 12px;"><i class="fas fa-link fa-2x"></i>
                                    </div>
                                    <p style="color: #71717a; font-size: 14px;">No bottom links configured yet.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($data['links'] as $link): ?>
                            <tr>
                                <td>
                                    <span class="badge-order"><?php echo $link->display_order; ?></span>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #fff;"><?php echo $link->link_text; ?></div>
                                </td>
                                <td>
                                    <div
                                        style="font-size: 13px; color: #71717a; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?php echo $link->link_url; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-switch p-0">
                                        <input class="form-check-input ms-0 status-toggle" type="checkbox"
                                            data-id="<?php echo $link->id; ?>" <?php echo $link->is_active ? 'checked' : ''; ?>>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?php echo URLROOT; ?>/admin/footer_edit/<?php echo $link->id; ?>"
                                            class="action-btn" title="Edit Link">
                                            <i class="fas fa-pencil-alt" style="font-size: 12px;"></i>
                                        </a>
                                        <form action="<?php echo URLROOT; ?>/admin/footer_delete/<?php echo $link->id; ?>"
                                            method="POST" onsubmit="return confirm('Permanently remove this link?');">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="action-btn action-btn-danger" title="Delete">
                                                <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right: Add New Form -->
    <div class="col-xl-4 col-lg-5">
        <div class="footer-management-card">
            <h3 class="form-section-title">
                <div
                    style="width: 32px; height: 32px; background: rgba(37, 99, 235, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus" style="color: var(--primary-color); font-size: 14px;"></i>
                </div>
                Add New Link
            </h3>

            <form id="addFooterForm" action="<?php echo URLROOT; ?>/admin/footer_add" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label class="form-label text-muted"
                        style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Link Text</label>
                    <input type="text" name="link_text" class="form-control-pro w-100" placeholder="e.g. Terms of Use"
                        required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted"
                        style="font-size: 12px; font-weight: 600; text-transform: uppercase;">URL / Destination</label>
                    <input type="text" name="link_url" class="form-control-pro w-100"
                        placeholder="e.g. /pages/show/terms" required>
                    <p style="color: #52525b; font-size: 11px; margin-top: 8px;">Supports absolute URLs or relative
                        slugs.</p>
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label text-muted"
                            style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Order</label>
                        <input type="number" name="display_order" class="form-control-pro w-100" value="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-muted"
                            style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Status</label>
                        <div class="form-check form-switch pt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" checked id="newLinkStatus">
                            <label class="form-check-label text-white ms-2" style="font-size: 13px;"
                                for="newLinkStatus">Active</label>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" id="submitBtn" class="btn btn-primary w-100"
                        style="padding: 12px; border-radius: 12px; font-weight: 700; height: 48px;">
                        Create Footer Link
                    </button>
                    <button type="reset" class="btn btn-outline-secondary w-100 mt-2"
                        style="padding: 10px; border-radius: 12px; border-color: transparent; color: #71717a;">
                        Clear Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('addFooterForm');
        const submitBtn = document.getElementById('submitBtn');

        // Handle Form Submit (UX Enhancement)
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Creating...';
        });

        // Toast logic (shared with other pro components)
        window.showToast = function (msg, type = 'success') {
            const toast = document.createElement('div');
            toast.style.cssText = `
            background: ${type === 'success' ? '#166534' : '#991b1b'};
            border: 1px solid ${type === 'success' ? '#22c55e' : '#ef4444'};
            color: #fff;
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            font-size: 14px;
            min-width: 300px;
            animation: slideIn 0.3s ease-out;
        `;
            toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${msg}`;
            document.querySelector('.toast-container').appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-10px)';
                toast.style.transition = 'all 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // AJAX Status Toggle
    document.querySelectorAll('.status-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            const status = this.checked ? 1 : 0;
            
            fetch('<?php echo URLROOT; ?>/admin/footer_toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `id=${id}&status=${status}`
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showToast('Status updated successfully');
                } else {
                    showToast('Failed to update status', 'error');
                    this.checked = !this.checked; // Rollback
                }
            })
            .catch(err => {
                showToast('Network error', 'error');
                this.checked = !this.checked; // Rollback
            });
        });
    });

    // Capture success flash messages if redirected
        <?php if (isset($_SESSION['flash_footer_message'])): ?>
            showToast("<?php echo $_SESSION['flash_footer_message']; ?>");
        <?php endif; ?>
    });

    // Animation
    const style = document.createElement('style');
    style.innerHTML = `
    @keyframes slideIn {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
`;
    document.head.appendChild(style);
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>