<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AlgorithmAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_auto_computes_haversine_distance_on_save(): void
    {
        $merchant = User::factory()->create([
            'username' => 'm_haversine',
            'role' => 'merchant',
            'status_verifikasi' => 'approved',
        ]);

        $store = Store::create([
            'user_id' => $merchant->id,
            'nama_toko' => 'Warung Uji Haversine',
            'alamat_koordinat' => 'Jl. Telekomunikasi',
            'latitude' => -6.9740,
            'longitude' => 107.6308,
            'nomor_legalitas' => 'NIB-1',
            'jarak_meter' => 9999, // Must be overwritten by exact Haversine (~85m)
            'is_buka' => true,
        ]);

        $this->assertSame(Store::calculateDistanceMeters(-6.9740, 107.6308), $store->jarak_meter);
        $this->assertSame(85, $store->jarak_meter);
    }

    public function test_store_is_operating_now_respects_days_24h_and_numeric_minutes(): void
    {
        $store = new Store([
            'is_buka' => true,
            'jam_buka' => '7:00', // Non-zero-padded time previously triggered ASCII bug
            'jam_tutup' => '22:00',
            'hari_operasional' => 'Senin - Sabtu',
        ]);

        // Monday 03:00 -> must be CLOSED (previously returned true via ASCII "7:00" > "22:00")
        $monday0300 = Carbon::create(2026, 12, 28, 3, 0, 0, 'Asia/Jakarta');
        $this->assertFalse($store->isOperatingNow($monday0300));

        // Monday 10:00 -> OPEN
        $monday1000 = Carbon::create(2026, 12, 28, 10, 0, 0, 'Asia/Jakarta');
        $this->assertTrue($store->isOperatingNow($monday1000));

        // Sunday 10:00 -> CLOSED for Senin - Sabtu
        $sunday1000 = Carbon::create(2026, 12, 27, 10, 0, 0, 'Asia/Jakarta');
        $this->assertFalse($store->isOperatingNow($sunday1000));

        // 24 Jam store -> OPEN at 03:00 Sunday when is_buka=true
        $store24 = new Store([
            'is_buka' => true,
            'jam_buka' => '07:00',
            'jam_tutup' => '22:00',
            'hari_operasional' => 'Setiap Hari (24 Jam)',
        ]);
        $this->assertTrue($store24->isOperatingNow(Carbon::create(2026, 12, 27, 3, 0, 0, 'Asia/Jakarta')));

        // Overnight store 18:00 - 02:00 -> OPEN at 01:00, CLOSED at 10:00
        $overnight = new Store([
            'is_buka' => true,
            'jam_buka' => '18:00',
            'jam_tutup' => '02:00',
            'hari_operasional' => 'Senin - Minggu',
        ]);
        $this->assertTrue($overnight->isOperatingNow(Carbon::create(2026, 12, 28, 1, 0, 0, 'Asia/Jakarta')));
        $this->assertFalse($overnight->isOperatingNow(Carbon::create(2026, 12, 28, 10, 0, 0, 'Asia/Jakarta')));
    }

    public function test_unreviewed_store_returns_null_rating_instead_of_fake_4_5(): void
    {
        $merchant = User::factory()->create(['username' => 'm_rate', 'role' => 'merchant', 'status_verifikasi' => 'approved']);
        $konsumen = User::factory()->create(['username' => 'k_rate', 'role' => 'konsumen', 'status_verifikasi' => 'approved']);
        $store = Store::create([
            'user_id' => $merchant->id,
            'nama_toko' => 'Warung Baru',
            'alamat_koordinat' => 'Jl. Test',
            'latitude' => -6.9733,
            'longitude' => 107.6305,
            'nomor_legalitas' => 'NIB-2',
            'is_buka' => true,
        ]);

        $this->assertNull($store->averageRating());

        Review::create([
            'user_id' => $konsumen->id,
            'store_id' => $store->id,
            'rating' => 4,
            'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
            'komentar' => 'Bagus',
        ]);

        $this->assertSame(4.0, $store->averageRating());
    }

    public function test_product_image_url_rejects_traversal_and_unsafe_paths(): void
    {
        $badUpload = new Product(['gambar' => 'uploads/../../.env']);
        $this->assertSame('', $badUpload->imageUrl());

        $badQuote = new Product(['gambar' => 'uploads/products/a"onerror=1.jpg']);
        $this->assertSame('', $badQuote->imageUrl());

        $goodCatalog = new Product(['gambar' => 'beras.jpeg']);
        $this->assertStringEndsWith('/images/beras.jpeg', $goodCatalog->imageUrl());
    }
}
