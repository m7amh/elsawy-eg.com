<?php
/**
 * ==========================================================
 * Session — Secure Session Handler
 * ==========================================================
 */

class Session
{
    /**
     * Start a secure session
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Secure session settings
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_samesite', 'Strict');

            session_name('ELSAWY_SESSION');
            session_start();

            // Regenerate session ID periodically
            if (!isset($_SESSION['_created'])) {
                $_SESSION['_created'] = time();
            } elseif (time() - $_SESSION['_created'] > 1800) {
                session_regenerate_id(true);
                $_SESSION['_created'] = time();
            }

            // Bind session to user agent for security (disabled for debugging)
            // $fingerprint = md5(($_SERVER['HTTP_USER_AGENT'] ?? '') . 'elsawy_salt_2024');
            // if (!isset($_SESSION['_fingerprint'])) {
            //     $_SESSION['_fingerprint'] = $fingerprint;
            // } elseif ($_SESSION['_fingerprint'] !== $fingerprint) {
            //     self::destroy();
            //     self::start();
            // }
        }
    }

    /**
     * Set a session value
     */
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get a session value
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if a session key exists
     */
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove a session value
     */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Set flash message (one-time display)
     */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][$type] = $message;
    }

    /**
     * Get and clear flash message
     */
    public static function getFlash(string $type): ?string
    {
        $message = $_SESSION['_flash'][$type] ?? null;
        unset($_SESSION['_flash'][$type]);
        return $message;
    }

    /**
     * Get all flash messages and clear them
     */
    public static function getAllFlash(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }

    /**
     * Destroy session completely
     */
    public static function destroy(): void
    {
        // Unset all session variables
        $_SESSION = [];
        
        // Delete the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_unset();
        session_destroy();
    }

    /**
     * Check if user is authenticated
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get logged-in user ID
     */
    public static function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get logged-in user role
     */
    public static function userRole(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }
}
