<?php
/**
 * Analytics Configuration File
 * 
 * Description: Configuration settings for the internal analytics system.
 * This file contains database connection settings, cookie configurations,
 * bot detection patterns, and other system-wide settings.
 * 
 * Usage: Include this file at the beginning of any analytics script.
 */

// Prevent direct access
if (!defined('ANALYTICS_LOADED') && !defined('ROOT_PATH')) {
    define('ANALYTICS_LOADED', true);
}

// ============================================
// Database Configuration
// ============================================
// Database is already initialized in index.php, no need to reload
// Just use the Database singleton

// ============================================
// Analytics Configuration
// ============================================
define('ANALYTICS_VERSION', '1.0.0');
define('ANALYTICS_COOKIE_NAME', 'analytics_visitor_id');
define('ANALYTICS_COOKIE_LIFETIME', 365 * 24 * 60 * 60); // 1 year in seconds
define('ANALYTICS_SESSION_KEY', 'analytics_session_tracked');
define('ANALYTICS_ONLINE_TIMEOUT', 300); // 5 minutes in seconds

// ============================================
// Bot Detection Patterns
// ============================================
// These patterns will be used to detect and exclude bots from analytics
define('ANALYTICS_BOT_PATTERNS', [
    'googlebot',
    'bingbot',
    'slurp',
    'duckduckbot',
    'baiduspider',
    'yandexbot',
    'sogou',
    'exabot',
    'facebot',
    'facebookexternalhit',
    'ia_archiver',
    'twitterbot',
    'linkedinbot',
    'embedly',
    'quora link preview',
    'showyoubot',
    'outbrain',
    'pinterest',
    'applebot',
    'semrushbot',
    'ahrefsbot',
    'mj12bot',
    'dotbot',
    'crawler',
    'spider',
    'bot',
    'crawl',
]);

// ============================================
// Source Detection Patterns
// ============================================
// Patterns to detect traffic sources from referrer
define('ANALYTICS_SOURCE_PATTERNS', [
    'google' => 'google',
    'bing' => 'bing',
    'yahoo' => 'yahoo',
    'facebook' => 'facebook',
    'fb.com' => 'facebook',
    'instagram' => 'instagram',
    'twitter' => 'twitter',
    'x.com' => 'twitter',
    'tiktok' => 'tiktok',
    'whatsapp' => 'whatsapp',
    'wa.me' => 'whatsapp',
]);

// ============================================
// Device Detection Patterns
// ============================================
define('ANALYTICS_MOBILE_PATTERNS', [
    'mobile',
    'android',
    'iphone',
    'ipad',
    'ipod',
    'blackberry',
    'windows phone',
    'opera mini',
    'iemobile',
]);

define('ANALYTICS_TABLET_PATTERNS', [
    'ipad',
    'tablet',
    'kindle',
    'silk',
]);

// ============================================
// Browser Detection Patterns
// ============================================
define('ANALYTICS_BROWSER_PATTERNS', [
    'chrome' => 'chrome',
    'firefox' => 'firefox',
    'safari' => 'safari',
    'edge' => 'edge',
    'edg' => 'edge',
    'opera' => 'opera',
    'opr' => 'opera',
    'msie' => 'unknown',
    'trident' => 'unknown',
]);

// ============================================
// Operating System Detection Patterns
// ============================================
define('ANALYTICS_OS_PATTERNS', [
    'windows nt' => 'windows',
    'windows' => 'windows',
    'mac os x' => 'macos',
    'macintosh' => 'macos',
    'linux' => 'linux',
    'android' => 'android',
    'iphone' => 'iphone',
    'ipad' => 'iphone',
    'ipod' => 'iphone',
]);

// ============================================
// Cache Configuration
// ============================================
define('ANALYTICS_CACHE_ENABLED', true);
define('ANALYTICS_CACHE_LIFETIME', 300); // 5 minutes in seconds

// ============================================
// Security Configuration
// ============================================
define('ANALYTICS_SANITIZE_INPUT', true);
define('ANALYTICS_VALIDATE_IP', true);

// ============================================
// Performance Configuration
// ============================================
define('ANALYTICS_ASYNC_TRACKING', false); // Set to true for async tracking
define('ANALYTICS_TRACK_ADMIN', false); // Set to true to track admin visits
define('ANALYTICS_TRACK_BOTS', false); // Set to true to track bot visits

// ============================================
// Dashboard Configuration
// ============================================
define('ANALYTICS_CHARTS_DAYS', 30); // Number of days for charts
define('ANALYTICS_TOP_PAGES_LIMIT', 10); // Number of top pages to show
define('ANALYTICS_TOP_COUNTRIES_LIMIT', 10); // Number of top countries to show
define('ANALYTICS_RESULTS_PER_PAGE', 50); // Results per page in data tables

// ============================================
// Helper Functions
// ============================================

/**
 * Get analytics database connection
 * Returns the Database singleton instance
 */
function analytics_get_db() {
    return Database::getInstance();
}

/**
 * Sanitize input string
 * 
 * @param string $input The input to sanitize
 * @return string The sanitized input
 */
function analytics_sanitize($input) {
    if (!defined('ANALYTICS_SANITIZE_INPUT') || !ANALYTICS_SANITIZE_INPUT) {
        return $input;
    }
    
    if (is_array($input)) {
        return array_map('analytics_sanitize', $input);
    }
    
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate IP address
 * 
 * @param string $ip The IP address to validate
 * @return bool True if valid, false otherwise
 */
function analytics_validate_ip($ip) {
    if (!defined('ANALYTICS_VALIDATE_IP') || !ANALYTICS_VALIDATE_IP) {
        return true;
    }
    
    return filter_var($ip, FILTER_VALIDATE_IP) !== false;
}

/**
 * Get real IP address
 * Handles proxy and load balancer scenarios
 * 
 * @return string The real IP address
 */
function analytics_get_real_ip() {
    $ip = '';
    
    // Check for proxy headers
    if (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($ips[0]);
    } elseif (isset($_SERVER['HTTP_CLIENT_IP']) && !empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_X_REAL_IP']) && !empty($_SERVER['HTTP_X_REAL_IP'])) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    }
    
    // Validate IP
    if (!analytics_validate_ip($ip)) {
        $ip = '127.0.0.1';
    }
    
    return $ip;
}

/**
 * Generate unique visitor ID
 * 
 * @return string The unique visitor ID
 */
function analytics_generate_visitor_id() {
    return bin2hex(random_bytes(32));
}

/**
 * Get or set visitor cookie
 * 
 * @return string The visitor ID
 */
function analytics_get_visitor_id() {
    // Check if cookie exists
    if (isset($_COOKIE[ANALYTICS_COOKIE_NAME]) && !empty($_COOKIE[ANALYTICS_COOKIE_NAME])) {
        return $_COOKIE[ANALYTICS_COOKIE_NAME];
    }
    
    // Generate new visitor ID
    $visitorId = analytics_generate_visitor_id();
    
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    setcookie(
        ANALYTICS_COOKIE_NAME,
        $visitorId,
        [
            'expires'  => time() + ANALYTICS_COOKIE_LIFETIME,
            'path'     => '/',
            'secure'   => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]
    );
    
    return $visitorId;
}

/**
 * Check if current user is admin
 * 
 * @return bool True if admin, false otherwise
 */
function analytics_is_admin() {
    // Check if admin session exists
    if (defined('ANALYTICS_TRACK_ADMIN') && ANALYTICS_TRACK_ADMIN) {
        return false;
    }
    
    $role = $_SESSION['user_role'] ?? null;
    return in_array($role, ['admin', 'super_admin'], true);
}

/**
 * Check if current request is from a bot
 * 
 * @param string $userAgent The user agent string
 * @return bool True if bot, false otherwise
 */
function analytics_is_bot($userAgent) {
    if (defined('ANALYTICS_TRACK_BOTS') && ANALYTICS_TRACK_BOTS) {
        return false;
    }
    
    if (empty($userAgent)) {
        return true;
    }
    
    $userAgentLower = strtolower($userAgent);
    
    foreach (ANALYTICS_BOT_PATTERNS as $pattern) {
        if (strpos($userAgentLower, $pattern) !== false) {
            return true;
        }
    }
    
    return false;
}

/**
 * Detect device type from user agent
 * 
 * @param string $userAgent The user agent string
 * @return string The device type (desktop, mobile, tablet, unknown)
 */
function analytics_detect_device($userAgent) {
    if (empty($userAgent)) {
        return 'unknown';
    }
    
    $userAgentLower = strtolower($userAgent);
    
    // Check for tablet first
    foreach (ANALYTICS_TABLET_PATTERNS as $pattern) {
        if (strpos($userAgentLower, $pattern) !== false) {
            return 'tablet';
        }
    }
    
    // Check for mobile
    foreach (ANALYTICS_MOBILE_PATTERNS as $pattern) {
        if (strpos($userAgentLower, $pattern) !== false) {
            return 'mobile';
        }
    }
    
    return 'desktop';
}

/**
 * Detect browser from user agent
 * 
 * @param string $userAgent The user agent string
 * @return string The browser (chrome, firefox, safari, edge, opera, unknown)
 */
function analytics_detect_browser($userAgent) {
    if (empty($userAgent)) {
        return 'unknown';
    }
    
    $userAgentLower = strtolower($userAgent);
    
    foreach (ANALYTICS_BROWSER_PATTERNS as $pattern => $browser) {
        if (strpos($userAgentLower, $pattern) !== false) {
            return $browser;
        }
    }
    
    return 'unknown';
}

/**
 * Detect operating system from user agent
 * 
 * @param string $userAgent The user agent string
 * @return string The OS (windows, linux, android, iphone, macos, unknown)
 */
function analytics_detect_os($userAgent) {
    if (empty($userAgent)) {
        return 'unknown';
    }
    
    $userAgentLower = strtolower($userAgent);
    
    foreach (ANALYTICS_OS_PATTERNS as $pattern => $os) {
        if (strpos($userAgentLower, $pattern) !== false) {
            return $os;
        }
    }
    
    return 'unknown';
}

/**
 * Detect traffic source from referrer
 * 
 * @param string $referrer The referrer URL
 * @return string The source (direct, google, facebook, etc.)
 */
function analytics_detect_source($referrer) {
    if (empty($referrer)) {
        return 'direct';
    }
    
    $referrerLower = strtolower($referrer);
    
    foreach (ANALYTICS_SOURCE_PATTERNS as $pattern => $source) {
        if (strpos($referrerLower, $pattern) !== false) {
            return $source;
        }
    }
    
    return 'other';
}

/**
 * Get country information from IP address
 * Note: This is a simplified version. For production, use a proper GeoIP database
 * 
 * @param string $ip The IP address
 * @return array Array with country_code and country_name
 */
function analytics_get_country($ip) {
    $unknown = [
        'country_code' => null,
        'country_name' => null,
        'city' => null,
    ];

    if (empty($ip) || !analytics_validate_ip($ip)) {
        return $unknown;
    }

    // Skip private/reserved IPs (localhost, LAN, etc.)
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return $unknown;
    }

    $cacheKey = 'analytics_geo_' . md5($ip);
    if (isset($_SESSION[$cacheKey]) && is_array($_SESSION[$cacheKey])) {
        return $_SESSION[$cacheKey];
    }

    $context = stream_context_create([
        'http' => [
            'timeout' => 2,
            'header'  => "User-Agent: ElsawyAnalytics/1.0\r\n",
        ],
    ]);

    $url = 'http://ip-api.com/json/' . urlencode($ip) . '?fields=status,country,countryCode,city';
    $response = @file_get_contents($url, false, $context);

    if ($response !== false) {
        $data = json_decode($response, true);
        if (($data['status'] ?? '') === 'success') {
            $result = [
                'country_code' => !empty($data['countryCode']) ? strtoupper($data['countryCode']) : null,
                'country_name' => $data['country'] ?? null,
                'city' => $data['city'] ?? null,
            ];
            $_SESSION[$cacheKey] = $result;
            return $result;
        }
    }

    return $unknown;
}

/**
 * Get current page URL
 * 
 * @return string The current page URL
 */
function analytics_get_page_url() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $path = $_SERVER['REQUEST_URI'] ?? '';
    
    return $protocol . '://' . $host . $path;
}

/**
 * Get current page title
 * 
 * @return string The page title
 */
function analytics_get_page_title() {
    // Try to get title from global variable if set
    if (isset($GLOBALS['page_title'])) {
        return $GLOBALS['page_title'];
    }
    
    // Return URL path as fallback
    return parse_url(analytics_get_page_url(), PHP_URL_PATH);
}

/**
 * Get referrer URL
 * 
 * @return string The referrer URL
 */
function analytics_get_referrer() {
    return $_SERVER['HTTP_REFERER'] ?? '';
}

/**
 * Get session ID
 * 
 * @return string The session ID
 */
function analytics_get_session_id() {
    return session_id();
}
