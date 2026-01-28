-- Update existing users table to add role_id column
-- This migration safely adds the role_id column if it doesn't exist

-- Check and add role_id column if it doesn't exist
SET @dbname = DATABASE();
SET @tablename = "users";
SET @columnname = "role_id";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  "SELECT 1",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname, " INT(11) DEFAULT NULL AFTER password")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add foreign key constraint if it doesn't exist
-- First, make sure roles table exists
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

-- Insert default roles if they don't exist
INSERT INTO `roles` (`name`, `description`, `status`) VALUES
('Admin', 'System Administrator with full access', 1),
('HR', 'Human Resources Manager', 1),
('Production Manager', 'Production Department Manager', 1),
('Inventory Manager', 'Inventory Department Manager', 1),
('Accounts', 'Accounts Department', 1),
('Supervisor', 'Production Supervisor', 1)
ON DUPLICATE KEY UPDATE name=name;

-- Add foreign key constraint (drop existing if any, then add)
SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE `users` DROP FOREIGN KEY IF EXISTS `users_ibfk_1`;
SET FOREIGN_KEY_CHECKS = 1;

-- Add the foreign key constraint
ALTER TABLE `users` 
ADD CONSTRAINT `users_ibfk_1` 
FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;

