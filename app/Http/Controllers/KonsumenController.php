<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVote;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Services\MidtransPaymentService;
use App\Services\ReservationExpirationService;
use App\Support\SafeImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class KonsumenController extends Controller
{
    private const METODE_BAYAR_ONLINE = 'Bayar Online (Midtrans Snap)';

    private const METODE_BAYAR_OPTIONS = [
        'Tunai / QRIS di Warung',
        'Bayar Tunai di Tempat',
        'QRIS di Warung',
        self::METODE_BAYAR_ONLINE,
    ];

    public const STATUS_TOKO_OPTIONS = [
        'Toko Bersih',
        'Pelayanan Nyaman',
        'Pelayanan Cepat',
        'Toko Kurang Bersih',
        'Pelayanan Kurang Ramah',
    ];

    public const STATUS_PRODUK_OPTIONS = [
        'Stok & Harga Akurat Sesuai Aplikasi',
        'Laporan: Tertulis Tersedia tapi Barang Habis (Stok Fiktif)',
        'Laporan: Harga di Kasir Berbeda dengan Aplikasi',
    ];

    public const STATUS_POSITIF_OPTIONS = [
        'Stok & Harga Akurat Sesuai Aplikasi',
        'Toko Bersih',
        'Pelayanan Nyaman',
        'Pelayanan Cepat',
    ];

    public const STATUS_AKURASI_OPTIONS = self::STATUS_PRODUK_OPTIONS;

    private const MAX_QTY_PER_PRODUCT = 50;

    private const MAX_ACTIVE_UNPAID_RESERVATIONS = 5;

    public function dashboard(): View
    {
        app(ReservationExpirationService::class)->expireOverdue(userId: Auth::id());

        $user = Auth::user();

        $reservasiAktif = Reservation::with(['store', 'product'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'ready'])
            ->latest()
            ->get();

        $riwayatReservasi = Reservation::with(['store', 'product'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalBelanjaSelesai = Reservation::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('total_harga');

        $tokoTerdekat = Store::with(['products', 'reviews'])
            ->whereHas('user', fn ($q) => $q->where('role', 'merchant')->where('status_verifikasi', 'approved'))
            ->orderBy('jarak_meter')
            ->take(4)
            ->get();

        $ulasanTerbaru = Review::with(['user', 'store'])
            ->latest()
            ->take(4)
            ->get();

        $keranjangCount = CartItem::where('user_id', $user->id)->sum('jumlah');

        return view('konsumen.dashboard', compact(
            'user',
            'reservasiAktif',
            'riwayatReservasi',
            'totalBelanjaSelesai',
            'tokoTerdekat',
            'ulasanTerbaru',
            'keranjangCount'
        ));
    }

    public function showcase(Request $request): View
    {
        app(ReservationExpirationService::class)->expireOverdue();

        $stores = Store::with(['products', 'reviews', 'user'])
            ->whereHas('user', fn ($q) => $q->where('role', 'merchant')->where('status_verifikasi', 'approved'))
            ->orderBy('jarak_meter')
            ->get();

        $storesData = $stores->map(function (Store $s) {
            $readyProducts = $s->products->filter(fn (Product $p) => $p->is_aktif && $p->stok > 0)->count();

            return [
                'id' => $s->id,
                'name' => $s->nama_toko,
                'address' => $s->alamat_koordinat,
                'lat' => (float) ($s->latitude ?: -6.9740),
                'lng' => (float) ($s->longitude ?: 107.6308),
                'dist' => (int) $s->jarak_meter,
                'open' => $s->isOperatingNow() ? 1 : 0,
                'is_manual_open' => $s->is_buka ? 1 : 0,
                'jam_buka' => $s->jam_buka ?: '07:00',
                'jam_tutup' => $s->jam_tutup ?: '22:00',
                'jam_kerja' => $s->jamKerjaLabel(),
                'hari_operasional' => $s->hari_operasional ?: 'Senin - Minggu',
                'rate' => $s->averageRating($s->reviews),
                'review_count' => $s->reviews->count(),
                'total_products' => $s->products->count(),
                'ready_products' => $readyProducts,
            ];
        })->values();

        $products = Product::with(['store.reviews', 'store.user'])
            ->whereHas('store.user', fn ($q) => $q->where('role', 'merchant')->where('status_verifikasi', 'approved'))
            ->get();

        $showcaseData = $products->map(function (Product $p) {
            $productReviews = $p->store->reviews->where('product_id', $p->id);
            $avgRating = $productReviews->avg('rating');

            return [
                'id' => $p->id,
                'name' => $p->nama_produk,
                'sku' => $p->sku,
                'store' => $p->store->nama_toko,
                'store_id' => $p->store_id,
                'address' => $p->store->alamat_koordinat,
                'lat' => (float) ($p->store->latitude ?: -6.9740),
                'lng' => (float) ($p->store->longitude ?: 107.6308),
                'ver' => 1,
                'rate' => $avgRating !== null ? round((float) $avgRating, 1) : null,
                'review_count' => $productReviews->count(),
                'dist' => (int) $p->store->jarak_meter,
                'open' => $p->store->isOperatingNow() ? 1 : 0,
                'jam_kerja' => $p->store->jamKerjaLabel(),
                'hari_operasional' => $p->store->hari_operasional ?: 'Senin - Minggu',
                'price' => (int) $p->harga,
                'stock' => $p->is_aktif ? (int) $p->stok : 0,
                'unit' => $p->satuan,
                'cat' => $p->kategori,
                'img' => $p->imageUrl(),
                'rep' => (int) $p->vote_kosong,
            ];
        })->values();

        $categories = $products->pluck('kategori')->unique()->values();

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $cartSummary = [
            'items_count' => $cartItems->count(),
            'total_qty' => (int) $cartItems->sum('jumlah'),
            'total_price' => (int) $cartItems->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah),
            'by_product' => $cartItems->pluck('jumlah', 'product_id'),
        ];

        $initialStoreId = $request->query('store_id');

        return view('konsumen.showcase', compact(
            'storesData',
            'showcaseData',
            'categories',
            'cartSummary',
            'initialStoreId'
        ));
    }

    public function tambahKeranjang(Request $request): JsonResponse|RedirectResponse
    {
        app(ReservationExpirationService::class)->expireOverdue();

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:' . self::MAX_QTY_PER_PRODUCT],
            'langsung_checkout' => ['nullable', 'boolean'],
        ]);

        $qtyToAdd = (int) ($validated['jumlah'] ?? 1);
        $product = Product::with('store.user')->findOrFail($validated['product_id']);

        if (
            ! $product->store
            || ! $product->store->user
            || $product->store->user->role !== 'merchant'
            || $product->store->user->status_verifikasi !== 'approved'
        ) {
            $msg = 'Warung tujuan belum aktif atau belum terverifikasi.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['product_id' => $msg]);
        }

        if ($product->store->user_id === Auth::id()) {
            $msg = 'Anda tidak dapat mereservasi produk dari warung milik Anda sendiri.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['product_id' => $msg]);
        }

        if (! $product->store->isOperatingNow()) {
            $msg = "{$product->store->nama_toko} sedang di luar jam operasional ({$product->store->jamKerjaLabel()}).";

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['product_id' => $msg]);
        }

        if (! $product->is_aktif || $product->stok < 1) {
            $msg = "Stok {$product->nama_produk} sedang habis.";

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['product_id' => $msg]);
        }

        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existing ? $existing->jumlah : 0) + $qtyToAdd;

        if ($newQty > self::MAX_QTY_PER_PRODUCT) {
            $msg = 'Maksimal reservasi per produk adalah ' . self::MAX_QTY_PER_PRODUCT . ' item.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['jumlah' => $msg]);
        }

        if ($newQty > $product->stok) {
            $msg = "Jumlah melebihi stok tersedia di warung (maksimal {$product->stok} {$product->satuan}).";

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['jumlah' => $msg]);
        }

        CartItem::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            ['store_id' => $product->store_id, 'jumlah' => $newQty]
        );

        $allCart = CartItem::with('product')->where('user_id', Auth::id())->get();
        $totalQty = (int) $allCart->sum('jumlah');
        $totalPrice = (int) $allCart->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah);
        $successMsg = "{$product->nama_produk} (x{$qtyToAdd}) disimpan ke Keranjang Reservasi.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMsg,
                'product_id' => $product->id,
                'product_qty' => $newQty,
                'items_count' => $allCart->count(),
                'total_qty' => $totalQty,
                'total_price' => $totalPrice,
            ]);
        }

        if ($request->boolean('langsung_checkout')) {
            return redirect()
                ->route('konsumen.reservasi')
                ->with('success', $successMsg . ' Silakan selesaikan checkout reservasi Anda.');
        }

        return back()->with('success', $successMsg);
    }

    public function updateKeranjang(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:' . self::MAX_QTY_PER_PRODUCT],
        ]);

        $product = $cartItem->product;
        if (! $product || ! $product->is_aktif || $validated['jumlah'] > $product->stok) {
            $sisa = $product ? $product->stok : 0;
            $msg = "Stok tersedia untuk produk ini hanya {$sisa}.";

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['jumlah' => $msg]);
        }

        $cartItem->update(['jumlah' => $validated['jumlah']]);

        $successMsg = "Jumlah {$product->nama_produk} di keranjang reservasi diperbarui.";

        if ($request->expectsJson()) {
            $allCart = CartItem::with('product')->where('user_id', Auth::id())->get();
            $storeItems = $allCart->where('store_id', $cartItem->store_id);

            return response()->json([
                'ok' => true,
                'message' => $successMsg,
                'cart_item_id' => $cartItem->id,
                'jumlah' => (int) $cartItem->jumlah,
                'max_stok' => min(self::MAX_QTY_PER_PRODUCT, (int) $product->stok),
                'item_subtotal' => (int) ($product->harga * $cartItem->jumlah),
                'store_id' => $cartItem->store_id,
                'store_qty' => (int) $storeItems->sum('jumlah'),
                'store_subtotal' => (int) $storeItems->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah),
                'stores_count' => $allCart->pluck('store_id')->unique()->count(),
                'items_count' => $allCart->count(),
                'total_qty' => (int) $allCart->sum('jumlah'),
                'total_price' => (int) $allCart->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah),
            ]);
        }

        return back()->with('success', $successMsg);
    }

    public function hapusKeranjang(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $storeId = $cartItem->store_id;
        $cartItemId = $cartItem->id;
        $nama = $cartItem->product->nama_produk ?? 'Barang';
        $cartItem->delete();

        $successMsg = "{$nama} dihapus dari keranjang reservasi.";

        if ($request->expectsJson()) {
            $allCart = CartItem::with('product')->where('user_id', Auth::id())->get();
            $storeItems = $allCart->where('store_id', $storeId);

            return response()->json([
                'ok' => true,
                'message' => $successMsg,
                'cart_item_id' => $cartItemId,
                'store_id' => $storeId,
                'store_qty' => (int) $storeItems->sum('jumlah'),
                'store_subtotal' => (int) $storeItems->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah),
                'store_empty' => $storeItems->isEmpty(),
                'stores_count' => $allCart->pluck('store_id')->unique()->count(),
                'items_count' => $allCart->count(),
                'total_qty' => (int) $allCart->sum('jumlah'),
                'total_price' => (int) $allCart->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah),
            ]);
        }

        return back()->with('success', $successMsg);
    }

    public function checkoutKeranjang(Request $request, MidtransPaymentService $midtrans): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['nullable', 'exists:stores,id'],
            'durasi_menit' => ['required', 'in:15,30,60'],
            'metode_bayar' => ['required', Rule::in(self::METODE_BAYAR_OPTIONS)],
        ]);

        $isOnline = $validated['metode_bayar'] === self::METODE_BAYAR_ONLINE;
        $user = Auth::user();

        app(ReservationExpirationService::class)->expireOverdue(userId: $user->id);

        try {
            // Phase 1: short atomic DB transaction (no external network I/O while holding FOR UPDATE locks).
            $txResult = DB::transaction(function () use ($validated, $isOnline, $user): array {
                $activeUnpaidCount = Reservation::where('user_id', $user->id)
                    ->whereIn('status', ['pending', 'ready'])
                    ->whereIn('payment_status', ['unpaid', 'pending_payment'])
                    ->lockForUpdate()
                    ->count();

                $query = CartItem::with(['store.user'])
                    ->where('user_id', $user->id);

                if (! empty($validated['store_id'])) {
                    $query->where('store_id', $validated['store_id']);
                }

                $cartItems = $query->orderBy('id')->lockForUpdate()->get();

                if ($cartItems->isEmpty()) {
                    return ['error' => 'Keranjang reservasi Anda masih kosong.', 'jumlahTiket' => 0];
                }

                if (($activeUnpaidCount + $cartItems->count()) > self::MAX_ACTIVE_UNPAID_RESERVATIONS) {
                    return [
                        'error' => 'Batas maksimal ' . self::MAX_ACTIVE_UNPAID_RESERVATIONS . ' reservasi aktif belum dibayar tercapai. Selesaikan atau batalkan reservasi sebelumnya terlebih dahulu.',
                        'jumlahTiket' => 0,
                    ];
                }

                // Prevent multi-store shared Midtrans order fate-sharing: online Snap must target one store at a time.
                if ($isOnline && $cartItems->pluck('store_id')->unique()->count() > 1) {
                    return [
                        'error' => 'Pembayaran online Midtrans hanya dapat diproses per warung agar pembatalan/penolakan tidak saling memengaruhi. Gunakan tombol Checkout Warung Ini pada masing-masing warung.',
                        'jumlahTiket' => 0,
                    ];
                }

                $productIds = $cartItems->pluck('product_id')->unique()->sort()->values();
                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cartItems as $item) {
                    if (
                        ! $item->store
                        || ! $item->store->user
                        || $item->store->user->role !== 'merchant'
                        || $item->store->user->status_verifikasi !== 'approved'
                    ) {
                        $namaToko = $item->store->nama_toko ?? 'Warung';

                        return ['error' => "{$namaToko} belum aktif atau sedang dinonaktifkan.", 'jumlahTiket' => 0];
                    }

                    if ($item->store->user_id === $user->id) {
                        return ['error' => 'Anda tidak dapat mereservasi produk dari warung milik Anda sendiri.', 'jumlahTiket' => 0];
                    }

                    if (! $item->store->isOperatingNow()) {
                        $namaToko = $item->store->nama_toko ?? 'Warung';
                        $jam = $item->store ? $item->store->jamKerjaLabel() : '-';

                        return ['error' => "{$namaToko} sedang tutup (Jam kerja: {$jam}).", 'jumlahTiket' => 0];
                    }

                    $product = $products->get($item->product_id);
                    if (! $product || ! $product->is_aktif || $product->stok < $item->jumlah) {
                        $namaProduk = $product->nama_produk ?? 'Barang';
                        $sisa = $product->stok ?? 0;

                        return ['error' => "Stok {$namaProduk} tidak mencukupi (tersisa {$sisa}).", 'jumlahTiket' => 0];
                    }
                }

                $jumlahTiket = 0;
                $grossAmount = 0;
                $itemDetails = [];
                $createdIds = [];
                $midtransOrderId = $isOnline
                    ? 'WLK-PAY-' . now()->format('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)))
                    : null;

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);
                    $product->decrement('stok', $item->jumlah);

                    $kode = $this->generateUniqueReservationCode();
                    $subtotal = (int) $product->harga * (int) $item->jumlah;
                    $grossAmount += $subtotal;

                    $res = Reservation::create([
                        'kode_reservasi' => $kode,
                        'user_id' => $user->id,
                        'store_id' => $item->store_id,
                        'product_id' => $item->product_id,
                        'jumlah' => $item->jumlah,
                        'total_harga' => $subtotal,
                        'durasi_menit' => (int) $validated['durasi_menit'],
                        'metode_bayar' => $validated['metode_bayar'],
                        'payment_status' => $isOnline ? 'pending_payment' : 'unpaid',
                        'midtrans_order_id' => $midtransOrderId,
                        'status' => 'pending',
                        'batas_ambil' => now()->addMinutes((int) $validated['durasi_menit']),
                    ]);

                    $createdIds[] = $res->id;

                    if ($isOnline) {
                        $itemDetails[] = [
                            'id' => 'PRD-' . $product->id,
                            'price' => (int) $product->harga,
                            'quantity' => (int) $item->jumlah,
                            'name' => Str::limit($product->nama_produk, 45, '...'),
                        ];
                    }

                    $item->delete();
                    $jumlahTiket++;
                }

                return [
                    'error' => null,
                    'jumlahTiket' => $jumlahTiket,
                    'midtransOrderId' => $midtransOrderId,
                    'grossAmount' => $grossAmount,
                    'itemDetails' => $itemDetails,
                    'createdIds' => $createdIds,
                ];
            });
        } catch (Throwable $e) {
            Log::error('Checkout DB transaction failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            $detail = config('app.debug') ? ' (' . $e->getMessage() . ')' : '';

            return back()->withErrors([
                'keranjang' => 'Gagal memproses checkout reservasi. Silakan coba lagi.' . $detail,
            ]);
        }

        if ($txResult['error'] !== null) {
            return back()->withErrors(['keranjang' => $txResult['error']]);
        }

        // Phase 2: Call Midtrans Snap outside DB::transaction so row locks are already released.
        if ($isOnline && ! empty($txResult['midtransOrderId'])) {
            try {
                $snapToken = $midtrans->createSnapToken(
                    $txResult['midtransOrderId'],
                    $txResult['grossAmount'],
                    $txResult['itemDetails'],
                    [
                        'first_name' => $user->name,
                        'email' => $user->email,
                    ],
                    (int) $validated['durasi_menit']
                );

                Reservation::whereIn('id', $txResult['createdIds'])
                    ->update(['snap_token' => $snapToken]);

                return redirect()
                    ->route('konsumen.reservasi')
                    ->with('snap_token', $snapToken)
                    ->with('snap_order_id', $txResult['midtransOrderId'])
                    ->with('success', "Checkout online berhasil ({$txResult['jumlahTiket']} item). Silakan selesaikan pembayaran melalui popup Midtrans Snap.");
            } catch (Throwable $e) {
                Log::error('Midtrans Snap token creation failed; compensating reservations', [
                    'user_id' => $user->id,
                    'order_id' => $txResult['midtransOrderId'],
                    'error' => $e->getMessage(),
                ]);

                // Compensating transaction: cancel newly created reservations and restore stock + cart.
                DB::transaction(function () use ($txResult, $user): void {
                    $reservations = Reservation::whereIn('id', $txResult['createdIds'])
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get();

                    $productIds = $reservations->pluck('product_id')->unique()->sort()->values();
                    $products = Product::whereIn('id', $productIds)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    foreach ($reservations as $res) {
                        if (in_array($res->status, ['pending', 'ready'], true)) {
                            $res->update([
                                'status' => 'cancelled',
                                'payment_status' => 'failed',
                            ]);
                            $products->get($res->product_id)?->increment('stok', $res->jumlah);
                            CartItem::updateOrCreate(
                                ['user_id' => $user->id, 'product_id' => $res->product_id],
                                ['store_id' => $res->store_id, 'jumlah' => $res->jumlah]
                            );
                        }
                    }
                });

                $detail = config('app.debug') ? ' (' . $e->getMessage() . ')' : '';

                return back()->withErrors([
                    'keranjang' => 'Gagal memproses pembayaran online Midtrans. Stok tidak dikurangi.' . $detail,
                ]);
            }
        }

        return redirect()
            ->route('konsumen.reservasi')
            ->with('success', "Checkout berhasil. {$txResult['jumlahTiket']} item pesanan telah dikunci stoknya (batas ambil {$validated['durasi_menit']} menit). Silakan ambil dan bayar di warung tujuan.");
    }

    private function generateUniqueReservationCode(): string
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $kode = 'WLK-' . strtoupper(bin2hex(random_bytes(4)));
            if (! Reservation::where('kode_reservasi', $kode)->exists()) {
                return $kode;
            }
        }

        throw new RuntimeException('Gagal menghasilkan kode reservasi unik.');
    }

    public function verifyMidtransPayment(Request $request, MidtransPaymentService $midtrans): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'midtrans_order_id' => ['required', 'string', 'max:100'],
        ]);

        $orderId = $validated['midtrans_order_id'];
        $ownedExists = Reservation::where('midtrans_order_id', $orderId)
            ->where('user_id', Auth::id())
            ->exists();

        if (! $ownedExists) {
            abort(403, 'Anda tidak berhak memverifikasi transaksi pembayaran ini.');
        }

        try {
            $statusObj = $midtrans->fetchTransactionStatus($orderId);
        } catch (Throwable $e) {
            $msg = 'Transaksi belum tercatat selesai di Midtrans. Jika Anda menutup jendela pembayaran sebelum memilih metode, klik Bayar Sekarang untuk melanjutkan.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'payment_status' => 'pending_payment', 'message' => $msg], 200)
                : back()->withErrors(['reservasi' => $msg]);
        }

        $txStatus = (string) ($statusObj->transaction_status ?? 'pending');
        $fraudStatus = isset($statusObj->fraud_status) ? (string) $statusObj->fraud_status : null;
        $paymentType = isset($statusObj->payment_type) ? (string) $statusObj->payment_type : null;
        $grossAmount = isset($statusObj->gross_amount) ? (float) $statusObj->gross_amount : null;
        $currency = isset($statusObj->currency) ? (string) $statusObj->currency : null;

        $result = $midtrans->applyTransactionStatus($orderId, $txStatus, $fraudStatus, $paymentType, $grossAmount, $currency);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $result['payment_status'] !== 'amount_mismatch',
                'payment_status' => $result['payment_status'],
                'message' => $result['message'],
            ]);
        }

        if ($result['payment_status'] === 'paid') {
            return back()->with('success', $result['message']);
        }

        if (in_array($result['payment_status'], ['expired', 'failed', 'amount_mismatch', 'paid_needs_refund', 'refunded', 'disputed'], true)) {
            return back()->withErrors(['reservasi' => $result['message']]);
        }

        return back()->with('success', $result['message']);
    }

    public function gantiMetodePembayaran(Request $request, Reservation $reservation, MidtransPaymentService $midtrans): RedirectResponse
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah metode pembayaran reservasi ini.');
        }

        $validated = $request->validate([
            'target' => ['required', Rule::in(['online', 'warung'])],
        ]);

        if (! in_array($reservation->status, ['pending', 'ready'], true) || $reservation->payment_status !== 'pending_payment') {
            return back()->withErrors([
                'reservasi' => 'Metode pembayaran hanya dapat diganti untuk reservasi online yang masih menunggu pembayaran.',
            ]);
        }

        $oldOrderId = (string) ($reservation->midtrans_order_id ?? '');

        // Cek dulu apakah transaksi lama di Midtrans sebenarnya sudah dibayar agar tidak double-charge.
        if ($oldOrderId !== '') {
            try {
                $statusObj = $midtrans->fetchTransactionStatus($oldOrderId);
                $txStatus = (string) ($statusObj->transaction_status ?? '');
                $fraudStatus = isset($statusObj->fraud_status) ? (string) $statusObj->fraud_status : null;
                $isAlreadyPaid = $txStatus === 'settlement'
                    || ($txStatus === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept'));

                if ($isAlreadyPaid) {
                    $paidResult = $midtrans->applyTransactionStatus(
                        $oldOrderId,
                        $txStatus,
                        $fraudStatus,
                        isset($statusObj->payment_type) ? (string) $statusObj->payment_type : null,
                        isset($statusObj->gross_amount) ? (float) $statusObj->gross_amount : null,
                        isset($statusObj->currency) ? (string) $statusObj->currency : null
                    );

                    return back()->with('success', $paidResult['message']);
                }
            } catch (Throwable $e) {
                // Transaksi belum terbuat di Midtrans (popup ditutup sebelum memilih metode) — aman dilanjutkan.
            }
        }

        // Ambil seluruh item yang berbagi midtrans_order_id lama (atau 1 item ini saja).
        $siblings = $oldOrderId !== ''
            ? Reservation::with('product')
                ->where('midtrans_order_id', $oldOrderId)
                ->where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'ready'])
                ->where('payment_status', 'pending_payment')
                ->orderBy('id')
                ->get()
            : collect([$reservation->load('product')]);

        if ($siblings->isEmpty()) {
            return back()->withErrors([
                'reservasi' => 'Tidak ada item reservasi yang memenuhi syarat untuk ganti metode pembayaran.',
            ]);
        }

        $target = $validated['target'];

        // Opsi 1: Ubah dari Bayar Online -> Bayar di Warung (Tunai / QRIS Kasir)
        if ($target === 'warung') {
            if ($oldOrderId !== '') {
                $midtrans->cancelOrExpireTransaction($oldOrderId);
            }

            $updatedCount = DB::transaction(function () use ($siblings): int {
                $locked = Reservation::whereIn('id', $siblings->pluck('id'))
                    ->where('user_id', Auth::id())
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $count = 0;
                foreach ($locked as $item) {
                    if (in_array($item->status, ['pending', 'ready'], true) && $item->payment_status === 'pending_payment') {
                        $item->update([
                            'metode_bayar' => 'Tunai / QRIS di Warung',
                            'payment_status' => 'unpaid',
                            'midtrans_order_id' => null,
                            'snap_token' => null,
                            'payment_type' => null,
                        ]);
                        $count++;
                    }
                }

                return $count;
            });

            if ($updatedCount === 0) {
                return back()->withErrors([
                    'reservasi' => 'Status reservasi sudah berubah dan tidak dapat dialihkan ke Bayar di Warung.',
                ]);
            }

            return back()->with('success', "Metode pembayaran berhasil diubah ke Bayar di Warung ({$updatedCount} item). Stok Anda tetap aman terkunci.");
        }

        // Opsi 2: Terbitkan order_id & snap_token baru supaya user bisa memilih channel lain (QRIS / VA / E-Wallet).
        $user = Auth::user();
        $grossAmount = (int) $siblings->sum('total_harga');
        $itemDetails = $siblings->map(function (Reservation $item): array {
            $name = $item->product->nama_produk ?? ('Produk #' . $item->product_id);

            return [
                'id' => 'PRD-' . $item->product_id,
                'price' => (int) ($item->jumlah > 0 ? round($item->total_harga / $item->jumlah) : $item->total_harga),
                'quantity' => (int) $item->jumlah,
                'name' => Str::limit($name, 45, '...'),
            ];
        })->values()->all();

        $earliestBatas = $siblings->pluck('batas_ambil')->filter()->sort()->first();
        $remainingMinutes = $earliestBatas
            ? max(5, (int) now()->diffInMinutes($earliestBatas, false))
            : max(15, (int) ($siblings->first()->durasi_menit ?? 30));

        $newOrderId = 'WLK-PAY-' . now()->format('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)));

        try {
            $newSnapToken = $midtrans->createSnapToken(
                $newOrderId,
                $grossAmount,
                $itemDetails,
                [
                    'first_name' => $user->name,
                    'email' => $user->email,
                ],
                $remainingMinutes
            );
        } catch (Throwable $e) {
            Log::error('Failed to regenerate Midtrans Snap token for payment method switch', [
                'user_id' => $user->id,
                'old_order_id' => $oldOrderId,
                'error' => $e->getMessage(),
            ]);
            $detail = config('app.debug') ? ' (' . $e->getMessage() . ')' : '';

            return back()->withErrors([
                'reservasi' => 'Gagal membuka ulang pilihan pembayaran Midtrans. Pembayaran lama masih tersimpan.' . $detail,
            ]);
        }

        // Batalkan order lama di Midtrans (best-effort) setelah token baru sukses dibuat.
        if ($oldOrderId !== '') {
            $midtrans->cancelOrExpireTransaction($oldOrderId);
        }

        $updatedCount = DB::transaction(function () use ($siblings, $newOrderId, $newSnapToken): int {
            $locked = Reservation::whereIn('id', $siblings->pluck('id'))
                ->where('user_id', Auth::id())
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $count = 0;
            foreach ($locked as $item) {
                if (in_array($item->status, ['pending', 'ready'], true) && $item->payment_status === 'pending_payment') {
                    $item->update([
                        'midtrans_order_id' => $newOrderId,
                        'snap_token' => $newSnapToken,
                        'payment_type' => null,
                    ]);
                    $count++;
                }
            }

            return $count;
        });

        if ($updatedCount === 0) {
            $midtrans->cancelOrExpireTransaction($newOrderId);

            return back()->withErrors([
                'reservasi' => 'Status reservasi sudah berubah. Silakan muat ulang halaman.',
            ]);
        }

        return redirect()
            ->route('konsumen.reservasi')
            ->with('snap_token', $newSnapToken)
            ->with('snap_order_id', $newOrderId)
            ->with('success', 'Silakan pilih metode pembayaran baru melalui popup Midtrans Snap.');
    }

    public function reservasi(Request $request): View
    {
        app(ReservationExpirationService::class)->expireOverdue(userId: Auth::id());

        $cartItems = CartItem::with(['store', 'product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $cartGroupedByStore = $cartItems->groupBy('store_id');
        $cartTotalQty = (int) $cartItems->sum('jumlah');
        $cartTotalHarga = (int) $cartItems->sum(fn (CartItem $c) => ($c->product->harga ?? 0) * $c->jumlah);

        $reservations = Reservation::with(['store', 'product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('konsumen.reservasi', compact(
            'cartItems',
            'cartGroupedByStore',
            'cartTotalQty',
            'cartTotalHarga',
            'reservations'
        ));
    }

    public function storeReservasi(Request $request): RedirectResponse
    {
        $request->merge(['langsung_checkout' => true]);
        $resp = $this->tambahKeranjang($request);

        return $resp instanceof RedirectResponse ? $resp : redirect()->route('konsumen.reservasi');
    }

    public function selesaiReservasi(Reservation $reservation): RedirectResponse
    {
        abort(403, 'Konfirmasi pesanan selesai hanya dapat dilakukan oleh pemilik warung (Merchant) saat pengambilan di lokasi.');
    }

    public function batalReservasi(Reservation $reservation, MidtransPaymentService $midtrans): RedirectResponse
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $cancelOrderId = null;

        $result = DB::transaction(function () use ($reservation, &$cancelOrderId): array {
            $locked = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->user_id !== Auth::id()) {
                abort(403);
            }

            if (! in_array($locked->status, ['pending', 'ready'], true)) {
                return [
                    'success' => null,
                    'error' => "Reservasi {$locked->kode_reservasi} sudah berstatus final ({$locked->status}) dan tidak dapat dibatalkan lagi.",
                ];
            }

            if (in_array($locked->payment_status, ['paid', 'paid_needs_refund'], true)) {
                return [
                    'success' => null,
                    'error' => "Reservasi {$locked->kode_reservasi} sudah lunas dibayar online sehingga tidak dapat dibatalkan sendiri. Silakan hubungi pemilik warung.",
                ];
            }

            // If part of an unpaid online Midtrans order, cancel all unpaid rows sharing that order_id together to prevent partial overcharge.
            if ($locked->payment_status === 'pending_payment' && ! empty($locked->midtrans_order_id)) {
                $siblings = Reservation::where('midtrans_order_id', $locked->midtrans_order_id)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $productIds = $siblings->pluck('product_id')->unique()->sort()->values();
                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($siblings as $item) {
                    if (in_array($item->status, ['pending', 'ready'], true) && $item->payment_status === 'pending_payment') {
                        $item->update([
                            'status' => 'cancelled',
                            'payment_status' => 'failed',
                        ]);
                        $products->get($item->product_id)?->increment('stok', $item->jumlah);
                    }
                }

                $cancelOrderId = $locked->midtrans_order_id;

                return [
                    'success' => "Order online {$locked->midtrans_order_id} dibatalkan dan kuota stok dikembalikan.",
                    'error' => null,
                ];
            }

            $locked->update(['status' => 'cancelled']);
            Product::whereKey($locked->product_id)
                ->lockForUpdate()
                ->first()
                ?->increment('stok', $locked->jumlah);

            return [
                'success' => "Reservasi {$locked->kode_reservasi} dibatalkan dan kuota stok dikembalikan.",
                'error' => null,
            ];
        });

        if ($cancelOrderId !== null) {
            $midtrans->cancelOrExpireTransaction($cancelOrderId);
        }

        if ($result['error'] !== null) {
            return back()->withErrors(['reservasi' => $result['error']]);
        }

        return back()->with('success', $result['success']);
    }

    public function ulasan(Request $request): View
    {
        $stores = Store::whereHas('user', fn ($q) => $q->where('role', 'merchant')->where('status_verifikasi', 'approved'))
            ->orderBy('jarak_meter')
            ->get();

        $selectedStoreId = $request->query('store_id');

        $products = Product::whereIn('store_id', $stores->pluck('id'))
            ->orderBy('nama_produk')
            ->get();

        $reviews = Review::with(['user', 'store', 'product'])
            ->when($selectedStoreId, fn ($q) => $q->where('store_id', $selectedStoreId))
            ->latest()
            ->get();

        $eligibleStoreIds = Reservation::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->pluck('store_id')
            ->unique()
            ->values()
            ->all();

        return view('konsumen.ulasan', compact('stores', 'products', 'reviews', 'selectedStoreId', 'eligibleStoreIds'));
    }

    public function storeUlasan(Request $request): RedirectResponse
    {
        $jenisRating = $request->input('jenis_rating');
        $pilihanStatus = match ($jenisRating) {
            'produk' => self::STATUS_PRODUK_OPTIONS,
            'toko' => self::STATUS_TOKO_OPTIONS,
            default => array_merge(self::STATUS_TOKO_OPTIONS, self::STATUS_PRODUK_OPTIONS),
        };

        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'jenis_rating' => ['nullable', 'in:toko,produk'],
            'product_id' => [
                'nullable',
                'required_if:jenis_rating,produk',
                'exclude_if:jenis_rating,toko',
                Rule::exists('products', 'id')->where('store_id', $request->input('store_id')),
            ],
            'status_akurasi' => ['required', 'string', Rule::in($pilihanStatus)],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        $store = Store::with('user')->findOrFail($validated['store_id']);

        if (! $store->user || $store->user->role !== 'merchant' || $store->user->status_verifikasi !== 'approved') {
            return back()->withErrors(['store_id' => 'Warung tujuan tidak aktif sebagai merchant terverifikasi.']);
        }

        if ($store->user_id === Auth::id()) {
            return back()->withErrors(['store_id' => 'Anda tidak dapat memberikan ulasan pada warung milik Anda sendiri.']);
        }

        $hasCompletedReservation = Reservation::where('user_id', Auth::id())
            ->where('store_id', $store->id)
            ->where('status', 'completed')
            ->exists();

        if (! $hasCompletedReservation) {
            return back()->withErrors(['store_id' => 'Anda hanya dapat mengulas warung setelah menyelesaikan minimal satu reservasi di warung tersebut.']);
        }

        $productId = $jenisRating === 'produk' ? ($validated['product_id'] ?? null) : null;

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'store_id' => $store->id,
                'product_id' => $productId,
            ],
            [
                'rating' => $validated['rating'],
                'status_akurasi' => $validated['status_akurasi'],
                'komentar' => $validated['komentar'],
            ]
        );

        return redirect()
            ->route('konsumen.ulasan')
            ->with('success', 'Ulasan pelayanan toko dan laporan akurasi stok berhasil disimpan.');
    }

    public function voteProduk(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:sesuai,kosong'],
        ]);

        $product->load('store.user');

        if (
            ! $product->store
            || ! $product->store->user
            || $product->store->user->role !== 'merchant'
            || $product->store->user->status_verifikasi !== 'approved'
        ) {
            return back()->withErrors(['vote' => 'Produk tidak berasal dari warung merchant aktif.']);
        }

        if ($product->store->user_id === Auth::id()) {
            return back()->withErrors(['vote' => 'Anda tidak dapat melakukan voting pada produk warung milik Anda sendiri.']);
        }

        $result = DB::transaction(function () use ($product, $validated): array {
            $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $existing = ProductVote::where('user_id', Auth::id())
                ->where('product_id', $lockedProduct->id)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->tipe === $validated['tipe']) {
                return [
                    'error' => "Anda sudah memberikan voting '{$validated['tipe']}' untuk {$lockedProduct->nama_produk}.",
                    'success' => null,
                ];
            }

            if ($existing) {
                if ($existing->tipe === 'sesuai' && $lockedProduct->vote_sesuai > 0) {
                    $lockedProduct->decrement('vote_sesuai');
                } elseif ($existing->tipe === 'kosong' && $lockedProduct->vote_kosong > 0) {
                    $lockedProduct->decrement('vote_kosong');
                }
                $existing->update(['tipe' => $validated['tipe']]);
            } else {
                ProductVote::create([
                    'user_id' => Auth::id(),
                    'product_id' => $lockedProduct->id,
                    'tipe' => $validated['tipe'],
                ]);
            }

            if ($validated['tipe'] === 'sesuai') {
                $lockedProduct->increment('vote_sesuai');
                $pesan = "Terima kasih. Voting Stok Sesuai untuk {$lockedProduct->nama_produk} berhasil dicatat.";
            } else {
                $lockedProduct->increment('vote_kosong');
                $pesan = "Laporan Stok Kosong untuk {$lockedProduct->nama_produk} telah dicatat.";
            }

            return ['error' => null, 'success' => $pesan];
        });

        if ($result['error'] !== null) {
            return back()->withErrors(['vote' => $result['error']]);
        }

        return back()->with('success', $result['success']);
    }

    public function profil(): View
    {
        $user = Auth::user()->load('store');

        return view('konsumen.profil', compact('user'));
    }

    /**
     * Pengaturan Profil, Foto Profil, & Penggantian User Role (Konsumen <-> Merchant).
     */
    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $emailChanged = strtolower(trim((string) $request->input('email', ''))) !== strtolower((string) $user->email);
        $passwordChanged = filled($request->input('password_baru'));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:konsumen,merchant'],
            'nama_toko' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_identitas' => ['required', 'string', 'max:100'],
            'foto_profil_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:3072'],
            'foto_profil_url' => ['nullable', 'url:http,https', 'max:500'],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($emailChanged || $passwordChanged) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules);

        $fotoProfil = $user->foto_profil;
        if ($request->hasFile('foto_profil_file')) {
            $fotoProfil = SafeImageUpload::store(
                $request->file('foto_profil_file'),
                'avatars',
                'av_' . $user->id,
                $user->foto_profil
            );
        } elseif (! empty($validated['foto_profil_url'])) {
            SafeImageUpload::delete($user->foto_profil);
            $fotoProfil = trim($validated['foto_profil_url']);
        }

        $roleChanged = $validated['role'] !== $user->role;

        // Do not write status_verifikasi from self-service profile updates (avoids TOCTOU overwrite of admin rejection).
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat'],
            'no_identitas' => $validated['no_identitas'],
            'foto_profil' => $fotoProfil,
        ];

        if ($passwordChanged) {
            $updateData['password'] = Hash::make($validated['password_baru']);
        }

        $user->update($updateData);

        if ($passwordChanged) {
            Auth::logoutOtherDevices($validated['password_baru']);
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->delete();
            }
            $request->session()->regenerate();
        } elseif ($roleChanged) {
            $request->session()->regenerate();
        }

        if ($validated['role'] === 'merchant') {
            $lat = $user->store->latitude ?? -6.9738;
            $lng = $user->store->longitude ?? 107.6310;

            Store::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_toko' => ! empty($validated['nama_toko']) ? $validated['nama_toko'] : ($user->store->nama_toko ?? ('Warung ' . $user->name)),
                    'alamat_koordinat' => $validated['alamat'],
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'nomor_legalitas' => $validated['no_identitas'],
                    'sudut_peta' => $user->store->sudut_peta ?? 50,
                    'is_buka' => true,
                    'jam_buka' => $user->store->jam_buka ?? '07:00',
                    'jam_tutup' => $user->store->jam_tutup ?? '22:00',
                    'hari_operasional' => $user->store->hari_operasional ?? 'Senin - Minggu',
                    'target_bulanan' => $user->store->target_bulanan ?? 20000000,
                ]
            );

            return redirect()
                ->route('merchant.dashboard')
                ->with('success', 'Peran akun berhasil diubah menjadi Merchant dan toko Anda langsung aktif.');
        }

        return back()->with('success', 'Profil, identitas, dan pengaturan akun Konsumen berhasil diperbarui.');
    }
}
