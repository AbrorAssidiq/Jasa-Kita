CREATE DATABASE IF NOT EXISTS jasa_kita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jasa_kita;
CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 location VARCHAR(120) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','provider','admin') NOT NULL DEFAULT 'customer',
 provider_status ENUM('not_applied','pending','approved','rejected') NOT NULL DEFAULT 'not_applied',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 slug VARCHAR(120) NOT NULL UNIQUE,
 description TEXT NULL
);
CREATE TABLE IF NOT EXISTS services (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_id BIGINT UNSIGNED NOT NULL,
 category_id INT UNSIGNED NULL,
 title VARCHAR(180) NOT NULL,
 description TEXT,
 base_price DECIMAL(14,2) NOT NULL DEFAULT 0,
 status ENUM('draft','active','paused') NOT NULL DEFAULT 'draft',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(provider_id) REFERENCES users(id),
 FOREIGN KEY(category_id) REFERENCES categories(id)
);
CREATE TABLE IF NOT EXISTS orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 customer_id BIGINT UNSIGNED NOT NULL,
 provider_id BIGINT UNSIGNED NOT NULL,
 service_id BIGINT UNSIGNED NOT NULL,
 status VARCHAR(40) NOT NULL DEFAULT 'waiting_provider',
 total DECIMAL(14,2) NOT NULL,
 start_otp_hash VARCHAR(255) NULL,
 finish_otp_hash VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(customer_id) REFERENCES users(id),
 FOREIGN KEY(provider_id) REFERENCES users(id),
 FOREIGN KEY(service_id) REFERENCES services(id)
);
INSERT IGNORE INTO categories(name,slug,description) VALUES
('Rumah & Bangunan','rumah-bangunan','Perbaikan, renovasi, dan perawatan rumah'),
('Kebersihan','kebersihan','Layanan kebersihan rumah dan area kerja'),
('Teknologi','teknologi','Komputer, jaringan, dan kebutuhan digital'),
('Kendaraan','kendaraan','Servis dan perawatan kendaraan'),
('Acara & Hiburan','acara-hiburan','Kebutuhan acara dan hiburan');
