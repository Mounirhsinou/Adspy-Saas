<?php
/**
 * CSRF Protection Helper
 */

// Generate a CSRF token
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Check a CSRF token
function csrf_check($token)
{
    if (!empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

// Get hidden input field for CSRF
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Global validation of CSRF from POST
function validate_csrf()
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (!isset($_POST['csrf_token']) || !csrf_check($_POST['csrf_token'])) {
            return false;
        }
        return true;
    }
    return true;
}
