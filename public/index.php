
<?php

// Define project paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('BASE_URL', rtrim(
    str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])),
    '/'
));

// Load the base controller
require_once APP_PATH . '/controllers/BaseController.php';

// Available application routes
$routes = [

    'dashboard' => [
        'file' => 'DashboardController.php',
        'class' => 'DashboardController'
    ],

    'products' => [
        'file' => 'ProductController.php',
        'class' => 'ProductController'
    ],

    'categories' => [
        'file' => 'CategoryController.php',
        'class' => 'CategoryController'
    ],

    'inventory' => [
        'file' => 'InventoryController.php',
        'class' => 'InventoryController'
    ],

    'sales' => [
        'file' => 'SalesController.php',
        'class' => 'SalesController'
    ],

    'reports' => [
        'file' => 'ReportController.php',
        'class' => 'ReportController'
    ],

    'settings' => [
        'file' => 'SettingsController.php',
        'class' => 'SettingsController'
    ]

];

// Get requested page
$page = $_GET['page'] ?? 'dashboard';

// Check if route exists
if (!array_key_exists($page, $routes)) {

    http_response_code(404);
    exit('404 - Page Not Found');

}

// Load requested controller
$route = $routes[$page];

$controllerFile = APP_PATH . '/controllers/' . $route['file'];

if (!file_exists($controllerFile)) {
    http_response_code(500);
    exit('Controller file not found.');
}

require_once $controllerFile;

// Create controller instance
$controllerClass = $route['class'];
$controller = new $controllerClass();

// Execute index method
if (!method_exists($controller, 'index')) {
    http_response_code(500);
    exit('Controller method not found.');
}

$controller->index();

