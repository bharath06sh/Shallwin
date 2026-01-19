<?php
/**
 * Shallwin Graphics - PHP Application
 * Main entry point
 */

session_start();

// Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shallwin_graphics');
define('APP_ROOT', dirname(__FILE__));

// Connect to database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Set timezone
date_default_timezone_set('UTC');

// Include configuration and utilities
require_once APP_ROOT . '/config.php';
require_once APP_ROOT . '/utils/Database.php';
require_once APP_ROOT . '/utils/Auth.php';
require_once APP_ROOT . '/utils/Helpers.php';

// Router
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base_path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$request_uri = str_replace($base_path, '', $request_uri);
$request_uri = trim($request_uri, '/');

// Route mapping
$routes = [
    '' => 'public/home.php',
    'home' => 'public/home.php',
    'about' => 'public/about.php',
    'services' => 'public/services.php',
    'portfolio' => 'public/portfolio.php',
    'why-us' => 'public/why-us.php',
    'contact' => 'public/contact.php',
    
    // Customer routes
    'customer/dashboard' => 'customer/dashboard.php',
    'customer/login' => 'customer/login.php',
    'customer/register' => 'customer/register.php',
    'customer/book-service' => 'customer/book_service.php',
    'customer/my-orders' => 'customer/my_orders.php',
    'customer/order-details' => 'customer/order_details.php',
    'customer/rate-service' => 'customer/rate_service.php',
    'customer/logout' => 'customer/logout.php',
    
    // Admin routes
    'admin/login' => 'admin/login.php',
    'admin/dashboard' => 'admin/dashboard.php',
    'admin/services' => 'admin/services.php',
    'admin/add-service' => 'admin/add_service.php',
    'admin/customers' => 'admin/customers.php',
    'admin/orders' => 'admin/orders.php',
    'admin/ratings' => 'admin/ratings.php',
    'admin/logout' => 'admin/logout.php',
    
    // API routes
    'api/contact' => 'api/contact.php',
    'api/book-service' => 'api/book_service.php',
];

// Check if route exists
$route_file = isset($routes[$request_uri]) ? $routes[$request_uri] : null;

if ($route_file && file_exists(APP_ROOT . '/pages/' . $route_file)) {
    include APP_ROOT . '/pages/' . $route_file;
} else {
    http_response_code(404);
    include APP_ROOT . '/pages/common/404.php';
}

$conn->close();
?>
