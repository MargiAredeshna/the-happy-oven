<?php
/**
 * The Happy Oven - Database Configuration
 */
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'happy_oven');

/**
 * Site Configuration
 */
define('SITE_NAME', 'The Happy Oven');
define('SITE_TAGLINE', 'Freshly Baked Happiness');
define('SITE_URL', 'http://localhost/the-happy-oven');
define('SITE_EMAIL', 'hello@thehappyoven.com');
define('SITE_PHONE', '+91 98765 43210');
define('SITE_ADDRESS', '42 Bakery Lane, Sweet Street, Mumbai 400001');
define('CURRENCY', '₹');
define('SHIPPING_COST', 50);
define('FREE_SHIPPING_MIN', 999);

/**
 * Paths
 */
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');
define('PRODUCT_UPLOAD', UPLOAD_PATH . 'products/');

/**
 * Timezone
 */
date_default_timezone_set('Asia/Kolkata');

/**
 * Error Reporting (set to 0 in production)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Start Session
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
