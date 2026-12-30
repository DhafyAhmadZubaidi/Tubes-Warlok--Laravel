<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        if (Schema::hasTable('product_votes')) {
            DB::table('product_votes')->truncate();
        }
        if (Schema::hasTable('cart_items')) {
            CartItem::truncate();
        }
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

        // 3. AKUN MERCHANT (3 Warung Lokal Sekitar Kampus, password: 12345678)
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
            'latitude' => -6.9740000,
            'longitude' => 107.6308000,
            'nomor_legalitas' => 'NIB-3204000001',
            'jarak_meter' => 150,
            'sudut_peta' => 35,
            'is_buka' => true,
            'jam_buka' => '06:30',
            'jam_tutup' => '22:00',
            'hari_operasional' => 'Senin - Minggu',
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
            'alamat_koordinat' => 'Jl. Buahbatu No. 45 (-6.9712, 107.6338)',
            'latitude' => -6.9712000,
            'longitude' => 107.6338000,
            'nomor_legalitas' => 'NIB-3204000002',
            'jarak_meter' => 450,
            'sudut_peta' => 145,
            'is_buka' => true,
            'jam_buka' => '07:00',
            'jam_tutup' => '21:30',
            'hari_operasional' => 'Senin - Sabtu',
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
            'alamat_koordinat' => 'Jl. Dayeuhkolot No. 12 (-6.9776, 107.6272)',
            'latitude' => -6.9776000,
            'longitude' => 107.6272000,
            'nomor_legalitas' => 'NIB-3204000003',
            'jarak_meter' => 750,
            'sudut_peta' => 260,
            'is_buka' => true,
            'jam_buka' => '07:30',
            'jam_tutup' => '22:30',
            'hari_operasional' => 'Senin - Minggu',
            'target_bulanan' => 25000000,
        ]);

        // 4. KATALOG PRODUK BAHAN POKOK WARUNG MADURA (36 Produk = 12 Barang per Warung)
        $catalog = [
            // === Produk Awal (ID 1..7) dipertahankan urutannya ===
            ['store_id' => $store1->id, 'sku' => 'WRK-001', 'nama_produk' => 'Indomie Goreng 85g', 'kategori' => 'Makanan instan', 'satuan' => 'Bungkus (Satuan)', 'harga' => 3500, 'stok' => 45, 'stok_minimum' => 10, 'gambar' => 'indomie goreng cabe ijo.jpeg', 'is_aktif' => true, 'vote_sesuai' => 24, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-002', 'nama_produk' => 'Beras Pandan Wangi 5kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Karung 5kg', 'harga' => 72000, 'stok' => 12, 'stok_minimum' => 5, 'gambar' => 'beras.jpeg', 'is_aktif' => true, 'vote_sesuai' => 18, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-003', 'nama_produk' => 'Air Mineral 600ml', 'kategori' => 'Minuman', 'satuan' => 'Botol', 'harga' => 4000, 'stok' => 36, 'stok_minimum' => 10, 'gambar' => 'air kemasan.jpeg', 'is_aktif' => true, 'vote_sesuai' => 14, 'vote_kosong' => 1],
            ['store_id' => $store2->id, 'sku' => 'KMJ-001', 'nama_produk' => 'Telur Ayam Ras 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 28000, 'stok' => 25, 'stok_minimum' => 5, 'gambar' => 'telur.jpeg', 'is_aktif' => true, 'vote_sesuai' => 19, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-002', 'nama_produk' => 'Sabun Cuci Piring 400ml', 'kategori' => 'Kebersihan', 'satuan' => 'Pouch', 'harga' => 12500, 'stok' => 4, 'stok_minimum' => 5, 'gambar' => 'sabun.jpeg', 'is_aktif' => true, 'vote_sesuai' => 11, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-001', 'nama_produk' => 'Gas LPG 3kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Tabung', 'harga' => 21000, 'stok' => 14, 'stok_minimum' => 5, 'gambar' => 'gas-lpg-3kg.jpg', 'is_aktif' => true, 'vote_sesuai' => 16, 'vote_kosong' => 1],
            ['store_id' => $store3->id, 'sku' => 'TSM-002', 'nama_produk' => 'Kopi Sachet Renceng', 'kategori' => 'Minuman', 'satuan' => 'Renceng (10 Sachet)', 'harga' => 14000, 'stok' => 25, 'stok_minimum' => 5, 'gambar' => 'kopi-renceng.jpg', 'is_aktif' => true, 'vote_sesuai' => 16, 'vote_kosong' => 0],

            // === Tambahan Bahan Pokok Warung Berkah Bojongsoang (WRK-004 .. WRK-012 -> Total 12 Barang) ===
            ['store_id' => $store1->id, 'sku' => 'WRK-004', 'nama_produk' => 'Minyak Goreng Sawit Pouch 1L', 'kategori' => 'Bahan pokok', 'satuan' => 'Pouch', 'harga' => 17500, 'stok' => 24, 'stok_minimum' => 5, 'gambar' => 'minyak-goreng.jpg', 'is_aktif' => true, 'vote_sesuai' => 21, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-005', 'nama_produk' => 'Telur Ayam Ras Segar 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 28500, 'stok' => 20, 'stok_minimum' => 5, 'gambar' => 'telur.jpeg', 'is_aktif' => true, 'vote_sesuai' => 17, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-006', 'nama_produk' => 'Gula Pasir Putih Kristal 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 17500, 'stok' => 18, 'stok_minimum' => 5, 'gambar' => 'gula-pasir.jpg', 'is_aktif' => true, 'vote_sesuai' => 15, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-007', 'nama_produk' => 'Tepung Terigu Serbaguna 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 13500, 'stok' => 16, 'stok_minimum' => 5, 'gambar' => 'tepung-terigu.jpg', 'is_aktif' => true, 'vote_sesuai' => 13, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-008', 'nama_produk' => 'Gas LPG 3kg (Tukar Tabung)', 'kategori' => 'Bahan pokok', 'satuan' => 'Tabung', 'harga' => 22000, 'stok' => 4, 'stok_minimum' => 5, 'gambar' => 'gas-lpg-3kg.jpg', 'is_aktif' => true, 'vote_sesuai' => 19, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-009', 'nama_produk' => 'Indomie Kuah Soto Mie 70g', 'kategori' => 'Makanan instan', 'satuan' => 'Bungkus (Satuan)', 'harga' => 3300, 'stok' => 40, 'stok_minimum' => 10, 'gambar' => 'indomie soto.jpeg', 'is_aktif' => true, 'vote_sesuai' => 22, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-010', 'nama_produk' => 'Kecap Manis Botol 275ml', 'kategori' => 'Bahan pokok', 'satuan' => 'Botol', 'harga' => 15500, 'stok' => 14, 'stok_minimum' => 4, 'gambar' => 'kecap-manis.jpg', 'is_aktif' => true, 'vote_sesuai' => 12, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-011', 'nama_produk' => 'Kopi Susu Instan Renceng', 'kategori' => 'Minuman', 'satuan' => 'Renceng (10 Sachet)', 'harga' => 14500, 'stok' => 22, 'stok_minimum' => 5, 'gambar' => 'kopi-renceng.jpg', 'is_aktif' => true, 'vote_sesuai' => 16, 'vote_kosong' => 0],
            ['store_id' => $store1->id, 'sku' => 'WRK-012', 'nama_produk' => 'Air Mineral Galon Isi Ulang 19L', 'kategori' => 'Minuman', 'satuan' => 'Galon 19L', 'harga' => 20000, 'stok' => 15, 'stok_minimum' => 4, 'gambar' => 'air-galon.jpg', 'is_aktif' => true, 'vote_sesuai' => 14, 'vote_kosong' => 0],

            // === Tambahan Bahan Pokok Kios Maju Jaya (KMJ-003 .. KMJ-012 -> Total 12 Barang) ===
            ['store_id' => $store2->id, 'sku' => 'KMJ-003', 'nama_produk' => 'Beras Setra Ramos Pulen 5kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Karung 5kg', 'harga' => 71000, 'stok' => 14, 'stok_minimum' => 4, 'gambar' => 'beras.jpeg', 'is_aktif' => true, 'vote_sesuai' => 16, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-004', 'nama_produk' => 'Minyak Goreng Sawit Pouch 2L', 'kategori' => 'Bahan pokok', 'satuan' => 'Pouch', 'harga' => 34500, 'stok' => 16, 'stok_minimum' => 5, 'gambar' => 'minyak-goreng.jpg', 'is_aktif' => true, 'vote_sesuai' => 18, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-005', 'nama_produk' => 'Gula Pasir Putih Kristal 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 17000, 'stok' => 22, 'stok_minimum' => 5, 'gambar' => 'gula-pasir.jpg', 'is_aktif' => true, 'vote_sesuai' => 14, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-006', 'nama_produk' => 'Garam Dapur Beryodium 500g', 'kategori' => 'Bahan pokok', 'satuan' => 'Bungkus (Satuan)', 'harga' => 5500, 'stok' => 30, 'stok_minimum' => 6, 'gambar' => 'garam-dapur.jpg', 'is_aktif' => true, 'vote_sesuai' => 12, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-007', 'nama_produk' => 'Margarin Serbaguna Sachet 200g', 'kategori' => 'Bahan pokok', 'satuan' => 'Bungkus (Satuan)', 'harga' => 9500, 'stok' => 20, 'stok_minimum' => 5, 'gambar' => 'margarin.jpg', 'is_aktif' => true, 'vote_sesuai' => 13, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-008', 'nama_produk' => 'Sarden Kaleng Saus Cabai 155g', 'kategori' => 'Makanan instan', 'satuan' => 'Kaleng', 'harga' => 11500, 'stok' => 24, 'stok_minimum' => 5, 'gambar' => 'sarden-kaleng.jpg', 'is_aktif' => true, 'vote_sesuai' => 15, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-009', 'nama_produk' => 'Saus Sambal Asli Botol 335ml', 'kategori' => 'Bahan pokok', 'satuan' => 'Botol', 'harga' => 14500, 'stok' => 15, 'stok_minimum' => 4, 'gambar' => 'saus-sambal.jpg', 'is_aktif' => true, 'vote_sesuai' => 11, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-010', 'nama_produk' => 'Teh Celup Asli Kotak (Isi 25)', 'kategori' => 'Minuman', 'satuan' => 'Kotak', 'harga' => 7500, 'stok' => 28, 'stok_minimum' => 5, 'gambar' => 'teh-celup.jpg', 'is_aktif' => true, 'vote_sesuai' => 17, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-011', 'nama_produk' => 'Susu Kental Manis Renceng', 'kategori' => 'Minuman', 'satuan' => 'Renceng (10 Sachet)', 'harga' => 15000, 'stok' => 20, 'stok_minimum' => 5, 'gambar' => 'susu-kental-manis.jpg', 'is_aktif' => true, 'vote_sesuai' => 14, 'vote_kosong' => 0],
            ['store_id' => $store2->id, 'sku' => 'KMJ-012', 'nama_produk' => 'Deterjen Bubuk Pakaian 800g', 'kategori' => 'Kebersihan', 'satuan' => 'Bungkus (Satuan)', 'harga' => 19500, 'stok' => 14, 'stok_minimum' => 4, 'gambar' => 'deterjen-bubuk.jpg', 'is_aktif' => true, 'vote_sesuai' => 10, 'vote_kosong' => 0],

            // === Tambahan Bahan Pokok Toko Sembako Mandiri (TSM-003 .. TSM-012 -> Total 12 Barang) ===
            ['store_id' => $store3->id, 'sku' => 'TSM-003', 'nama_produk' => 'Beras Pandan Wangi Super 5kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Karung 5kg', 'harga' => 70500, 'stok' => 18, 'stok_minimum' => 5, 'gambar' => 'beras.jpeg', 'is_aktif' => true, 'vote_sesuai' => 20, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-004', 'nama_produk' => 'Minyak Goreng Sawit Pouch 1L', 'kategori' => 'Bahan pokok', 'satuan' => 'Pouch', 'harga' => 17000, 'stok' => 30, 'stok_minimum' => 6, 'gambar' => 'minyak-goreng.jpg', 'is_aktif' => true, 'vote_sesuai' => 23, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-005', 'nama_produk' => 'Telur Ayam Ras Pilihan 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 27500, 'stok' => 22, 'stok_minimum' => 5, 'gambar' => 'telur.jpeg', 'is_aktif' => true, 'vote_sesuai' => 18, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-006', 'nama_produk' => 'Gula Pasir Putih Kristal 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 17200, 'stok' => 26, 'stok_minimum' => 5, 'gambar' => 'gula-pasir.jpg', 'is_aktif' => true, 'vote_sesuai' => 15, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-007', 'nama_produk' => 'Tepung Terigu Serbaguna 1kg', 'kategori' => 'Bahan pokok', 'satuan' => 'Kilogram (kg)', 'harga' => 13000, 'stok' => 20, 'stok_minimum' => 5, 'gambar' => 'tepung-terigu.jpg', 'is_aktif' => true, 'vote_sesuai' => 14, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-008', 'nama_produk' => 'Garam Dapur Beryodium 500g', 'kategori' => 'Bahan pokok', 'satuan' => 'Bungkus (Satuan)', 'harga' => 5000, 'stok' => 32, 'stok_minimum' => 6, 'gambar' => 'garam-dapur.jpg', 'is_aktif' => true, 'vote_sesuai' => 11, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-009', 'nama_produk' => 'Indomie Goreng 85g', 'kategori' => 'Makanan instan', 'satuan' => 'Bungkus (Satuan)', 'harga' => 3400, 'stok' => 50, 'stok_minimum' => 10, 'gambar' => 'indomie goreng cabe ijo.jpeg', 'is_aktif' => true, 'vote_sesuai' => 25, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-010', 'nama_produk' => 'Sarden Kaleng Saus Cabai 155g', 'kategori' => 'Makanan instan', 'satuan' => 'Kaleng', 'harga' => 11000, 'stok' => 18, 'stok_minimum' => 5, 'gambar' => 'sarden-kaleng.jpg', 'is_aktif' => true, 'vote_sesuai' => 13, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-011', 'nama_produk' => 'Kecap Manis Botol 275ml', 'kategori' => 'Bahan pokok', 'satuan' => 'Botol', 'harga' => 15000, 'stok' => 16, 'stok_minimum' => 4, 'gambar' => 'kecap-manis.jpg', 'is_aktif' => true, 'vote_sesuai' => 12, 'vote_kosong' => 0],
            ['store_id' => $store3->id, 'sku' => 'TSM-012', 'nama_produk' => 'Air Mineral Galon Isi Ulang 19L', 'kategori' => 'Minuman', 'satuan' => 'Galon 19L', 'harga' => 19500, 'stok' => 4, 'stok_minimum' => 5, 'gambar' => 'air-galon.jpg', 'is_aktif' => true, 'vote_sesuai' => 15, 'vote_kosong' => 0],
        ];

        $createdProducts = [];
        foreach ($catalog as $item) {
            $createdProducts[$item['sku']] = Product::create($item);
        }

        // 5. RESERVASI & ULASAN CONTOH UNTUK KONSUMEN DHAFY
        Reservation::create([
            'kode_reservasi' => 'WLK-8821',
            'user_id' => $dhafy->id,
            'store_id' => $store1->id,
            'product_id' => $createdProducts['WRK-001']->id,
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
            'product_id' => $createdProducts['KMJ-001']->id,
            'jumlah' => 1,
            'total_harga' => 28000,
            'durasi_menit' => 30,
            'metode_bayar' => 'Bayar Tunai di Tempat',
            'payment_status' => 'paid',
            'paid_at' => now()->subMinutes(45),
            'completed_at' => now()->subMinutes(45),
            'status' => 'completed',
            'batas_ambil' => now()->subHour(),
        ]);

        Review::create([
            'user_id' => $dhafy->id,
            'store_id' => $store1->id,
            'rating' => 5,
            'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
            'komentar' => 'Stok Indomie Goreng, Minyak Goreng, dan Beras Pandan Wangi di Warung Berkah Bojongsoang sangat lengkap dan akurat sesuai aplikasi.',
            'balasan_merchant' => 'Terima kasih atas ulasannya, ditunggu kunjungan berikutnya di Warung Berkah Bojongsoang.',
            'dibalas_pada' => now()->subMinutes(30),
        ]);
    }
}
