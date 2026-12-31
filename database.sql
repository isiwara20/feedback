-- Chandila Web Development - Customer Feedback Database
-- Import this file into phpMyAdmin

CREATE DATABASE IF NOT EXISTS `chandila_feedback`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `chandila_feedback`;

-- Table for admin accounts
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table for customer feedbacks
CREATE TABLE IF NOT EXISTS `feedbacks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_email` VARCHAR(150) DEFAULT NULL,
  `service_type` VARCHAR(100) NOT NULL DEFAULT 'Web Development',
  `rating` TINYINT UNSIGNED NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account (username: admin, password: admin123) is created
-- automatically on first page load by config.php using password_hash().

-- Sample reviews for Chandila Web Development
INSERT INTO `feedbacks` (`customer_name`, `customer_email`, `service_type`, `rating`, `message`)
SELECT * FROM (
  SELECT 'Rohan Sharma', 'rohan@example.com', 'Custom Website', 5, 'Chandila delivered a fast, modern website for our business ahead of schedule. Their attention to design detail and mobile responsiveness is outstanding.'
  UNION ALL
  SELECT 'Priya Patel', 'priya@example.com', 'E-Commerce Store', 5, 'Our online store looks incredible and checkout is seamless. Great communication throughout the entire web development process.'
  UNION ALL
  SELECT 'Vikram Singh', 'vikram@example.com', 'UI/UX Redesign', 4, 'Clean redesign that gave our brand a fresh, professional look. Support team was responsive to every tweak we requested.'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `feedbacks` LIMIT 1);
