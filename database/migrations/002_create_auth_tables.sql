-- Auth & Users Tables
-- Phase 1: Foundation Tables

-- Roles Table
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

-- Users Table (Update if exists, create if not)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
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

-- Note: If users table already has data, you may need to update existing users to have role_id
-- ALTER TABLE users ADD COLUMN role_id INT(11) DEFAULT NULL AFTER password;
-- ALTER TABLE users ADD CONSTRAINT users_ibfk_1 FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL;

