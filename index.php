<?php
/**
 * ==========================================================
 * Al Sawy Waterproofing — Front Controller
 * ==========================================================
 * All requests are routed through this file.
 * Bootstraps the application, loads configuration,
 * and dispatches the router.
 */

// ---------- Error Reporting (Production) ----------
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/storage/logs/php_errors.log');

// ---------- Constants ----------
define('ROOT_PATH', __DIR__);
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CORE_PATH', ROOT_PATH . '/core');
define('CONTROLLERS_PATH', ROOT_PATH . '/controllers');
define('MODELS_PATH', ROOT_PATH . '/models');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOADS_PATH', STORAGE_PATH . '/uploads');

// ---------- Autoloader ----------
spl_autoload_register(function (string $class): void {
    $paths = [
        CORE_PATH . '/' . $class . '.php',
        MODELS_PATH . '/' . $class . '.php',
        CONTROLLERS_PATH . '/' . $class . '.php',
        CONTROLLERS_PATH . '/admin/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// ---------- Load Configuration ----------
$config = require CONFIG_PATH . '/app.php';
$dbConfig = require CONFIG_PATH . '/database.php';
$routes = require CONFIG_PATH . '/routes.php';

// BASE_URL - Use production domain
define('BASE_URL', 'https://elsaawy.com');
define('SITE_NAME', $config['site_name']);
define('SITE_NAME_AR', $config['site_name_ar']);
define('SEO_META_DESCRIPTION', $config['seo']['meta_description']);
define('SEO_META_KEYWORDS', $config['seo']['meta_keywords']);
define('SEO_OG_IMAGE', $config['seo']['og_image']);
define('COMPANY_OWNER', $config['company']['owner']);
define('COMPANY_EMAIL', $config['company']['email']);
define('COMPANY_FACEBOOK', $config['company']['facebook']);
define('COMPANY_ADDRESS', $config['company']['address']);
define('COMPANY_PRIMARY_PHONE', $config['company']['phones']['primary']);

// ---------- Initialize Core Systems ----------
Session::start();
Language::init();
Database::init($dbConfig);
Security::init();

// ---------- Route Request ----------
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';

$router = new Router($routes);
$router->dispatch($url);

// Track public page visits after page title is set (skip admin panel)
if ($url === '' || !str_starts_with($url, 'admin')) {
    require_once ROOT_PATH . '/analytics/tracker.php';
}
