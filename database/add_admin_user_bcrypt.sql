-- ==========================================================
-- Add Admin User to Hostinger Database (BCRYPT)
-- Run this on your Hostinger database via phpMyAdmin
-- Uses BCRYPT hash which is compatible with all PHP versions
-- ==========================================================

USE `u947864929_AlSawy`;

-- Insert admin user (password: Admin@2024)
-- BCRYPT hash for "Admin@2024"
INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`, `last_login`) 
VALUES ('Sameh Al Sawy', 'admin@elsawy-eg.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 1, NULL)
ON DUPLICATE KEY UPDATE 
    `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    `is_active` = 1;
