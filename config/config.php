<?php
/**
 * Application Configuration
 * Elevate HR Consultancy LLP
 */

// Determine Environment
// Reusing logic from database.php logic implicitly or redefining here
$isLocal = true;
$whitelist = ['127.0.0.1', '::1', 'localhost'];

// Robust detection: If file path contains 'xampp', it's definitely local.
if (stripos(__DIR__, 'xampp') !== false) {
    $isLocal = true;
} elseif (isset($_SERVER['HTTP_HOST']) && !in_array($_SERVER['HTTP_HOST'], $whitelist)) {
    $isLocal = false;
}

// Site Information
define('SITE_NAME', 'Elevate HR Consultancy LLP');

// Dynamic URL Detection
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// For local, we often have subdirectories like /elevate. 
// For live, it's usually the root.
// Adjust this logic if your live site is also in a subdirectory, though unlikely for main domain.
if ($isLocal) {
    // Assuming assuming installed in 'elevate' folder locally
    // You might want to auto-detect script path if possible, but hardcoding for known structure is safer for now
    define('SITE_URL', 'http://localhost/elevate');
    define('DEBUG_MODE', true);
} else {
    // Live URL
    define('SITE_URL', $protocol . $host); 
    define('DEBUG_MODE', false);
}

define('SITE_EMAIL', 'info@elevate-hrservices.com');
define('SITE_DOMAIN', 'elevate-hrservices.com');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('ASSETS_PATH', SITE_URL . '/assets');
define('UPLOADS_PATH', SITE_URL . '/uploads');
define('ADMIN_PATH', SITE_URL . '/admin');

// Upload directories
define('UPLOAD_DIR', ROOT_PATH . '/uploads');
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Security
define('SESSION_LIFETIME', 3600); // 1 hour
define('ADMIN_SESSION_NAME', 'elevate_admin_session');

// Email Configuration (for contact form)
// Hostinger SMTP Settings
define('SMTP_HOST', 'smtp.hostinger.com');
define('SMTP_PORT', 465); // Use 465 for SSL or 587 for TLS
define('SMTP_USER', 'info@elevate-hrservices.com');
define('SMTP_PASS', 'Adminelevate@123'); // SMTP Password
define('SMTP_FROM_NAME', SITE_NAME);
define('SMTP_SECURE', 'ssl'); // Use 'ssl' for port 465 or 'tls' for port 587

// Error reporting
define('DISPLAY_ERRORS', DEBUG_MODE);

if (DISPLAY_ERRORS) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(ADMIN_SESSION_NAME);
    session_start();
}

// Include Database Configuration
require_once __DIR__ . '/database.php';
