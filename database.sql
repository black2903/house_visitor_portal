
-- =====================================================
-- House Visitor Portal
-- Database: MySQL 8
-- Public repository version
-- =====================================================
-- This script creates the database and required tables.
-- Configure your MySQL user separately.
-- Do not store real visitor data in this file.
--
-- Run locally with an account that has permission to
-- create databases and tables.
-- =====================================================

CREATE DATABASE IF NOT EXISTS `student`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `student`;

-- =====================================================
-- 1. ADMINS
-- Stores administrator login details.
-- password_hash must contain a securely hashed password.
-- =====================================================

CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB;

-- =====================================================
-- 2. VISITORS
-- Stores visitor details and visit information.
-- Do not commit real visitor records to GitHub.
-- =====================================================

CREATE TABLE IF NOT EXISTS `visitors` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `token` VARCHAR(64) NOT NULL,
    `name` VARCHAR(80) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `email` VARCHAR(120) DEFAULT NULL,
    `visitor_type` ENUM('guest', 'family') NOT NULL DEFAULT 'guest',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `last_visit` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_person` (`phone`, `name`),
    UNIQUE KEY `uq_token` (`token`)
) ENGINE=InnoDB;

-- =====================================================
-- 3. PHOTOS
-- Stores references to visitor photo files.
-- Actual uploaded photos should remain private.
-- =====================================================

CREATE TABLE IF NOT EXISTS `photos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `visitor_id` INT UNSIGNED NOT NULL,
    `file` VARCHAR(100) NOT NULL,
    `photo_type` ENUM('individual', 'family') NOT NULL DEFAULT 'individual',
    `floor` TINYINT DEFAULT NULL,
    `message` VARCHAR(160) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_visitor` (`visitor_id`),
    CONSTRAINT `fk_photo_visitor`
        FOREIGN KEY (`visitor_id`)
        REFERENCES `visitors` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- 4. TV SETTINGS
-- Stores slideshow settings for floors 1, 2 and 3.
-- =====================================================

CREATE TABLE IF NOT EXISTS `tv_settings` (
    `floor` TINYINT NOT NULL,
    `enabled` TINYINT(1) NOT NULL DEFAULT 1,
    `seconds` TINYINT UNSIGNED NOT NULL DEFAULT 6,
    PRIMARY KEY (`floor`)
) ENGINE=InnoDB;

-- =====================================================
-- DEFAULT TV SETTINGS
-- INSERT IGNORE avoids duplicate floor records.
-- =====================================================

INSERT IGNORE INTO `tv_settings`
    (`floor`, `enabled`, `seconds`)
VALUES
    (1, 1, 6),
    (2, 1, 6),
    (3, 1, 6);

