<?php
/**
 * ==========================================================
 * Logger — Error & Activity Logging
 * ==========================================================
 */

class Logger
{
    private static string $logDir = '';

    private static function getLogDir(): string
    {
        if (self::$logDir === '') {
            self::$logDir = STORAGE_PATH . '/logs';
            if (!is_dir(self::$logDir)) {
                mkdir(self::$logDir, 0755, true);
            }
        }
        return self::$logDir;
    }

    /**
     * Log an error
     */
    public static function error(string $message, array $context = []): void
    {
        self::log('ERROR', $message, $context);
    }

    /**
     * Log info
     */
    public static function info(string $message, array $context = []): void
    {
        self::log('INFO', $message, $context);
    }

    /**
     * Log warning
     */
    public static function warning(string $message, array $context = []): void
    {
        self::log('WARNING', $message, $context);
    }

    /**
     * Log a security event
     */
    public static function security(string $message, array $context = []): void
    {
        self::log('SECURITY', $message, $context, 'security.log');
    }

    /**
     * Log admin activity
     */
    public static function activity(string $action, string $details = ''): void
    {
        $userId = Session::userId() ?? 0;
        $ip = Security::getClientIp();
        $message = "User #{$userId} [{$ip}]: {$action}";
        if ($details) $message .= " — {$details}";
        self::log('ACTIVITY', $message, [], 'activity.log');

        // Also store in database if available
        try {
            Database::insert(
                "INSERT INTO activity_logs (user_id, action, details, ip_address, created_at) VALUES (:user_id, :action, :details, :ip, :created_at)",
                [
                    'user_id'    => $userId,
                    'action'     => $action,
                    'details'    => $details,
                    'ip'         => $ip,
                    'created_at' => date('Y-m-d H:i:s'),
                ]
            );
        } catch (\Exception $e) {
            // Silently fail if DB not available
        }
    }

    /**
     * Core log writer
     */
    private static function log(string $level, string $message, array $context = [], string $file = 'app.log'): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';
        $line = "[{$timestamp}] [{$level}] {$message}{$contextStr}" . PHP_EOL;

        $logFile = self::getLogDir() . '/' . $file;
        file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }
}
