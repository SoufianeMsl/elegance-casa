<?php
// CSRF Token generation and validation
function csrf_token() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf_token() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Rate limiting for login attempts
function check_rate_limit($key, $max_attempts = 5, $window = 900) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $now = time();
    if (!isset($_SESSION['rate_limit'][$key])) {
        $_SESSION['rate_limit'][$key] = [];
    }
    // Remove expired entries
    $_SESSION['rate_limit'][$key] = array_filter($_SESSION['rate_limit'][$key], function($t) use ($now, $window) {
        return ($now - $t) < $window;
    });
    if (count($_SESSION['rate_limit'][$key]) >= $max_attempts) {
        return false;
    }
    $_SESSION['rate_limit'][$key][] = $now;
    return true;
}

// Safe file upload validation
function validate_upload($file, $max_size = 5 * 1024 * 1024, $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Erreur lors de l\'upload.'];
    }
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'error' => 'Le fichier est trop volumineux (max ' . ($max_size / 1024 / 1024) . ' Mo).'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowed_types)) {
        return ['valid' => false, 'error' => 'Type de fichier non autorisé.'];
    }
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $filename = bin2hex(random_bytes(16)) . '.' . ($ext[$mime] ?? 'jpg');
    return ['valid' => true, 'filename' => $filename, 'mime' => $mime];
}
