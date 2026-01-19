<?php
/**
 * Configuration file for PHP application
 */

// Business Details
define('BUSINESS_NAME', 'Shallwin Graphics');
define('BUSINESS_PHONE', '+919876543210');
define('BUSINESS_EMAIL', 'info@shallwingraphics.com');
define('BUSINESS_CITY', 'India');

// Upload Configuration
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50MB
define('UPLOAD_FOLDER', 'static/uploads/designs');
define('ALLOWED_EXTENSIONS', ['pdf', 'png', 'jpg', 'jpeg', 'ai', 'psd', 'cdr']);

// Session Configuration
define('SESSION_TIMEOUT', 7 * 24 * 60 * 60); // 7 days

// WhatsApp Configuration
define('WHATSAPP_NUMBER', '+919876543210');

// App Settings
define('APP_NAME', 'Shallwin Graphics');
define('APP_URL', 'http://localhost');
define('DEBUG', true);

// Set error reporting
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
