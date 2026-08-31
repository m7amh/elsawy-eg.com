<?php
/**
 * ==========================================================
 * Database Configuration
 * ==========================================================
 */

// Detect environment
$isProduction = isset($_SERVER['HTTP_HOST']) && 
                ($_SERVER['HTTP_HOST'] !== 'localhost' && 
                 $_SERVER['HTTP_HOST'] !== '127.0.0.1');

if ($isProduction) {
    // Production (Hostinger)
    return [
        'host'     => 'localhost',
        'port'     => 3306,
        'database' => 'u947864929_AlSawy',
        'username' => 'u947864929_AlSawy',
        'password' => 'gfwh,d12A',  // Hostinger database password
        'charset'  => 'utf8mb4',
        'collation'=> 'utf8mb4_unicode_ci',
        'options'  => [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ],
    ];
} else {
    // Local Development
    return [
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'database' => 'elsawy_eg',
        'username' => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
        'collation'=> 'utf8mb4_unicode_ci',
        'options'  => [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ],
    ];
}
