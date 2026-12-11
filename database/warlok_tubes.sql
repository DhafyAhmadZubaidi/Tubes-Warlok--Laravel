-- ============================================================================
-- WarLok Laravel 12 Database Dump (phpMyAdmin / MySQL / MariaDB XAMPP)
-- Database: warlok_tubes
-- Akun Admin Default : username = admin  | password = admin123
-- Akun Merchant Demo : username = busiti | password = password123
-- Akun Konsumen Demo : username = rakha  | password = password123
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `warlok_tubes`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `warlok_tubes`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `stores`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','merchant','konsumen') NOT NULL DEFAULT 'konsumen',
  `status_verifikasi` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `alamat` varchar(255) DEFAULT NULL,
  `no_identitas` varchar(255) DEFAULT NULL,
  `catatan_verifikasi` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_toko` varchar(255) NOT NULL,
  `alamat_koordinat` varchar(255) NOT NULL,
  `nomor_legalitas` varchar(255) NOT NULL,
  `jarak_meter` int(11) NOT NULL DEFAULT 250,
  `sudut_peta` int(11) NOT NULL DEFAULT 45,
  `is_buka` tinyint(1) NOT NULL DEFAULT 1,
  `target_bulanan` bigint(20) NOT NULL DEFAULT 20000000,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `stores_user_id_foreign` (`user_id`),
  CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL DEFAULT 'Bahan pokok',
  `satuan` varchar(255) NOT NULL DEFAULT 'Bungkus (Satuan)',
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 5,
  `gambar` varchar(255) DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `vote_sesuai` int(11) NOT NULL DEFAULT 0,
  `vote_kosong` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `products_store_id_foreign` (`store_id`),
  CONSTRAINT `products_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_reservasi` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `durasi_menit` int(11) NOT NULL DEFAULT 30,
  `metode_bayar` varchar(255) NOT NULL DEFAULT 'Tunai / QRIS di Warung',
  `status` enum('pending','ready','completed','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `batas_ambil` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_kode_reservasi_unique` (`kode_reservasi`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_store_id_foreign` (`store_id`),
  KEY `reservations_product_id_foreign` (`product_id`),
  CONSTRAINT `reservations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `status_akurasi` varchar(255) NOT NULL,
  `komentar` text NOT NULL,
  `balasan_merchant` text DEFAULT NULL,
  `dibalas_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_store_id_foreign` (`store_id`),
  CONSTRAINT `reviews_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('2026_12_11_000001_create_warlok_tables', 1);

-- SEED USERS (Admin: admin / admin123)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `status_verifikasi`, `alamat`, `no_identitas`) VALUES
(1, 'Administrator WarLok', 'admin', 'admin@warlok.id', '$2y$10$H7WuGj8DIQjYMD2ApgvTDuJucTZ7f.NpSmbD4OJwFxkN.6oJxmyka', 'admin', 'approved', 'Gedung Rektorat Kampus', 'ADM-001'),
(2, 'Siti Aminah', 'busiti', 'busiti@warlok.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'merchant', 'approved', 'Jl. Telekomunikasi No. 14', 'NIB-32041100482'),
(3, 'Dedi Kurniawan', 'pakdedi', 'pakdedi@warlok.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'merchant', 'approved', 'Jl. Ciganitri Raya No. 8', 'NIB-32041100819'),
(4, 'Budi Santoso', 'tokomaju', 'tokomaju@warlok.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'merchant', 'approved', 'Jl. Sukabirus No. 45', 'NIB-32041101234'),
(5, 'Pak Hendra', 'pakhendra', 'hendra@warlok.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'merchant', 'pending', 'Jl. Sukapura No. 22', 'NIB-32041199201'),
(6, 'Rakha Abdillah', 'rakha', 'rakha@student.telkomuniversity.ac.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'konsumen', 'approved', 'Kos Sukapura No. 12', 'NIM-1301220011'),
(7, 'Dimas Pratama', 'dimas', 'dimas@student.telkomuniversity.ac.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'konsumen', 'approved', 'Kos Ciganitri Asri', 'NIM-1301220029'),
(8, 'Siti Rahma', 'sitirahma', 'sitirahma@student.telkomuniversity.ac.id', '$2y$10$shFCQAg0rNc5KrkpOMnUWuUYnerZxJemdvCxgmif/EiMY0IKwrkYa', 'konsumen', 'pending', 'Kos Melati Bojongsoang', 'NIM-1301220084');

INSERT INTO `stores` (`id`, `user_id`, `nama_toko`, `alamat_koordinat`, `nomor_legalitas`, `jarak_meter`, `sudut_peta`, `is_buka`, `target_bulanan`) VALUES
(1, 2, 'Warung Bu Siti', 'Jl. Telekomunikasi No. 14 (-6.9740, 107.6308)', 'NIB-32041100482', 85, 35, 1, 20000000),
(2, 3, 'Warung Pak Dedi', 'Jl. Ciganitri Raya No. 8 (-6.9762, 107.6341)', 'NIB-32041100819', 420, 260, 1, 15000000),
(3, 4, 'Toko Maju', 'Jl. Sukabirus No. 45 (-6.9785, 107.6290)', 'NIB-32041101234', 700, 130, 1, 25000000),
(4, 5, 'Toko Sembako Berkah Jaya', 'Jl. Sukapura No. 22 (-6.9739, 107.6321)', 'NIB-32041199201', 190, 195, 1, 15000000);

INSERT INTO `products` (`id`, `store_id`, `sku`, `nama_produk`, `kategori`, `satuan`, `harga`, `stok`, `stok_minimum`, `gambar`, `is_aktif`, `vote_sesuai`, `vote_kosong`) VALUES
(1, 1, 'IND-GRG-85', 'Indomie Goreng Reguler (85g)', 'Makanan instan', 'Bungkus (Satuan)', 3100, 18, 20, 'indomie goreng cabe ijo.jpeg', 1, 42, 0),
(2, 1, 'BRS-STR-05', 'Beras Setra Ramos (Karung 5kg)', 'Bahan pokok', 'Karung 5kg', 69500, 2, 5, 'beras.jpeg', 1, 19, 0),
(3, 1, 'TLR-AYM-01', 'Telur Ayam Ras Grade A (1kg)', 'Bahan pokok', 'Kilogram (kg)', 27500, 16, 8, 'telur.jpeg', 1, 31, 1),
(4, 1, 'AIR-MNR-600', 'Air Mineral 600 ml', 'Minuman', 'Botol', 3000, 40, 10, 'air kemasan.jpeg', 1, 25, 0),
(5, 1, 'LPG-3KG-01', 'Gas LPG 3kg Subsidi (Tabung)', 'Bahan pokok', 'Tabung', 21000, 0, 5, NULL, 0, 5, 8),
(6, 2, 'IND-STO-70', 'Indomie Soto 70 g', 'Makanan instan', 'Bungkus (Satuan)', 3200, 12, 10, 'indomie soto.jpeg', 1, 14, 2),
(7, 2, 'SBN-CCP-400', 'Sabun Cuci Piring 400 ml', 'Kebersihan', 'Pouch', 12500, 5, 5, 'sabun.jpeg', 1, 9, 0),
(8, 3, 'IND-GRG-TM', 'Indomie Goreng Reguler (85g)', 'Makanan instan', 'Bungkus (Satuan)', 3300, 24, 10, 'indomie goreng cabe ijo.jpeg', 1, 17, 0),
(9, 3, 'TLR-AYM-TM', 'Telur Ayam Ras Grade A (1kg)', 'Bahan pokok', 'Kilogram (kg)', 28500, 14, 6, 'telur.jpeg', 1, 11, 0);

INSERT INTO `reservations` (`id`, `kode_reservasi`, `user_id`, `store_id`, `product_id`, `jumlah`, `total_harga`, `durasi_menit`, `metode_bayar`, `status`) VALUES
(1, 'WLK-8821', 6, 1, 1, 2, 6200, 30, 'Tunai / QRIS di Warung', 'ready'),
(2, 'WLK-8822', 7, 1, 3, 1, 27500, 30, 'Bayar Tunai di Tempat', 'pending'),
(3, 'WLK-8819', 6, 1, 2, 1, 69500, 30, 'QRIS di Warung', 'completed');

INSERT INTO `reviews` (`id`, `user_id`, `store_id`, `rating`, `status_akurasi`, `komentar`, `balasan_merchant`) VALUES
(1, 7, 1, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Stok Indomie dan telur sangat akurat sesuai aplikasi. Ibu pemilik warung ramah dan cepat menyiapkan barang reservasi.', 'Terima kasih Mas Dimas! Ditunggu belanja berikutnya di Warung Bu Siti ya.'),
(2, 6, 1, 4, 'Stok & Harga Akurat Sesuai Aplikasi', 'Hold stok 30 menit sangat membantu saat pulang kuliah sore. Gas LPG saja yang tadi kebetulan habis.', NULL),
(3, 6, 2, 3, 'Harga di Kasir Berbeda dengan Aplikasi', 'Barang tersedia lengkap, namun harga sabun cuci piring naik Rp 500 dari yang tertera.', NULL);

SET FOREIGN_KEY_CHECKS = 1;
