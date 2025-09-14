<?php
// Travel Management System - Configuration File

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'travel_management');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site Configuration
define('SITE_NAME', 'TravelPro');
define('SITE_URL', 'http://localhost/travel management');
define('SITE_EMAIL', 'info@travelmanagement.com');
define('ADMIN_EMAIL', 'admin@travelmanagement.com');

// API Configuration
define('API_BASE_URL', SITE_URL . '/api/');
define('CORS_ENABLED', true);

// Security Configuration
define('ENCRYPTION_KEY', 'your-secret-key-here-change-in-production');
define('SESSION_TIMEOUT', 3600); // 1 hour

// Email Configuration (for contact form)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_ENCRYPTION', 'tls');

// File Upload Configuration
define('UPLOAD_MAX_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);

// Pagination Configuration
define('RECORDS_PER_PAGE', 10);

// Timezone
date_default_timezone_set('America/New_York');

// Error Reporting (disable in production)
if (defined('DEVELOPMENT') && DEVELOPMENT) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Helper Functions
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

function isProduction() {
    return !defined('DEVELOPMENT') || !DEVELOPMENT;
}

function generateCSRFToken() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// CORS Headers
if (CORS_ENABLED) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}
?>


