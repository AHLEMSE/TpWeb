CREATE DATABASE IF NOT EXISTS project_holder
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 
USE project_holder;
 
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);