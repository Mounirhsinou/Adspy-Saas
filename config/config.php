<?php
// Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'adspy_db');

// App configuration
define('APPROOT', dirname(dirname(__FILE__)) . '/app');
define('URLROOT', 'http://localhost/adspy/public');
define('SITENAME', 'AdsSpy');
define('APPVERSION', '1.0.0');
define('PUBROOT', dirname(APPROOT) . '/public');

// Encryption key for API keys
define('ENCRYPTION_KEY', 'your_secret_key_here_32_chars_long!!');
