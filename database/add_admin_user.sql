-- ==========================================================
-- Add Admin User to Hostinger Database
-- Run this on your Hostinger database via phpMyAdmin
-- ==========================================================

USE `u947864929_AlSawy`;

-- Insert admin user (password: Admin@2024)
-- If user already exists, this will update the password
INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`, `last_login`) 
VALUES ('Sameh Al Sawy', 'admin@elsawy-eg.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdHNhbHQxMjM0NQ$K3kCYqdPmMiPLGYRVGodBvaKk8RQIV6k/JGpHEaHnSk', 'super_admin', 1, NULL)
ON DUPLICATE KEY UPDATE 
    `password` = '$argon2id$v=19$m=65536,t=4,p=3$dGVzdHNhbHQxMjM0NQ$K3kCYqdPmMiPLGYRVGodBvaKk8RQIV6k/JGpHEaHnSk',
    `is_active` = 1;
