-- ============================================================================
-- WarLok Laravel 12 Database Dump (phpMyAdmin / MySQL / MariaDB XAMPP)
-- Database: warlok_tubes
-- Akun Admin    : username = admin          | password = WarlokPro123
-- Akun Konsumen : username = Dhafy          | password = 12345678
-- Akun Merchant : username = warungberkah   | password = 12345678 (Warung Berkah Bojongsoang)
--                 username = kiosmajujaya   | password = 12345678 (Kios Maju Jaya)
--                 username = sembakomandiri | password = 12345678 (Toko Sembako Mandiri)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `warlok_tubes`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `warlok_tubes`;

SET FOREIGN_KEY_CHECKS = 0;

-- Hapus data admin & konsumen lama terlebih dahulu jika tabel users sudah ada
DROP TABLE IF EXISTS `cart_items`;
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

-- Pastikan tidak ada data admin atau konsumen lama
DELETE FROM `users` WHERE `role` IN ('admin', 'konsumen');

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

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `cart_items_store_id_foreign` (`store_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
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
('0001_01_01_000002_create_jobs_table', 1),
('2026_12_11_000001_create_warlok_tables', 1);

-- SEED USERS BARU (Admin: WarlokPro123 | Konsumen Dhafy & Merchant: 12345678)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `status_verifikasi`, `alamat`, `no_identitas`) VALUES
(1, 'Administrator WarLok', 'admin', 'admin@warlok.id', '$2y$10$aum1AvGLdazTIbUT2i0xxeIKZ5guc9YYwwIfGb/W0INTAnTzcjW8q', 'admin', 'approved', 'Gedung Admin WarLok', 'ADM-001'),
(2, 'Dhafy', 'Dhafy', 'dhafy@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'konsumen', 'approved', 'Jl. Telekomunikasi Bojongsoang', 'NIM-1301220001'),
(3, 'Pemilik Warung Berkah', 'warungberkah', 'warungberkah@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Telekomunikasi No. 1', 'NIB-3204000001'),
(4, 'Pemilik Kios Maju Jaya', 'kiosmajujaya', 'kiosmajujaya@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Buahbatu No. 45', 'NIB-3204000002'),
(5, 'Pemilik Toko Sembako Mandiri', 'sembakomandiri', 'sembakomandiri@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Dayeuhkolot No. 12', 'NIB-3204000003');

-- SEED STORES (Sesuai 3 toko pada database db_warlok)
INSERT INTO `stores` (`id`, `user_id`, `nama_toko`, `alamat_koordinat`, `nomor_legalitas`, `jarak_meter`, `sudut_peta`, `is_buka`, `target_bulanan`) VALUES
(1, 3, 'Warung Berkah Bojongsoang', 'Jl. Telekomunikasi No. 1 (-6.9740, 107.6308)', 'NIB-3204000001', 150, 35, 1, 20000000),
(2, 4, 'Kios Maju Jaya', 'Jl. Buahbatu No. 45 (-6.9685, 107.6345)', 'NIB-3204000002', 450, 145, 1, 18000000),
(3, 5, 'Toko Sembako Mandiri', 'Jl. Dayeuhkolot No. 12 (-6.9810, 107.6275)', 'NIB-3204000003', 750, 260, 1, 25000000);

-- SEED PRODUCTS (Sesuai 7 produk pada database db_warlok)
INSERT INTO `products` (`id`, `store_id`, `sku`, `nama_produk`, `kategori`, `satuan`, `harga`, `stok`, `stok_minimum`, `gambar`, `is_aktif`, `vote_sesuai`, `vote_kosong`) VALUES
(1, 1, 'WRK-001', 'Indomie Goreng 85g', 'Makanan instan', 'Bungkus (Satuan)', 3500, 40, 10, 'indomie goreng cabe ijo.jpeg', 1, 24, 0),
(2, 1, 'WRK-002', 'Beras Pandan Wangi', 'Bahan pokok', 'Karung 5kg', 72000, 3, 5, 'beras.jpeg', 1, 15, 0),
(3, 1, 'WRK-003', 'Air Mineral 600ml', 'Minuman', 'Botol', 4000, 0, 10, 'air kemasan.jpeg', 0, 8, 3),
(4, 2, 'KMJ-001', 'Telur Ayam Ras 1kg', 'Bahan pokok', 'Kilogram (kg)', 28000, 15, 5, 'telur.jpeg', 1, 19, 0),
(5, 2, 'KMJ-002', 'Sabun Cuci Piring 400ml', 'Kebersihan', 'Pouch', 12500, 4, 5, 'sabun.jpeg', 1, 11, 0),
(6, 3, 'TSM-001', 'Gas LPG 3kg', 'Bahan pokok', 'Tabung', 21000, 8, 5, NULL, 1, 14, 1),
(7, 3, 'TSM-002', 'Kopi Sachet Renceng', 'Minuman', 'Renceng (10 Sachet)', 14000, 20, 5, NULL, 1, 16, 0);

INSERT INTO `reservations` (`id`, `kode_reservasi`, `user_id`, `store_id`, `product_id`, `jumlah`, `total_harga`, `durasi_menit`, `metode_bayar`, `status`) VALUES
(1, 'WLK-8821', 2, 1, 1, 2, 7000, 30, 'Tunai / QRIS di Warung', 'ready'),
(2, 'WLK-8822', 2, 2, 4, 1, 28000, 30, 'Bayar Tunai di Tempat', 'completed');

INSERT INTO `reviews` (`id`, `user_id`, `store_id`, `rating`, `status_akurasi`, `komentar`, `balasan_merchant`) VALUES
(1, 2, 1, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Stok Indomie Goreng dan Beras Pandan Wangi di Warung Berkah Bojongsoang sangat akurat sesuai aplikasi.', 'Terima kasih atas ulasannya, ditunggu kunjungan berikutnya di Warung Berkah Bojongsoang.');

SET FOREIGN_KEY_CHECKS = 1;
