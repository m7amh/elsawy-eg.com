<?php
/**
 * ==========================================================
 * Cache — File-based Caching
 * ==========================================================
 */

class Cache
{
    private static string $cacheDir = '';

    private static function getCacheDir(): string
    {
        if (self::$cacheDir === '') {
            self::$cacheDir = STORAGE_PATH . '/cache';
            if (!is_dir(self::$cacheDir)) {
                mkdir(self::$cacheDir, 0755, true);
            }
        }
        return self::$cacheDir;
    }

    /**
     * Get cached value
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $file = self::getCacheDir() . '/' . md5($key) . '.cache';

        if (!file_exists($file)) return $default;

        $data = json_decode(file_get_contents($file), true);

        if (!$data || (isset($data['expires']) && time() > $data['expires'])) {
            unlink($file);
            return $default;
        }

        return $data['value'] ?? $default;
    }

    /**
     * Set cached value
     */
    public static function set(string $key, mixed $value, int $ttl = 3600): void
    {
        $file = self::getCacheDir() . '/' . md5($key) . '.cache';
        $data = [
            'key'     => $key,
            'value'   => $value,
            'expires' => time() + $ttl,
        ];
        file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    /**
     * Check if cache exists and is valid
     */
    public static function has(string $key): bool
    {
        return self::get($key) !== null;
    }

    /**
     * Delete cached value
     */
    public static function delete(string $key): void
    {
        $file = self::getCacheDir() . '/' . md5($key) . '.cache';
        if (file_exists($file)) unlink($file);
    }

    /**
     * Clear all cache
     */
    public static function clear(): void
    {
        $files = glob(self::getCacheDir() . '/*.cache');
        if ($files) {
            foreach ($files as $file) {
                unlink($file);
            }
        }
    }

    /**
     * Remember — get from cache or execute callback and cache result
     */
    public static function remember(string $key, int $ttl, callable $callback): mixed
    {
        $value = self::get($key);
        if ($value !== null) return $value;

        $value = $callback();
        self::set($key, $value, $ttl);
        return $value;
    }
}
