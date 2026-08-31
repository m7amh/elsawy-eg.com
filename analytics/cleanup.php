<?php
/**
 * Analytics Cleanup Script
 *
 * Run via cron every minute:
 * * * * * * C:\xampp\php\php.exe C:\xampp\htdocs\elsawy-eg.com\analytics\cleanup.php
 */

if (php_sapi_name() !== 'cli') {
    die('This script can only be run from command line.');
}

define('ROOT_PATH', dirname(__DIR__));
require_once ROOT_PATH . '/core/Database.php';

$dbConfig = require ROOT_PATH . '/config/database.php';
Database::init($dbConfig);

try {
    echo 'Analytics Cleanup Script - Started at ' . date('Y-m-d H:i:s') . "\n";

    echo "Cleaning old online visitors...\n";
    Database::execute(
        'DELETE FROM analytics_online_visitors WHERE last_activity < DATE_SUB(NOW(), INTERVAL 5 MINUTE)'
    );
    echo "✓ Old online visitors cleaned\n";

    echo "Updating daily statistics...\n";
    Database::execute(
        'INSERT INTO analytics_daily_stats (stat_date, visits, unique_visitors, page_views)
         SELECT CURDATE(), COUNT(DISTINCT visitor_id), COUNT(DISTINCT visitor_id), COUNT(*)
         FROM analytics_visits
         WHERE DATE(created_at) = CURDATE()
         ON DUPLICATE KEY UPDATE
             visits = VALUES(visits),
             unique_visitors = VALUES(unique_visitors),
             page_views = VALUES(page_views)'
    );
    echo "✓ Daily statistics updated\n";

    echo 'Analytics Cleanup Script - Completed at ' . date('Y-m-d H:i:s') . "\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    exit(1);
}
