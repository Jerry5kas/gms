-- Quick fix: Add role_id column to existing users table
-- Run this if users table exists but doesn't have role_id column

-- First, ensure roles table exists
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default roles
INSERT INTO `roles` (`name`, `description`, `status`) VALUES
('Admin', 'System Administrator with full access', 1),
('HR', 'Human Resources Manager', 1),
('Production Manager', 'Production Department Manager', 1),
('Inventory Manager', 'Inventory Department Manager', 1),
('Accounts', 'Accounts Department', 1),
('Supervisor', 'Production Supervisor', 1)
ON DUPLICATE KEY UPDATE name=name;

-- Check if role_id column exists, if not add it
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'role_id'
);

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE `users` ADD COLUMN `role_id` INT(11) DEFAULT NULL AFTER `password`',
    'SELECT "Column role_id already exists" AS message'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add foreign key constraint (drop existing first if any)
SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE `users` DROP FOREIGN KEY IF EXISTS `users_ibfk_1`;
SET FOREIGN_KEY_CHECKS = 1;

-- Add the foreign key
ALTER TABLE `users` 
ADD CONSTRAINT `users_ibfk_1` 
FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

