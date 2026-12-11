<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. AKUN ADMIN DEFAULT (Tanpa Registrasi: admin / admin123)
        User::create([
            'name' => 'Administrator WarLok',
            'username' => 'admin',
            'email' => 'admin@warlok.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_verifikasi' => 'approved',
            'alamat' => 'Gedung Rektorat Kampus',
            'no_identitas' => 'ADM-001',
        ]);

        // 2. AKUN MERCHANT TERVERIFIKASI
        $buSiti = User::create([
            'name' => 'Siti Aminah',
            'username' => 'busiti',
            'email' => 'busiti@warlok.id',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Telekomunikasi No. 14',
            'no_identitas' => 'NIB-32041100482',
        ]);

        $tokoBuSiti = Store::create([
            'user_id' => $buSiti->id,
            'nama_toko' => 'Warung Bu Siti',
            'alamat_koordinat' => 'Jl. Telekomunikasi No. 14 (-6.9740, 107.6308)',
            'nomor_legalitas' => 'NIB-32041100482',
            'jarak_meter' => 85,
            'sudut_peta' => 35,
            'is_buka' => true,
            'target_bulanan' => 20000000,
        ]);

        $pakDedi = User::create([
            'name' => 'Dedi Kurniawan',
            'username' => 'pakdedi',
            'email' => 'pakdedi@warlok.id',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Ciganitri Raya No. 8',
            'no_identitas' => 'NIB-32041100819',
        ]);

        $tokoPakDedi = Store::create([
            'user_id' => $pakDedi->id,
            'nama_toko' => 'Warung Pak Dedi',
            'alamat_koordinat' => 'Jl. Ciganitri Raya No. 8 (-6.9762, 107.6341)',
            'nomor_legalitas' => 'NIB-32041100819',
            'jarak_meter' => 420,
            'sudut_peta' => 260,
            'is_buka' => true,
            'target_bulanan' => 15000000,
        ]);

        $tokoMajuUser = User::create([
            'name' => 'Budi Santoso',
            'username' => 'tokomaju',
            'email' => 'tokomaju@warlok.id',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
            'alamat' => 'Jl. Sukabirus No. 45',
            'no_identitas' => 'NIB-32041101234',
        ]);

        $tokoMaju = Store::create([
            'user_id' => $tokoMajuUser->id,
            'nama_toko' => 'Toko Maju',
            'alamat_koordinat' => 'Jl. Sukabirus No. 45 (-6.9785, 107.6290)',
            'nomor_legalitas' => 'NIB-32041101234',
            'jarak_meter' => 700,
            'sudut_peta' => 130,
            'is_buka' => true,
            'target_bulanan' => 25000000,
        ]);

        // 3. AKUN MERCHANT MENUNGGU VERIFIKASI ADMIN (PENDING)
        $pakHendra = User::create([
            'name' => 'Pak Hendra',
            'username' => 'pakhendra',
            'email' => 'hendra@warlok.id',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
            'status_verifikasi' => 'pending',
            'alamat' => 'Jl. Sukapura No. 22',
            'no_identitas' => 'NIB-32041199201',
        ]);

        Store::create([
            'user_id' => $pakHendra->id,
            'nama_toko' => 'Toko Sembako Berkah Jaya',
            'alamat_koordinat' => 'Jl. Sukapura No. 22 (-6.9739, 107.6321)',
            'nomor_legalitas' => 'NIB-32041199201',
            'jarak_meter' => 190,
            'sudut_peta' => 195,
            'is_buka' => true,
            'target_bulanan' => 15000000,
        ]);

        // 4. AKUN KONSUMEN (TERVERIFIKASI & PENDING)
        $rakha = User::create([
            'name' => 'Rakha Abdillah',
            'username' => 'rakha',
            'email' => 'rakha@student.telkomuniversity.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'konsumen',
            'status_verifikasi' => 'approved',
            'alamat' => 'Kos Sukapura No. 12',
            'no_identitas' => 'NIM-1301220011',
        ]);

        $dimas = User::create([
            'name' => 'Dimas Pratama',
            'username' => 'dimas',
            'email' => 'dimas@student.telkomuniversity.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'konsumen',
            'status_verifikasi' => 'approved',
            'alamat' => 'Kos Ciganitri Asri',
            'no_identitas' => 'NIM-1301220029',
        ]);

        // Konsumen Pending untuk Demo Verifikasi Admin
        User::create([
            'name' => 'Siti Rahma',
            'username' => 'sitirahma',
            'email' => 'sitirahma@student.telkomuniversity.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'konsumen',
            'status_verifikasi' => 'pending',
            'alamat' => 'Kos Melati Bojongsoang',
            'no_identitas' => 'NIM-1301220084',
        ]);

        // 5. PRODUK INVENTARIS TOKO
        $indomieBuSiti = Product::create([
            'store_id' => $tokoBuSiti->id,
            'sku' => 'IND-GRG-85',
            'nama_produk' => 'Indomie Goreng Reguler (85g)',
            'kategori' => 'Makanan instan',
            'satuan' => 'Bungkus (Satuan)',
            'harga' => 3100,
            'stok' => 18,
            'stok_minimum' => 20,
            'gambar' => 'indomie goreng cabe ijo.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 42,
            'vote_kosong' => 0,
        ]);

        $berasBuSiti = Product::create([
            'store_id' => $tokoBuSiti->id,
            'sku' => 'BRS-STR-05',
            'nama_produk' => 'Beras Setra Ramos (Karung 5kg)',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Karung 5kg',
            'harga' => 69500,
            'stok' => 2,
            'stok_minimum' => 5,
            'gambar' => 'beras.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 19,
            'vote_kosong' => 0,
        ]);

        $telurBuSiti = Product::create([
            'store_id' => $tokoBuSiti->id,
            'sku' => 'TLR-AYM-01',
            'nama_produk' => 'Telur Ayam Ras Grade A (1kg)',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Kilogram (kg)',
            'harga' => 27500,
            'stok' => 16,
            'stok_minimum' => 8,
            'gambar' => 'telur.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 31,
            'vote_kosong' => 1,
        ]);

        Product::create([
            'store_id' => $tokoBuSiti->id,
            'sku' => 'AIR-MNR-600',
            'nama_produk' => 'Air Mineral 600 ml',
            'kategori' => 'Minuman',
            'satuan' => 'Botol',
            'harga' => 3000,
            'stok' => 40,
            'stok_minimum' => 10,
            'gambar' => 'air kemasan.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 25,
            'vote_kosong' => 0,
        ]);

        Product::create([
            'store_id' => $tokoBuSiti->id,
            'sku' => 'LPG-3KG-01',
            'nama_produk' => 'Gas LPG 3kg Subsidi (Tabung)',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Tabung',
            'harga' => 21000,
            'stok' => 0,
            'stok_minimum' => 5,
            'gambar' => null,
            'is_aktif' => false,
            'vote_sesuai' => 5,
            'vote_kosong' => 8,
        ]);

        // Produk Warung Pak Dedi
        Product::create([
            'store_id' => $tokoPakDedi->id,
            'sku' => 'IND-STO-70',
            'nama_produk' => 'Indomie Soto 70 g',
            'kategori' => 'Makanan instan',
            'satuan' => 'Bungkus (Satuan)',
            'harga' => 3200,
            'stok' => 12,
            'stok_minimum' => 10,
            'gambar' => 'indomie soto.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 14,
            'vote_kosong' => 2,
        ]);

        Product::create([
            'store_id' => $tokoPakDedi->id,
            'sku' => 'SBN-CCP-400',
            'nama_produk' => 'Sabun Cuci Piring 400 ml',
            'kategori' => 'Kebersihan',
            'satuan' => 'Pouch',
            'harga' => 12500,
            'stok' => 5,
            'stok_minimum' => 5,
            'gambar' => 'sabun.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 9,
            'vote_kosong' => 0,
        ]);

        // Produk Toko Maju
        Product::create([
            'store_id' => $tokoMaju->id,
            'sku' => 'IND-GRG-TM',
            'nama_produk' => 'Indomie Goreng Reguler (85g)',
            'kategori' => 'Makanan instan',
            'satuan' => 'Bungkus (Satuan)',
            'harga' => 3300,
            'stok' => 24,
            'stok_minimum' => 10,
            'gambar' => 'indomie goreng cabe ijo.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 17,
            'vote_kosong' => 0,
        ]);

        Product::create([
            'store_id' => $tokoMaju->id,
            'sku' => 'TLR-AYM-TM',
            'nama_produk' => 'Telur Ayam Ras Grade A (1kg)',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Kilogram (kg)',
            'harga' => 28500,
            'stok' => 14,
            'stok_minimum' => 6,
            'gambar' => 'telur.jpeg',
            'is_aktif' => true,
            'vote_sesuai' => 11,
            'vote_kosong' => 0,
        ]);

        // 6. RESERVASI BARANG CONTOH
        Reservation::create([
            'kode_reservasi' => 'WLK-8821',
            'user_id' => $rakha->id,
            'store_id' => $tokoBuSiti->id,
            'product_id' => $indomieBuSiti->id,
            'jumlah' => 2,
            'total_harga' => 6200,
            'durasi_menit' => 30,
            'metode_bayar' => 'Tunai / QRIS di Warung',
            'status' => 'ready',
            'batas_ambil' => now()->addMinutes(30),
        ]);

        Reservation::create([
            'kode_reservasi' => 'WLK-8822',
            'user_id' => $dimas->id,
            'store_id' => $tokoBuSiti->id,
            'product_id' => $telurBuSiti->id,
            'jumlah' => 1,
            'total_harga' => 27500,
            'durasi_menit' => 30,
            'metode_bayar' => 'Bayar Tunai di Tempat',
            'status' => 'pending',
            'batas_ambil' => now()->addMinutes(30),
        ]);

        Reservation::create([
            'kode_reservasi' => 'WLK-8819',
            'user_id' => $rakha->id,
            'store_id' => $tokoBuSiti->id,
            'product_id' => $berasBuSiti->id,
            'jumlah' => 1,
            'total_harga' => 69500,
            'durasi_menit' => 30,
            'metode_bayar' => 'QRIS di Warung',
            'status' => 'completed',
            'batas_ambil' => now()->subHours(2),
        ]);

        // 7. ULASAN KOMUNITAS CONTOH
        Review::create([
            'user_id' => $dimas->id,
            'store_id' => $tokoBuSiti->id,
            'rating' => 5,
            'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
            'komentar' => 'Stok Indomie dan telur sangat akurat sesuai aplikasi. Ibu pemilik warung ramah dan cepat menyiapkan barang reservasi.',
            'balasan_merchant' => 'Terima kasih Mas Dimas! Ditunggu belanja berikutnya di Warung Bu Siti ya.',
            'dibalas_pada' => now()->subHour(),
        ]);

        Review::create([
            'user_id' => $rakha->id,
            'store_id' => $tokoBuSiti->id,
            'rating' => 4,
            'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
            'komentar' => 'Hold stok 30 menit sangat membantu saat pulang kuliah sore. Gas LPG saja yang tadi kebetulan habis.',
            'balasan_merchant' => null,
            'dibalas_pada' => null,
        ]);

        Review::create([
            'user_id' => $rakha->id,
            'store_id' => $tokoPakDedi->id,
            'rating' => 3,
            'status_akurasi' => 'Harga di Kasir Berbeda dengan Aplikasi',
            'komentar' => 'Barang tersedia lengkap, namun harga sabun cuci piring naik Rp 500 dari yang tertera.',
            'balasan_merchant' => null,
            'dibalas_pada' => null,
        ]);
    }
}
