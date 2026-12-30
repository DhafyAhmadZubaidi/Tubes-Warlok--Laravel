-- ============================================================================
-- WarLok Laravel 12 Database Dump (phpMyAdmin / MySQL / MariaDB XAMPP)
-- Database: warlok_tubes
-- Catatan Keamanan: Ganti seluruh password akun bawaan segera setelah instalasi
-- melalui menu Profil & Ganti Password masing-masing peran (termasuk Admin).
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `warlok_tubes`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `warlok_tubes`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `product_votes`;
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
  `status_verifikasi` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `alamat` varchar(255) DEFAULT NULL,
  `no_identitas` varchar(255) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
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

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama_toko` varchar(255) NOT NULL,
  `alamat_koordinat` varchar(255) NOT NULL,
  `latitude` decimal(10,7) NOT NULL DEFAULT -6.9740000,
  `longitude` decimal(10,7) NOT NULL DEFAULT 107.6308000,
  `nomor_legalitas` varchar(255) NOT NULL,
  `jarak_meter` int(11) NOT NULL DEFAULT 250,
  `sudut_peta` int(11) NOT NULL DEFAULT 45,
  `is_buka` tinyint(1) NOT NULL DEFAULT 1,
  `jam_buka` varchar(10) NOT NULL DEFAULT '07:00',
  `jam_tutup` varchar(10) NOT NULL DEFAULT '22:00',
  `hari_operasional` varchar(100) NOT NULL DEFAULT 'Senin - Minggu',
  `target_bulanan` bigint(20) NOT NULL DEFAULT 20000000,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stores_user_id_unique` (`user_id`),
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
  `payment_status` varchar(30) NOT NULL DEFAULT 'unpaid',
  `midtrans_order_id` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','ready','completed','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `batas_ambil` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_kode_reservasi_unique` (`kode_reservasi`),
  KEY `reservations_midtrans_order_id_index` (`midtrans_order_id`),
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
  UNIQUE KEY `reviews_user_id_store_id_unique` (`user_id`,`store_id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_store_id_foreign` (`store_id`),
  CONSTRAINT `reviews_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_votes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `tipe` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_votes_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `product_votes_product_id_foreign` (`product_id`),
  CONSTRAINT `product_votes_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_votes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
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
('2026_12_11_000001_create_warlok_tables', 1),
('2026_12_16_000002_create_cart_items_table', 2),
('2026_12_17_000003_add_ui_ux_columns_to_warlok_tables', 3),
('2026_12_27_000004_add_payment_columns_to_reservations_table', 4),
('2026_12_30_000005_add_security_and_algorithm_improvements', 5);

-- SEED USERS (Ganti password bawaan segera setelah instalasi)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `status_verifikasi`, `alamat`, `no_identitas`) VALUES
(1, 'Administrator WarLok', 'admin', 'admin@warlok.id', '$2y$10$aum1AvGLdazTIbUT2i0xxeIKZ5guc9YYwwIfGb/W0INTAnTzcjW8q', 'admin', 'approved', 'Gedung Admin WarLok', 'ADM-001'),
(2, 'Dhafy', 'Dhafy', 'dhafy@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'konsumen', 'approved', 'Jl. Telekomunikasi Bojongsoang', 'NIM-1301220001'),
(3, 'Pemilik Warung Berkah', 'warungberkah', 'warungberkah@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Telekomunikasi No. 1', 'NIB-3204000001'),
(4, 'Pemilik Kios Maju Jaya', 'kiosmajujaya', 'kiosmajujaya@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Buahbatu No. 45', 'NIB-3204000002'),
(5, 'Pemilik Toko Sembako Mandiri', 'sembakomandiri', 'sembakomandiri@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Dayeuhkolot No. 12', 'NIB-3204000003'),
(6, 'Pemilik Warung Bu Hj. Siti', 'warungsiti', 'warungsiti@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Sukapura No. 18', 'NIB-3204000004'),
(7, 'Pemilik Warung Madura 24 Jam PGA', 'warungmadurapga', 'warungmadurapga@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Sukabirus PGA No. 7', 'NIB-3204000005'),
(8, 'Pemilik Kios Barokah Sukabirus', 'kiosbarokah', 'kiosbarokah@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Gg. Radio Sukabirus No. 22', 'NIB-3204000006'),
(9, 'Pemilik Toko Sumber Rezeki', 'sumberrezeki', 'sumberrezeki@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Raya Bojongsoang No. 88', 'NIB-3204000007'),
(10, 'Pemilik Warung Pak Asep Ciganitri', 'warungpakasep', 'warungpakasep@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Ciganitri Raya No. 31', 'NIB-3204000008'),
(11, 'Pemilik Minimarket Lokal Podomoro', 'lokalpodomoro', 'lokalpodomoro@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Terusan Buahbatu No. 112', 'NIB-3204000009'),
(12, 'Pemilik Warung Kang Dedi', 'warungkangdedi', 'warungkangdedi@warlok.id', '$2y$10$PiJF28RhF8rp16xooIQineWB8/Ztd2fkGiKJChpiI/qftKtdUpa6W', 'merchant', 'approved', 'Jl. Raya Dayeuhkolot No. 104', 'NIB-3204000010');

-- SEED STORES (10 Warung Lokal Sekitar Kampus + Koordinat Leaflet + Jarak Haversine Akurat + Jam Operasional)
INSERT INTO `stores` (`id`, `user_id`, `nama_toko`, `alamat_koordinat`, `latitude`, `longitude`, `nomor_legalitas`, `jarak_meter`, `sudut_peta`, `is_buka`, `jam_buka`, `jam_tutup`, `hari_operasional`, `target_bulanan`) VALUES
(1, 3, 'Warung Berkah Bojongsoang', 'Jl. Telekomunikasi No. 1 (-6.9740, 107.6308)', -6.9740000, 107.6308000, 'NIB-3204000001', 85, 35, 1, '06:30', '22:00', 'Senin - Minggu', 20000000),
(2, 4, 'Kios Maju Jaya', 'Jl. Buahbatu No. 45 (-6.9712, 107.6338)', -6.9712000, 107.6338000, 'NIB-3204000002', 433, 145, 1, '07:00', '21:30', 'Senin - Sabtu', 18000000),
(3, 5, 'Toko Sembako Mandiri', 'Jl. Dayeuhkolot No. 12 (-6.9776, 107.6272)', -6.9776000, 107.6272000, 'NIB-3204000003', 601, 260, 1, '07:30', '22:30', 'Senin - Minggu', 25000000),
(4, 6, 'Warung Bu Hj. Siti', 'Jl. Sukapura No. 18 (-6.9705, 107.6285)', -6.9705000, 107.6285000, 'NIB-3204000004', 382, 310, 1, '06:00', '22:00', 'Senin - Minggu', 19000000),
(5, 7, 'Warung Madura 24 Jam PGA', 'Jl. Sukabirus PGA No. 7 (-6.9762, 107.6329)', -6.9762000, 107.6329000, 'NIB-3204000005', 417, 115, 1, '00:00', '23:59', 'Setiap Hari (24 Jam)', 28000000),
(6, 8, 'Kios Barokah Sukabirus', 'Gg. Radio Sukabirus No. 22 (-6.9788, 107.6345)', -6.9788000, 107.6345000, 'NIB-3204000006', 754, 130, 1, '06:30', '21:30', 'Senin - Minggu', 16500000),
(7, 9, 'Toko Kelontong Sumber Rezeki', 'Jl. Raya Bojongsoang No. 88 (-6.9685, 107.6378)', -6.9685000, 107.6378000, 'NIB-3204000007', 966, 65, 1, '07:00', '22:00', 'Senin - Sabtu', 22000000),
(8, 10, 'Warung Pak Asep Ciganitri', 'Jl. Ciganitri Raya No. 31 (-6.9795, 107.6415)', -6.9795000, 107.6415000, 'NIB-3204000008', 1396, 105, 1, '06:00', '21:00', 'Senin - Minggu', 17000000),
(9, 11, 'Minimarket Lokal Podomoro', 'Jl. Terusan Buahbatu No. 112 (-6.9652, 107.6392)', -6.9652000, 107.6392000, 'NIB-3204000009', 1317, 48, 1, '07:00', '23:00', 'Senin - Minggu', 32000000),
(10, 12, 'Warung Sembako Kang Dedi', 'Jl. Raya Dayeuhkolot No. 104 (-6.9854, 107.6225)', -6.9854000, 107.6225000, 'NIB-3204000010', 1609, 225, 1, '06:30', '21:30', 'Senin - Minggu', 21000000);

-- SEED PRODUCTS (65 Produk Warung Lokal: 36 Produk Warung 1-3 + 29 Produk Warung 4-10)
INSERT INTO `products` (`id`, `store_id`, `sku`, `nama_produk`, `kategori`, `satuan`, `harga`, `stok`, `stok_minimum`, `gambar`, `is_aktif`, `vote_sesuai`, `vote_kosong`) VALUES
(1, 1, 'WRK-001', 'Indomie Goreng 85g', 'Makanan instan', 'Bungkus (Satuan)', 3500, 45, 10, 'indomie goreng cabe ijo.jpeg', 1, 24, 0),
(2, 1, 'WRK-002', 'Beras Pandan Wangi 5kg', 'Bahan pokok', 'Karung 5kg', 72000, 12, 5, 'beras.jpeg', 1, 18, 0),
(3, 1, 'WRK-003', 'Air Mineral 600ml', 'Minuman', 'Botol', 4000, 36, 10, 'air kemasan.jpeg', 1, 14, 1),
(4, 2, 'KMJ-001', 'Telur Ayam Ras 1kg', 'Bahan pokok', 'Kilogram (kg)', 28000, 25, 5, 'telur.jpeg', 1, 19, 0),
(5, 2, 'KMJ-002', 'Sabun Cuci Piring 400ml', 'Kebersihan', 'Pouch', 12500, 4, 5, 'sabun.jpeg', 1, 11, 0),
(6, 3, 'TSM-001', 'Gas LPG 3kg', 'Bahan pokok', 'Tabung', 21000, 14, 5, 'gas-lpg-3kg.jpg', 1, 16, 1),
(7, 3, 'TSM-002', 'Kopi Sachet Renceng', 'Minuman', 'Renceng (10 Sachet)', 14000, 25, 5, 'kopi-renceng.jpg', 1, 16, 0),
(8, 1, 'WRK-004', 'Minyak Goreng Sawit Pouch 1L', 'Bahan pokok', 'Pouch', 17500, 24, 5, 'minyak-goreng.jpg', 1, 21, 0),
(9, 1, 'WRK-005', 'Telur Ayam Ras Segar 1kg', 'Bahan pokok', 'Kilogram (kg)', 28500, 20, 5, 'telur.jpeg', 1, 17, 0),
(10, 1, 'WRK-006', 'Gula Pasir Putih Kristal 1kg', 'Bahan pokok', 'Kilogram (kg)', 17500, 18, 5, 'gula-pasir.jpg', 1, 15, 0),
(11, 1, 'WRK-007', 'Tepung Terigu Serbaguna 1kg', 'Bahan pokok', 'Kilogram (kg)', 13500, 16, 5, 'tepung-terigu.jpg', 1, 13, 0),
(12, 1, 'WRK-008', 'Gas LPG 3kg (Tukar Tabung)', 'Bahan pokok', 'Tabung', 22000, 4, 5, 'gas-lpg-3kg.jpg', 1, 19, 0),
(13, 1, 'WRK-009', 'Indomie Kuah Soto Mie 70g', 'Makanan instan', 'Bungkus (Satuan)', 3300, 40, 10, 'indomie soto.jpeg', 1, 22, 0),
(14, 1, 'WRK-010', 'Kecap Manis Botol 275ml', 'Bahan pokok', 'Botol', 15500, 14, 4, 'kecap-manis.jpg', 1, 12, 0),
(15, 1, 'WRK-011', 'Kopi Susu Instan Renceng', 'Minuman', 'Renceng (10 Sachet)', 14500, 22, 5, 'kopi-renceng.jpg', 1, 16, 0),
(16, 1, 'WRK-012', 'Air Mineral Galon Isi Ulang 19L', 'Minuman', 'Galon 19L', 20000, 15, 4, 'air-galon.jpg', 1, 14, 0),
(17, 2, 'KMJ-003', 'Beras Setra Ramos Pulen 5kg', 'Bahan pokok', 'Karung 5kg', 71000, 14, 4, 'beras.jpeg', 1, 16, 0),
(18, 2, 'KMJ-004', 'Minyak Goreng Sawit Pouch 2L', 'Bahan pokok', 'Pouch', 34500, 16, 5, 'minyak-goreng.jpg', 1, 18, 0),
(19, 2, 'KMJ-005', 'Gula Pasir Putih Kristal 1kg', 'Bahan pokok', 'Kilogram (kg)', 17000, 22, 5, 'gula-pasir.jpg', 1, 14, 0),
(20, 2, 'KMJ-006', 'Garam Dapur Beryodium 500g', 'Bahan pokok', 'Bungkus (Satuan)', 5500, 30, 6, 'garam-dapur.jpg', 1, 12, 0),
(21, 2, 'KMJ-007', 'Margarin Serbaguna Sachet 200g', 'Bahan pokok', 'Bungkus (Satuan)', 9500, 20, 5, 'margarin.jpg', 1, 13, 0),
(22, 2, 'KMJ-008', 'Sarden Kaleng Saus Cabai 155g', 'Makanan instan', 'Kaleng', 11500, 24, 5, 'sarden-kaleng.jpg', 1, 15, 0),
(23, 2, 'KMJ-009', 'Saus Sambal Asli Botol 335ml', 'Bahan pokok', 'Botol', 14500, 15, 4, 'saus-sambal.jpg', 1, 11, 0),
(24, 2, 'KMJ-010', 'Teh Celup Asli Kotak (Isi 25)', 'Minuman', 'Kotak', 7500, 28, 5, 'teh-celup.jpg', 1, 17, 0),
(25, 2, 'KMJ-011', 'Susu Kental Manis Renceng', 'Minuman', 'Renceng (10 Sachet)', 15000, 20, 5, 'susu-kental-manis.jpg', 1, 14, 0),
(26, 2, 'KMJ-012', 'Deterjen Bubuk Pakaian 800g', 'Kebersihan', 'Bungkus (Satuan)', 19500, 14, 4, 'deterjen-bubuk.jpg', 1, 10, 0),
(27, 3, 'TSM-003', 'Beras Pandan Wangi Super 5kg', 'Bahan pokok', 'Karung 5kg', 70500, 18, 5, 'beras.jpeg', 1, 20, 0),
(28, 3, 'TSM-004', 'Minyak Goreng Sawit Pouch 1L', 'Bahan pokok', 'Pouch', 17000, 30, 6, 'minyak-goreng.jpg', 1, 23, 0),
(29, 3, 'TSM-005', 'Telur Ayam Ras Pilihan 1kg', 'Bahan pokok', 'Kilogram (kg)', 27500, 22, 5, 'telur.jpeg', 1, 18, 0),
(30, 3, 'TSM-006', 'Gula Pasir Putih Kristal 1kg', 'Bahan pokok', 'Kilogram (kg)', 17200, 26, 5, 'gula-pasir.jpg', 1, 15, 0),
(31, 3, 'TSM-007', 'Tepung Terigu Serbaguna 1kg', 'Bahan pokok', 'Kilogram (kg)', 13000, 20, 5, 'tepung-terigu.jpg', 1, 14, 0),
(32, 3, 'TSM-008', 'Garam Dapur Beryodium 500g', 'Bahan pokok', 'Bungkus (Satuan)', 5000, 32, 6, 'garam-dapur.jpg', 1, 11, 0),
(33, 3, 'TSM-009', 'Indomie Goreng 85g', 'Makanan instan', 'Bungkus (Satuan)', 3400, 50, 10, 'indomie goreng cabe ijo.jpeg', 1, 25, 0),
(34, 3, 'TSM-010', 'Sarden Kaleng Saus Cabai 155g', 'Makanan instan', 'Kaleng', 11000, 18, 5, 'sarden-kaleng.jpg', 1, 13, 0),
(35, 3, 'TSM-011', 'Kecap Manis Botol 275ml', 'Bahan pokok', 'Botol', 15000, 16, 4, 'kecap-manis.jpg', 1, 12, 0),
(36, 3, 'TSM-012', 'Air Mineral Galon Isi Ulang 19L', 'Minuman', 'Galon 19L', 19500, 4, 5, 'air-galon.jpg', 1, 15, 0),
(37, 4, 'WHS-001', 'Telur Ayam Negeri 1kg', 'Bahan pokok', 'Kilogram (kg)', 27500, 22, 6, 'telur.jpeg', 1, 25, 0),
(38, 4, 'WHS-002', 'Indomie Soto Mie 70g', 'Makanan instan', 'Bungkus (Satuan)', 3200, 60, 15, 'indomie soto.jpeg', 1, 19, 0),
(39, 4, 'WHS-003', 'Beras Pulen Cianjur 2kg', 'Bahan pokok', 'Plastik 2kg', 29000, 14, 5, 'beras.jpeg', 1, 17, 0),
(40, 4, 'WHS-004', 'Sabun Cuci Piring Jeruk Nipis', 'Kebersihan', 'Pouch 400ml', 11800, 11, 4, 'sabun.jpeg', 1, 12, 0),
(41, 5, 'WMD-001', 'Gas LPG 3kg Ready 24 Jam', 'Bahan pokok', 'Tabung', 22000, 15, 5, 'gas-lpg-3kg.jpg', 1, 31, 1),
(42, 5, 'WMD-002', 'Kopi Good Day Mocacinno Sachet', 'Minuman', 'Renceng (10 Sachet)', 13800, 28, 6, 'kopi-renceng.jpg', 1, 27, 0),
(43, 5, 'WMD-003', 'Air Mineral 600ml Dingin', 'Minuman', 'Botol 600ml', 3500, 48, 12, 'air kemasan.jpeg', 1, 29, 0),
(44, 5, 'WMD-004', 'Indomie Goreng 85g', 'Makanan instan', 'Bungkus (Satuan)', 3500, 75, 15, 'indomie goreng cabe ijo.jpeg', 1, 33, 0),
(45, 5, 'WMD-005', 'Minyak Goreng Pouch 1L', 'Bahan pokok', 'Pouch 1 Liter', 16500, 19, 5, 'minyak-goreng.jpg', 1, 14, 0),
(46, 6, 'KBS-001', 'Indomie Soto Mie (1 Dus Isi 40)', 'Makanan instan', 'Dus (40 Bungkus)', 118000, 6, 2, 'indomie soto.jpeg', 1, 16, 0),
(47, 6, 'KBS-002', 'Telur Ayam Ras 1/2 kg', 'Bahan pokok', 'Setengah kg', 14500, 24, 6, 'telur.jpeg', 1, 18, 0),
(48, 6, 'KBS-003', 'Kopi Sachet Chococinno', 'Minuman', 'Renceng (10 Sachet)', 14200, 15, 5, 'kopi-renceng.jpg', 1, 11, 0),
(49, 6, 'KBS-004', 'Gula Pasir Putih 1kg', 'Bahan pokok', 'Bungkus 1kg', 17500, 13, 5, 'gula-pasir.jpg', 1, 9, 0),
(50, 7, 'TSR-001', 'Beras Rojo Lele 5kg', 'Bahan pokok', 'Karung 5kg', 71000, 10, 3, 'beras.jpeg', 1, 20, 0),
(51, 7, 'TSR-002', 'Sabun Cuci Piring Ekonomis 750ml', 'Kebersihan', 'Pouch 750ml', 18500, 9, 4, 'sabun.jpeg', 1, 13, 0),
(52, 7, 'TSR-003', 'Gas LPG 3kg Pertamina', 'Bahan pokok', 'Tabung', 20500, 5, 4, 'gas-lpg-3kg.jpg', 1, 22, 0),
(53, 7, 'TSR-004', 'Deterjen Bubuk Kos 800g', 'Kebersihan', 'Bungkus 800g', 19000, 14, 5, 'deterjen-bubuk.jpg', 1, 10, 0),
(54, 8, 'WPA-001', 'Telur Ayam Segar 1kg', 'Bahan pokok', 'Kilogram (kg)', 27000, 18, 5, 'telur.jpeg', 1, 17, 0),
(55, 8, 'WPA-002', 'Indomie Goreng Cabe Ijo', 'Makanan instan', 'Bungkus (Satuan)', 3400, 45, 10, 'indomie goreng cabe ijo.jpeg', 1, 15, 0),
(56, 8, 'WPA-003', 'Air Mineral 1.5 Liter', 'Minuman', 'Botol 1.5L', 6500, 26, 8, 'air kemasan.jpeg', 1, 14, 0),
(57, 8, 'WPA-004', 'Teh Celup Kotak Isi 25', 'Minuman', 'Kotak', 8500, 17, 5, 'teh-celup.jpg', 1, 8, 0),
(58, 9, 'MLP-001', 'Air Mineral 600ml (1 Dus 24)', 'Minuman', 'Dus (24 Botol)', 52000, 11, 3, 'air kemasan.jpeg', 1, 23, 0),
(59, 9, 'MLP-002', 'Kopi Sachet Varian Lengkap', 'Minuman', 'Renceng (10 Sachet)', 14000, 30, 8, 'kopi-renceng.jpg', 1, 20, 0),
(60, 9, 'MLP-003', 'Sabun Cuci Piring Lime 400ml', 'Kebersihan', 'Pouch', 12000, 16, 5, 'sabun.jpeg', 1, 15, 0),
(61, 9, 'MLP-004', 'Susu UHT Full Cream 1 Liter', 'Minuman', 'Kotak 1L', 19500, 12, 4, 'susu-uht.png', 1, 14, 0),
(62, 10, 'WKD-001', 'Beras Setra Ramos 5kg', 'Bahan pokok', 'Karung 5kg', 68500, 14, 4, 'beras.jpeg', 1, 19, 0),
(63, 10, 'WKD-002', 'Gas LPG 3kg Subsidi', 'Bahan pokok', 'Tabung', 20000, 7, 3, 'gas-lpg-3kg.jpg', 1, 21, 0),
(64, 10, 'WKD-003', 'Indomie Soto Mie 70g', 'Makanan instan', 'Bungkus (Satuan)', 3250, 50, 10, 'indomie soto.jpeg', 1, 16, 0),
(65, 10, 'WKD-004', 'Tisu Wajah 250 Sheet', 'Kebutuhan Kos', 'Pack', 11000, 20, 5, 'tisu-wajah.png', 1, 12, 0);

INSERT INTO `reservations` (`id`, `kode_reservasi`, `user_id`, `store_id`, `product_id`, `jumlah`, `total_harga`, `durasi_menit`, `metode_bayar`, `payment_status`, `paid_at`, `completed_at`, `status`) VALUES
(1, 'WLK-8821', 2, 1, 1, 2, 7000, 30, 'Tunai / QRIS di Warung', 'unpaid', NULL, NULL, 'ready'),
(2, 'WLK-8822', 2, 2, 4, 1, 28000, 30, 'Bayar Tunai di Tempat', 'paid', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'completed');

INSERT INTO `reviews` (`id`, `user_id`, `store_id`, `rating`, `status_akurasi`, `komentar`, `balasan_merchant`) VALUES
(1, 2, 1, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Stok Indomie Goreng, Minyak Goreng, dan Beras Pandan Wangi di Warung Berkah Bojongsoang sangat lengkap dan akurat sesuai aplikasi.', 'Terima kasih atas ulasannya, ditunggu kunjungan berikutnya di Warung Berkah Bojongsoang.'),
(2, 2, 2, 4, 'Stok & Harga Akurat Sesuai Aplikasi', 'Telur ayam segar dan sabun cuci piring di Kios Maju Jaya selalu sesuai harga katalog.', NULL),
(3, 2, 3, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Gas LPG 3kg dan kopi sachet di Toko Sembako Mandiri selalu ready, sangat membantu anak kos.', NULL),
(4, 2, 4, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Warung Bu Hj. Siti ramah banget, telur dan beras 2kg pas buat kebutuhan kos mingguan.', NULL),
(5, 2, 5, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Penyelamat tengah malam! Buka 24 jam, air mineral dingin dan kopi sachet selalu tersedia.', NULL),
(6, 2, 6, 4, 'Stok & Harga Akurat Sesuai Aplikasi', 'Harga Indomie satu dus di Kios Barokah Sukabirus paling hemat di sekitar gang Radio.', NULL),
(7, 2, 7, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Gas LPG 3kg di Sumber Rezeki harganya bersahabat dan stoknya update.', NULL),
(8, 2, 8, 4, 'Stok & Harga Akurat Sesuai Aplikasi', 'Telur ayam segar di Warung Pak Asep Ciganitri murah dan pelayanan cepat.', NULL),
(9, 2, 9, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Minimarket Lokal Podomoro lengkap banget, stok air mineral dus selalu aman.', NULL),
(10, 2, 10, 5, 'Stok & Harga Akurat Sesuai Aplikasi', 'Beras 5kg dan Gas LPG 3kg di Warung Kang Dedi harganya paling murah di Dayeuhkolot.', NULL);

SET FOREIGN_KEY_CHECKS = 1;
