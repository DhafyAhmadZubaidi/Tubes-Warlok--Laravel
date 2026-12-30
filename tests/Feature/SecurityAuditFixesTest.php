<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Store;
use App\Models\User;
use App\Services\MidtransPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class SecurityAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $username, string $role = 'konsumen', string $status = 'approved', string $password = 'Secret123!'): User
    {
        return User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@warlok.test',
            'password' => Hash::make($password),
            'role' => $role,
            'status_verifikasi' => $status,
            'alamat' => 'Jl. Telekomunikasi',
            'no_identitas' => 'ID-' . $username,
        ]);
    }

    private function makeStore(User $merchant, string $name = 'Warung Test'): Store
    {
        return Store::create([
            'user_id' => $merchant->id,
            'nama_toko' => $name,
            'alamat_koordinat' => 'Jl. Telekomunikasi',
            'latitude' => -6.9735,
            'longitude' => 107.6307,
            'nomor_legalitas' => 'NIB-' . $merchant->id,
            'is_buka' => true,
            'jam_buka' => '00:00',
            'jam_tutup' => '23:59',
            'hari_operasional' => 'Setiap Hari (24 Jam)',
            'target_bulanan' => 10000000,
        ]);
    }

    private function makeProduct(Store $store, int $price = 10000, int $stock = 20): Product
    {
        return Product::create([
            'store_id' => $store->id,
            'sku' => 'SKU-' . $store->id . '-' . random_int(100, 999),
            'nama_produk' => 'Produk Uji ' . $store->id,
            'kategori' => 'Bahan pokok',
            'satuan' => 'Pcs',
            'harga' => $price,
            'stok' => $stock,
            'stok_minimum' => 2,
            'gambar' => 'beras.jpeg',
            'is_aktif' => true,
        ]);
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $this->makeUser('targetuser');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'username' => 'targetuser',
                'password' => 'wrongpass',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'username' => 'targetuser',
            'password' => 'wrongpass',
        ])->assertStatus(429);
    }

    public function test_profile_password_and_email_update_require_current_password(): void
    {
        $user = $this->makeUser('konsumen1', 'konsumen', 'approved', 'OldPass123!');

        // Attempt changing password without current_password -> rejected
        $this->actingAs($user)
            ->put('/konsumen/profil', [
                'name' => 'Konsumen Satu',
                'email' => $user->email,
                'role' => 'konsumen',
                'alamat' => 'Jl. Baru',
                'no_identitas' => 'NIM-1',
                'password_baru' => 'NewPass123!',
                'password_baru_confirmation' => 'NewPass123!',
            ])
            ->assertSessionHasErrors('current_password');

        // With valid current_password -> succeeds
        $this->actingAs($user)
            ->put('/konsumen/profil', [
                'name' => 'Konsumen Satu',
                'email' => 'newmail@warlok.test',
                'role' => 'konsumen',
                'alamat' => 'Jl. Baru',
                'no_identitas' => 'NIM-1',
                'current_password' => 'OldPass123!',
                'password_baru' => 'NewPass123!',
                'password_baru_confirmation' => 'NewPass123!',
            ])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('newmail@warlok.test', $user->email);
        $this->assertTrue(Hash::check('NewPass123!', $user->password));
    }

    public function test_admin_can_rotate_password_with_current_password(): void
    {
        $admin = $this->makeUser('admin1', 'admin', 'approved', 'WarlokPro123');

        $this->actingAs($admin)
            ->get('/admin/profil')
            ->assertOk();

        $this->actingAs($admin)
            ->put('/admin/profil', [
                'name' => 'Admin Updated',
                'email' => $admin->email,
                'current_password' => 'WarlokPro123',
                'password_baru' => 'StrongAdmin99!',
                'password_baru_confirmation' => 'StrongAdmin99!',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('StrongAdmin99!', $admin->fresh()->password));
    }

    public function test_admin_update_role_does_not_reactivate_rejected_user_and_closes_demoted_store(): void
    {
        $admin = $this->makeUser('admin2', 'admin');
        $merchant = $this->makeUser('merchant_ban', 'merchant', 'rejected');
        $store = $this->makeStore($merchant);

        // Changing role of rejected user must keep status_verifikasi = rejected and close store
        $this->actingAs($admin)
            ->patch("/admin/users/{$merchant->id}/role", ['role' => 'konsumen'])
            ->assertSessionHasNoErrors();

        $merchant->refresh();
        $store->refresh();
        $this->assertSame('konsumen', $merchant->role);
        $this->assertSame('rejected', $merchant->status_verifikasi);
        $this->assertFalse($store->is_buka);
    }

    public function test_demoted_merchant_store_is_not_orderable_by_consumers(): void
    {
        $merchant = $this->makeUser('m_demote', 'merchant');
        $store = $this->makeStore($merchant);
        $product = $this->makeProduct($store);
        $konsumen = $this->makeUser('k_order', 'konsumen');

        // Merchant switches to konsumen
        $this->actingAs($merchant)
            ->put('/merchant/profil', [
                'name' => $merchant->name,
                'email' => $merchant->email,
                'role' => 'konsumen',
                'nomor_legalitas' => 'NIB-1',
                'alamat_koordinat' => 'Jl. Test',
            ])
            ->assertRedirect(route('konsumen.dashboard'));

        $this->assertFalse($store->fresh()->is_buka);

        // Switch to a fresh browser session for the second user (konsumen)
        $this->flushSession();

        // Consumer cannot add product from former merchant's store
        $this->actingAs($konsumen)
            ->postJson('/konsumen/reservasi/keranjang', [
                'product_id' => $product->id,
                'jumlah' => 1,
            ])
            ->assertStatus(422);
    }

    public function test_upload_rejects_html_client_extension_and_gambar_katalog_enforces_allowlist(): void
    {
        $merchant = $this->makeUser('m_upload', 'merchant');
        $this->makeStore($merchant);

        // Non-allowlisted gambar_katalog must be rejected
        $this->actingAs($merchant)
            ->post('/merchant/kelola-toko/produk', [
                'nama_produk' => 'Produk Test',
                'kategori' => 'Bahan pokok',
                'satuan' => 'Pcs',
                'harga' => 5000,
                'stok' => 5,
                'gambar_katalog' => 'uploads/x"onerror=alert(1).jpg',
            ])
            ->assertSessionHasErrors('gambar_katalog');

        // PNG magic bytes with .html client extension must be rejected by extensions rule
        $pngHeader = "\x89PNG\r\n\x1a\n" . str_repeat("\x00", 32);
        $polyglot = UploadedFile::fake()->createWithContent('probe.html', $pngHeader);

        $this->actingAs($merchant)
            ->post('/merchant/kelola-toko/produk', [
                'nama_produk' => 'Produk Polyglot',
                'kategori' => 'Bahan pokok',
                'satuan' => 'Pcs',
                'harga' => 5000,
                'stok' => 5,
                'foto_file' => $polyglot,
            ])
            ->assertSessionHasErrors('foto_file');
    }

    public function test_midtrans_webhook_uses_authoritative_status_checks_amount_and_handles_refund_and_late_settlement(): void
    {
        config(['midtrans.server_key' => 'SB-Mid-server-TESTKEY']);

        $merchant = $this->makeUser('m_mid', 'merchant');
        $store = $this->makeStore($merchant);
        $product = $this->makeProduct($store, 25000, 10);
        $konsumen = $this->makeUser('k_mid', 'konsumen');

        $orderId = 'WLK-PAY-TEST-001';
        $res = Reservation::create([
            'kode_reservasi' => 'WLK-AABBCCDD',
            'user_id' => $konsumen->id,
            'store_id' => $store->id,
            'product_id' => $product->id,
            'jumlah' => 2,
            'total_harga' => 50000,
            'durasi_menit' => 30,
            'metode_bayar' => 'Bayar Online (Midtrans Snap)',
            'payment_status' => 'pending_payment',
            'midtrans_order_id' => $orderId,
            'status' => 'pending',
            'batas_ambil' => now()->addMinutes(30),
        ]);

        // 1. Webhook body claims settlement with valid signature for pending (201), but authoritative Midtrans API says pending
        $mock = Mockery::mock(MidtransPaymentService::class)->makePartial();
        $mock->shouldReceive('fetchTransactionStatus')
            ->once()
            ->with($orderId)
            ->andReturn((object) [
                'order_id' => $orderId,
                'transaction_status' => 'pending',
                'gross_amount' => '50000.00',
                'currency' => 'IDR',
                'payment_type' => 'qris',
            ]);
        $this->app->instance(MidtransPaymentService::class, $mock);

        $sig = hash('sha512', $orderId . '201' . '50000.00' . 'SB-Mid-server-TESTKEY');
        $this->postJson('/midtrans/webhook', [
            'order_id' => $orderId,
            'status_code' => '201',
            'gross_amount' => '50000.00',
            'signature_key' => $sig,
            'transaction_status' => 'settlement', // Forged unsigned field!
        ])->assertOk()->assertJsonPath('payment_status', 'pending_payment');

        $this->assertSame('pending_payment', $res->fresh()->payment_status);

        // 2. Amount mismatch rejected
        $service = new MidtransPaymentService();
        $mismatch = $service->applyTransactionStatus($orderId, 'settlement', 'accept', 'qris', 1000.0, 'IDR');
        $this->assertSame('amount_mismatch', $mismatch['payment_status']);
        $this->assertSame('pending_payment', $res->fresh()->payment_status);

        // 3. Valid settlement succeeds, then refund transitions paid -> refunded and cancels active reservation
        $paid = $service->applyTransactionStatus($orderId, 'settlement', 'accept', 'qris', 50000.0, 'IDR');
        $this->assertSame('paid', $paid['payment_status']);
        $this->assertSame('paid', $res->fresh()->payment_status);

        // Merchant cannot reject already-paid online reservation
        $this->actingAs($merchant)
            ->patch("/merchant/reservasi/{$res->id}/status", ['aksi' => 'tolak'])
            ->assertSessionHasErrors('reservasi');
        $this->assertSame('pending', $res->fresh()->status);

        // Refund notification updates payment_status -> refunded & restores stock
        $refunded = $service->applyTransactionStatus($orderId, 'refund', null, 'qris', 50000.0, 'IDR');
        $this->assertSame('refunded', $refunded['payment_status']);
        $this->assertSame('cancelled', $res->fresh()->status);
        $this->assertSame(12, $product->fresh()->stok);

        // 4. Late settlement on already-cancelled reservation becomes paid_needs_refund (never normal paid)
        $late = $service->applyTransactionStatus($orderId, 'settlement', 'accept', 'qris', 50000.0, 'IDR');
        $this->assertSame('paid_needs_refund', $late['payment_status']);
        $this->assertSame('paid_needs_refund', $res->fresh()->payment_status);
        $this->assertSame('cancelled', $res->fresh()->status);
    }

    public function test_checkout_blocks_multi_store_online_hides_exception_when_debug_false_and_caps_holds(): void
    {
        config(['app.debug' => false]);

        $m1 = $this->makeUser('m_chk1', 'merchant');
        $m2 = $this->makeUser('m_chk2', 'merchant');
        $s1 = $this->makeStore($m1, 'Warung Satu');
        $s2 = $this->makeStore($m2, 'Warung Dua');
        $p1 = $this->makeProduct($s1, 10000, 100);
        $p2 = $this->makeProduct($s2, 12000, 100);
        $k = $this->makeUser('k_chk', 'konsumen');

        // Cumulative cart qty > 50 blocked
        $this->actingAs($k)->postJson('/konsumen/reservasi/keranjang', ['product_id' => $p1->id, 'jumlah' => 40])->assertOk();
        $this->actingAs($k)->postJson('/konsumen/reservasi/keranjang', ['product_id' => $p1->id, 'jumlah' => 20])->assertStatus(422);

        // Multi-store online checkout blocked
        CartItem::create(['user_id' => $k->id, 'store_id' => $s2->id, 'product_id' => $p2->id, 'jumlah' => 1]);
        $this->actingAs($k)
            ->post('/konsumen/reservasi/checkout', [
                'durasi_menit' => 30,
                'metode_bayar' => 'Bayar Online (Midtrans Snap)',
            ])
            ->assertSessionHasErrors('keranjang');

        // Single-store online Snap failure compensates stock and hides raw exception message when APP_DEBUG=false
        $mock = Mockery::mock(MidtransPaymentService::class)->makePartial();
        $mock->shouldReceive('createSnapToken')
            ->once()
            ->andThrow(new RuntimeException('SECRET_INTERNAL_SQL_OR_KEY_DETAIL'));
        $this->app->instance(MidtransPaymentService::class, $mock);

        $response = $this->actingAs($k)
            ->post('/konsumen/reservasi/checkout', [
                'store_id' => $s1->id,
                'durasi_menit' => 30,
                'metode_bayar' => 'Bayar Online (Midtrans Snap)',
            ]);

        $response->assertSessionHasErrors('keranjang');
        $errorMsg = session('errors')->first('keranjang');
        $this->assertStringNotContainsString('SECRET_INTERNAL_SQL_OR_KEY_DETAIL', $errorMsg);
        $this->assertSame(100, $p1->fresh()->stok);
    }

    public function test_vote_deduplication_and_verified_purchase_review_rules(): void
    {
        $m = $this->makeUser('m_rev', 'merchant');
        $store = $this->makeStore($m);
        $prod = $this->makeProduct($store);
        $k = $this->makeUser('k_rev', 'konsumen');

        // First vote succeeds
        $this->actingAs($k)
            ->post("/konsumen/ulasan/produk/{$prod->id}/vote", ['tipe' => 'sesuai'])
            ->assertSessionHas('success');
        $this->assertSame(1, $prod->fresh()->vote_sesuai);

        // Duplicate same vote rejected
        $this->actingAs($k)
            ->post("/konsumen/ulasan/produk/{$prod->id}/vote", ['tipe' => 'sesuai'])
            ->assertSessionHasErrors('vote');
        $this->assertSame(1, $prod->fresh()->vote_sesuai);

        // Switching vote adjusts counts accurately
        $this->actingAs($k)
            ->post("/konsumen/ulasan/produk/{$prod->id}/vote", ['tipe' => 'kosong'])
            ->assertSessionHas('success');
        $this->assertSame(0, $prod->fresh()->vote_sesuai);
        $this->assertSame(1, $prod->fresh()->vote_kosong);

        // Review without completed reservation rejected
        $this->actingAs($k)
            ->post('/konsumen/ulasan', [
                'store_id' => $store->id,
                'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
                'rating' => 5,
                'komentar' => 'Belum pernah beli',
            ])
            ->assertSessionHasErrors('store_id');

        // Invalid status_akurasi rejected even with completed reservation
        Reservation::create([
            'kode_reservasi' => 'WLK-11223344',
            'user_id' => $k->id,
            'store_id' => $store->id,
            'product_id' => $prod->id,
            'jumlah' => 1,
            'total_harga' => 10000,
            'durasi_menit' => 30,
            'metode_bayar' => 'Tunai / QRIS di Warung',
            'payment_status' => 'paid',
            'status' => 'completed',
            'completed_at' => now(),
            'batas_ambil' => now()->addMinutes(30),
        ]);

        $this->actingAs($k)
            ->post('/konsumen/ulasan', [
                'store_id' => $store->id,
                'status_akurasi' => 'Status Sembarangan',
                'rating' => 5,
                'komentar' => 'Test',
            ])
            ->assertSessionHasErrors('status_akurasi');

        // Valid review after completed reservation succeeds
        $this->actingAs($k)
            ->post('/konsumen/ulasan', [
                'store_id' => $store->id,
                'status_akurasi' => 'Stok & Harga Akurat Sesuai Aplikasi',
                'rating' => 5,
                'komentar' => 'Mantap dan akurat!',
            ])
            ->assertRedirect(route('konsumen.ulasan'));
    }
}
