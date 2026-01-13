<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<style>
    /* Modern Settings Page Styles */
    .settings-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    .settings-header {
        margin-bottom: 40px;
        padding-bottom: 30px;
        border-bottom: 1px solid var(--border-color);
    }

    .settings-header h1 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .settings-header p {
        color: var(--text-muted);
        font-size: 15px;
        margin: 0;
    }

    .settings-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 40px;
        border-bottom: 2px solid #27272a;
        overflow-x: auto;
        padding-bottom: 0;
    }

    .settings-tab {
        padding: 14px 24px;
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border-bottom: 3px solid transparent;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .settings-tab:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.05);
    }

    .settings-tab.active {
        color: var(--primary-color);
        border-bottom-color: var(--primary-color);
    }

    .settings-section {
        display: none;
    }

    .settings-section.active {
        display: block;
    }

    .section-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
    }

    .section-header {
        margin-bottom: 28px;
        padding-bottom: 20px;
        border-bottom: 1px solid #27272a;
    }

    .section-header h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-header p {
        color: var(--text-muted);
        font-size: 13px;
        margin: 0;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #e4e4e7;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 12px 16px;
        background: #09090b;
        border: 1px solid #27272a;
        border-radius: 8px;
        color: #fff;
        font-size: 14px;
        transition: all 0.2s;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-hint {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    .upload-area {
        border: 2px dashed #27272a;
        border-radius: 12px;
        padding: 32px;
        text-align: center;
        background: #09090b;
        transition: all 0.2s;
        cursor: pointer;
    }

    .upload-area:hover {
        border-color: var(--primary-color);
        background: rgba(37, 99, 235, 0.05);
    }

    .upload-area i {
        font-size: 32px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }

    .image-preview {
        max-width: 200px;
        max-height: 120px;
        border-radius: 8px;
        margin-top: 16px;
    }

    .switch-group {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px;
        background: #09090b;
        border: 1px solid #27272a;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .switch-label {
        flex: 1;
    }

    .switch-label strong {
        display: block;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .switch-label span {
        font-size: 12px;
        color: var(--text-muted);
    }

    .form-switch {
        position: relative;
        width: 48px;
        height: 26px;
    }

    .form-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .switch-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #27272a;
        transition: 0.3s;
        border-radius: 26px;
    }

    .switch-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.3s;
        border-radius: 50%;
    }

    input:checked+.switch-slider {
        background-color: var(--primary-color);
    }

    input:checked+.switch-slider:before {
        transform: translateX(22px);
    }

    .alert-box {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .alert-box i {
        font-size: 18px;
        margin-top: 2px;
    }

    .alert-info {
        background: rgba(37, 99, 235, 0.1);
        border: 1px solid rgba(37, 99, 235, 0.3);
        color: var(--primary-color);
    }

    .alert-warning {
        background: rgba(251, 191, 36, 0.1);
        border: 1px solid rgba(251, 191, 36, 0.3);
        color: #fbbf24;
    }

    .save-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #09090b;
        border-top: 1px solid #27272a;
        padding: 20px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.3);
    }

    .save-bar-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #22c55e;
    }

    .row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .col-full {
        grid-column: 1 / -1;
    }
</style>

<div class="settings-container" style="padding-bottom: 100px;">
    <!-- Header -->
    <div class="settings-header">
        <h1>Platform Command Center</h1>
        <p>Configure your SaaS empire. All changes are global and instant.</p>
    </div>

    <?php flash('settings_message'); ?>

    <form action="<?php echo URLROOT; ?>/admin/settings" method="POST" enctype="multipart/form-data" id="settingsForm">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="active_tab" id="activeTabInput" value="general">

        <!-- Tabs -->
        <div class="settings-tabs">
            <button type="button" class="settings-tab active" data-tab="general">
                <i class="fas fa-cog"></i> General
            </button>
            <button type="button" class="settings-tab" data-tab="branding">
                <i class="fas fa-palette"></i> Branding
            </button>
            <button type="button" class="settings-tab" data-tab="seo">
                <i class="fas fa-search"></i> SEO
            </button>
            <button type="button" class="settings-tab" data-tab="rules">
                <i class="fas fa-gavel"></i> Business Rules
            </button>
            <button type="button" class="settings-tab" data-tab="payments">
                <i class="fas fa-credit-card"></i> Payment Gateways
            </button>
            <button type="button" class="settings-tab" data-tab="security">
                <i class="fas fa-shield-alt"></i> Security
            </button>
        </div>

        <!-- General Settings -->
        <div class="settings-section active" id="general">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-info-circle" style="color: var(--primary-color);"></i> Basic Configuration</h3>
                    <p>Core identity and contact information for your platform</p>
                </div>

                <div class="row">
                    <div class="col-full">
                        <div class="form-group">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="site_name" class="form-control"
                                value="<?php echo $data['settings']['site_name']; ?>" placeholder="AdsSpy">
                            <div class="form-hint">Your platform's public name</div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control"
                                value="<?php echo $data['settings']['contact_email']; ?>"
                                placeholder="contact@adspy.com">
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Support Email</label>
                            <input type="email" name="support_email" class="form-control"
                                value="<?php echo $data['settings']['support_email']; ?>"
                                placeholder="support@adspy.com">
                        </div>
                    </div>
                    <div class="col-full">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock" style="color: #ef4444; font-size: 12px;"></i> Private Admin Email
                            </label>
                            <input type="email" name="admin_email" class="form-control"
                                value="<?php echo $data['settings']['admin_email'] ?? ''; ?>"
                                placeholder="admin@adspy.com">
                            <div class="form-hint">
                                <i class="fas fa-shield-alt" style="color: #ef4444;"></i>
                                <strong>Internal Only</strong> - Never displayed on frontend. Used exclusively for
                                system notifications and admin alerts.
                            </div>
                        </div>
                    </div>
                    <div class="col-full">
                        <div class="form-group">
                            <label class="form-label">System Timezone</label>
                            <select name="timezone" class="form-select">
                                <option value="UTC" <?php echo $data['settings']['timezone'] == 'UTC' ? 'selected' : ''; ?>>UTC (Coordinated Universal Time)</option>
                                <option value="America/New_York" <?php echo $data['settings']['timezone'] == 'America/New_York' ? 'selected' : ''; ?>>Eastern Time
                                    (US & Canada)</option>
                                <option value="America/Chicago" <?php echo $data['settings']['timezone'] == 'America/Chicago' ? 'selected' : ''; ?>>Central Time
                                    (US & Canada)</option>
                                <option value="America/Los_Angeles" <?php echo $data['settings']['timezone'] == 'America/Los_Angeles' ? 'selected' : ''; ?>>Pacific
                                    Time (US & Canada)</option>
                                <option value="Europe/London" <?php echo $data['settings']['timezone'] == 'Europe/London' ? 'selected' : ''; ?>>London</option>
                                <option value="Europe/Paris" <?php echo $data['settings']['timezone'] == 'Europe/Paris' ? 'selected' : ''; ?>>Paris</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Branding Settings -->
        <div class="settings-section" id="branding">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-paint-brush" style="color: #8b5cf6;"></i> Visual Identity</h3>
                    <p>Logos, icons, and brand assets</p>
                </div>

                <div class="row">
                    <div>
                        <div class="form-group">
                            <label class="form-label">Primary Brand Logo</label>
                            <div class="upload-area" onclick="document.getElementById('logoInput').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p style="margin: 8px 0 0 0; font-size: 13px; color: var(--text-muted);">Click to upload
                                    logo</p>
                                <p style="margin: 4px 0 0 0; font-size: 11px; color: var(--text-muted);">PNG, SVG (max
                                    2MB)</p>
                            </div>
                            <input type="file" id="logoInput" name="site_logo" style="display: none;" accept="image/*">
                            <?php if (!empty($data['settings']['site_logo'])): ?>
                                <img src="<?php echo URLROOT . '/' . $data['settings']['site_logo']; ?>"
                                    class="image-preview">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Favicon</label>
                            <div class="upload-area" onclick="document.getElementById('faviconInput').click()">
                                <i class="fas fa-image"></i>
                                <p style="margin: 8px 0 0 0; font-size: 13px; color: var(--text-muted);">Click to upload
                                    favicon</p>
                                <p style="margin: 4px 0 0 0; font-size: 11px; color: var(--text-muted);">ICO, PNG
                                    (32x32)</p>
                            </div>
                            <input type="file" id="faviconInput" name="site_favicon" style="display: none;"
                                accept="image/*">
                            <?php if (!empty($data['settings']['site_favicon'])): ?>
                                <img src="<?php echo URLROOT . '/' . $data['settings']['site_favicon']; ?>"
                                    class="image-preview">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-align-left" style="color: #10b981;"></i> Footer Content</h3>
                    <p>Copyright and brand description</p>
                </div>

                <div class="form-group">
                    <label class="form-label">Copyright Text</label>
                    <input type="text" name="footer_copyright" class="form-control"
                        value="<?php echo $data['settings']['footer_copyright']; ?>"
                        placeholder="© 2026 AdsSpy. All rights reserved.">
                </div>

                <div class="form-group">
                    <label class="form-label">Footer Description</label>
                    <textarea name="footer_description" class="form-control" rows="3"
                        placeholder="Unlock Your Competitor's Winning Strategy..."><?php echo $data['settings']['footer_description']; ?></textarea>
                    <div class="form-hint">Brief tagline shown in footer</div>
                </div>
            </div>
        </div>

        <!-- SEO Settings -->
        <div class="settings-section" id="seo">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-chart-line" style="color: #f59e0b;"></i> Search Engine Optimization</h3>
                    <p>Control how your site appears in search results</p>
                </div>

                <div class="form-group">
                    <label class="form-label">Global Meta Title</label>
                    <input type="text" name="global_meta_title" class="form-control"
                        value="<?php echo $data['settings']['global_meta_title']; ?>"
                        placeholder="AdsSpy - Most Advanced Ads Spy Tool">
                    <div class="form-hint">Default title for pages without custom meta</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Global Meta Description</label>
                    <textarea name="global_meta_description" class="form-control" rows="3"
                        placeholder="Spy on top-performing ads across Facebook, TikTok, and Instagram..."><?php echo $data['settings']['global_meta_description']; ?></textarea>
                    <div class="form-hint">Default description (150-160 characters recommended)</div>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>Search Engine Indexing</strong>
                        <span>Allow search engines to index your site</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="robots_enabled" <?php echo $data['settings']['robots_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>XML Sitemap</strong>
                        <span>Generate and serve sitemap.xml</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="sitemap_enabled" <?php echo $data['settings']['sitemap_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Business Rules -->
        <div class="settings-section" id="rules">
            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-shield-alt" style="color: #ef4444;"></i> Access Control</h3>
                    <p>User registration and platform access rules</p>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>Public Registration</strong>
                        <span>Allow new users to sign up</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="registration_enabled" <?php echo $data['settings']['registration_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>Free Plan Access</strong>
                        <span>Enable free tier for new users</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="free_plan_enabled" <?php echo $data['settings']['free_plan_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label">Preview Limit (Free Users)</label>
                    <input type="number" name="preview_limit" class="form-control"
                        value="<?php echo $data['settings']['preview_limit']; ?>" placeholder="5">
                    <div class="form-hint">Maximum ads free users can view per day</div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-database" style="color: #06b6d4;"></i> Data Sources</h3>
                    <p>Enable or disable platform integrations</p>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>Facebook Ads Library</strong>
                        <span>Meta advertising data source</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="fb_enabled" <?php echo $data['settings']['fb_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>TikTok Creative Center</strong>
                        <span>TikTok ads intelligence</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="tiktok_enabled" <?php echo $data['settings']['tiktok_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>Instagram Ads</strong>
                        <span>Instagram advertising insights</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="ig_enabled" <?php echo $data['settings']['ig_enabled'] == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Payment Gateways -->
        <div class="settings-section" id="payments">
            <div class="alert-box alert-info">
                <i class="fas fa-lock"></i>
                <div>
                    <strong>Secure Storage</strong><br>
                    <span style="font-size: 12px;">All payment credentials are encrypted and stored securely. Never
                        share your secret keys publicly.</span>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fab fa-stripe" style="color: #635bff;"></i> Stripe Configuration</h3>
                    <p>Accept credit cards and digital wallets</p>
                </div>

                <div class="row">
                    <div>
                        <div class="form-group">
                            <label class="form-label">Publishable Key (Test)</label>
                            <input type="text" name="stripe_test_publishable_key" class="form-control"
                                value="<?php echo $data['settings']['stripe_test_publishable_key'] ?? ''; ?>"
                                placeholder="pk_test_...">
                            <div class="form-hint">Client-side key for checkout</div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Secret Key (Test)</label>
                            <input type="password" name="stripe_test_secret_key" class="form-control"
                                value="<?php echo $data['settings']['stripe_test_secret_key'] ?? ''; ?>" placeholder="sk_test_...">
                            <div class="form-hint">Server-side API key</div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Publishable Key (Live)</label>
                            <input type="text" name="stripe_live_publishable_key" class="form-control"
                                value="<?php echo $data['settings']['stripe_live_publishable_key'] ?? ''; ?>"
                                placeholder="pk_live_...">
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Secret Key (Live)</label>
                            <input type="password" name="stripe_live_secret_key" class="form-control"
                                value="<?php echo $data['settings']['stripe_live_secret_key'] ?? ''; ?>" placeholder="sk_live_...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fab fa-paypal" style="color: #0070ba;"></i> PayPal Configuration</h3>
                    <p>Alternative payment method for global reach</p>
                </div>

                <div class="row">
                    <div>
                        <div class="form-group">
                            <label class="form-label">Client ID (Sandbox)</label>
                            <input type="text" name="paypal_sandbox_client_id" class="form-control"
                                value="<?php echo $data['settings']['paypal_sandbox_client_id'] ?? ''; ?>"
                                placeholder="Sandbox Client ID">
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Secret (Sandbox)</label>
                            <input type="password" name="paypal_sandbox_secret" class="form-control"
                                value="<?php echo $data['settings']['paypal_sandbox_secret'] ?? ''; ?>"
                                placeholder="Sandbox Secret">
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Client ID (Live)</label>
                            <input type="text" name="paypal_live_client_id" class="form-control"
                                value="<?php echo $data['settings']['paypal_live_client_id'] ?? ''; ?>"
                                placeholder="Live Client ID">
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Secret (Live)</label>
                            <input type="password" name="paypal_live_secret" class="form-control"
                                value="<?php echo $data['settings']['paypal_live_secret'] ?? ''; ?>" placeholder="Live Secret">
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h3><i class="fas fa-toggle-on" style="color: #22c55e;"></i> Payment Mode</h3>
                    <p>Switch between test and live transactions</p>
                </div>

                <div class="alert-box alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Warning:</strong> Enabling live mode will process real payments. Test thoroughly before
                        switching.
                    </div>
                </div>

                <div class="switch-group">
                    <div class="switch-label">
                        <strong>Live Mode</strong>
                        <span>Process real transactions (disable for testing)</span>
                    </div>
                    <label class="form-switch">
                        <input type="checkbox" name="payment_live_mode" <?php echo ($data['settings']['payment_live_mode'] ?? '0') == '1' ? 'checked' : ''; ?>>
                        <span class="switch-slider"></span>
                    </label>
                </div>
            </div>
        </div>
    </form>
    <!-- Security Settings -->
    <div class="settings-section" id="security">
        <div class="alert-box alert-info">
            <i class="fas fa-shield-alt"></i>
            <div>
                <strong>Admin Account Security</strong><br>
                <span style="font-size: 12px;">These security features apply only to your admin account. Protect your
                    platform with strong passwords and two-factor authentication.</span>
            </div>
        </div>

        <!-- Change Password -->
        <div class="section-card">
            <div class="section-header">
                <h3><i class="fas fa-key" style="color: #f59e0b;"></i> Change Password</h3>
                <p>Update your admin password securely</p>
            </div>

            <form action="<?php echo URLROOT; ?>/admin/change_password" method="POST" id="passwordForm">
                             <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required
                        placeholder="Enter current password">
                </div>

                <div class="row">
                    <div>
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required
                                placeholder="Minimum 8 characters">
                            <div class="form-hint">Use a strong, unique password</div>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required
                                placeholder="Re-enter new password">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-lock"></i> Update Password
                </button>
                </form>
        </div>

        <!-- Two-Factor Authentication -->
        <div class="section-card">
            <div class="section-header">
                <h3><i class="fas fa-mobile-alt" style="color: #10b981;"></i> Two-Factor Authentication (2FA)</h3>
                <p>Add an extra layer of security with Google Authenticator</p>
            </div>

                         <?php
                         $user_id = $_SESSION['user_id'];
                         $userModel = new User();
                         $has2FA = $userModel->has2FAEnabled($user_id);
                         ?>

                <?php if (!$has2FA): ?>
                <!-- Enable 2FA -->
                <div class="alert-box alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>2FA is currently disabled</strong><br>
                        <span style="font-size: 12px;">Your account is vulnerable. Enable 2FA to protect against
                            unauthorized access.</span>
                    </div>
                </div>

                <div id="2fa-setup" style="display: none;">
                    <div style="text-align: center; margin: 30px 0;">
                        <h4 style="font-size: 16px; margin-bottom: 15px;">Scan this QR Code</h4>
                        <img id="qr-code" src="" alt="QR Code"
                            style="max-width: 200px; border: 2px solid #27272a; border-radius: 12px; padding: 10px; background: white;">
                        <p style="color: var(--text-muted); font-size: 13px; margin-top: 15px;">
                            Use Google Authenticator or any TOTP app
                        </p>
                    </div>

                    <form action="<?php echo URLROOT; ?>/admin/verify_2fa" method="POST" id="verify2faForm">
                                     <?php echo csrf_field(); ?>
                        <input type="hidden" name="secret" id="2fa-secret">

                        <div class="form-group">
                            <label class="form-label">Enter 6-Digit Code</label>
                            <input type="text" name="otp_code" class="form-control" maxlength="6" pattern="[0-9]{6}"
                                required placeholder="000000"
                                style="text-align: center; font-size: 24px; letter-spacing: 8px;">
                            <div class="form-hint">Enter the code from your authenticator app</div>
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Verify & Enable 2FA
                            </button>
                            <button type="button" class="btn btn-outline" onclick="cancel2FASetup()">Cancel</button>
                        </div>
                        </form>
                </div>

                <button type="button" class="btn btn-primary" id="enable2faBtn" onclick="enable2FA()">
                    <i class="fas fa-shield-alt"></i> Enable 2FA
                </button>

                         <?php else: ?>
                <!-- 2FA Enabled -->
                <div class="alert-box alert-info"
                    style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3); color: #10b981;">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>2FA is active</strong><br>
                        <span style="font-size: 12px;">Your account is protected with two-factor authentication.</span>
                    </div>
                </div>

                <div style="margin-top: 20px;">
                    <h4 style="font-size: 14px; margin-bottom: 15px;">Recovery Codes</h4>
                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 15px;">
                        Use these codes if you lose access to your authenticator app. Each code can only be used once.
                    </p>

                    <div id="recovery-codes"
                        style="background: #09090b; border: 1px solid #27272a; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                                     <?php
                                     $recoveryCodes = $userModel->getRecoveryCodes($user_id);
                                     if (!empty($recoveryCodes)):
                                         foreach ($recoveryCodes as $code):
                                             ?>
                                <div
                                    style="font-family: monospace; font-size: 14px; padding: 8px; border-bottom: 1px solid #27272a;">
                                                 <?php echo $code; ?>
                                </div>
                                             <?php
                                         endforeach;
                                     else:
                                         ?>
                            <p style="color: var(--text-muted); text-align: center; margin: 0;">No recovery codes available</p>
                                     <?php endif; ?>
                    </div>

                    <form action="<?php echo URLROOT; ?>/admin/disable_2fa" method="POST" style="display: inline;">
                                     <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline" style="border-color: #ef4444; color: #ef4444;"
                            onclick="return confirm('Are you sure you want to disable 2FA? This will make your account less secure.')">
                            <i class="fas fa-times-circle"></i> Disable 2FA
                        </button>
                        </form>

                        <button type="button" class="btn btn-outline" onclick="regenerateRecoveryCodes()">
                            <i class="fas fa-sync"></i> Regenerate Recovery Codes
                        </button>
                </div>
                         <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // 2FA Setup Functions
    function enable2FA() {
        document.getElementById('enable2faBtn').style.display = 'none';
        document.getElementById('2fa-setup').style.display = 'block';

        // Generate secret and QR code
        fetch('<?php echo URLROOT; ?>/admin/generate_2fa_secret', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        })
            .then(response => response.json())
            .then(data => {
                document.getElementById('qr-code').src = data.qr_code_url;
                document.getElementById('2fa-secret').value = data.secret;
            });
    }

    function cancel2FASetup() {
        document.getElementById('enable2faBtn').style.display = 'block';
        document.getElementById('2fa-setup').style.display = 'none';
    }

    function regenerateRecoveryCodes() {
        if (confirm('This will invalidate all existing recovery codes. Continue?')) {
            fetch('<?php echo URLROOT; ?>/admin/regenerate_recovery_codes', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }
    }
</script>

<!-- Save Bar -->
<div class="save-bar">
    <div class="save-bar-left">
        <div class="status-indicator"></div>
        <span style="font-size: 13px; color: var(--text-muted);">All changes saved automatically</span>
    </div>
    <button type="submit" form="settingsForm" class="btn btn-primary">
        <i class="fas fa-save"></i> Save All Settings
    </button>
</div>

<script>
    // Tab switching
    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            const tabId = this.dataset.tab;
            
            // Remove active from all tabs and sections
            document.querySelectorAll('.settings-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.settings-section').forEach(s => s.classList.remove('active'));

            // Add active to clicked tab and corresponding section
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
            
            // Update hidden input
            document.getElementById('activeTabInput').value = tabId;
        });
    });

    // Check for tab in URL on load
    window.addEventListener('load', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        
        if (activeTab) {
            const tabBtn = document.querySelector(`.settings-tab[data-tab="${activeTab}"]`);
            if (tabBtn) {
                tabBtn.click();
            }
        }
    });

    // Form change detection
    let formChanged = false;
    document.getElementById('settingsForm').addEventListener('change', function () {
        formChanged = true;
        document.querySelector('.save-bar-left span').textContent = 'Unsaved changes detected...';
        document.querySelector('.status-indicator').style.background = '#f59e0b';
    });

    // Prevent accidental navigation
    window.addEventListener('beforeunload', function (e) {
        if (formChanged) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Reset on save
    document.getElementById('settingsForm').addEventListener('submit', function () {
        formChanged = false;
    });
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>