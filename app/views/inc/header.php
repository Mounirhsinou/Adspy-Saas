<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?? get_setting('global_meta_title'); ?></title>
    <meta name="description" content="<?php echo $data['description'] ?? get_setting('global_meta_description'); ?>">
    <?php if (!empty(get_setting('site_favicon'))): ?>
        <link rel="icon" type="image/png"
            href="<?php echo URLROOT; ?>/assets/img/<?php echo get_setting('site_favicon'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/assets/css/style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="dark-theme">
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo URLROOT; ?>" class="logo animated-logo">
                <?php if (!empty(get_setting('site_logo'))): ?>
                    <img src="<?php echo URLROOT; ?>/assets/img/<?php echo get_setting('site_logo'); ?>"
                        alt="<?php echo get_setting('site_name'); ?>" style="max-height: 40px;">
                <?php else: ?>
                    <i class="fas fa-bullseye"></i> <span><?php echo get_setting('site_name'); ?></span>
                <?php endif; ?>
            </a>
            <ul class="nav-links">
                <li><a href="<?php echo URLROOT; ?>">Home</a></li>
                <li><a href="<?php echo URLROOT; ?>/pages/features">Features</a></li>
                <li><a href="<?php echo URLROOT; ?>/pages/pricing">Pricing</a></li>
                <li><a href="<?php echo URLROOT; ?>/blogs">Blog</a></li>
            </ul>
            <div class="nav-auth">
                <a href="<?php echo URLROOT; ?>/users/login" class="btn btn-outline">Login</a>
                <?php if (get_setting('registration_enabled') === '1'): ?>
                    <a href="<?php echo URLROOT; ?>/pages/pricing" class="btn btn-primary">Try Now</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>