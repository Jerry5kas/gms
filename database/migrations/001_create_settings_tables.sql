-- Settings & Master Data Tables
-- Phase 1: Foundation Tables

-- Designations Table
CREATE TABLE IF NOT EXISTS `designations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shifts Table
CREATE TABLE IF NOT EXISTS `shifts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Salary Types Table
CREATE TABLE IF NOT EXISTS `salary_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Units Table
CREATE TABLE IF NOT EXISTS `units` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order Statuses Table
CREATE TABLE IF NOT EXISTS `order_statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `color` varchar(20) DEFAULT '#64748b',
  `sequence` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Payment Modes Table
CREATE TABLE IF NOT EXISTS `payment_modes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default data
INSERT INTO `designations` (`name`, `status`) VALUES
('Manager', 1),
('Supervisor', 1),
('Operator', 1),
('Helper', 1);

INSERT INTO `shifts` (`name`, `start_time`, `end_time`, `status`) VALUES
('Day Shift', '08:00:00', '17:00:00', 1),
('Night Shift', '20:00:00', '05:00:00', 1),
('General Shift', '09:00:00', '18:00:00', 1);

INSERT INTO `salary_types` (`name`, `description`, `status`) VALUES
('Daily Wage', 'Paid on daily basis', 1),
('Monthly Salary', 'Fixed monthly salary', 1),
('Piece Rate', 'Based on production output', 1);

INSERT INTO `units` (`name`, `symbol`, `status`) VALUES
('Kilogram', 'kg', 1),
('Gram', 'g', 1),
('Piece', 'pcs', 1),
('Meter', 'm', 1),
('Centimeter', 'cm', 1);

INSERT INTO `order_statuses` (`name`, `color`, `sequence`, `status`) VALUES
('Inquiry', '#f59e0b', 1, 1),
('Sample', '#3b82f6', 2, 1),
('Confirmed', '#10b981', 3, 1),
('In Production', '#6366f1', 4, 1),
('Completed', '#059669', 5, 1),
('Dispatched', '#0284c7', 6, 1);

INSERT INTO `payment_modes` (`name`, `status`) VALUES
('Cash', 1),
('Bank Transfer', 1),
('Cheque', 1),
('UPI', 1),
('Credit Card', 1);

