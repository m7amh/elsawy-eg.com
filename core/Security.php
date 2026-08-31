<?php
/**
 * ==========================================================
 * Security — CSRF, XSS, Rate Limiting
 * ==========================================================
 */

class Security
{
    /**
     * Initialize security measures
     */
    public static function init(): void
    {
        // Generate CSRF token if not exists
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
    }

    /**
     * Get CSRF token
     */
    public static function csrfToken(): string
    {
        return Session::get('csrf_token', '');
    }

    /**
     * Generate CSRF hidden input field
     */
    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . self::csrfToken() . '">';
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCsrf(?string $token = null): bool
    {
        $token = $token ?? ($_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return hash_equals(self::csrfToken(), $token);
    }

    /**
     * Sanitize output to prevent XSS
     */
    public static function escape(mixed $value): string
    {
        if ($value === null) return '';
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Alias for escape
     */
    public static function e(mixed $value): string
    {
        return self::escape($value);
    }

    /**
     * Sanitize input string
     */
    public static function sanitize(string $input): string
    {
        $input = trim($input);
        $input = stripslashes($input);
        return htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Sanitize email
     */
    public static function sanitizeEmail(string $email): string
    {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    }

    /**
     * Sanitize integer
     */
    public static function sanitizeInt(mixed $value): int
    {
        return (int)filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    /**
     * Sanitize float
     */
    public static function sanitizeFloat(mixed $value): float
    {
        return (float)filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    /**
     * Rate limiting — check if action is allowed
     */
    public static function rateLimit(string $action, int $maxAttempts = 10, int $windowSeconds = 60): bool
    {
        $ip = self::getClientIp();
        $key = md5($action . $ip);
        $file = STORAGE_PATH . '/cache/rate_' . $key . '.json';

        $data = ['count' => 0, 'reset_at' => time() + $windowSeconds];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?: $data;

            // Reset if window has expired
            if (time() > $data['reset_at']) {
                $data = ['count' => 0, 'reset_at' => time() + $windowSeconds];
            }
        }

        $data['count']++;

        // Ensure directory exists
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($file, json_encode($data));

        return $data['count'] <= $maxAttempts;
    }

    /**
     * Get client IP address
     */
    public static function getClientIp(): string
    {
        $headers = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = explode(',', $_SERVER[$header])[0];
                if (filter_var(trim($ip), FILTER_VALIDATE_IP)) {
                    return trim($ip);
                }
            }
        }
        return '0.0.0.0';
    }

    /**
     * Hash password
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost'   => 4,
            'threads'     => 3,
        ]);
    }

    /**
     * Verify password
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Generate a random token
     */
    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    /**
     * Create a slug from a string
     */
    public static function slug(string $text): string
    {
        $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}
