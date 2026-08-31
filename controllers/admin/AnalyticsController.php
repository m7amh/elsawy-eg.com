<?php
/**
 * Admin Analytics Controller
 * 
 * Description: Controller for the admin analytics dashboard.
 * Handles displaying analytics data and charts in the admin panel.
 */

class AnalyticsController extends Controller
{
    public function index(): void
    {
        $this->requireAnalyticsViewer();

        try {
            // Check if analytics files exist
            $helperPath = ROOT_PATH . '/analytics/helper.php';
            if (!file_exists($helperPath)) {
                $_SESSION['error'] = 'Analytics files not found. Please upload the analytics folder.';
                Router::redirect('admin/dashboard');
                return;
            }

            // Load analytics helper
            require_once $helperPath;
            
            $analytics = analytics_helper();

            // Check if analytics tables exist
            $tableExists = Database::fetch("SHOW TABLES LIKE 'analytics_visitors'");
            
            if (!$tableExists) {
                $_SESSION['error'] = 'Analytics tables not found. Please import the SQL file: database/analytics_tables.sql';
                Router::redirect('admin/dashboard');
                return;
            }

            // Get dashboard summary data
            $data = $analytics->getDashboardSummary();

            // Get filter parameters
            $filters = [
                'date_from' => $_GET['date_from'] ?? '',
                'date_to' => $_GET['date_to'] ?? '',
                'country' => $_GET['country'] ?? '',
                'page' => $_GET['page'] ?? '',
                'ip' => $_GET['ip'] ?? '',
                'browser' => $_GET['browser'] ?? ''
            ];

            // Get pagination parameters
            $page = max(1, (int)($_GET['page'] ?? 1));
            $limit = 50;
            $offset = ($page - 1) * $limit;

            // Get filtered visits
            $filteredVisits = $analytics->getFilteredVisits($filters, $limit, $offset);
            $totalFilteredVisits = $analytics->getFilteredVisitsCount($filters);
            $totalPages = ceil($totalFilteredVisits / $limit);

            // Get filter options
            $countriesList = $analytics->getCountriesList();
            $browsersList = $analytics->getBrowsersList();

            $this->render('admin/analytics/index', [
                'data' => $data,
                'filters' => $filters,
                'filteredVisits' => $filteredVisits,
                'totalFilteredVisits' => $totalFilteredVisits,
                'totalPages' => $totalPages,
                'currentPage' => $page,
                'countriesList' => $countriesList,
                'browsersList' => $browsersList
            ], 'admin');
        } catch (Throwable $e) {
            // Log error for debugging
            error_log('Analytics Error: ' . $e->getMessage());
            error_log('Analytics Trace: ' . $e->getTraceAsString());
            
            // Handle error gracefully - show error message
            $_SESSION['error'] = 'Analytics error: ' . $e->getMessage();
            Router::redirect('admin/dashboard');
        }
    }

    public function charts(): void
    {
        $this->requireAnalyticsViewer();

        // Set JSON header
        header('Content-Type: application/json');

        // Load analytics helper
        require_once ROOT_PATH . '/analytics/helper.php';
        $analytics = analytics_helper();

        // Get chart type parameter
        $chartType = $_GET['chart'] ?? '';
        $days = max(1, min(365, (int)($_GET['days'] ?? 30)));

        // Initialize response
        $response = [
            'success' => false,
            'data' => null,
            'error' => null
        ];

        try {
            switch ($chartType) {
                case 'visits':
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
                    $devices = $analytics->getDeviceStats();
                    $response['success'] = true;
                    $response['data'] = [
                        'labels' => array_column($devices, 'device_type'),
                        'values' => array_column($devices, 'visit_count')
                    ];
                    break;

                case 'browsers':
                    $browsers = $analytics->getBrowserStats();
                    $response['success'] = true;
                    $response['data'] = [
                        'labels' => array_column($browsers, 'browser'),
                        'values' => array_column($browsers, 'visit_count')
                    ];
                    break;

                case 'os':
                    $os = $analytics->getOsStats();
                    $response['success'] = true;
                    $response['data'] = [
                        'labels' => array_column($os, 'os'),
                        'values' => array_column($os, 'visit_count')
                    ];
                    break;

                case 'sources':
                    $sources = $analytics->getSourceStats();
                    $response['success'] = true;
                    $response['data'] = [
                        'labels' => array_column($sources, 'source'),
                        'values' => array_column($sources, 'visit_count')
                    ];
                    break;

                case 'hourly':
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
                    $response['error'] = 'Invalid chart type';
            }
        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }

        echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
