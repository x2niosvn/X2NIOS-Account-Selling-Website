<?php
/**
 * Router - Hệ thống routing kiểu Laravel
 * Hỗ trợ: Route::get(), Route::post(), Route::prefix()->group(), tham số {id}
 */

/**
 * Route - Facade cho Router (giống Laravel)
 */
class Route
{
    public static function get(string $uri, string $action): void
    {
        Router::get($uri, $action);
    }

    public static function post(string $uri, string $action): void
    {
        Router::post($uri, $action);
    }

    public static function match(array $methods, string $uri, string $action): void
    {
        Router::match($methods, $uri, $action);
    }

    public static function any(string $uri, string $action): void
    {
        Router::any($uri, $action);
    }

    public static function prefix(string $prefix): RouteGroup
    {
        return Router::prefix($prefix);
    }
}

class Router
{
    /** @var array[] */
    private static array $routes = [];

    /** @var string */
    private static string $currentPrefix = '';

    /** @var string[] */
    private static array $currentMiddleware = [];

    /**
     * Đăng ký route GET
     * @param string $uri VD: '/product', '/product/{id}'
     * @param string $action VD: 'product@index', 'admin@productTypes'
     */
    public static function get(string $uri, string $action): void
    {
        self::addRoute(['GET', 'HEAD'], $uri, $action);
    }

    /**
     * Đăng ký route POST
     */
    public static function post(string $uri, string $action): void
    {
        self::addRoute(['POST'], $uri, $action);
    }

    /**
     * Đăng ký route cho nhiều phương thức
     */
    public static function match(array $methods, string $uri, string $action): void
    {
        self::addRoute($methods, $uri, $action);
    }

    /**
     * Đăng ký route cho mọi phương thức
     */
    public static function any(string $uri, string $action): void
    {
        self::addRoute(['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD'], $uri, $action);
    }

    /**
     * Nhóm route với prefix
     * Route::prefix('admin')->group(function() { ... });
     */
    public static function prefix(string $prefix): RouteGroup
    {
        return new RouteGroup($prefix);
    }

    /**
     * Thêm route vào danh sách
     */
    public static function addRoute(array $methods, string $uri, string $action, array $middleware = []): void
    {
        $uri = trim(self::$currentPrefix . '/' . trim($uri, '/'), '/');
        self::$routes[] = [
            'methods' => $methods,
            'uri' => $uri,
            'pattern' => self::uriToRegex($uri),
            'action' => $action,
            'params' => self::extractParamNames($uri),
        ];
    }

    /**
     * Chuyển URI có {param} thành regex
     * /product/{id} -> ^product/([^/]+)$
     */
    private static function uriToRegex(string $uri): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }

    /**
     * Lấy tên các tham số từ URI
     */
    private static function extractParamNames(string $uri): array
    {
        preg_match_all('/\{([a-zA-Z_]+)\}/', $uri, $matches);
        return $matches[1] ?? [];
    }

    /**
     * Đặt prefix cho nhóm route tiếp theo
     */
    public static function setPrefix(string $prefix): void
    {
        self::$currentPrefix = trim($prefix, '/');
    }

    /**
     * Xóa prefix
     */
    public static function clearPrefix(): void
    {
        self::$currentPrefix = '';
    }

    /**
     * dispatch: Tìm route khớp và trả về [controller, action, params]
     * @return array|null ['controller' => 'product', 'action' => 'index', 'params' => ['id' => 1]]
     */
    public static function dispatch(string $path, string $method = 'GET'): ?array
    {
        $path = trim($path, '/');
        $method = strtoupper($method);

        foreach (self::$routes as $route) {
            if (!in_array($method, $route['methods'], true)) {
                continue;
            }
            if (preg_match($route['pattern'], $path, $matches)) {
                array_shift($matches); // bỏ full match
                $params = array_combine($route['params'], $matches) ?: [];
                [$controller, $action] = explode('@', $route['action']);
                return [
                    'controller' => trim($controller),
                    'action' => trim($action),
                    'params' => $params,
                ];
            }
        }
        return null;
    }

    /**
     * Đăng ký group (gọi từ RouteGroup)
     */
    public static function group(string $prefix, callable $callback): void
    {
        $prevPrefix = self::$currentPrefix;
        self::$currentPrefix = trim($prevPrefix . '/' . trim($prefix, '/'), '/');
        $callback();
        self::$currentPrefix = $prevPrefix;
    }
}

/**
 * RouteGroup - Hỗ trợ Route::prefix('admin')->group(...)
 */
class RouteGroup
{
    private string $prefix;

    public function __construct(string $prefix)
    {
        $this->prefix = $prefix;
    }

    public function group(callable $callback): void
    {
        Router::group($this->prefix, $callback);
    }
}
