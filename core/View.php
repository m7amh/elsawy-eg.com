<?php
/**
 * ==========================================================
 * View — Template Rendering Helpers
 * ==========================================================
 */

class View
{
    /**
     * Escape output for safe HTML display
     */
    public static function e(mixed $value): string
    {
        return Security::escape($value);
    }

    /**
     * Generate asset URL
     */
    public static function asset(string $path): string
    {
        return BASE_URL . '/assets/' . ltrim($path, '/');
    }

    /**
     * Generate upload URL
     */
    public static function upload(string $path): string
    {
        return BASE_URL . '/storage/uploads/' . ltrim($path, '/');
    }

    /**
     * Generate page URL
     */
    public static function url(?string $path = ''): string
    {
        return BASE_URL . '/' . ltrim($path ?? '', '/');
    }

    /**
     * Check if current page matches
     */
    public static function isActive(string $path): string
    {
        $current = trim($_GET['url'] ?? '', '/');
        return ($current === trim($path, '/')) ? 'active' : '';
    }

    /**
     * Render breadcrumbs
     */
    public static function breadcrumbs(array $items): string
    {
        if (empty($items)) return '';

        $html = '<nav class="breadcrumbs container" aria-label="Breadcrumb">';
        $html .= '<ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">';

        foreach ($items as $i => $item) {
            $position = $i + 1;
            $isLast = ($i === count($items) - 1);
            $html .= '<li class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

            if (!$isLast && isset($item['url'])) {
                $html .= '<a href="' . self::url($item['url']) . '" itemprop="item"><span itemprop="name">' . self::e($item['label']) . '</span></a>';
                $html .= '<span class="separator"> / </span>';
            } else {
                $html .= '<span itemprop="name" style="color: var(--gold-accent);">' . self::e($item['label']) . '</span>';
            }

            $html .= '<meta itemprop="position" content="' . $position . '">';
            $html .= '</li>';
        }

        $html .= '</ol></nav>';
        return $html;
    }

    /**
     * Render pagination
     */
    public static function pagination(array $pagData, string $baseUrl = ''): string
    {
        if ($pagData['total_pages'] <= 1) return '';

        $page = $pagData['page'];
        $total = $pagData['total_pages'];
        $html = '<nav class="pagination" aria-label="Pagination">';

        // Previous
        if ($page > 1) {
            $html .= '<a href="' . self::url($baseUrl . '?page=' . ($page - 1)) . '" class="pagination__btn pagination__prev">&laquo; Previous</a>';
        }

        // Page numbers
        $html .= '<div class="pagination__numbers">';
        $start = max(1, $page - 2);
        $end = min($total, $page + 2);

        if ($start > 1) {
            $html .= '<a href="' . self::url($baseUrl . '?page=1') . '" class="pagination__num">1</a>';
            if ($start > 2) $html .= '<span class="pagination__dots">...</span>';
        }

        for ($i = $start; $i <= $end; $i++) {
            $activeClass = ($i === $page) ? ' pagination__num--active' : '';
            $html .= '<a href="' . self::url($baseUrl . '?page=' . $i) . '" class="pagination__num' . $activeClass . '">' . $i . '</a>';
        }

        if ($end < $total) {
            if ($end < $total - 1) $html .= '<span class="pagination__dots">...</span>';
            $html .= '<a href="' . self::url($baseUrl . '?page=' . $total) . '" class="pagination__num">' . $total . '</a>';
        }
        $html .= '</div>';

        // Next
        if ($page < $total) {
            $html .= '<a href="' . self::url($baseUrl . '?page=' . ($page + 1)) . '" class="pagination__btn pagination__next">Next &raquo;</a>';
        }

        $html .= '</nav>';
        return $html;
    }

    /**
     * Format date
     */
    public static function date(string $date, string $format = 'M d, Y'): string
    {
        return date($format, strtotime($date));
    }

    /**
     * Truncate text
     */
    public static function truncate(string $text, int $length = 150): string
    {
        if (mb_strlen($text) <= $length) return $text;
        return mb_substr($text, 0, $length) . '...';
    }

    /**
     * Generate star rating HTML
     */
    public static function stars(int $rating, int $max = 5): string
    {
        $html = '<div class="stars" aria-label="Rating: ' . $rating . ' out of ' . $max . '">';
        for ($i = 1; $i <= $max; $i++) {
            $class = ($i <= $rating) ? 'star--filled' : 'star--empty';
            $html .= '<span class="star ' . $class . '">★</span>';
        }
        $html .= '</div>';
        return $html;
    }
}
