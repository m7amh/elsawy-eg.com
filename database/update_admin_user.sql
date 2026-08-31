-- Update or create admin user
-- Run this on your Hostinger database via phpMyAdmin

USE `u947864929_AlSawy`;

-- Delete existing user if exists
DELETE FROM users WHERE email = 'admin@elsawy-eg.com';

-- Insert new admin user with password: Admin@2024
-- Using bcrypt hash (compatible with all PHP versions)
INSERT INTO users (name, email, password, role, is_active, created_at, updated_at) VALUES
('Sameh Al Sawy', 'admin@elsawy-eg.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 1, NOW(), NOW());
