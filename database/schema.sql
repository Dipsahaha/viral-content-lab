-- ============================================================
--  Viral Content Lab — MySQL Schema
--  Run this in phpMyAdmin or XAMPP MySQL console
-- ============================================================

CREATE DATABASE IF NOT EXISTS vcl_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vcl_db;

-- ── Users Table ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name        VARCHAR(100) NOT NULL DEFAULT '',
  email            VARCHAR(255) NOT NULL UNIQUE,
  password_hash    VARCHAR(255) NOT NULL,
  plan             ENUM('free','creator','agency') NOT NULL DEFAULT 'free',
  generation_count INT UNSIGNED NOT NULL DEFAULT 0,
  daily_count      INT UNSIGNED NOT NULL DEFAULT 0,
  daily_reset      DATE DEFAULT NULL,
  last_login       DATETIME DEFAULT NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Generations Table ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS generations (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  tool_type   ENUM(
    'viral-ideas',
    'hook-generator',
    'script-generator',
    'thumbnail-ideas',
    'viral-score',
    'short-form'
  ) NOT NULL,
  input_data  JSON NOT NULL,
  output_data LONGTEXT NOT NULL,
  tokens_used INT UNSIGNED DEFAULT 0,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_tool_type (tool_type),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── Auto-increment generation count trigger ───────────────────
DELIMITER $$
CREATE TRIGGER after_generation_insert
AFTER INSERT ON generations
FOR EACH ROW
BEGIN
  UPDATE users SET generation_count = generation_count + 1 WHERE id = NEW.user_id;
END$$
DELIMITER ;