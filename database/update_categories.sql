-- ==========================================================
-- Update Categories Table
-- Run this on your Hostinger database via phpMyAdmin
-- This will update ONLY the categories table without affecting other data
-- ==========================================================

USE `u947864929_AlSawy`;

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Update existing category: Foam Insulation -> Transparent Wall Insulation
UPDATE `categories` SET 
    `name` = 'Transparent Wall Insulation',
    `name_ar` = 'عزل شفاف للحوائط',
    `slug` = 'transparent-wall-insulation'
WHERE `slug` = 'foam-insulation' AND `type` = 'project';

-- Add new category if it doesn't exist: Fiber Glass Mesh
INSERT IGNORE INTO `categories` (`name`, `name_ar`, `slug`, `type`, `sort_order`) VALUES
('Fiber Glass Mesh', 'عزل بالشبك فايبر جلاس', 'fiber-glass-mesh', 'project', 5);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
