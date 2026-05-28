-- =========================
-- إنشاء قاعدة البيانات
-- =========================
CREATE DATABASE IF NOT EXISTS `auth_system`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `auth_system`;

-- =========================
-- جدول الأدوار (Roles)
-- =========================
CREATE TABLE `roles` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) UNIQUE NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `roles` (`name`) VALUES
('admin'),
('user'),
('moderator');

-- =========================
-- جدول المستخدمين
-- =========================
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `uuid` CHAR(36) UNIQUE NOT NULL,

    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) UNIQUE NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,

    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `avatar` VARCHAR(255) NULL DEFAULT NULL,

    `role_id` BIGINT UNSIGNED NOT NULL,
    `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',

    -- تحسين الأداء (بديل Partial Index)
    `is_active` TINYINT(1) AS (`status` = 'active') STORED,

    `last_login_at` TIMESTAMP NULL DEFAULT NULL,
    `last_failed_login_at` TIMESTAMP NULL DEFAULT NULL,

    `login_attempts` INT DEFAULT 0,
    `locked_until` TIMESTAMP NULL DEFAULT NULL,

    `remember_token` VARCHAR(100) NULL,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL,

    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE RESTRICT,

    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`),
    INDEX `idx_role_id` (`role_id`),
    INDEX `idx_is_active` (`is_active`)
) ENGINE=InnoDB;

-- =========================
-- جدول التوكنز (API Tokens)
-- =========================
CREATE TABLE `personal_access_tokens` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    `tokenable_type` VARCHAR(255) NOT NULL,
    `tokenable_id` BIGINT UNSIGNED NOT NULL,

    `name` VARCHAR(255) NOT NULL,

    `token` CHAR(64) UNIQUE NOT NULL, -- hash فقط
    `abilities` JSON NOT NULL DEFAULT ('[]'),

    `last_used_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX `idx_token` (`token`),
    INDEX `idx_tokenable` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB;

-- =========================
-- جدول الجلسات
-- =========================
CREATE TABLE `sessions` (
    `id` VARCHAR(255) NOT NULL PRIMARY KEY,

    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,

    `payload` LONGTEXT NOT NULL,
    `last_activity` INT UNSIGNED NOT NULL,

    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`)
) ENGINE=InnoDB;

-- =========================
-- إعادة تعيين كلمة المرور
-- =========================
CREATE TABLE `password_reset_tokens` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX `idx_email` (`email`)
) ENGINE=InnoDB;

-- =========================
-- التحقق من البريد الإلكتروني
-- =========================
CREATE TABLE `email_verifications` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    `user_id` BIGINT UNSIGNED NOT NULL,
    `token` VARCHAR(255) UNIQUE NOT NULL,
    `expires_at` TIMESTAMP NOT NULL,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`)
) ENGINE=InnoDB;

-- =========================
-- سجلات النظام (Logs)
-- =========================
CREATE TABLE `system_logs` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    `user_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,

    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,

    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,

    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_action` (`action`)
) ENGINE=InnoDB;

-- Triggers


DELIMITER //

-- تسجيل إنشاء مستخدم
CREATE TRIGGER `users_after_insert` 
AFTER INSERT ON `users`
FOR EACH ROW
BEGIN
    INSERT INTO `system_logs` (`user_id`, `action`, `description`)
    VALUES (NEW.id, 'user_created', CONCAT('User created: ', NEW.email));
END;
//

-- تسجيل أول تسجيل دخول
CREATE TRIGGER `users_after_login`
AFTER UPDATE ON `users`
FOR EACH ROW
BEGIN
    IF NEW.last_login_at IS NOT NULL AND OLD.last_login_at IS NULL THEN
        INSERT INTO `system_logs` (`user_id`, `action`, `description`)
        VALUES (NEW.id, 'login', CONCAT('User logged in: ', NEW.email));
    END IF;
END;
//

DELIMITER ;