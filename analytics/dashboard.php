<?php
/**
 * Analytics Dashboard
 * 
 * Description: Professional analytics dashboard with statistics, charts, and data tables.
 * This file provides a complete admin dashboard for viewing analytics data with
 * modern design using Bootstrap 5, Chart.js, and FontAwesome.
 * 
 * Usage: This file should be integrated into the admin panel as a view or standalone page.
 * It requires the helper.php file to be loaded first.
 */

// Prevent direct access
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

// Load analytics configuration and helper
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helper.php';

// Get analytics helper instance
$analytics = analytics_helper();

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
$limit = ANALYTICS_RESULTS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Get filtered visits
$filteredVisits = $analytics->getFilteredVisits($filters, $limit, $offset);
$totalFilteredVisits = $analytics->getFilteredVisitsCount($filters);
$totalPages = ceil($totalFilteredVisits / $limit);

// Get filter options
$countriesList = $analytics->getCountriesList();
$browsersList = $analytics->getBrowsersList();

// Format numbers for display
function formatNumber($number)
{
    if ($number >= 1000000) {
        return number_format($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return number_format($number / 1000, 1) . 'K';
    }
    return number_format($number);
}

// Format date for display
function formatDate($date)
{
    if (empty($date)) return '-';
    return date('M d, Y H:i', strtotime($date));
}

// Calculate growth percentage
function calculateGrowth($current, $previous)
{
    if ($previous == 0) return $current > 0 ? '+100%' : '0%';
    $growth = (($current - $previous) / $previous) * 100;
    return ($growth >= 0 ? '+' : '') . number_format($growth, 1) . '%';
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --accent-primary: #3b82f6;
            --accent-secondary: #8b5cf6;
            --accent-success: #10b981;
            --accent-warning: #f59e0b;
            --accent-danger: #ef4444;
            --card-border: #334155;
        }
        
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background-color: var(--bg-tertiary);
            border-bottom: 1px solid var(--card-border);
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
            border: 1px solid var(--card-border);
            border-radius: 12px;
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.primary { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .stat-icon.secondary { background: rgba(139, 92, 246, 0.2); color: #8b5cf6; }
        .stat-icon.success { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        .stat-icon.warning { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .stat-icon.danger { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .stat-icon.info { background: rgba(6, 182, 212, 0.2); color: #06b6d4; }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
        }
        
        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .stat-change {
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        .stat-change.positive { color: var(--accent-success); }
        .stat-change.negative { color: var(--accent-danger); }
        
        .table {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
        }
        
        .table thead th {
            background-color: var(--bg-tertiary);
            border-color: var(--card-border);
            color: var(--text-primary);
        }
        
        .table tbody td {
            border-color: var(--card-border);
        }
        
        .table tbody tr:hover {
            background-color: var(--bg-tertiary);
        }
        
        .form-control, .form-select {
            background-color: var(--bg-tertiary);
            border: 1px solid var(--card-border);
            color: var(--text-primary);
        }
        
        .form-control:focus, .form-select:focus {
            background-color: var(--bg-tertiary);
            border-color: var(--accent-primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
        
        .btn-primary {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
        }
        
        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        .page-link {
            background-color: var(--bg-tertiary);
            border-color: var(--card-border);
            color: var(--text-primary);
        }
        
        .page-link:hover {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
            color: white;
        }
        
        .page-item.active .page-link {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
        }
        
        .badge {
            padding: 0.35em 0.65em;
            font-weight: 500;
        }
        
        .badge-primary { background-color: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .badge-success { background-color: rgba(16, 185, 129, 0.2); color: #10b981; }
        .badge-warning { background-color: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .badge-danger { background-color: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .badge-info { background-color: rgba(6, 182, 212, 0.2); color: #06b6d4; }
        
        .navbar {
            background-color: var(--bg-secondary);
            border-bottom: 1px solid var(--card-border);
        }
        
        .navbar-brand {
            color: var(--text-primary);
            font-weight: 700;
        }
        
        .nav-link {
            color: var(--text-secondary);
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--text-primary);
        }
        
        .sidebar {
            background-color: var(--bg-secondary);
            border-right: 1px solid var(--card-border);
            min-height: calc(100vh - 56px);
        }
        
        .sidebar .nav-link {
            color: var(--text-secondary);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin: 0.25rem 0.5rem;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--bg-tertiary);
            color: var(--text-primary);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-chart-line me-2"></i>Analytics Dashboard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#reports">
                            <i class="fas fa-file-alt me-1"></i> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#settings">
                            <i class="fas fa-cog me-1"></i> Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar py-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#overview">
                            <i class="fas fa-tachometer-alt"></i> Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#visitors">
                            <i class="fas fa-users"></i> Visitors
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pages">
                            <i class="fas fa-file"></i> Pages
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#countries">
                            <i class="fas fa-globe"></i> Countries
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#devices">
                            <i class="fas fa-laptop"></i> Devices
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#browsers">
                            <i class="fas fa-browser"></i> Browsers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#sources">
                            <i class="fas fa-link"></i> Sources
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#realtime">
                            <i class="fas fa-clock"></i> Real-time
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 py-4">
                <!-- Statistics Cards -->
                <div class="row mb-4" id="overview">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Total Visitors</div>
                                    <div class="stat-value"><?= formatNumber($data['total_visitors']) ?></div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        <?= calculateGrowth($data['today_visits'], $data['yesterday_visits']) ?>
                                    </div>
                                </div>
                                <div class="stat-icon primary">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Total Visits</div>
                                    <div class="stat-value"><?= formatNumber($data['total_visits']) ?></div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-arrow-up me-1"></i>
                                        <?= calculateGrowth($data['today_visits'], $data['yesterday_visits']) ?>
                                    </div>
                                </div>
                                <div class="stat-icon secondary">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Today's Visits</div>
                                    <div class="stat-value"><?= formatNumber($data['today_visits']) ?></div>
                                    <div class="stat-change <?= $data['today_visits'] >= $data['yesterday_visits'] ? 'positive' : 'negative' ?>">
                                        <i class="fas fa-<?= $data['today_visits'] >= $data['yesterday_visits'] ? 'arrow-up' : 'arrow-down' ?> me-1"></i>
                                        <?= calculateGrowth($data['today_visits'], $data['yesterday_visits']) ?>
                                    </div>
                                </div>
                                <div class="stat-icon success">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Online Visitors</div>
                                    <div class="stat-value"><?= formatNumber($data['online_visitors']) ?></div>
                                    <div class="stat-change positive">
                                        <i class="fas fa-circle me-1" style="font-size: 0.5rem; color: #10b981;"></i>
                                        Live
                                    </div>
                                </div>
                                <div class="stat-icon info">
                                    <i class="fas fa-wifi"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Stats Row -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">This Week</div>
                                    <div class="stat-value"><?= formatNumber($data['week_visits']) ?></div>
                                </div>
                                <div class="stat-icon warning">
                                    <i class="fas fa-calendar-week"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">This Month</div>
                                    <div class="stat-value"><?= formatNumber($data['month_visits']) ?></div>
                                </div>
                                <div class="stat-icon danger">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">This Year</div>
                                    <div class="stat-value"><?= formatNumber($data['year_visits']) ?></div>
                                </div>
                                <div class="stat-icon primary">
                                    <i class="fas fa-calendar"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-label">Last Visit</div>
                                    <div class="stat-value" style="font-size: 1rem;"><?= formatDate($data['last_visit']) ?></div>
                                </div>
                                <div class="stat-icon secondary">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row mb-4">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-chart-area me-2"></i>Visits Last 30 Days</span>
                                <span class="badge badge-primary">Chart</span>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="visitsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-globe me-2"></i>Visitors by Country</span>
                                <span class="badge badge-success">Chart</span>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="countriesChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Second Charts Row -->
                <div class="row mb-4">
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-laptop me-2"></i>Visitors by Device</span>
                                <span class="badge badge-warning">Chart</span>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="devicesChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-link me-2"></i>Traffic Sources</span>
                                <span class="badge badge-danger">Chart</span>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="sourcesChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-filter me-2"></i>Filter Visits
                            </div>
                            <div class="card-body">
                                <form method="GET" action="">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Date From</label>
                                            <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from']) ?>" class="form-control">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Date To</label>
                                            <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to']) ?>" class="form-control">
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label class="form-label">Country</label>
                                            <select name="country" class="form-select">
                                                <option value="">All Countries</option>
                                                <?php foreach ($countriesList as $country): ?>
                                                    <option value="<?= htmlspecialchars($country['country_code']) ?>" <?= $filters['country'] === $country['country_code'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($country['country_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label class="form-label">Browser</label>
                                            <select name="browser" class="form-select">
                                                <option value="">All Browsers</option>
                                                <?php foreach ($browsersList as $browser): ?>
                                                    <option value="<?= htmlspecialchars($browser['browser']) ?>" <?= $filters['browser'] === $browser['browser'] ? 'selected' : '' ?>>
                                                        <?= ucfirst(htmlspecialchars($browser['browser'])) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-search me-1"></i> Filter
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Page URL</label>
                                            <input type="text" name="page" value="<?= htmlspecialchars($filters['page']) ?>" class="form-control" placeholder="Search page URL...">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">IP Address</label>
                                            <input type="text" name="ip" value="<?= htmlspecialchars($filters['ip']) ?>" class="form-control" placeholder="Search IP address...">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">&nbsp;</label>
                                            <a href="?" class="btn btn-outline-secondary w-100">
                                                <i class="fas fa-times me-1"></i> Clear Filters
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Pages Table -->
                <div class="row mb-4" id="pages">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-file me-2"></i>Top Pages</span>
                                <span class="badge badge-info">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Page URL</th>
                                                <th>Page Title</th>
                                                <th>Visits</th>
                                                <th>Unique Visitors</th>
                                                <th>Last Visit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['top_pages'] as $page): ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?= htmlspecialchars($page['page_url']) ?>" target="_blank" class="text-decoration-none">
                                                            <?= htmlspecialchars(substr($page['page_url'], 0, 50)) ?>
                                                            <?= strlen($page['page_url']) > 50 ? '...' : '' ?>
                                                        </a>
                                                    </td>
                                                    <td><?= htmlspecialchars($page['page_title'] ?? '-') ?></td>
                                                    <td><span class="badge badge-primary"><?= formatNumber($page['visit_count']) ?></span></td>
                                                    <td><span class="badge badge-success"><?= formatNumber($page['unique_visitors']) ?></span></td>
                                                    <td><?= formatDate($page['last_visit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Countries Table -->
                <div class="row mb-4" id="countries">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-globe me-2"></i>Top Countries</span>
                                <span class="badge badge-success">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Country</th>
                                                <th>Code</th>
                                                <th>Visits</th>
                                                <th>Unique Visitors</th>
                                                <th>Last Visit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['top_countries'] as $country): ?>
                                                <tr>
                                                    <td>
                                                        <i class="fas fa-globe me-2"></i>
                                                        <?= htmlspecialchars($country['country_name'] ?? 'Unknown') ?>
                                                    </td>
                                                    <td><span class="badge badge-secondary"><?= strtoupper(htmlspecialchars($country['country_code'] ?? 'N/A')) ?></span></td>
                                                    <td><span class="badge badge-primary"><?= formatNumber($country['visit_count']) ?></span></td>
                                                    <td><span class="badge badge-success"><?= formatNumber($country['unique_visitors']) ?></span></td>
                                                    <td><?= formatDate($country['last_visit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Device Stats Table -->
                <div class="row mb-4" id="devices">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-laptop me-2"></i>Device Statistics</span>
                                <span class="badge badge-warning">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Device Type</th>
                                                <th>Visits</th>
                                                <th>Unique Visitors</th>
                                                <th>Last Visit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['device_stats'] as $device): ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                        $icon = 'question-circle';
                                                        switch ($device['device_type']) {
                                                            case 'desktop': $icon = 'desktop'; break;
                                                            case 'mobile': $icon = 'mobile-alt'; break;
                                                            case 'tablet': $icon = 'tablet-alt'; break;
                                                        }
                                                        ?>
                                                        <i class="fas fa-<?= $icon ?> me-2"></i>
                                                        <?= ucfirst(htmlspecialchars($device['device_type'])) ?>
                                                    </td>
                                                    <td><span class="badge badge-primary"><?= formatNumber($device['visit_count']) ?></span></td>
                                                    <td><span class="badge badge-success"><?= formatNumber($device['unique_visitors']) ?></span></td>
                                                    <td><?= formatDate($device['last_visit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Browser Stats Table -->
                <div class="row mb-4" id="browsers">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-browser me-2"></i>Browser Statistics</span>
                                <span class="badge badge-info">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Browser</th>
                                                <th>Visits</th>
                                                <th>Unique Visitors</th>
                                                <th>Last Visit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['browser_stats'] as $browser): ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                        $icon = 'question-circle';
                                                        switch ($browser['browser']) {
                                                            case 'chrome': $icon = 'chrome'; break;
                                                            case 'firefox': $icon = 'firefox'; break;
                                                            case 'safari': $icon = 'safari'; break;
                                                            case 'edge': $icon = 'edge'; break;
                                                            case 'opera': $icon = 'opera'; break;
                                                        }
                                                        ?>
                                                        <i class="fab fa-<?= $icon ?> me-2"></i>
                                                        <?= ucfirst(htmlspecialchars($browser['browser'])) ?>
                                                    </td>
                                                    <td><span class="badge badge-primary"><?= formatNumber($browser['visit_count']) ?></span></td>
                                                    <td><span class="badge badge-success"><?= formatNumber($browser['unique_visitors']) ?></span></td>
                                                    <td><?= formatDate($browser['last_visit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- OS Stats Table -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-cog me-2"></i>Operating System Statistics</span>
                                <span class="badge badge-secondary">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Operating System</th>
                                                <th>Visits</th>
                                                <th>Unique Visitors</th>
                                                <th>Last Visit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['os_stats'] as $os): ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                        $icon = 'question-circle';
                                                        switch ($os['os']) {
                                                            case 'windows': $icon = 'windows'; break;
                                                            case 'linux': $icon = 'linux'; break;
                                                            case 'android': $icon = 'android'; break;
                                                            case 'iphone': $icon = 'apple'; break;
                                                            case 'macos': $icon = 'apple'; break;
                                                        }
                                                        ?>
                                                        <i class="fab fa-<?= $icon ?> me-2"></i>
                                                        <?= ucfirst(htmlspecialchars($os['os'])) ?>
                                                    </td>
                                                    <td><span class="badge badge-primary"><?= formatNumber($os['visit_count']) ?></span></td>
                                                    <td><span class="badge badge-success"><?= formatNumber($os['unique_visitors']) ?></span></td>
                                                    <td><?= formatDate($os['last_visit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Source Stats Table -->
                <div class="row mb-4" id="sources">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-link me-2"></i>Traffic Sources</span>
                                <span class="badge badge-danger">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Source</th>
                                                <th>Visits</th>
                                                <th>Unique Visitors</th>
                                                <th>Last Visit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data['source_stats'] as $source): ?>
                                                <tr>
                                                    <td>
                                                        <?php
                                                        $icon = 'globe';
                                                        switch ($source['source']) {
                                                            case 'google': $icon = 'google'; break;
                                                            case 'facebook': $icon = 'facebook'; break;
                                                            case 'instagram': $icon = 'instagram'; break;
                                                            case 'twitter': $icon = 'twitter'; break;
                                                            case 'tiktok': $icon = 'tiktok'; break;
                                                            case 'whatsapp': $icon = 'whatsapp'; break;
                                                            case 'bing': $icon = 'microsoft'; break;
                                                            case 'yahoo': $icon = 'yahoo'; break;
                                                            case 'direct': $icon = 'user'; break;
                                                        }
                                                        ?>
                                                        <i class="fas fa-<?= $icon ?> me-2"></i>
                                                        <?= ucfirst(htmlspecialchars($source['source'])) ?>
                                                    </td>
                                                    <td><span class="badge badge-primary"><?= formatNumber($source['visit_count']) ?></span></td>
                                                    <td><span class="badge badge-success"><?= formatNumber($source['unique_visitors']) ?></span></td>
                                                    <td><?= formatDate($source['last_visit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtered Visits Table -->
                <div class="row mb-4" id="realtime">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-list me-2"></i>Recent Visits (<?= $totalFilteredVisits ?> total)</span>
                                <span class="badge badge-info">Table</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Page URL</th>
                                                <th>IP Address</th>
                                                <th>Country</th>
                                                <th>Device</th>
                                                <th>Browser</th>
                                                <th>Source</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($filteredVisits as $visit): ?>
                                                <tr>
                                                    <td><?= formatDate($visit['created_at']) ?></td>
                                                    <td>
                                                        <a href="<?= htmlspecialchars($visit['page_url']) ?>" target="_blank" class="text-decoration-none">
                                                            <?= htmlspecialchars(substr($visit['page_url'], 0, 40)) ?>
                                                            <?= strlen($visit['page_url']) > 40 ? '...' : '' ?>
                                                        </a>
                                                    </td>
                                                    <td><?= htmlspecialchars($visit['ip_address']) ?></td>
                                                    <td><?= htmlspecialchars($visit['country_name'] ?? 'Unknown') ?></td>
                                                    <td><span class="badge badge-secondary"><?= ucfirst(htmlspecialchars($visit['device_type'])) ?></span></td>
                                                    <td><span class="badge badge-info"><?= ucfirst(htmlspecialchars($visit['browser'])) ?></span></td>
                                                    <td><span class="badge badge-warning"><?= ucfirst(htmlspecialchars($visit['source'])) ?></span></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination -->
                                <?php if ($totalPages > 1): ?>
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination justify-content-center">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?= $page - 1 ?>&<?= http_build_query($filters) ?>">Previous</a>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                                <?php if ($i == $page): ?>
                                                    <li class="page-item active">
                                                        <span class="page-link"><?= $i ?></span>
                                                    </li>
                                                <?php elseif ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                                    <li class="page-item">
                                                        <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query($filters) ?>"><?= $i ?></a>
                                                    </li>
                                                <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                                    <li class="page-item disabled">
                                                        <span class="page-link">...</span>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                            
                                            <?php if ($page < $totalPages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?= $page + 1 ?>&<?= http_build_query($filters) ?>">Next</a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Chart.js Configuration -->
    <script>
        // Chart.js global defaults
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = '#334155';
        
        // Visits Chart (Line)
        const visitsCtx = document.getElementById('visitsChart').getContext('2d');
        const visitsData = <?= json_encode($data['daily_visits']) ?>;
        const visitsLabels = visitsData.map(d => d.date);
        const visitsValues = visitsData.map(d => d.visits);
        const uniqueVisitorsValues = visitsData.map(d => d.unique_visitors);
        
        new Chart(visitsCtx, {
            type: 'line',
            data: {
                labels: visitsLabels,
                datasets: [{
                    label: 'Total Visits',
                    data: visitsValues,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Unique Visitors',
                    data: uniqueVisitorsValues,
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Countries Chart (Doughnut)
        const countriesCtx = document.getElementById('countriesChart').getContext('2d');
        const countriesData = <?= json_encode($data['top_countries']) ?>;
        const countryLabels = countriesData.map(c => c.country_name || 'Unknown');
        const countryValues = countriesData.map(c => c.visit_count);
        const countryColors = ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#6366f1'];
        
        new Chart(countriesCtx, {
            type: 'doughnut',
            data: {
                labels: countryLabels,
                datasets: [{
                    data: countryValues,
                    backgroundColor: countryColors,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    }
                }
            }
        });
        
        // Devices Chart (Pie)
        const devicesCtx = document.getElementById('devicesChart').getContext('2d');
        const devicesData = <?= json_encode($data['device_stats']) ?>;
        const deviceLabels = devicesData.map(d => d.device_type);
        const deviceValues = devicesData.map(d => d.visit_count);
        const deviceColors = ['#3b82f6', '#10b981', '#f59e0b', '#6b7280'];
        
        new Chart(devicesCtx, {
            type: 'pie',
            data: {
                labels: deviceLabels,
                datasets: [{
                    data: deviceValues,
                    backgroundColor: deviceColors,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    }
                }
            }
        });
        
        // Sources Chart (Bar)
        const sourcesCtx = document.getElementById('sourcesChart').getContext('2d');
        const sourcesData = <?= json_encode($data['source_stats']) ?>;
        const sourceLabels = sourcesData.map(s => s.source);
        const sourceValues = sourcesData.map(s => s.visit_count);
        
        new Chart(sourcesCtx, {
            type: 'bar',
            data: {
                labels: sourceLabels,
                datasets: [{
                    label: 'Visits',
                    data: sourceValues,
                    backgroundColor: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#6366f1'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Auto-refresh online visitors every 30 seconds
        setInterval(function() {
            // You can add AJAX call here to refresh online visitors count
            // For now, this is a placeholder
        }, 30000);
    </script>
</body>
</html>
