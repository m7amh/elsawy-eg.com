<?php
/**
 * ==========================================================
 * Router — URL Routing Engine
 * ==========================================================
 */

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    /**
     * Dispatch the request to the appropriate controller
     */
    public function dispatch(string $url): void
    {
        $url = $this->sanitizeUrl($url);

        foreach ($this->routes as $pattern => $target) {
            $params = $this->matchRoute($pattern, $url);
            if ($params !== false) {
                $this->executeRoute($target, $params);
                return;
            }
        }

        // No route found → 404
        $this->executeRoute(
            ['controller' => 'PageController', 'action' => 'notFound'],
            []
        );
    }

    /**
     * Match URL against a route pattern
     * Returns params array on match, false otherwise
     */
    private function matchRoute(string $pattern, string $url): array|false
    {
        // Convert {param} to named regex groups
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $url, $matches)) {
            // Filter out numeric keys
            return array_filter($matches, fn($key) => !is_int($key), ARRAY_FILTER_USE_KEY);
        }

        return false;
    }

    /**
     * Execute the matched route
     */
    private function executeRoute(array $target, array $params): void
    {
        $controllerName = $target['controller'];
        $action = $target['action'];

        // Resolve controller file path
        $controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            Logger::error("Controller not found: {$controllerFile}");
            http_response_code(500);
            echo "Internal Server Error";
            return;
        }

        require_once $controllerFile;

        // Get the class name (last segment after /)
        $className = basename($controllerName);

        if (!class_exists($className)) {
            Logger::error("Controller class not found: {$className}");
            http_response_code(500);
            echo "Internal Server Error";
            return;
        }

        $controller = new $className();

        if (!method_exists($controller, $action)) {
            Logger::error("Action not found: {$className}::{$action}");
            http_response_code(500);
            echo "Internal Server Error";
            return;
        }

        // Call the action with params
        call_user_func_array([$controller, $action], $params);
    }

    /**
     * Sanitize URL input
     */
    private function sanitizeUrl(string $url): string
    {
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $url = trim($url, '/');
        $url = strtolower($url);
        // Remove double slashes
        $url = preg_replace('#/+#', '/', $url);
        return $url;
    }

    /**
     * Generate URL for a route
     */
    public static function url(string $path = ''): string
    {
        return BASE_URL . '/' . ltrim($path, '/');
    }

    /**
     * Redirect to a URL
     */
    public static function redirect(string $path, int $code = 302): void
    {
        header('Location: ' . self::url($path), true, $code);
        exit;
    }
}
