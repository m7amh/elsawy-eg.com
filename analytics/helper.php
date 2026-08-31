<?php
/**
 * Analytics Helper Functions
 * 
 * Description: Helper functions for retrieving analytics data and statistics.
 * This file contains functions to get visitor statistics, page stats, device stats,
 * browser stats, and other analytics data from the database.
 * 
 * Usage: Include this file after config.php to access analytics helper functions.
 */

// Make sure config is loaded
require_once __DIR__ . '/config.php';

class AnalyticsHelper
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    /**
     * Execute query and fetch all
     */
    private function fetchAll(string $sql, array $params = []): array
    {
        try {
            return Database::fetchAll($sql, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Execute query and fetch single row
     */
    private function fetch(string $sql, array $params = []): ?array
    {
        try {
            $result = Database::fetch($sql, $params);
            return $result ?: null;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Execute query (insert/update/delete)
     */
    private function execute(string $sql, array $params = []): bool
    {
        try {
            Database::execute($sql, $params);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Get total visitors count
     * 
     * @return int Total number of unique visitors
     */
    public function getTotalVisitors()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visitors WHERE is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get total visits count
     * 
     * @return int Total number of visits
     */
    public function getTotalVisits()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits WHERE is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get today's visits count
     * 
     * @return int Number of visits today
     */
    public function getTodayVisits()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits 
                    WHERE DATE(created_at) = CURDATE() AND is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get yesterday's visits count
     * 
     * @return int Number of visits yesterday
     */
    public function getYesterdayVisits()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits 
                    WHERE DATE(created_at) = DATE_SUB(CURDATE(), INTERVAL 1 DAY) AND is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get this week's visits count
     * 
     * @return int Number of visits this week
     */
    public function getWeekVisits()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits 
                    WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1) AND is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get this month's visits count
     * 
     * @return int Number of visits this month
     */
    public function getMonthVisits()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits 
                    WHERE YEAR(created_at) = YEAR(CURDATE()) 
                    AND MONTH(created_at) = MONTH(CURDATE()) AND is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get this year's visits count
     * 
     * @return int Number of visits this year
     */
    public function getYearVisits()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits 
                    WHERE YEAR(created_at) = YEAR(CURDATE()) AND is_bot = 0";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get online visitors count
     * 
     * @return int Number of currently online visitors
     */
    public function getOnlineVisitors()
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_online_visitors 
                    WHERE last_activity > DATE_SUB(NOW(), INTERVAL 5 MINUTE)";
            $result = $this->fetch($sql);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get last visit timestamp
     * 
     * @return string|null Last visit timestamp or null
     */
    public function getLastVisit()
    {
        try {
            $sql = "SELECT MAX(created_at) as last_visit FROM analytics_visits WHERE is_bot = 0";
            $result = $this->fetch($sql);
            return $result['last_visit'] ?? null;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Get top pages
     * 
     * @param int $limit Number of pages to return
     * @return array Array of top pages
     */
    public function getTopPages($limit = 10)
    {
        try {
            $sql = "SELECT page_url, page_title, visit_count, unique_visitors, last_visit 
                    FROM analytics_page_stats 
                    ORDER BY visit_count DESC 
                    LIMIT :limit";
            return $this->fetchAll($sql, ['limit' => $limit]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get top countries
     * 
     * @param int $limit Number of countries to return
     * @return array Array of top countries
     */
    public function getTopCountries($limit = 10)
    {
        try {
            $sql = "SELECT country_code, country_name, visit_count, unique_visitors, last_visit 
                    FROM analytics_country_stats 
                    WHERE country_code IS NOT NULL 
                    ORDER BY visit_count DESC 
                    LIMIT :limit";
            return $this->fetchAll($sql, ['limit' => $limit]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get device statistics
     * 
     * @return array Array of device statistics
     */
    public function getDeviceStats()
    {
        try {
            $sql = "SELECT device_type, visit_count, unique_visitors 
                    FROM analytics_device_stats 
                    ORDER BY visit_count DESC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get browser statistics
     * 
     * @return array Array of browser statistics
     */
    public function getBrowserStats()
    {
        try {
            $sql = "SELECT browser, visit_count, unique_visitors 
                    FROM analytics_browser_stats 
                    ORDER BY visit_count DESC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get operating system statistics
     * 
     * @return array Array of OS statistics
     */
    public function getOsStats()
    {
        try {
            $sql = "SELECT os, visit_count, unique_visitors 
                    FROM analytics_os_stats 
                    ORDER BY visit_count DESC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get source statistics
     * 
     * @return array Array of source statistics
     */
    public function getSourceStats()
    {
        try {
            $sql = "SELECT source, visit_count, unique_visitors 
                    FROM analytics_source_stats 
                    ORDER BY visit_count DESC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get visits for the last N days
     * 
     * @param int $days Number of days
     * @return array Array of daily visit data
     */
    public function getDailyVisits($days = 30)
    {
        try {
            $sql = "SELECT DATE(created_at) as date, COUNT(*) as visits, COUNT(DISTINCT visitor_id) as unique_visitors 
                    FROM analytics_visits 
                    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :days DAY) AND is_bot = 0 
                    GROUP BY DATE(created_at) 
                    ORDER BY date ASC";
            return $this->fetchAll($sql, ['days' => $days]);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get hourly visits for today
     * 
     * @return array Array of hourly visit data
     */
    public function getHourlyVisits()
    {
        try {
            $sql = "SELECT HOUR(created_at) as hour, COUNT(*) as visits 
                    FROM analytics_visits 
                    WHERE DATE(created_at) = CURDATE() AND is_bot = 0 
                    GROUP BY HOUR(created_at) 
                    ORDER BY hour ASC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get visits with filters
     * 
     * @param array $filters Array of filters (date_from, date_to, country, page, ip, browser)
     * @param int $limit Limit results
     * @param int $offset Offset for pagination
     * @return array Array of filtered visits
     */
    public function getFilteredVisits($filters = [], $limit = 50, $offset = 0)
    {
        try {
            $sql = "SELECT v.*, vis.country_name, vis.city 
                    FROM analytics_visits v 
                    LEFT JOIN analytics_visitors vis ON v.visitor_id = vis.visitor_id 
                    WHERE v.is_bot = 0";
            $params = [];
            
            if (!empty($filters['date_from'])) {
                $sql .= " AND DATE(v.created_at) >= :date_from";
                $params['date_from'] = $filters['date_from'];
            }
            
            if (!empty($filters['date_to'])) {
                $sql .= " AND DATE(v.created_at) <= :date_to";
                $params['date_to'] = $filters['date_to'];
            }
            
            if (!empty($filters['country'])) {
                $sql .= " AND v.country_code = :country";
                $params['country'] = $filters['country'];
            }
            
            if (!empty($filters['page'])) {
                $sql .= " AND v.page_url LIKE :page";
                $params['page'] = '%' . $filters['page'] . '%';
            }
            
            if (!empty($filters['ip'])) {
                $sql .= " AND v.ip_address = :ip";
                $params['ip'] = $filters['ip'];
            }
            
            if (!empty($filters['browser'])) {
                $sql .= " AND v.browser = :browser";
                $params['browser'] = $filters['browser'];
            }
            
            $sql .= " ORDER BY v.created_at DESC LIMIT :limit OFFSET :offset";
            $params['limit'] = $limit;
            $params['offset'] = $offset;
            
            return $this->fetchAll($sql, $params);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get total count of filtered visits
     * 
     * @param array $filters Array of filters
     * @return int Total count
     */
    public function getFilteredVisitsCount($filters = [])
    {
        try {
            $sql = "SELECT COUNT(*) as count FROM analytics_visits WHERE is_bot = 0";
            $params = [];
            
            if (!empty($filters['date_from'])) {
                $sql .= " AND DATE(created_at) >= :date_from";
                $params['date_from'] = $filters['date_from'];
            }
            
            if (!empty($filters['date_to'])) {
                $sql .= " AND DATE(created_at) <= :date_to";
                $params['date_to'] = $filters['date_to'];
            }
            
            if (!empty($filters['country'])) {
                $sql .= " AND country_code = :country";
                $params['country'] = $filters['country'];
            }
            
            if (!empty($filters['page'])) {
                $sql .= " AND page_url LIKE :page";
                $params['page'] = '%' . $filters['page'] . '%';
            }
            
            if (!empty($filters['ip'])) {
                $sql .= " AND ip_address = :ip";
                $params['ip'] = $filters['ip'];
            }
            
            if (!empty($filters['browser'])) {
                $sql .= " AND browser = :browser";
                $params['browser'] = $filters['browser'];
            }
            
            $result = $this->fetch($sql, $params);
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }
    
    /**
     * Get unique countries list
     * 
     * @return array Array of unique countries
     */
    public function getCountriesList()
    {
        try {
            $sql = "SELECT DISTINCT country_code, country_name 
                    FROM analytics_country_stats 
                    WHERE country_code IS NOT NULL 
                    ORDER BY country_name ASC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get unique browsers list
     * 
     * @return array Array of unique browsers
     */
    public function getBrowsersList()
    {
        try {
            $sql = "SELECT DISTINCT browser 
                    FROM analytics_browser_stats 
                    WHERE browser != 'unknown' 
                    ORDER BY browser ASC";
            return $this->fetchAll($sql);
        } catch (Exception $e) {
            return [];
        }
    }
    
    /**
     * Get dashboard summary statistics
     * 
     * @return array Array of summary statistics
     */
    public function getDashboardSummary()
    {
        return [
            'total_visitors' => $this->getTotalVisitors(),
            'total_visits' => $this->getTotalVisits(),
            'today_visits' => $this->getTodayVisits(),
            'yesterday_visits' => $this->getYesterdayVisits(),
            'week_visits' => $this->getWeekVisits(),
            'month_visits' => $this->getMonthVisits(),
            'year_visits' => $this->getYearVisits(),
            'online_visitors' => $this->getOnlineVisitors(),
            'last_visit' => $this->getLastVisit(),
            'top_pages' => $this->getTopPages(5),
            'top_countries' => $this->getTopCountries(5),
            'device_stats' => $this->getDeviceStats(),
            'browser_stats' => $this->getBrowserStats(),
            'os_stats' => $this->getOsStats(),
            'source_stats' => $this->getSourceStats(),
            'daily_visits' => $this->getDailyVisits(30),
            'hourly_visits' => $this->getHourlyVisits(),
        ];
    }
    
    /**
     * Clean old online visitors
     * Removes visitors who haven't been active for more than 5 minutes
     * 
     * @return bool True on success, false on failure
     */
    public function cleanOnlineVisitors()
    {
        try {
            $sql = "DELETE FROM analytics_online_visitors 
                    WHERE last_activity < DATE_SUB(NOW(), INTERVAL 5 MINUTE)";
            $this->execute($sql);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Update online visitor
     * Updates or inserts the current visitor in the online visitors table
     * 
     * @param string $visitorId The visitor ID
     * @param string $sessionId The session ID
     * @param string $pageUrl The current page URL
     * @param string $ipAddress The IP address
     * @param string $userAgent The user agent string
     * @return bool True on success, false on failure
     */
    public function updateOnlineVisitor($visitorId, $sessionId, $pageUrl, $ipAddress, $userAgent)
    {
        try {
            $sql = "INSERT INTO analytics_online_visitors 
                    (visitor_id, session_id, page_url, ip_address, user_agent, last_activity) 
                    VALUES (:visitor_id, :session_id, :page_url, :ip_address, :user_agent, NOW()) 
                    ON DUPLICATE KEY UPDATE 
                    page_url = :page_url, 
                    last_activity = NOW()";
            
            $this->execute($sql, [
                'visitor_id' => $visitorId,
                'session_id' => $sessionId,
                'page_url' => $pageUrl,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent
            ]);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

/**
 * Get analytics helper instance
 * 
 * @return AnalyticsHelper The analytics helper instance
 */
function analytics_helper()
{
    static $helper = null;
    
    if ($helper === null) {
        $helper = new AnalyticsHelper();
    }
    
    return $helper;
}
