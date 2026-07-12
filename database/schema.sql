-- 匿名聊天室 数据库初始化脚本
-- MySQL 5.6+ / MariaDB 10+

CREATE TABLE IF NOT EXISTS `rooms` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `code` VARCHAR(6) NOT NULL UNIQUE,
    `is_public` TINYINT(1) NOT NULL DEFAULT 0,
    `creator_session` VARCHAR(64) NOT NULL DEFAULT '',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_code` (`code`),
    INDEX `idx_is_public` (`is_public`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messages` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `room_id` INT UNSIGNED NOT NULL,
    `nickname` VARCHAR(20) NOT NULL DEFAULT '',
    `session_id` VARCHAR(64) NOT NULL DEFAULT '',
    `content` TEXT,
    `image_url` VARCHAR(500) DEFAULT NULL,
    `type` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=文字 1=图片 2=系统消息',
    `filtered` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=正常 1=被过滤/撤回',
    `reply_to` BIGINT UNSIGNED DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_room_created` (`room_id`, `created_at`),
    INDEX `idx_room_id_gt` (`room_id`, `id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bots` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `room_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(20) NOT NULL,
    `keywords` TEXT NOT NULL COMMENT 'JSON array of keywords',
    `action` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=禁言 1=撤回 2=禁止发送',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_room_id` (`room_id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `muted_sessions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(64) NOT NULL,
    `room_id` INT UNSIGNED NOT NULL,
    `muted_until` DATETIME NULL DEFAULT NULL COMMENT 'NULL=永久禁言',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_session_room` (`session_id`, `room_id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
