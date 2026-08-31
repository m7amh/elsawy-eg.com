<?php
/**
 * Analytics Tracker
 * 
 * Description: Automatic visit tracking system. Include this file in any page
 * to automatically track visits. It handles visitor identification, session tracking,
 * device/browser detection, and stores visit data in the database.
 * 
 * Usage: Simply include this file at the beginning of any page:
 * require_once 'analytics/tracker.php';
 * 
 * The tracker will automatically:
 * - Generate or retrieve visitor ID from cookie
 * - Detect device, browser, and operating system
 * - Detect traffic source
 * - Get country information (if GeoIP is available)
 * - Store visit data in database
 * - Update online visitors table
 * - Skip admin visits and bot visits (configurable)
 */

// Prevent direct access
if (!defined('ROOT_PATH')) {
    die('Direct access not allowed');
}

// Load analytics configuration
require_once __DIR__ . '/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AnalyticsTracker
{
    private $visitorId;
    private $sessionId;
    private $ipAddress;
    private $userAgent;
    private $pageUrl;
    private $pageTitle;
    private $referrer;
    private $deviceType;
    private $browser;
    private $os;
    private $country;
    private $source;
    private $isBot;
    
    public function __construct()
    {
        $this->initialize();
    }
    
    /**
     * Initialize tracker with current request data
     */
    private function initialize()
    {
        // Get visitor ID from cookie or generate new one
        $this->visitorId = analytics_get_visitor_id();
        
        // Get session ID
        $this->sessionId = analytics_get_session_id();
        
        // Get IP address
        $this->ipAddress = analytics_get_real_ip();
        
        // Get user agent
        $this->userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        // Get page URL
        $this->pageUrl = analytics_get_page_url();
        
        // Get page title
        $this->pageTitle = analytics_get_page_title();
        
        // Get referrer
        $this->referrer = analytics_get_referrer();
        
        // Detect device type
        $this->deviceType = analytics_detect_device($this->userAgent);
        
        // Detect browser
        $this->browser = analytics_detect_browser($this->userAgent);
        
        // Detect operating system
        $this->os = analytics_detect_os($this->userAgent);
        
        // Get country information
        $this->country = analytics_get_country($this->ipAddress);
        
        // Detect traffic source
        $this->source = analytics_detect_source($this->referrer);
        
        // Check if bot
        $this->isBot = analytics_is_bot($this->userAgent);
    }
    
    /**
     * Track the current visit
     * 
     * @return bool True on success, false on failure
     */
    public function track()
    {
        // Skip tracking if admin
        if (analytics_is_admin()) {
            return false;
        }
        
        // Skip tracking if bot (unless configured to track bots)
        if ($this->isBot && (!defined('ANALYTICS_TRACK_BOTS') || !ANALYTICS_TRACK_BOTS)) {
            return false;
        }
        
        // Skip tracking if already tracked in this session for this page
        if ($this->isSessionTracked()) {
            // Still update online visitors
            $this->updateOnlineVisitor();
            return false;
        }
        
        try {
            Database::beginTransaction();

            $this->updateVisitorRecord();
            $this->recordVisit();
            $this->updateOnlineVisitor();
            $this->markSessionTracked();

            Database::commit();

            return true;
        } catch (Exception $e) {
            Database::rollback();
            error_log('Analytics tracking error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if current session is already tracked for this page
     * 
     * @return bool True if tracked, false otherwise
     */
    private function isSessionTracked()
    {
        if (!isset($_SESSION[ANALYTICS_SESSION_KEY])) {
            return false;
        }
        
        $trackedPages = $_SESSION[ANALYTICS_SESSION_KEY];
        $currentPage = $this->pageUrl;
        
        return isset($trackedPages[$currentPage]);
    }
    
    /**
     * Mark current session as tracked for this page
     */
    private function markSessionTracked()
    {
        if (!isset($_SESSION[ANALYTICS_SESSION_KEY])) {
            $_SESSION[ANALYTICS_SESSION_KEY] = [];
        }
        
        $_SESSION[ANALYTICS_SESSION_KEY][$this->pageUrl] = time();
    }
    
    /**
     * Update or create visitor record
     */
    private function updateVisitorRecord()
    {
        $sql = "INSERT INTO analytics_visitors 
                (visitor_id, first_visit, last_visit, visit_count, ip_address, user_agent, 
                 country_code, country_name, city, device_type, browser, os, is_bot) 
                VALUES (:visitor_id, NOW(), NOW(), 1, :ip_address, :user_agent, 
                        :country_code, :country_name, :city, :device_type, :browser, :os, :is_bot) 
                ON DUPLICATE KEY UPDATE 
                last_visit = NOW(), 
                visit_count = visit_count + 1,
                ip_address = VALUES(ip_address),
                user_agent = VALUES(user_agent),
                country_code = VALUES(country_code),
                country_name = VALUES(country_name),
                city = VALUES(city),
                device_type = VALUES(device_type),
                browser = VALUES(browser),
                os = VALUES(os)";
        
        Database::execute($sql, [
            'visitor_id' => $this->visitorId,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'country_code' => $this->country['country_code'],
            'country_name' => $this->country['country_name'],
            'city' => $this->country['city'],
            'device_type' => $this->deviceType,
            'browser' => $this->browser,
            'os' => $this->os,
            'is_bot' => $this->isBot ? 1 : 0
        ]);
    }
    
    /**
     * Record visit in visits table
     */
    private function recordVisit()
    {
        $sql = "INSERT INTO analytics_visits 
                (visitor_id, session_id, page_url, page_title, referrer, source, 
                 ip_address, user_agent, country_code, country_name, city, 
                 device_type, browser, os, is_bot, created_at) 
                VALUES (:visitor_id, :session_id, :page_url, :page_title, :referrer, :source, 
                        :ip_address, :user_agent, :country_code, :country_name, :city, 
                        :device_type, :browser, :os, :is_bot, NOW())";
        
        Database::execute($sql, [
            'visitor_id' => $this->visitorId,
            'session_id' => $this->sessionId,
            'page_url' => $this->pageUrl,
            'page_title' => $this->pageTitle,
            'referrer' => $this->referrer,
            'source' => $this->source,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'country_code' => $this->country['country_code'],
            'country_name' => $this->country['country_name'],
            'city' => $this->country['city'],
            'device_type' => $this->deviceType,
            'browser' => $this->browser,
            'os' => $this->os,
            'is_bot' => $this->isBot ? 1 : 0
        ]);
    }
    
    /**
     * Update online visitors table
     */
    private function updateOnlineVisitor()
    {
        $sql = "INSERT INTO analytics_online_visitors 
                (visitor_id, session_id, page_url, ip_address, user_agent, last_activity) 
                VALUES (:visitor_id, :session_id, :page_url, :ip_address, :user_agent, NOW()) 
                ON DUPLICATE KEY UPDATE 
                page_url = VALUES(page_url), 
                last_activity = NOW()";
        
        Database::execute($sql, [
            'visitor_id' => $this->visitorId,
            'session_id' => $this->sessionId,
            'page_url' => $this->pageUrl,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent
        ]);
    }
    
    /**
     * Get visitor ID
     * 
     * @return string The visitor ID
     */
    public function getVisitorId()
    {
        return $this->visitorId;
    }
    
    /**
     * Get session ID
     * 
     * @return string The session ID
     */
    public function getSessionId()
    {
        return $this->sessionId;
    }
    
    /**
     * Get device type
     * 
     * @return string The device type
     */
    public function getDeviceType()
    {
        return $this->deviceType;
    }
    
    /**
     * Get browser
     * 
     * @return string The browser
     */
    public function getBrowser()
    {
        return $this->browser;
    }
    
    /**
     * Get operating system
     * 
     * @return string The operating system
     */
    public function getOs()
    {
        return $this->os;
    }
    
    /**
     * Get country information
     * 
     * @return array The country information
     */
    public function getCountry()
    {
        return $this->country;
    }
    
    /**
     * Get traffic source
     * 
     * @return string The traffic source
     */
    public function getSource()
    {
        return $this->source;
    }
    
    /**
     * Check if current visitor is bot
     * 
     * @return bool True if bot, false otherwise
     */
    public function isBot()
    {
        return $this->isBot;
    }
}

// Auto-track on include
if (!defined('ANALYTICS_NO_AUTO_TRACK')) {
    $tracker = new AnalyticsTracker();
    $tracker->track();
}
