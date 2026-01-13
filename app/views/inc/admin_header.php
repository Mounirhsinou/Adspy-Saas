<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $data['title']; ?> - <?php echo get_setting('site_name'); ?> Admin
    </title>
    <?php if (!empty(get_setting('site_favicon'))): ?>
        <link rel="icon" type="image/png"
            href="<?php echo URLROOT; ?>/assets/img/<?php echo get_setting('site_favicon'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
        }

        body {
            display: flex;
            background-color: #09090b;
        }

        /* CKEditor Custom Styles */
        .ck-editor__editable_inline {
            min-height: 400px;
            background-color: #111114 !important;
            color: #fff !important;
            border: 1px solid #27272a !important;
        }

        .ck.ck-toolbar {
            background-color: #18181b !important;
            border: 1px solid #27272a !important;
        }

        .ck.ck-button {
            color: #fff !important;
            cursor: pointer !important;
        }

        .ck.ck-button:hover {
            background-color: #27272a !important;
        }

        .ck.ck-button.ck-on {
            background-color: #3b82f6 !important;
        }

        .ck.ck-dropdown__panel {
            background-color: #18181b !important;
            border: 1px solid #27272a !important;
        }

        .ck.ck-list {
            background-color: #18181b !important;
        }

        .ck.ck-list__item {
            background-color: #18181b !important;
        }

        .ck.ck-list__item .ck-button {
            border-radius: 0 !important;
        }

        .ck.ck-list__item .ck-button:hover:not(.ck-disabled) {
            background-color: #27272a !important;
        }

        /* Fixed the white background in dropdowns */
        .ck.ck-reset_all,
        .ck.ck-reset_all * {
            color: #fff !important;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #111114;
            border-right: 1px solid #27272a;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .admin-main {
            margin-left: var(--sidebar-width);
            padding: 40px;
            display: flex;
            flex-direction: column;
            width: calc(100% - var(--sidebar-width));
        }

        .admin-content {
            width: 100%;
        }

        .admin-footer {
            margin-top: 30px;
            padding: 20px 0;
            border-top: 1px solid #27272a;
            color: var(--text-muted);
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sidebar-menu {
            list-style: none;
            margin-top: 40px;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: #a1a1aa;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(37, 99, 235, 0.1);
            color: #3b82f6;
        }

        .sidebar-menu i {
            font-size: 18px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
    </style>
</head>

<body class="dark-theme">
    <aside class="sidebar">
        <a href="<?php echo URLROOT; ?>" class="logo animated-logo"
            style="text-decoration: none; display: flex; align-items: center; gap: 10px;">
            <?php if (!empty(get_setting('site_logo'))): ?>
                <img src="<?php echo URLROOT; ?>/assets/img/<?php echo get_setting('site_logo'); ?>" alt="Logo"
                    style="max-height: 25px;">
            <?php else: ?>
                <i class="fas fa-shield-alt"></i>
            <?php endif; ?>
            <span><?php echo get_setting('site_name'); ?> Admin</span>
        </a>

        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo URLROOT; ?>/admin/index"
                    class="<?php echo ($data['active_menu'] ?? '') == 'overview' ? 'active' : ''; ?>">
                    <i class="fas fa-th-large"></i> Overview
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/api_keys"
                    class="<?php echo ($data['active_menu'] ?? '') == 'api_keys' ? 'active' : ''; ?>">
                    <i class="fas fa-key"></i> API Keys
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/users"
                    class="<?php echo ($data['active_menu'] ?? '') == 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/ads"
                    class="<?php echo ($data['active_menu'] ?? '') == 'ads' ? 'active' : ''; ?>">
                    <i class="fas fa-bullhorn"></i> Ad Management
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/blog"
                    class="<?php echo ($data['active_menu'] ?? '') == 'blog' ? 'active' : ''; ?>">
                    <i class="fas fa-edit"></i> Blog CMS
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/pricing"
                    class="<?php echo ($data['active_menu'] ?? '') == 'pricing' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Pricing Plans
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/pages"
                    class="<?php echo ($data['active_menu'] ?? '') == 'pages' ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i> Legal & Footer Pages
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/social"
                    class="<?php echo ($data['active_menu'] ?? '') == 'social' ? 'active' : ''; ?>">
                    <i class="fas fa-share-alt"></i> Social Media
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/footer"
                    class="<?php echo ($data['active_menu'] ?? '') == 'footer' ? 'active' : ''; ?>">
                    <i class="fas fa-list"></i> Footer Links
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/messages"
                    class="<?php echo ($data['active_menu'] ?? '') == 'messages' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Messages
                </a>
            </li>
            <li>
                <a href="<?php echo URLROOT; ?>/admin/settings"
                    class="<?php echo ($data['active_menu'] ?? '') == 'settings' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
        </ul>

        <div style="margin-top: auto;">
            <a href="<?php echo URLROOT; ?>/users/logout" class="nav-link"
                style="color: #ef4444; text-decoration: none; display: flex; align-items: center; gap: 10px; font-size: 14px; padding: 12px 15px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-content">