<?php
// Base URL and path configuration
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    return $protocol . $host . '/WEBDEV-main';
}

// Site configuration
define('BASE_URL', getBaseUrl());
define('SITE_NAME', 'Jeweluxe');
define('SITE_VERSION', '1.0.0');

// Asset paths
define('CSS_PATH', BASE_URL . '/css');
define('JS_PATH', BASE_URL . '/js');
define('IMG_PATH', BASE_URL . '/image');
define('VIDEO_PATH', BASE_URL . '/Video');

// Function to get asset URL
function asset($path) {
    return BASE_URL . '/' . ltrim($path, '/');
}

// Function to get include path
function include_path($path) {
    return __DIR__ . '/includes/' . ltrim($path, '/');
}

// Function to redirect
function redirect($path) {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
?>