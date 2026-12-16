# WarLok — Ekosistem Warung Lokal Kampus (Laravel 12)

Aplikasi berbasis **Laravel 12** dan **Tailwind CSS** untuk pencarian stok warung kelontong sekitar kampus, perbandingan harga, reservasi (hold stok ambil di tempat), manajemen inventaris kios, ulasan komunitas, serta verifikasi pendaftaran multi-role.

## Pembagian Role & Fitur

1. **Admin (`admin`)**
   - Verifikasi pendaftaran akun **Merchant** dan **Konsumen** (Setujui / Tolak).
   - Tidak ada halaman registrasi untuk Admin.
2. **Konsumen (`konsumen`)**
   - **Dashboard**: Ringkasan kartu member, tiket reservasi aktif, warung terdekat, dan aktivitas komunitas.
   - **Showcase & Radius**: Pencarian barang berdasarkan radius, filter kategori & toko buka, radar peta SVG, dan komparasi harga hingga 3 produk.
   - **Reservasi Barang**: Kunci (*hold*) kuota stok sementara (15–30 menit) untuk diambil & dibayar langsung di warung.
   - **Ulasan Komunitas**: Voting ketersediaan stok (`Sesuai` / `Kosong`) serta kirim rating & laporan akurasi stok.
3. **Merchant (`merchant`)**
   - **Dashboard**: Kartu omzet digital, status buka/tutup toko, antrean reservasi masuk (`Terima` / `Selesai Ambil` / `Tolak`), dan peringatan stok hampir habis.
   - **Kelola Inventaris**: Tambah/edit produk, harga, batas stok minimum, dan *quick-toggle* status ketersediaan barang.
   - **Review Ulasan Toko**: Meninjau dan membalas ulasan konsumen khusus terhadap toko milik merchant sendiri.

## Akun Default (Seeder)

| Role | Username | Password | Status / Toko |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `WarlokPro123` | Aktif |
| **Konsumen** | `Dhafy` | `12345678` | Aktif |
| **Merchant 1** | `warungberkah` | `12345678` | Aktif (Warung Berkah Bojongsoang) |
| **Merchant 2** | `kiosmajujaya` | `12345678` | Aktif (Kios Maju Jaya) |
| **Merchant 3** | `sembakomandiri` | `12345678` | Aktif (Toko Sembako Mandiri) |

## Cara Instalasi & Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `warlok_tubes` di phpMyAdmin (atau import `database/warlok_tubes.sql`), lalu jalankan:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000/login`.
