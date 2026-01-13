<?php
/**
 * Bootstrap the core files
 */

// Load Composer Autoloader
if (file_exists(dirname(__DIR__) . '/vendor/autoload.php')) {
    require_once dirname(__DIR__) . '/vendor/autoload.php';
}

// Load Config
require_once '../config/config.php';

// Autoload Core Libraries
spl_autoload_register(function ($className) {
    require_once 'core/' . $className . '.php';
});

// Load Helpers
require_once 'helpers/session_helper.php';
require_once 'helpers/csrf_helper.php';
require_once 'helpers/social_helper.php';
require_once 'helpers/settings_helper.php';
