CREATE DATABASE IF NOT EXISTS jasa_kita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jasa_kita;
CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 business_name VARCHAR(150) NULL,
 business_image_path VARCHAR(255) NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 location VARCHAR(120) NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('customer','provider','admin') NOT NULL DEFAULT 'customer',
 provider_status ENUM('not_applied','pending','approved','rejected') NOT NULL DEFAULT 'not_applied',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS password_resets (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 token_hash CHAR(64) NULL UNIQUE,
 request_ip VARCHAR(45) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 expires_at DATETIME NULL,
 used_at DATETIME NULL,
 INDEX idx_password_resets_ip_created (request_ip, created_at),
 INDEX idx_password_resets_user_created (user_id, created_at),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
ALTER TABLE users
 ADD COLUMN IF NOT EXISTS business_name VARCHAR(150) NULL AFTER name,
 ADD COLUMN IF NOT EXISTS business_image_path VARCHAR(255) NULL AFTER business_name,
 ADD COLUMN IF NOT EXISTS latitude DECIMAL(10,7) NULL AFTER location,
 ADD COLUMN IF NOT EXISTS longitude DECIMAL(10,7) NULL AFTER latitude;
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
CREATE TABLE IF NOT EXISTS admin_order_notes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id BIGINT UNSIGNED NOT NULL,
 admin_id BIGINT UNSIGNED NOT NULL,
 note TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_admin_order_notes_order_created (order_id, created_at),
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(admin_id) REFERENCES users(id)
);
INSERT IGNORE INTO categories(name,slug,description) VALUES
('Rumah & Bangunan','rumah-bangunan','Perbaikan, renovasi, dan perawatan rumah'),
('Kebersihan','kebersihan','Layanan kebersihan rumah dan area kerja'),
('Teknologi','teknologi','Komputer, jaringan, dan kebutuhan digital'),
('Kendaraan','kendaraan','Servis dan perawatan kendaraan'),
('Acara & Hiburan','acara-hiburan','Kebutuhan acara dan hiburan'),
('Kecantikan & Perawatan Diri','kecantikan-perawatan-diri','Layanan perawatan rambut, rias, dan kecantikan'),
('Kesehatan & Kebugaran','kesehatan-kebugaran','Layanan kebugaran dan pendampingan kesehatan non-medis'),
('Pendidikan & Kursus','pendidikan-kursus','Les privat, pelatihan, dan kursus keterampilan'),
('Makanan & Katering','makanan-katering','Jasa memasak, penyediaan makanan, dan katering'),
('Pindahan & Logistik','pindahan-logistik','Jasa pindahan, pengangkutan, dan pengiriman barang');

INSERT IGNORE INTO users(name,email,phone,location,password_hash,role,provider_status) VALUES
('Udara Sejuk Service','demo.udara-sejuk@example.test','081200000001','Jakarta','$2y$10$B6T5bRX39OoOldIaVbpaKepM9MZtOd906tVRxTxeKSOzu9vgz5IVa','provider','approved'),
('Pipa Prima','demo.pipa-prima@example.test','081200000002','Bandung','$2y$10$M.HmJUuYNbrcz0VTf1iQPu52f40cbG22VqsExAgaFDHl6r0PUdlPK','provider','approved'),
('Listrik Aman','demo.listrik-aman@example.test','081200000003','Surabaya','$2y$10$g47ALCTeB9sDSB2Nrx00LeEIoz5vxMJt4boB9h84f5AHx0h2FIP7O','provider','approved'),
('Atap Tangguh','demo.atap-tangguh@example.test','081200000004','Yogyakarta','$2y$10$yldEkXP/icdz82hRKB1xUuYOge1eCjRO81z3UaKnnW4i9wK3GCOyG','provider','approved'),
('Pompa Lancar','demo.pompa-lancar@example.test','081200000005','Medan','$2y$10$NHIdkNdb25sWniqRw2JO3eTx.tD1fmAO8u8XwOfAhq0GiUinOlCXW','provider','approved'),
('Keramik Rapi','demo.keramik-rapi@example.test','081200000006','Bandung','$2y$10$7.pDpGSzjEayzPHH9fDVi.sKeQiD0sBrgzmgNiDIhR/rg.sr59ehy','provider','approved'),
('Pintu Sentosa','demo.pintu-sentosa@example.test','081200000007','Medan','$2y$10$bSIhvqUrgCGTXWAjzQw9COLvPC9IPZxXjfn7TZnmHqmGei6SXxNUq','provider','approved'),
('Plafon Sejahtera','demo.plafon-sejahtera@example.test','081200000008','Jakarta','$2y$10$zLZCRGraRzVnCJRJpMV.b.OQOsz69eMSuT14X65ZlQ3EcvOrAtN8W','provider','approved');

-- Demo coordinates use city centers and can be replaced with provider GPS locations.
UPDATE users
SET latitude = CASE location
        WHEN 'Jakarta' THEN -6.2088
        WHEN 'Bandung' THEN -6.9175
        WHEN 'Surabaya' THEN -7.2575
        WHEN 'Yogyakarta' THEN -7.7956
        WHEN 'Medan' THEN 3.5952
        ELSE latitude
    END,
    longitude = CASE location
        WHEN 'Jakarta' THEN 106.8456
        WHEN 'Bandung' THEN 107.6191
        WHEN 'Surabaya' THEN 112.7521
        WHEN 'Yogyakarta' THEN 110.3695
        WHEN 'Medan' THEN 98.6722
        ELSE longitude
    END
WHERE role = 'provider'
  AND email LIKE '%@example.test'
  AND latitude IS NULL
  AND longitude IS NULL
  AND location IN ('Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Medan');

INSERT INTO services(provider_id,category_id,title,description,base_price,status)
SELECT provider.id, category.id, demo.title, demo.description, demo.base_price, 'active'
FROM (
    SELECT 'demo.udara-sejuk@example.test' AS email, 'Cuci AC dan perawatan berkala' AS title, 'Pembersihan filter dan unit AC rumah agar udara tetap sejuk dan nyaman.' AS description, 150000 AS base_price
    UNION ALL SELECT 'demo.pipa-prima@example.test', 'Perbaikan pipa bocor', 'Pemeriksaan sambungan dan perbaikan kebocoran pipa air rumah.', 125000
    UNION ALL SELECT 'demo.listrik-aman@example.test', 'Servis instalasi listrik rumah', 'Pemeriksaan stopkontak, sakelar, dan instalasi listrik dasar rumah.', 175000
    UNION ALL SELECT 'demo.atap-tangguh@example.test', 'Perbaikan atap dan talang', 'Pengecekan dan perbaikan atap atau talang yang bocor.', 200000
    UNION ALL SELECT 'demo.pompa-lancar@example.test', 'Servis pompa air rumah', 'Pemeriksaan pompa air rumah yang bermasalah atau tidak mengalir.', 160000
    UNION ALL SELECT 'demo.keramik-rapi@example.test', 'Pemasangan dan perbaikan keramik', 'Pemasangan keramik baru dan penggantian keramik rumah yang retak.', 225000
    UNION ALL SELECT 'demo.pintu-sentosa@example.test', 'Perbaikan pintu dan kunci', 'Perbaikan pintu rumah yang macet serta penggantian kunci dasar.', 120000
    UNION ALL SELECT 'demo.plafon-sejahtera@example.test', 'Perbaikan plafon rumah', 'Perbaikan plafon rusak dan pengecekan kerusakan ringan pada dinding.', 200000
) AS demo
JOIN users AS provider
    ON provider.email = demo.email
    AND provider.role = 'provider'
    AND provider.provider_status = 'approved'
JOIN categories AS category
    ON category.slug = 'rumah-bangunan'
WHERE NOT EXISTS (
    SELECT 1
    FROM services AS existing_service
    WHERE existing_service.provider_id = provider.id
      AND existing_service.title = demo.title
);
