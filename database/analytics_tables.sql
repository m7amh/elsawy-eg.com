-- ============================================
-- Analytics Database Tables for Internal Analytics
-- Created: 2024-07-28
-- Description: Complete analytics system without external dependencies
-- ============================================

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================
-- Table: analytics_visitors
-- Stores unique visitor information with cookies
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_visitors` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `visitor_id` VARCHAR(64) NOT NULL COMMENT 'Unique visitor ID from cookie',
  `first_visit` DATETIME NOT NULL COMMENT 'First time this visitor was seen',
  `last_visit` DATETIME NOT NULL COMMENT 'Last time this visitor was seen',
  `visit_count` INT UNSIGNED DEFAULT 1 COMMENT 'Total number of visits',
  `ip_address` VARCHAR(45) NOT NULL COMMENT 'IPv4 or IPv6 address',
  `user_agent` VARCHAR(500) DEFAULT NULL COMMENT 'Browser user agent string',
  `country_code` CHAR(2) DEFAULT NULL COMMENT 'ISO 3166-1 alpha-2 country code',
  `country_name` VARCHAR(100) DEFAULT NULL COMMENT 'Country name',
  `city` VARCHAR(100) DEFAULT NULL COMMENT 'City name',
  `device_type` ENUM('desktop', 'mobile', 'tablet', 'unknown') DEFAULT 'unknown',
  `browser` ENUM('chrome', 'firefox', 'safari', 'edge', 'opera', 'unknown') DEFAULT 'unknown',
  `os` ENUM('windows', 'linux', 'android', 'iphone', 'macos', 'unknown') DEFAULT 'unknown',
  `is_bot` TINYINT(1) DEFAULT 0 COMMENT '1 if detected as bot',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_visitor_id` (`visitor_id`),
  KEY `idx_ip_address` (`ip_address`),
  KEY `idx_country_code` (`country_code`),
  KEY `idx_device_type` (`device_type`),
  KEY `idx_browser` (`browser`),
  KEY `idx_os` (`os`),
  KEY `idx_first_visit` (`first_visit`),
  KEY `idx_last_visit` (`last_visit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores unique visitor information';

-- ============================================
-- Table: analytics_visits
-- Stores individual page visits
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_visits` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `visitor_id` VARCHAR(64) NOT NULL COMMENT 'Visitor ID from analytics_visitors',
  `session_id` VARCHAR(64) NOT NULL COMMENT 'PHP session ID',
  `page_url` VARCHAR(500) NOT NULL COMMENT 'Full URL of visited page',
  `page_title` VARCHAR(255) DEFAULT NULL COMMENT 'Page title',
  `referrer` VARCHAR(500) DEFAULT NULL COMMENT 'HTTP referer',
  `source` ENUM('direct', 'google', 'facebook', 'instagram', 'twitter', 'tiktok', 'whatsapp', 'bing', 'yahoo', 'other') DEFAULT 'direct' COMMENT 'Traffic source',
  `ip_address` VARCHAR(45) NOT NULL COMMENT 'IPv4 or IPv6 address',
  `user_agent` VARCHAR(500) DEFAULT NULL COMMENT 'Browser user agent string',
  `country_code` CHAR(2) DEFAULT NULL COMMENT 'ISO 3166-1 alpha-2 country code',
  `country_name` VARCHAR(100) DEFAULT NULL COMMENT 'Country name',
  `city` VARCHAR(100) DEFAULT NULL COMMENT 'City name',
  `device_type` ENUM('desktop', 'mobile', 'tablet', 'unknown') DEFAULT 'unknown',
  `browser` ENUM('chrome', 'firefox', 'safari', 'edge', 'opera', 'unknown') DEFAULT 'unknown',
  `os` ENUM('windows', 'linux', 'android', 'iphone', 'macos', 'unknown') DEFAULT 'unknown',
  `is_bot` TINYINT(1) DEFAULT 0 COMMENT '1 if detected as bot',
  `duration_seconds` INT UNSIGNED DEFAULT NULL COMMENT 'Time spent on page in seconds',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Visit timestamp',
  KEY `idx_visitor_id` (`visitor_id`),
  KEY `idx_session_id` (`session_id`),
  KEY `idx_page_url` (`page_url`(255)),
  KEY `idx_source` (`source`),
  KEY `idx_country_code` (`country_code`),
  KEY `idx_device_type` (`device_type`),
  KEY `idx_browser` (`browser`),
  KEY `idx_os` (`os`),
  KEY `idx_is_bot` (`is_bot`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_visitor_session` (`visitor_id`, `session_id`),
  CONSTRAINT `fk_visits_visitor` FOREIGN KEY (`visitor_id`) REFERENCES `analytics_visitors` (`visitor_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores individual page visits';

-- ============================================
-- Table: analytics_page_stats
-- Stores aggregated page statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_page_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `page_url` VARCHAR(500) NOT NULL,
  `page_title` VARCHAR(255) DEFAULT NULL,
  `visit_count` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `last_visit` DATETIME DEFAULT NULL COMMENT 'Last visit timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_page_url` (`page_url`(255)),
  KEY `idx_visit_count` (`visit_count`),
  KEY `idx_last_visit` (`last_visit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Aggregated page statistics';

-- ============================================
-- Table: analytics_daily_stats
-- Stores daily aggregated statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_daily_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `stat_date` DATE NOT NULL COMMENT 'Date of the statistics',
  `visits` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `page_views` INT UNSIGNED DEFAULT 0 COMMENT 'Total page views',
  `bounce_rate` DECIMAL(5,2) DEFAULT 0.00 COMMENT 'Bounce rate percentage',
  `avg_duration` INT UNSIGNED DEFAULT 0 COMMENT 'Average duration in seconds',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_stat_date` (`stat_date`),
  KEY `idx_visits` (`visits`),
  KEY `idx_unique_visitors` (`unique_visitors`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Daily aggregated statistics';

-- ============================================
-- Table: analytics_country_stats
-- Stores country statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_country_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `country_code` CHAR(2) NOT NULL COMMENT 'ISO 3166-1 alpha-2 country code',
  `country_name` VARCHAR(100) DEFAULT NULL,
  `visit_count` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `last_visit` DATETIME DEFAULT NULL COMMENT 'Last visit timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_country_code` (`country_code`),
  KEY `idx_visit_count` (`visit_count`),
  KEY `idx_last_visit` (`last_visit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Country statistics';

-- ============================================
-- Table: analytics_device_stats
-- Stores device statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_device_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `device_type` ENUM('desktop', 'mobile', 'tablet', 'unknown') NOT NULL,
  `visit_count` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `last_visit` DATETIME DEFAULT NULL COMMENT 'Last visit timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_device_type` (`device_type`),
  KEY `idx_visit_count` (`visit_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Device statistics';

-- ============================================
-- Table: analytics_browser_stats
-- Stores browser statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_browser_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `browser` ENUM('chrome', 'firefox', 'safari', 'edge', 'opera', 'unknown') NOT NULL,
  `visit_count` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `last_visit` DATETIME DEFAULT NULL COMMENT 'Last visit timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_browser` (`browser`),
  KEY `idx_visit_count` (`visit_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Browser statistics';

-- ============================================
-- Table: analytics_os_stats
-- Stores operating system statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_os_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `os` ENUM('windows', 'linux', 'android', 'iphone', 'macos', 'unknown') NOT NULL,
  `visit_count` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `last_visit` DATETIME DEFAULT NULL COMMENT 'Last visit timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_os` (`os`),
  KEY `idx_visit_count` (`visit_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Operating system statistics';

-- ============================================
-- Table: analytics_source_stats
-- Stores traffic source statistics for performance
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_source_stats` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `source` ENUM('direct', 'google', 'facebook', 'instagram', 'twitter', 'tiktok', 'whatsapp', 'bing', 'yahoo', 'other') NOT NULL,
  `visit_count` INT UNSIGNED DEFAULT 0 COMMENT 'Total visits',
  `unique_visitors` INT UNSIGNED DEFAULT 0 COMMENT 'Unique visitors',
  `last_visit` DATETIME DEFAULT NULL COMMENT 'Last visit timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_source` (`source`),
  KEY `idx_visit_count` (`visit_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Traffic source statistics';

-- ============================================
-- Table: analytics_online_visitors
-- Stores currently online visitors
-- ============================================
CREATE TABLE IF NOT EXISTS `analytics_online_visitors` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `visitor_id` VARCHAR(64) NOT NULL COMMENT 'Visitor ID from analytics_visitors',
  `session_id` VARCHAR(64) NOT NULL COMMENT 'PHP session ID',
  `page_url` VARCHAR(500) NOT NULL COMMENT 'Current page URL',
  `ip_address` VARCHAR(45) NOT NULL COMMENT 'IPv4 or IPv6 address',
  `user_agent` VARCHAR(500) DEFAULT NULL COMMENT 'Browser user agent string',
  `last_activity` DATETIME NOT NULL COMMENT 'Last activity timestamp',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `idx_visitor_session` (`visitor_id`, `session_id`),
  KEY `idx_last_activity` (`last_activity`),
  KEY `idx_session_id` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Currently online visitors';

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- Triggers for automatic statistics updates
-- ============================================

DELIMITER //

-- Trigger to update page stats after new visit
CREATE TRIGGER `trg_update_page_stats` AFTER INSERT ON `analytics_visits`
FOR EACH ROW
BEGIN
  INSERT INTO `analytics_page_stats` (`page_url`, `page_title`, `visit_count`, `unique_visitors`, `last_visit`)
  VALUES (NEW.`page_url`, NEW.`page_title`, 1, 1, NEW.`created_at`)
  ON DUPLICATE KEY UPDATE
    `visit_count` = `visit_count` + 1,
    `unique_visitors` = `unique_visitors` + 1,
    `last_visit` = NEW.`created_at`;
END//

-- Trigger to update country stats after new visit
CREATE TRIGGER `trg_update_country_stats` AFTER INSERT ON `analytics_visits`
FOR EACH ROW
BEGIN
  IF NEW.`country_code` IS NOT NULL THEN
    INSERT INTO `analytics_country_stats` (`country_code`, `country_name`, `visit_count`, `unique_visitors`, `last_visit`)
    VALUES (NEW.`country_code`, NEW.`country_name`, 1, 1, NEW.`created_at`)
    ON DUPLICATE KEY UPDATE
      `visit_count` = `visit_count` + 1,
      `unique_visitors` = `unique_visitors` + 1,
      `last_visit` = NEW.`created_at`;
  END IF;
END//

-- Trigger to update device stats after new visit
CREATE TRIGGER `trg_update_device_stats` AFTER INSERT ON `analytics_visits`
FOR EACH ROW
BEGIN
  INSERT INTO `analytics_device_stats` (`device_type`, `visit_count`, `unique_visitors`, `last_visit`)
  VALUES (NEW.`device_type`, 1, 1, NEW.`created_at`)
  ON DUPLICATE KEY UPDATE
    `visit_count` = `visit_count` + 1,
    `unique_visitors` = `unique_visitors` + 1,
    `last_visit` = NEW.`created_at`;
END//

-- Trigger to update browser stats after new visit
CREATE TRIGGER `trg_update_browser_stats` AFTER INSERT ON `analytics_visits`
FOR EACH ROW
BEGIN
  INSERT INTO `analytics_browser_stats` (`browser`, `visit_count`, `unique_visitors`, `last_visit`)
  VALUES (NEW.`browser`, 1, 1, NEW.`created_at`)
  ON DUPLICATE KEY UPDATE
    `visit_count` = `visit_count` + 1,
    `unique_visitors` = `unique_visitors` + 1,
    `last_visit` = NEW.`created_at`;
END//

-- Trigger to update OS stats after new visit
CREATE TRIGGER `trg_update_os_stats` AFTER INSERT ON `analytics_visits`
FOR EACH ROW
BEGIN
  INSERT INTO `analytics_os_stats` (`os`, `visit_count`, `unique_visitors`, `last_visit`)
  VALUES (NEW.`os`, 1, 1, NEW.`created_at`)
  ON DUPLICATE KEY UPDATE
    `visit_count` = `visit_count` + 1,
    `unique_visitors` = `unique_visitors` + 1,
    `last_visit` = NEW.`created_at`;
END//

-- Trigger to update source stats after new visit
CREATE TRIGGER `trg_update_source_stats` AFTER INSERT ON `analytics_visits`
FOR EACH ROW
BEGIN
  INSERT INTO `analytics_source_stats` (`source`, `visit_count`, `unique_visitors`, `last_visit`)
  VALUES (NEW.`source`, 1, 1, NEW.`created_at`)
  ON DUPLICATE KEY UPDATE
    `visit_count` = `visit_count` + 1,
    `unique_visitors` = `unique_visitors` + 1,
    `last_visit` = NEW.`created_at`;
END//

DELIMITER ;

-- ============================================
-- Stored Procedure to clean old online visitors (older than 5 minutes)
-- ============================================
DELIMITER //

CREATE PROCEDURE `sp_clean_online_visitors`()
BEGIN
  DELETE FROM `analytics_online_visitors`
  WHERE `last_activity` < DATE_SUB(NOW(), INTERVAL 5 MINUTE);
END//

DELIMITER ;

-- ============================================
-- Stored Procedure to update daily statistics
-- ============================================
DELIMITER //

CREATE PROCEDURE `sp_update_daily_stats`(IN target_date DATE)
BEGIN
  INSERT INTO `analytics_daily_stats` (`stat_date`, `visits`, `unique_visitors`, `page_views`)
  SELECT
    target_date,
    COUNT(DISTINCT `visitor_id`) as visits,
    COUNT(DISTINCT `visitor_id`) as unique_visitors,
    COUNT(*) as page_views
  FROM `analytics_visits`
  WHERE DATE(`created_at`) = target_date
  ON DUPLICATE KEY UPDATE
    `visits` = VALUES(`visits`),
    `unique_visitors` = VALUES(`unique_visitors`),
    `page_views` = VALUES(`page_views`);
END//

DELIMITER ;

-- ============================================
-- Event to automatically clean online visitors every minute
-- NOTE: Requires SUPER privilege. Uncomment if you have access.
-- ============================================
-- SET GLOBAL event_scheduler = ON;

-- DELIMITER //

-- CREATE EVENT IF NOT EXISTS `evt_clean_online_visitors`
-- ON SCHEDULE EVERY 1 MINUTE
-- DO
--   CALL `sp_clean_online_visitors`();

-- DELIMITER ;

-- ============================================
-- Event to update daily statistics every hour
-- NOTE: Requires SUPER privilege. Uncomment if you have access.
-- ============================================
-- DELIMITER //

-- CREATE EVENT IF NOT EXISTS `evt_update_daily_stats`
-- ON SCHEDULE EVERY 1 HOUR
-- DO
--   CALL `sp_update_daily_stats`(CURDATE());

-- DELIMITER ;

-- ============================================
-- Alternative: Manual cleanup script
-- Run this script periodically via cron job instead of events
-- ============================================
-- Create a PHP script that calls: CALL sp_clean_online_visitors();
-- And schedule it to run every minute via cron
