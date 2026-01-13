<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo SITENAME; ?> - Dashboard
    </title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
        }

        body {
            background: #09090b;
            color: #fff;
            margin: 0;
            display: flex;
        }

        .user-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: #121214;
            border-right: 1px solid #27272a;
            position: fixed;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
            min-height: 100vh;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #a1a1aa;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #1d1d21;
            color: #fff;
        }

        .nav-link.active {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-color);
        }

        .user-badge {
            margin-top: auto;
            background: #1d1d21;
            padding: 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
    </style>
</head>

<body>
    <aside class="user-sidebar">
        <div style="margin-bottom: 40px;">
            <a href="<?php echo URLROOT; ?>"
                style="text-decoration: none; color: #fff; font-size: 24px; font-weight: 800;">
                ADS<span style="color: var(--primary-color);">SPY</span>
            </a>
        </div>

        <nav>
            <a href="<?php echo URLROOT; ?>/dashboard/index"
                class="nav-link <?php echo ($data['active_menu'] == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Overview
            </a>
            <a href="<?php echo URLROOT; ?>/dashboard/search"
                class="nav-link <?php echo ($data['active_menu'] == 'search') ? 'active' : ''; ?>">
                <i class="fas fa-search"></i> Ads Spy
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-bookmark"></i> Saved Ads
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-chart-line"></i> Trends
            </a>
        </nav>

        <div class="user-badge">
            <div
                style="width: 40px; height: 40px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                <?php echo strtoupper(substr($_SESSION['user_username'], 0, 1)); ?>
            </div>
            <div style="overflow: hidden;">
                <p style="font-size: 14px; font-weight: 600; margin: 0;">
                    <?php echo $_SESSION['user_username']; ?>
                </p>
                <p style="font-size: 11px; color: var(--text-muted); margin: 0; text-transform: capitalize;">
                    <?php echo $_SESSION['user_role']; ?> Plan
                </p>
            </div>
            <a href="<?php echo URLROOT; ?>/users/logout" style="margin-left: auto; color: #ef4444;"><i
                    class="fas fa-sign-out-alt"></i></a>
        </div>
    </aside>

    <div class="main-content">