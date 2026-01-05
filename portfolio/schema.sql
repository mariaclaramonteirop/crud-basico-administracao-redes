CREATE DATABASE IF NOT EXISTS portfolio_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_site;

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    description TEXT,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
