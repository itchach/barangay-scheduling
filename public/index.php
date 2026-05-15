<?php
// =============================================
// BARANGAY HUB — Front Controller
// =============================================

define('ROOT_PATH', dirname(__DIR__));

// Load configuration
require_once ROOT_PATH . '/app/config/config.php';

// Autoload core classes
spl_autoload_register(function (string $class): void {
    $paths = [
        ROOT_PATH . '/app/core/'        . $class . '.php',
        ROOT_PATH . '/app/models/'      . $class . '.php',
        ROOT_PATH . '/app/controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) { require_once $path; return; }
    }
});

// Bootstrap core
require_once ROOT_PATH . '/app/core/Database.php';
require_once ROOT_PATH . '/app/core/Model.php';
require_once ROOT_PATH . '/app/core/Session.php';
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/core/Router.php';
require_once ROOT_PATH . '/app/helpers/auth_helper.php';
require_once ROOT_PATH . '/app/helpers/url_helper.php';

// Start session
Session::getInstance();

// Initialise router and load routes
$router = new Router();
require_once ROOT_PATH . '/routes/web.php';

// Dispatch request
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Strip base path if running in sub-directory (e.g. /barangay-system/public)
$basePath = parse_url(BASE_URL, PHP_URL_PATH);
if ($basePath && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
$uri = '/' . ltrim($uri ?: '/', '/');

$router->dispatch($uri, $method);
