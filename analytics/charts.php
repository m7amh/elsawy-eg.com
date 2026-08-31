<?php
/**
 * Analytics Charts API
 * 
 * Description: API endpoint for retrieving chart data via AJAX.
 * This file provides JSON data for Chart.js charts, allowing real-time updates
 * without reloading the entire dashboard.
 * 
 * Usage: Call this file with a 'chart' parameter to get specific chart data:
 * - chart=visits: Daily visits data
 * - chart=countries: Country statistics
 * - chart=devices: Device statistics
 * - chart=browsers: Browser statistics
 * - chart=sources: Traffic source statistics
 * - chart=os: Operating system statistics
 * - chart=hourly: Hourly visits for today
 * 
 * Example: analytics/charts.php?chart=visits&days=30
 */

// Prevent direct access
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

// Set JSON header
header('Content-Type: application/json');

// Load analytics configuration and helper
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helper.php';

// Get chart type parameter
$chartType = $_GET['chart'] ?? '';
$days = max(1, min(365, (int)($_GET['days'] ?? 30)));

// Get analytics helper instance
$analytics = analytics_helper();

// Initialize response
$response = [
    'success' => false,
    'data' => null,
    'error' => null
];

try {
    switch ($chartType) {
        case 'visits':
            // Get daily visits data
            $dailyVisits = $analytics->getDailyVisits($days);
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_map(function($item) {
                    return date('M d', strtotime($item['date']));
                }, $dailyVisits),
                'visits' => array_column($dailyVisits, 'visits'),
                'unique_visitors' => array_column($dailyVisits, 'unique_visitors')
            ];
            break;
            
        case 'countries':
            // Get country statistics
            $countries = $analytics->getTopCountries(10);
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_map(function($item) {
                    return $item['country_name'] ?? 'Unknown';
                }, $countries),
                'values' => array_column($countries, 'visit_count')
            ];
            break;
            
        case 'devices':
            // Get device statistics
            $devices = $analytics->getDeviceStats();
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_column($devices, 'device_type'),
                'values' => array_column($devices, 'visit_count')
            ];
            break;
            
        case 'browsers':
            // Get browser statistics
            $browsers = $analytics->getBrowserStats();
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_column($browsers, 'browser'),
                'values' => array_column($browsers, 'visit_count')
            ];
            break;
            
        case 'os':
            // Get operating system statistics
            $os = $analytics->getOsStats();
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_column($os, 'os'),
                'values' => array_column($os, 'visit_count')
            ];
            break;
            
        case 'sources':
            // Get traffic source statistics
            $sources = $analytics->getSourceStats();
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_column($sources, 'source'),
                'values' => array_column($sources, 'visit_count')
            ];
            break;
            
        case 'hourly':
            // Get hourly visits for today
            $hourly = $analytics->getHourlyVisits();
            $response['success'] = true;
            $response['data'] = [
                'labels' => array_map(function($item) {
                    return $item['hour'] . ':00';
                }, $hourly),
                'values' => array_column($hourly, 'visits')
            ];
            break;
            
        case 'summary':
            // Get dashboard summary
            $summary = $analytics->getDashboardSummary();
            $response['success'] = true;
            $response['data'] = [
                'total_visitors' => $summary['total_visitors'],
                'total_visits' => $summary['total_visits'],
                'today_visits' => $summary['today_visits'],
                'online_visitors' => $summary['online_visitors'],
                'last_visit' => $summary['last_visit']
            ];
            break;
            
        default:
            $response['error'] = 'Invalid chart type. Valid types: visits, countries, devices, browsers, os, sources, hourly, summary';
    }
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
}

// Return JSON response
echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
