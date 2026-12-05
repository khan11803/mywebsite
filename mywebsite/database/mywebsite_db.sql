-- ============================================================
-- Account demo database
-- Import:  mysql -u root -p < mywebsite_db.sql
--   or in phpMyAdmin: select the file under the Import tab.
-- ============================================================

CREATE DATABASE IF NOT EXISTS mywebsite_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mywebsite_db;

-- Users table (lab spec fields + created_at for display).
-- password stores a bcrypt hash from PHP password_hash(), never plain text.
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
