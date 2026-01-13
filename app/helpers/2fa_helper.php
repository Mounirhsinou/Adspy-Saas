<?php
/**
 * 2FA Helper Functions
 * Utilities for Google Authenticator integration
 */

/**
 * Generate a random secret for 2FA
 */
function generate_2fa_secret($length = 16)
{
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; // Base32 alphabet
    $secret = '';
    for ($i = 0; $i < $length; $i++) {
        $secret .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $secret;
}

/**
 * Generate QR code URL for Google Authenticator
 */
function generate_qr_code_url($secret, $email, $issuer = 'AdsSpy')
{
    $otpauth = sprintf(
        'otpauth://totp/%s:%s?secret=%s&issuer=%s',
        urlencode($issuer),
        urlencode($email),
        $secret,
        urlencode($issuer)
    );

    // Use Google Charts API for QR code generation
    return 'https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=' . urlencode($otpauth);
}

/**
 * Verify OTP code
 * Simple TOTP implementation (30-second window)
 */
function verify_otp($secret, $code, $window = 1)
{
    $timeSlice = floor(time() / 30);

    for ($i = -$window; $i <= $window; $i++) {
        $calculatedCode = get_otp($secret, $timeSlice + $i);
        if ($calculatedCode === $code) {
            return true;
        }
    }

    return false;
}

/**
 * Get OTP for a specific time slice
 */
function get_otp($secret, $timeSlice)
{
    $secretKey = base32_decode($secret);
    $time = pack('N*', 0) . pack('N*', $timeSlice);
    $hash = hash_hmac('sha1', $time, $secretKey, true);
    $offset = ord($hash[19]) & 0xf;
    $code = (
        ((ord($hash[$offset + 0]) & 0x7f) << 24) |
        ((ord($hash[$offset + 1]) & 0xff) << 16) |
        ((ord($hash[$offset + 2]) & 0xff) << 8) |
        (ord($hash[$offset + 3]) & 0xff)
    ) % 1000000;

    return str_pad($code, 6, '0', STR_PAD_LEFT);
}

/**
 * Decode base32 string
 */
function base32_decode($secret)
{
    $base32chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $base32charsFlipped = array_flip(str_split($base32chars));

    $paddingCharCount = substr_count($secret, '=');
    $allowedValues = [6, 4, 3, 1, 0];

    if (!in_array($paddingCharCount, $allowedValues)) {
        return false;
    }

    for ($i = 0; $i < 4; $i++) {
        if (
            $paddingCharCount == $allowedValues[$i] &&
            substr($secret, -($allowedValues[$i])) != str_repeat('=', $allowedValues[$i])
        ) {
            return false;
        }
    }

    $secret = str_replace('=', '', $secret);
    $secret = str_split($secret);
    $binaryString = '';

    for ($i = 0; $i < count($secret); $i = $i + 8) {
        $x = '';
        if (!in_array($secret[$i], $base32charsFlipped)) {
            return false;
        }
        for ($j = 0; $j < 8; $j++) {
            $x .= str_pad(base_convert(@$base32charsFlipped[@$secret[$i + $j]], 10, 2), 5, '0', STR_PAD_LEFT);
        }
        $eightBits = str_split($x, 8);
        for ($z = 0; $z < count($eightBits); $z++) {
            $binaryString .= (($y = chr(base_convert($eightBits[$z], 2, 10))) || ord($y) == 48) ? $y : '';
        }
    }

    return $binaryString;
}

/**
 * Generate recovery codes
 */
function generate_recovery_codes($count = 10)
{
    $codes = [];
    for ($i = 0; $i < $count; $i++) {
        $code = '';
        for ($j = 0; $j < 4; $j++) {
            $code .= str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            if ($j < 3)
                $code .= '-';
        }
        $codes[] = $code;
    }
    return $codes;
}

/**
 * Hash recovery codes for storage
 */
function hash_recovery_codes($codes)
{
    return array_map(function ($code) {
        return password_hash($code, PASSWORD_BCRYPT);
    }, $codes);
}

/**
 * Verify recovery code
 */
function verify_recovery_code($code, $hashedCodes)
{
    foreach ($hashedCodes as $index => $hashedCode) {
        if (password_verify($code, $hashedCode)) {
            return $index; // Return index to remove used code
        }
    }
    return false;
}
