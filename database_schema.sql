-- =====================================================
-- Seleksi Direksi RRI — Database Schema
-- Generated from CodeIgniter 4 migrations
-- Database: seleksi_rri
-- =====================================================

CREATE DATABASE IF NOT EXISTS seleksi_rri;
USE seleksi_rri;

-- Table: portal_users
-- Migration: 2026-10-06-000001_CreateCandidatePortalTables
CREATE TABLE IF NOT EXISTS `portal_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nik` VARCHAR(32) NOT NULL,
  `fullname` VARCHAR(160) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'candidate',
  `applied_position` VARCHAR(80) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: candidate_documents
-- Migration: 2026-10-06-000001_CreateCandidatePortalTables
CREATE TABLE IF NOT EXISTS `candidate_documents` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `candidate_id` INT UNSIGNED NOT NULL,
  `document_key` TINYINT UNSIGNED NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `stored_filename` VARCHAR(255) NOT NULL,
  `review_status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  `review_note` TEXT DEFAULT NULL,
  `uploaded_at` DATETIME NOT NULL,
  `reviewed_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `candidate_id_document_key` (`candidate_id`, `document_key`),
  CONSTRAINT `fk_candidate_documents_candidate`
    FOREIGN KEY (`candidate_id`) REFERENCES `portal_users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: candidate_profile_data
-- Migration: 2026-10-08-000002_CreateCandidateProfileData
CREATE TABLE IF NOT EXISTS `candidate_profile_data` (
  `candidate_id` INT UNSIGNED NOT NULL,
  `drh_data` LONGTEXT NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`candidate_id`),
  CONSTRAINT `fk_candidate_profile_data_candidate`
    FOREIGN KEY (`candidate_id`) REFERENCES `portal_users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: password_reset_tokens
-- Migration: 2026-10-19-000006_CreatePasswordResetTokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `requested_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_password_reset_tokens_user`
    FOREIGN KEY (`user_id`) REFERENCES `portal_users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: candidate_registration_forms
-- Migration: 2026-10-20-000008_CreateCandidateRegistrationForms
CREATE TABLE IF NOT EXISTS `candidate_registration_forms` (
  `candidate_id` INT UNSIGNED NOT NULL,
  `form_data` LONGTEXT NOT NULL,
  `updated_at` DATETIME NOT NULL,
  PRIMARY KEY (`candidate_id`),
  CONSTRAINT `fk_candidate_registration_forms_candidate`
    FOREIGN KEY (`candidate_id`) REFERENCES `portal_users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Default admin user (password: admin123)
-- =====================================================
INSERT IGNORE INTO `portal_users` (`nik`, `fullname`, `email`, `password_hash`, `role`, `created_at`, `updated_at`)
VALUES ('0000000000000001', 'Administrator', 'admin@rri.co.id', '$2y$10$p3sZl.4eN51t6fE0rT5O2.D3D/bC0.b8n9X0QjI7jR.3K9lG7d2/q', 'admin', NOW(), NOW());
