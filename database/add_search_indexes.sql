-- Add indexes for search performance optimization
-- Run this on your Hostinger database

-- Indexes for projects table search columns
ALTER TABLE projects ADD INDEX idx_title (title);
ALTER TABLE projects ADD INDEX idx_title_ar (title_ar);
ALTER TABLE projects ADD INDEX idx_description (description(255));
ALTER TABLE projects ADD INDEX idx_client (client);
ALTER TABLE projects ADD INDEX idx_location (location);
ALTER TABLE projects ADD INDEX idx_is_active (is_active);
ALTER TABLE projects ADD INDEX idx_slug (slug);

-- Indexes for services table (if search is added later)
ALTER TABLE services ADD INDEX idx_title (title);
ALTER TABLE services ADD INDEX idx_title_ar (title_ar);
ALTER TABLE services ADD INDEX idx_description (description(255));
ALTER TABLE services ADD INDEX idx_is_active (is_active);
ALTER TABLE services ADD INDEX idx_slug (slug);

-- Composite index for active records with sorting
ALTER TABLE projects ADD INDEX idx_active_sort (is_active, sort_order);
ALTER TABLE services ADD INDEX idx_active_sort (is_active, sort_order);
