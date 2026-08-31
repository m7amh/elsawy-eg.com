<?php
/**
 * ==========================================================
 * Controller — Base Controller
 * ==========================================================
 */

class Controller
{
    protected array $config;
    protected array $data = [];

    public function __construct()
    {
        $this->config = require CONFIG_PATH . '/app.php';
        $this->data['config'] = $this->config;
        $this->data['currentUrl'] = $_SERVER['REQUEST_URI'] ?? '';
    }

    /**
     * Render a view with layout
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $data = array_merge($this->data, $data);

        // Extract data to make it available in views
        extract($data);

        // Capture view content
        ob_start();
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            Logger::error("View not found: {$viewFile}");
            echo "View not found.";
        }
        $content = ob_get_clean();

        // Render with layout
        $layoutFile = VIEWS_PATH . '/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Render view without layout (for partials/AJAX)
     */
    protected function renderPartial(string $view, array $data = []): void
    {
        extract(array_merge($this->data, $data));
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        }
    }

    /**
     * Return JSON response
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Require POST method
     */
    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
        }
    }

    /**
     * Require CSRF verification
     */
    protected function requireCsrf(): void
    {
        if (!Security::verifyCsrf()) {
            $this->json(['error' => 'Invalid security token'], 403);
        }
    }

    /**
     * Require authentication
     */
    protected function requireAuth(): void
    {
        if (!Session::isLoggedIn()) {
            Router::redirect('admin/login');
        }
    }

    /**
     * Require admin role
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (Session::userRole() !== 'admin' && Session::userRole() !== 'super_admin') {
            http_response_code(403);
            echo "Access denied";
            exit;
        }
    }

    /**
     * Require analytics viewer role (can only view analytics)
     */
    protected function requireAnalyticsViewer(): void
    {
        $this->requireAuth();
        $allowedRoles = ['analytics_viewer', 'admin', 'super_admin'];
        if (!in_array(Session::userRole(), $allowedRoles, true)) {
            http_response_code(403);
            echo "Access denied";
            exit;
        }
    }

    /**
     * Set page title
     */
    protected function setTitle(string $title): void
    {
        $fullTitle = $title . ($this->config['seo']['title_suffix'] ?? '');
        $this->data['pageTitle'] = $fullTitle;
        $GLOBALS['page_title'] = $fullTitle;
    }

    /**
     * Set meta description
     */
    protected function setMeta(string $description, string $keywords = ''): void
    {
        $this->data['metaDescription'] = $description;
        if ($keywords) {
            $this->data['metaKeywords'] = $keywords;
        }
    }

    /**
     * Set meta keywords
     */
    protected function setKeywords(string $keywords): void
    {
        $this->data['metaKeywords'] = $keywords;
    }

    /**
     * Set breadcrumbs
     */
    protected function setBreadcrumbs(array $breadcrumbs): void
    {
        $this->data['breadcrumbs'] = $breadcrumbs;
    }

    /**
     * Set canonical URL
     */
    protected function setCanonical(string $url): void
    {
        $this->data['canonicalUrl'] = $url;
    }

    /**
     * Get POST data safely
     */
    protected function input(string $key, mixed $default = ''): string
    {
        return Security::sanitize($_POST[$key] ?? $default);
    }

    /**
     * Get GET data safely
     */
    protected function query(string $key, mixed $default = ''): string
    {
        return Security::sanitize($_GET[$key] ?? $default);
    }

    /**
     * Get current page for pagination
     */
    protected function getPage(): int
    {
        return max(1, Security::sanitizeInt($_GET['page'] ?? 1));
    }
}
