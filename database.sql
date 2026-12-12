-- Import via phpMyAdmin (tab Import) atau jalankan langsung di tab SQL.
CREATE DATABASE IF NOT EXISTS `travel_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `travel_db`;

DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `packages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `location` VARCHAR(100) NOT NULL,
  `category` ENUM('Pantai','Gunung','Budaya') NOT NULL,
  `price` DECIMAL(12,2) NOT NULL,
  `duration` VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `itinerary` TEXT NOT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_packages_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `package_id` INT UNSIGNED NOT NULL,
  `customer_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `travel_date` DATE NOT NULL,
  `guests` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `total_price` DECIMAL(14,2) NOT NULL,
  `status` ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bookings_user` (`user_id`),
  KEY `idx_bookings_package` (`package_id`),
  KEY `idx_bookings_status` (`status`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun admin default: admin / admin123 (segera ganti setelah login pertama)
INSERT INTO `admins` (`username`, `password_hash`) VALUES
('admin', '$2y$10$qjlihxTabiN6j/TSYLwNBu9kncbhZKOv2JtdQRORiW98IvsL.bZ3i');

INSERT INTO `packages` (`title`, `location`, `category`, `price`, `duration`, `description`, `itinerary`, `image_url`) VALUES
('Pesona Nusa Penida', 'Bali', 'Pantai', 2750000.00, '3 Hari 2 Malam',
 'Jelajahi tebing dramatis Kelingking, Angel''s Billabong, dan Crystal Bay dengan snorkeling bersama pari manta.',
 'Hari 1: Penyeberangan ke Nusa Penida, check-in hotel, Crystal Bay sunset.\nHari 2: Kelingking Beach, Angel''s Billabong, Broken Beach, snorkeling Manta Point.\nHari 3: Sarapan, Atuh Beach, kembali ke Bali.',
 'https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&w=1200&q=80'),
('Surga Bawah Laut Raja Ampat', 'Papua Barat', 'Pantai', 8900000.00, '5 Hari 4 Malam',
 'Berlayar di gugusan pulau karst Wayag dan Piaynemo, menyelam di salah satu keanekaragaman laut terbaik dunia.',
 'Hari 1: Tiba di Sorong, transfer ke Waisai.\nHari 2: Island hopping Pianemo.\nHari 3: Snorkeling Arborek dan Manta Sandy.\nHari 4: Telaga Bintang dan Wayag.\nHari 5: Kembali ke Sorong.',
 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=1200&q=80'),
('Sunrise Gunung Bromo', 'Jawa Timur', 'Gunung', 1850000.00, '2 Hari 1 Malam',
 'Saksikan matahari terbit dari Penanjakan, naik jeep melintasi lautan pasir, dan berdiri di tepi kawah Bromo.',
 'Hari 1: Jemput di Malang/Surabaya, perjalanan ke Cemoro Lawang, istirahat.\nHari 2: Jeep 03.30 ke Penanjakan, Lautan Pasir, Pura Luhur Poten, kawah Bromo, Bukit Teletubbies, antar kembali.',
 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1200&q=80'),
('Trekking Padar & Komodo', 'Labuan Bajo, NTT', 'Gunung', 5400000.00, '4 Hari 3 Malam',
 'Mendaki Bukit Padar untuk panorama tiga teluk, bertemu komodo di habitat aslinya, dan menginap di atas kapal phinisi.',
 'Hari 1: Tiba di Labuan Bajo, naik kapal, Kelor Island.\nHari 2: Padar trekking, Pink Beach.\nHari 3: Komodo National Park, Manta Point.\nHari 4: Kembali ke Labuan Bajo.',
 'https://images.unsplash.com/photo-1571366343168-631c5bcca7a4?auto=format&fit=crop&w=1200&q=80'),
('Wisata Budaya Borobudur & Jogja', 'Yogyakarta', 'Budaya', 2100000.00, '3 Hari 2 Malam',
 'Sunrise di Candi Borobudur, Prambanan, Keraton, Malioboro, dan workshop batik tradisional.',
 'Hari 1: Keraton, Taman Sari, workshop batik, Malioboro.\nHari 2: Sunrise Borobudur, Candi Mendut, Prambanan, pertunjukan Ramayana.\nHari 3: Sarapan, belanja oleh-oleh, antar ke bandara/stasiun.',
 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1200&q=80'),
('Ubud Seni & Tradisi Bali', 'Ubud, Bali', 'Budaya', 2450000.00, '3 Hari 2 Malam',
 'Menyelami seni dan ritual Bali: pura, sawah terasering Tegalalang, tari Kecak, dan kelas memasak.',
 'Hari 1: Tiba, Monkey Forest, Puri Saren, tari Legong.\nHari 2: Tegalalang, Tirta Empul, kelas memasak Bali.\nHari 3: Pasar Seni Ubud, antar ke bandara.',
 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80');
