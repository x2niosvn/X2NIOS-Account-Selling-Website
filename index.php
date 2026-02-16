<?php
/**
 * Front Controller - Clean URLs via .htaccess
 * Luồng: Request -> .htaccess -> index.php -> Router -> Controller
 */

define('ROOT_PATH', __DIR__);
require_once ROOT_PATH . '/config.php';

// Session hết hạn sau SESSION_LIFETIME (mặc định 1 giờ)
ini_set('session.gc_maxlifetime', (string) (defined('SESSION_LIFETIME') ? SESSION_LIFETIME : 3600));
session_set_cookie_params(defined('SESSION_LIFETIME') ? SESSION_LIFETIME : 3600);
session_start();

// Autoload core
require_once ROOT_PATH . '/core/Database.php';
require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Router.php';

// Load routes
require_once ROOT_PATH . '/routes/web.php';

// Parse URL path (từ .htaccess RewriteRule)
$path = trim($_GET['path'] ?? '', '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$result = Router::dispatch($path, $method);

if ($result) {
    // Merge route params vào $_GET để controller dùng
    foreach ($result['params'] as $key => $value) {
        $_GET[$key] = $value;
    }
    $controller = $result['controller'];
    $action = $result['action'];
} else {
    // Fallback: hỗ trợ URL cũ ?c= & a=
    if (isset($_GET['c']) || isset($_GET['a'])) {
        $controller = $_GET['c'] ?? 'product';
        $action = $_GET['a'] ?? 'index';
    } else {
        $controller = 'product';
        $action = 'index';
    }
}

$controllerFile = ROOT_PATH . '/controllers/' . ucfirst($controller) . 'Controller.php';

if (!file_exists($controllerFile)) {
    $controller = 'product';
    $action = 'index';
    $controllerFile = ROOT_PATH . '/controllers/ProductController.php';
}

require_once $controllerFile;

$controllerClass = ucfirst($controller) . 'Controller';
$ctrl = new $controllerClass();

if (!method_exists($ctrl, $action)) {
    $action = 'index';
}

$ctrl->$action();
