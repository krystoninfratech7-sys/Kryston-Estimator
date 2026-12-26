-- Kryston Estimator - MySQL Database Schema
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (Hostinger)

CREATE DATABASE IF NOT EXISTS `kryston_estimator`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `kryston_estimator`;

-- 1. Users (Admin & Staff)
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(64) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `must_change_password` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Projects / Estimates
CREATE TABLE IF NOT EXISTS `projects` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `estimate_no` VARCHAR(40) NOT NULL,
  `revision` INT UNSIGNED NOT NULL DEFAULT 1,
  `status` ENUM('draft', 'approved') NOT NULL DEFAULT 'draft',
  `client_name` VARCHAR(150) NOT NULL,
  `client_mobile` VARCHAR(30) DEFAULT NULL,
  `client_address` TEXT DEFAULT NULL,
  `site` VARCHAR(200) DEFAULT NULL,
  `project_type` VARCHAR(80) NOT NULL DEFAULT 'Residential Building',
  `package` VARCHAR(60) NOT NULL DEFAULT 'Standard',
  `levels` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `mode` ENUM('quick', 'normal', 'custom') NOT NULL DEFAULT 'quick',
  `basis` ENUM('components', 'package') NOT NULL DEFAULT 'components',
  `floor_area` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `future_plan` VARCHAR(255) DEFAULT NULL,
  `requirement` TEXT DEFAULT NULL,
  `floors_json` LONGTEXT DEFAULT NULL,
  `extras_json` LONGTEXT DEFAULT NULL,
  `totals_json` LONGTEXT DEFAULT NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `approved_by` BIGINT UNSIGNED DEFAULT NULL,
  `approved_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_projects_estimate_no` (`estimate_no`),
  KEY `idx_projects_client` (`client_name`),
  KEY `idx_projects_status` (`status`),
  KEY `idx_projects_created_by` (`created_by`),
  CONSTRAINT `fk_projects_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_projects_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Saved / Printed Documents (HTML Snapshots)
CREATE TABLE IF NOT EXISTS `documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` BIGINT UNSIGNED NOT NULL,
  `doc_type` ENUM('estimate', 'quotation', 'workorder', 'boq') NOT NULL,
  `doc_no` VARCHAR(60) NOT NULL,
  `revision` INT UNSIGNED NOT NULL DEFAULT 1,
  `action` ENUM('saved', 'printed') NOT NULL DEFAULT 'saved',
  `html_snapshot` LONGTEXT NOT NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_docs_project` (`project_id`),
  KEY `idx_docs_type` (`doc_type`),
  KEY `idx_docs_created_by` (`created_by`),
  KEY `idx_docs_created_at` (`created_at`),
  CONSTRAINT `fk_docs_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_docs_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Master Settings (Company, Rates, Extras, Specs, Payments, Rate Master, BOQ Items, Costing)
CREATE TABLE IF NOT EXISTS `master_settings` (
  `setting_key` VARCHAR(50) NOT NULL,
  `value_json` LONGTEXT NOT NULL,
  `updated_by` BIGINT UNSIGNED DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`),
  CONSTRAINT `fk_master_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Audit Logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(60) NOT NULL,
  `entity_type` VARCHAR(40) NOT NULL,
  `entity_id` VARCHAR(64) DEFAULT NULL,
  `details_json` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_created_at` (`created_at`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
