<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AllFeatureFlowsTest extends TestCase
{
    use RefreshDatabase;

    private function createAccount(string $username, string $role, string $status = 'approved'): User
    {
        return User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@warlok.test',
            'password' => Hash::make('Password123!'),
            'role' => $role,
            'status_verifikasi' => $status,
            'alamat' => 'Jl. Telekomunikasi No. 1',
            'no_identitas' => 'ID-' . strtoupper($username),
        ]);
    }

    public function test_guest_registration_and_login_flows_for_konsumen_and_merchant(): void
    {
        $this->get('/up')->assertOk();
        $this->get('/register')->assertOk()->assertSee('Minimal 8 karakter');

        // Register konsumen
        $this->post('/register', [
            'role' => 'konsumen',
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'email' => 'budi@warlok.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'alamat' => 'Kos Sukapura 10',
            'no_identitas' => 'NIM-1301229999',
        ])->assertRedirect(route('konsumen.dashboard'));

        $this->get('/konsumen/dashboard')->assertOk();
        $this->get('/konsumen/showcase')->assertOk();
        $this->get('/konsumen/reservasi')->assertOk();
        $this->get('/konsumen/ulasan')->assertOk();
        $this->get('/konsumen/profil')->assertOk();

        // Logout
        $this->post('/logout')->assertRedirect(route('login'));
        $this->flushSession();

        // Register merchant
        $this->post('/register', [
            'role' => 'merchant',
            'name' => 'Siti Aminah',
            'username' => 'sitiaminah',
            'email' => 'siti@warlok.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'nama_toko' => 'Warung Siti',
            'jam_buka' => '07:00',
            'jam_tutup' => '21:00',
            'alamat' => 'Jl. Bojongsoang 5',
            'no_identitas' => 'NIB-998877',
        ])->assertRedirect(route('merchant.dashboard'));

        $this->get('/merchant/dashboard')->assertOk();
        $this->get('/merchant/kelola-toko')->assertOk();
        $this->get('/merchant/inventaris')->assertRedirect(route('merchant.inventaris'));
        $this->get('/merchant/reservasi')->assertOk();
        $this->get('/merchant/ulasan')->assertOk();
        $this->get('/merchant/profil')->assertOk();

        $store = Store::where('nama_toko', 'Warung Siti')->firstOrFail();
        $this->assertSame(Store::calculateDistanceMeters($store->latitude, $store->longitude), $store->jarak_meter);

        // Logout and login via case-insensitive email
        $this->post('/logout')->assertRedirect(route('login'));
        $this->flushSession();
        $this->post('/login', [
            'username' => 'SITI@WARLOK.TEST',
            'password' => 'Password123!',
        ])->assertRedirect(route('merchant.dashboard'));
    }

    public function test_full_merchant_inventory_and_operational_flow(): void
    {
        $merchant = $this->createAccount('m_inv', 'merchant');
        $store = Store::create([
            'user_id' => $merchant->id,
            'nama_toko' => 'Warung Inv',
            'alamat_koordinat' => 'Jl. Test',
            'latitude' => -6.9735,
            'longitude' => 107.6307,
            'nomor_legalitas' => 'NIB-INV',
            'is_buka' => true,
            'jam_buka' => '07:00',
            'jam_tutup' => '22:00',
            'hari_operasional' => 'Senin - Minggu',
        ]);

        // Toggle store closed & back open
        $this->actingAs($merchant)->patch('/merchant/toko/toggle-buka')->assertSessionHas('success');
        $this->assertFalse($store->fresh()->is_buka);
        $this->actingAs($merchant)->patch('/merchant/toko/toggle-buka')->assertSessionHas('success');
        $this->assertTrue($store->fresh()->is_buka);

        // Update operational settings
        $this->actingAs($merchant)->put('/merchant/kelola-toko/operasional', [
            'nama_toko' => 'Warung Inv Baru',
            'alamat_koordinat' => 'Jl. Baru 99',
            'latitude' => -6.9750,
            'longitude' => 107.6320,
            'jam_buka' => '06:00',
            'jam_tutup' => '23:00',
            'hari_operasional' => 'Setiap Hari (24 Jam)',
            'is_buka' => '1',
            'target_bulanan' => 15000000,
        ])->assertSessionHas('success');

        $store->refresh();
        $this->assertSame('Warung Inv Baru', $store->nama_toko);
        $this->assertSame(Store::calculateDistanceMeters(-6.9750, 107.6320), $store->jarak_meter);

        // Create product with catalog image
        $this->actingAs($merchant)->post('/merchant/kelola-toko/produk', [
            'nama_produk' => 'Beras Uji 5kg',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Karung 5kg',
            'harga' => 70000,
            'stok' => 15,
            'stok_minimum' => 3,
            'gambar_katalog' => 'beras.jpeg',
        ])->assertRedirect(route('merchant.inventaris'));

        $product = Product::where('store_id', $store->id)->firstOrFail();
        $this->assertTrue($product->is_aktif);

        // Manually toggle product inactive, then edit price -> must preserve manual inactive state!
        $this->actingAs($merchant)->patch("/merchant/kelola-toko/produk/{$product->id}/toggle")->assertSessionHas('success');
        $this->assertFalse($product->fresh()->is_aktif);

        $this->actingAs($merchant)->post('/merchant/kelola-toko/produk', [
            'product_id' => $product->id,
            'nama_produk' => 'Beras Uji 5kg Premium',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Karung 5kg',
            'harga' => 72000,
            'stok' => 15,
            'stok_minimum' => 3,
        ])->assertRedirect(route('merchant.inventaris'));

        $product->refresh();
        $this->assertSame(72000, $product->harga);
        $this->assertFalse($product->is_aktif);

        // Delete unused product succeeds
        $this->actingAs($merchant)->delete("/merchant/kelola-toko/produk/{$product->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_full_end_to_end_order_completion_review_reply_cancel_and_expiration(): void
    {
        $merchant = $this->createAccount('m_e2e', 'merchant');
        $konsumen = $this->createAccount('k_e2e', 'konsumen');
        $store = Store::create([
            'user_id' => $merchant->id,
            'nama_toko' => 'Warung E2E',
            'alamat_koordinat' => 'Jl. Telekomunikasi',
            'latitude' => -6.9735,
            'longitude' => 107.6307,
            'nomor_legalitas' => 'NIB-E2E',
            'is_buka' => true,
            'jam_buka' => '00:00',
            'jam_tutup' => '23:59',
            'hari_operasional' => 'Setiap Hari (24 Jam)',
            'target_bulanan' => 10000000,
        ]);
        $product = Product::create([
            'store_id' => $store->id,
            'sku' => 'E2E-001',
            'nama_produk' => 'Minyak 1L',
            'kategori' => 'Bahan pokok',
            'satuan' => 'Pouch',
            'harga' => 18000,
            'stok' => 10,
            'stok_minimum' => 2,
            'gambar' => 'minyak-goreng.jpg',
            'is_aktif' => true,
        ]);

        // Konsumen AJAX add, update, delete, re-add, and checkout
        $this->actingAs($konsumen)
            ->postJson('/konsumen/reservasi/keranjang', ['product_id' => $product->id, 'jumlah' => 2])
            ->assertOk()
            ->assertJsonPath('total_qty', 2);

        $cartItem = CartItem::where('user_id', $konsumen->id)->firstOrFail();
        $this->actingAs($konsumen)
            ->patchJson("/konsumen/reservasi/keranjang/{$cartItem->id}", ['jumlah' => 3])
            ->assertOk()
            ->assertJsonPath('jumlah', 3)
            ->assertJsonPath('item_subtotal', 54000);

        $this->actingAs($konsumen)
            ->deleteJson("/konsumen/reservasi/keranjang/{$cartItem->id}")
            ->assertOk()
            ->assertJsonPath('total_qty', 0);

        // Re-add 2 items and checkout
        $this->actingAs($konsumen)
            ->postJson('/konsumen/reservasi/keranjang', ['product_id' => $product->id, 'jumlah' => 2])
            ->assertOk();

        $this->actingAs($konsumen)
            ->post('/konsumen/reservasi/checkout', [
                'store_id' => $store->id,
                'durasi_menit' => 30,
                'metode_bayar' => 'Tunai / QRIS di Warung',
            ])
            ->assertRedirect(route('konsumen.reservasi'));

        $res = Reservation::where('user_id', $konsumen->id)->firstOrFail();
        $this->assertMatchesRegularExpression('/^WLK-[A-F0-9]{8}$/', $res->kode_reservasi);
        $this->assertSame(8, $product->fresh()->stok);

        // Konsumen cannot self-complete reservation
        $this->actingAs($konsumen)
            ->patch("/konsumen/reservasi/{$res->id}/selesai")
            ->assertStatus(403);

        // Merchant accepts and completes reservation
        $this->flushSession();
        $this->actingAs($merchant)
            ->patch("/merchant/reservasi/{$res->id}/status", ['aksi' => 'terima'])
            ->assertSessionHas('success');
        $this->assertSame('ready', $res->fresh()->status);

        $this->actingAs($merchant)
            ->patch("/merchant/reservasi/{$res->id}/status", ['aksi' => 'selesai'])
            ->assertSessionHas('success');

        $res->refresh();
        $this->assertSame('completed', $res->status);
        $this->assertSame('paid', $res->payment_status);
        $this->assertNotNull($res->completed_at);

        // Merchant dashboard shows live monthly omzet and real 7-day trend
        $this->actingAs($merchant)
            ->get('/merchant/dashboard')
            ->assertOk()
            ->assertSee('36.000')
            ->assertSee('Tren Reservasi 7 Hari Terakhir');

        // Konsumen writes review & merchant replies
        $this->flushSession();
        $this->actingAs($konsumen)
            ->get('/konsumen/ulasan')
            ->assertOk()
            ->assertSee('Sudah Pernah Belanja');

        $this->actingAs($konsumen)
            ->post('/konsumen/ulasan', [
                'store_id' => $store->id,
                'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
                'rating' => 5,
                'komentar' => 'Pelayanan cepat dan ramah!',
            ])
            ->assertRedirect(route('konsumen.ulasan'));

        $review = Review::where('store_id', $store->id)->firstOrFail();

        $this->flushSession();
        $this->actingAs($merchant)
            ->patch("/merchant/ulasan/{$review->id}/balas", ['balasan_merchant' => 'Terima kasih kak!'])
            ->assertSessionHas('success');
        $this->assertSame('Terima kasih kak!', $review->fresh()->balasan_merchant);

        // Overdue reservation expired via artisan command restores stock
        $overdue = Reservation::create([
            'kode_reservasi' => 'WLK-DEADBEEF',
            'user_id' => $konsumen->id,
            'store_id' => $store->id,
            'product_id' => $product->id,
            'jumlah' => 2,
            'total_harga' => 36000,
            'durasi_menit' => 15,
            'metode_bayar' => 'Tunai / QRIS di Warung',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'batas_ambil' => now()->subMinutes(5),
        ]);
        $product->decrement('stok', 2);
        $this->assertSame(6, $product->fresh()->stok);

        Artisan::call('warlok:expire-reservations');
        $this->assertSame('cancelled', $overdue->fresh()->status);
        $this->assertSame(8, $product->fresh()->stok);
    }

    public function test_admin_governance_cross_role_rbac_and_payment_badges_render(): void
    {
        $admin = $this->createAccount('adm_e2e', 'admin');
        $merchant = $this->createAccount('m_gov', 'merchant');
        $konsumen = $this->createAccount('k_gov', 'konsumen');
        $store = Store::create([
            'user_id' => $merchant->id,
            'nama_toko' => 'Warung Gov',
            'alamat_koordinat' => 'Jl. Gov',
            'latitude' => -6.9735,
            'longitude' => 107.6307,
            'nomor_legalitas' => 'NIB-GOV',
            'is_buka' => true,
            'jam_buka' => '00:00',
            'jam_tutup' => '23:59',
            'hari_operasional' => 'Setiap Hari (24 Jam)',
        ]);
        $product = Product::create([
            'store_id' => $store->id,
            'sku' => 'GOV-001',
            'nama_produk' => 'Gula 1kg',
            'kategori' => 'Bahan pokok',
            'satuan' => 'kg',
            'harga' => 17000,
            'stok' => 10,
            'stok_minimum' => 2,
            'gambar' => 'gula-pasir.jpg',
            'is_aktif' => true,
        ]);

        // Special payment statuses render proper badges on both konsumen & merchant views
        Reservation::create([
            'kode_reservasi' => 'WLK-REFUND01',
            'user_id' => $konsumen->id,
            'store_id' => $store->id,
            'product_id' => $product->id,
            'jumlah' => 1,
            'total_harga' => 17000,
            'durasi_menit' => 30,
            'metode_bayar' => 'Bayar Online (Midtrans Snap)',
            'payment_status' => 'paid_needs_refund',
            'status' => 'cancelled',
            'batas_ambil' => now()->subMinute(),
        ]);

        $this->actingAs($konsumen)
            ->get('/konsumen/reservasi')
            ->assertOk()
            ->assertSee('Perlu Refund (Bayar Telat)');

        $this->flushSession();
        $this->actingAs($merchant)
            ->get('/merchant/reservasi')
            ->assertOk()
            ->assertSee('Perlu Refund (Bayar Telat)');

        // Cross-role RBAC enforcement
        $this->actingAs($merchant)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($merchant)->get('/konsumen/dashboard')->assertStatus(403);

        // Admin views & reject/approve cycle
        $this->flushSession();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/verifikasi?role=merchant&status=approved')->assertOk();
        $this->actingAs($admin)
            ->patch("/admin/verifikasi/{$merchant->id}/reject", ['catatan' => 'Audit suspend'])
            ->assertSessionHas('success');

        $this->assertSame('rejected', $merchant->fresh()->status_verifikasi);
        $this->assertFalse($store->fresh()->is_buka);

        // Rejected user receives 403 JSON on AJAX endpoints instead of HTML redirect
        $this->flushSession();
        $this->actingAs($merchant->fresh())
            ->getJson('/merchant/dashboard')
            ->assertStatus(403);

        // Admin approves back
        $this->flushSession();
        $this->actingAs($admin)
            ->patch("/admin/verifikasi/{$merchant->id}/approve")
            ->assertSessionHas('success');
        $this->assertSame('approved', $merchant->fresh()->status_verifikasi);
    }
}
