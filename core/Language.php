<?php
/**
 * ==========================================================
 * Language / i18n System
 * ==========================================================
 */

class Language
{
    private static string $currentLang = 'ar';
    private static array $translations = [];

    public static function init(): void
    {
        // Detect language from URL or Session
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'])) {
            self::$currentLang = $_GET['lang'];
            Session::set('lang', self::$currentLang);
        } else if (Session::has('lang')) {
            self::$currentLang = Session::get('lang');
        } else {
            self::$currentLang = 'ar'; // Default Arabic
        }

        self::loadTranslations();
    }

    private static function loadTranslations(): void
    {
        $file = ROOT_PATH . '/languages/' . self::$currentLang . '.php';
        if (file_exists($file)) {
            self::$translations = require $file;
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        return self::$translations[$key] ?? ($default ?: $key);
    }

    public static function current(): string
    {
        return self::$currentLang;
    }

    public static function isRtl(): bool
    {
        return self::$currentLang === 'ar';
    }

    public static function dir(): string
    {
        return self::isRtl() ? 'rtl' : 'ltr';
    }

    public static function toggleUrl(): string
    {
        $targetLang = self::$currentLang === 'ar' ? 'en' : 'ar';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        $parse = parse_url($uri);
        $path = $parse['path'] ?? '/';
        parse_str($parse['query'] ?? '', $queryParams);
        
        $queryParams['lang'] = $targetLang;
        return $path . '?' . http_build_query($queryParams);
    }
}

// Global shortcut function
function __ (string $key, string $default = ''): string {
    return Language::get($key, $default);
}
