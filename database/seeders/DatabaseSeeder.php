<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Pastikan seluruh data akun admin & konsumen lama dibersihkan terlebih dahulu
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Review::truncate();
        Reservation::truncate();
        Product::truncate();
        Store::truncate();
        User::whereIn('role', ['admin', 'konsumen'])->delete();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. AKUN ADMIN (admin / WarlokPro123)
        User::create([
            'name' => 'Administrator WarLok',
            'username' => 'admin',
            'email' => 'admin@warlok.id',
            'password' => Hash::make('WarlokPro123'),
            'role' => 'admin',
            'status_verifikasi' => 'approved',
            'alamat' => 'Gedung Admin WarLok',
            'no_identitas' => 'ADM-001',
        ]);

        // 2. AKUN KONSUMEN (Dhafy / 12345678)
        $dhafy = User::create([
            'name' => 'Dhafy',
            'username' => 'Dhafy',
            'email' => 'dhafy@warlok.id',
            'password' => Hash::make('12345678'),
            'role' => 'konsumen',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Telekomunikasi Bojongsoang',
            'no_identitas' => 'NIM-1301220001',
        ]);

        // 3. AKUN MERCHANT (Disesuaikan dengan 3 toko di database db_warlok, password: 12345678)
        // Merchant 1: Warung Berkah Bojongsoang
        $merchant1 = User::create([
            'name' => 'Pemilik Warung Berkah',
            'username' => 'warungberkah',
            'email' => 'warungberkah@warlok.id',
            'password' => Hash::make('12345678'),
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Telekomunikasi No. 1',
            'no_identitas' => 'NIB-3204000001',
        ]);

        $store1 = Store::create([
            'user_id' => $merchant1->id,
            'nama_toko' => 'Warung Berkah Bojongsoang',
            'alamat_koordinat' => 'Jl. Telekomunikasi No. 1 (-6.9740, 107.6308)',
            'nomor_legalitas' => 'NIB-3204000001',
            'jarak_meter' => 150,
            'sudut_peta' => 35,
            'is_buka' => true,
            'target_bulanan' => 20000000,
        ]);

        // Merchant 2: Kios Maju Jaya
        $merchant2 = User::create([
            'name' => 'Pemilik Kios Maju Jaya',
            'username' => 'kiosmajujaya',
            'email' => 'kiosmajujaya@warlok.id',
            'password' => Hash::make('12345678'),
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Buahbatu No. 45',
            'no_identitas' => 'NIB-3204000002',
        ]);

        $store2 = Store::create([
            'user_id' => $merchant2->id,
            'nama_toko' => 'Kios Maju Jaya',
            'alamat_koordinat' => 'Jl. Buahbatu No. 45 (-6.9685, 107.6345)',
            'nomor_legalitas' => 'NIB-3204000002',
            'jarak_meter' => 450,
            'sudut_peta' => 145,
            'is_buka' => true,
            'target_bulanan' => 18000000,
        ]);

        // Merchant 3: Toko Sembako Mandiri
        $merchant3 = User::create([
            'name' => 'Pemilik Toko Sembako Mandiri',
            'username' => 'sembakomandiri',
            'email' => 'sembakomandiri@warlok.id',
            'password' => Hash::make('12345678'),
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Dayeuhkolot No. 12',
            'no_identitas' => 'NIB-3204000003',
        ]);

        $store3 = Store::create([
            'user_id' => $merchant3->id,
            'nama_toko' => 'Toko Sembako Mandiri',
            'alamat_koordinat' => 'Jl. Dayeuhkolot No. 12 (-6.9810, 107.6275)',
            'nomor_legalitas' => 'NIB-3204000003',
            'jarak_meter' => 750,
            'sudut_peta' => 260,
            'is_buka' => true,
            'target_bulanan' => 25000000,
        ]);

        // 4. PRODUK INVENTARIS (Sesuai data tabel products di db_warlok)
        $p1 = Product::create([
            'store_id' => $store1->id,
            'sku' => 'WRK-001',
            'nama_produk' => 'Indomie Goreng 85g',
            'kategori' => 'Makanan instan',
            'satuan' => 'Bungkus (Satuan)',
            'harga' => 3500,
            'stok' => 40,
            'stok_minimum' => 10,
            'gambar' => 'indomie goreng cabe ijo.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 24,
            'vote_kosong' => 0,
        ]);

        Product::create([
            'store_id' => $store1->id,
            'sku' => 'WRK-002',
            'nama_produk' => 'Beras Pandan Wangi',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Karung 5kg',
            'harga' => 72000,
            'stok' => 3,
            'stok_minimum' => 5,
            'gambar' => 'beras.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 15,
            'vote_kosong' => 0,
        ]);

        Product::create([
            'store_id' => $store1->id,
            'sku' => 'WRK-003',
            'nama_produk' => 'Air Mineral 600ml',
            'kategori' => 'Minuman',
            'satuan' => 'Botol',
            'harga' => 4000,
            'stok' => 0,
            'stok_minimum' => 10,
            'gambar' => 'air kemasan.jpeg',
            'is_aktif' => false,
            'vote_sesuai' => 8,
            'vote_kosong' => 3,
        ]);

        $p4 = Product::create([
            'store_id' => $store2->id,
            'sku' => 'KMJ-001',
            'nama_produk' => 'Telur Ayam Ras 1kg',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Kilogram (kg)',
            'harga' => 28000,
            'stok' => 15,
            'stok_minimum' => 5,
            'gambar' => 'telur.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 19,
            'vote_kosong' => 0,
        ]);

        Product::create([
            'store_id' => $store2->id,
            'sku' => 'KMJ-002',
            'nama_produk' => 'Sabun Cuci Piring 400ml',
            'kategori' => 'Kebersihan',
            'satuan' => 'Pouch',
            'harga' => 12500,
            'stok' => 4,
            'stok_minimum' => 5,
            'gambar' => 'sabun.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 11,
            'vote_kosong' => 0,
        ]);

        Product::create([
            'store_id' => $store3->id,
            'sku' => 'TSM-001',
            'nama_produk' => 'Gas LPG 3kg',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Tabung',
            'harga' => 21000,
            'stok' => 8,
            'stok_minimum' => 5,
            'gambar' => null,
            'is_aktif' => true,
            'vote_sesuai' => 14,
            'vote_kosong' => 1,
        ]);

        Product::create([
            'store_id' => $store3->id,
            'sku' => 'TSM-002',
            'nama_produk' => 'Kopi Sachet Renceng',
            'kategori' => 'Minuman',
            'satuan' => 'Renceng (10 Sachet)',
            'harga' => 14000,
            'stok' => 20,
            'stok_minimum' => 5,
            'gambar' => null,
            'is_aktif' => true,
            'vote_sesuai' => 16,
            'vote_kosong' => 0,
        ]);

        // 5. RESERVASI & ULASAN CONTOH UNTUK KONSUMEN DHAFY
        Reservation::create([
            'kode_reservasi' => 'WLK-8821',
            'user_id' => $dhafy->id,
            'store_id' => $store1->id,
            'product_id' => $p1->id,
            'jumlah' => 2,
            'total_harga' => 7000,
            'durasi_menit' => 30,
            'metode_bayar' => 'Tunai / QRIS di Warung',
            'status' => 'ready',
            'batas_ambil' => now()->addMinutes(30),
        ]);

        Reservation::create([
            'kode_reservasi' => 'WLK-8822',
            'user_id' => $dhafy->id,
            'store_id' => $store2->id,
            'product_id' => $p4->id,
            'jumlah' => 1,
            'total_harga' => 28000,
            'durasi_menit' => 30,
            'metode_bayar' => 'Bayar Tunai di Tempat',
            'status' => 'completed',
            'batas_ambil' => now()->subHour(),
        ]);

        Review::create([
            'user_id' => $dhafy->id,
            'store_id' => $store1->id,
            'rating' => 5,
            'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
            'komentar' => 'Stok Indomie Goreng dan Beras Pandan Wangi di Warung Berkah Bojongsoang sangat akurat sesuai aplikasi.',
            'balasan_merchant' => 'Terima kasih atas ulasannya, ditunggu kunjungan berikutnya di Warung Berkah Bojongsoang.',
            'dibalas_pada' => now()->subMinutes(30),
        ]);
    }
}
