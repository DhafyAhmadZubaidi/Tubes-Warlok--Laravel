<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Services\MidtransPaymentService;
use App\Services\ReservationExpirationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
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

    private const STATUS_TOKO_OPTIONS = [
        'Toko Bersih',
        'Pelayanan Nyaman',
        'Pelayanan Cepat',
        'Toko Kurang Bersih',
        'Pelayanan Kurang Ramah',
    ];

    private const STATUS_PRODUK_OPTIONS = [
        'Stok & Harga Akurat Sesuai Aplikasi',
        'Laporan: Tertulis Tersedia tapi Barang Habis (Stok Fiktif)',
        'Laporan: Harga di Kasir Berbeda dengan Aplikasi',
    ];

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
            ->whereHas('user', fn ($q) => $q->where('status_verifikasi', 'approved'))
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
            ->whereHas('user', fn ($q) => $q->where('status_verifikasi', 'approved'))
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
                'rate' => (float) $s->averageRating(), // 0 = belum ada rating
                'review_count' => $s->reviews->count(),
                'total_products' => $s->products->count(),
                'ready_products' => $readyProducts,
            ];
        })->values();

        $products = Product::with(['store.reviews', 'store.user'])
            ->whereHas('store.user', fn ($q) => $q->where('status_verifikasi', 'approved'))
            ->get();

        $showcaseData = $products->map(function (Product $p) {
            // Hanya ulasan untuk produk ini
            $avgRating = $p->store->reviews->where('product_id', $p->id)->avg('rating');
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
                'rate' => round((float) $avgRating, 1), // 0 = belum ada rating
                'store_rate' => (float) $p->store->averageRating(),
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
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:50'],
            'langsung_checkout' => ['nullable', 'boolean'],
        ]);

        $qtyToAdd = (int) ($validated['jumlah'] ?? 1);
        $product = Product::with('store.user')->findOrFail($validated['product_id']);

        if (! $product->store || ! $product->store->user || $product->store->user->status_verifikasi !== 'approved') {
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
            'jumlah' => ['required', 'integer', 'min:1', 'max:50'],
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
                'max_stok' => (int) $product->stok,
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

        try {
            $result = DB::transaction(function () use ($validated, $isOnline, $user, $midtrans): array {
                $query = CartItem::with(['store.user'])
                    ->where('user_id', $user->id);

                if (! empty($validated['store_id'])) {
                    $query->where('store_id', $validated['store_id']);
                }

                $cartItems = $query->orderBy('id')->lockForUpdate()->get();

                if ($cartItems->isEmpty()) {
                    return ['error' => 'Keranjang reservasi Anda masih kosong.', 'jumlahTiket' => 0];
                }

                $productIds = $cartItems->pluck('product_id')->unique()->values();
                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cartItems as $item) {
                    if (! $item->store || ! $item->store->user || $item->store->user->status_verifikasi !== 'approved') {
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
                $midtransOrderId = $isOnline
                    ? 'WLK-PAY-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5))
                    : null;

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);
                    $product->decrement('stok', $item->jumlah);

                    do {
                        $kode = 'WLK-' . rand(1000, 9999);
                    } while (Reservation::where('kode_reservasi', $kode)->exists());

                    $subtotal = (int) $product->harga * (int) $item->jumlah;
                    $grossAmount += $subtotal;

                    Reservation::create([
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

                $snapToken = null;
                if ($isOnline && $midtransOrderId !== null) {
                    $snapToken = $midtrans->createSnapToken(
                        $midtransOrderId,
                        $grossAmount,
                        $itemDetails,
                        [
                            'first_name' => $user->name,
                            'email' => $user->email,
                        ]
                    );

                    Reservation::where('midtrans_order_id', $midtransOrderId)
                        ->update(['snap_token' => $snapToken]);
                }

                return [
                    'error' => null,
                    'jumlahTiket' => $jumlahTiket,
                    'snapToken' => $snapToken,
                    'midtransOrderId' => $midtransOrderId,
                ];
            });
        } catch (Throwable $e) {
            return back()->withErrors([
                'keranjang' => 'Gagal memproses pembayaran online Midtrans. Stok tidak dikurangi. (' . $e->getMessage() . ')',
            ]);
        }

        if ($result['error'] !== null) {
            return back()->withErrors(['keranjang' => $result['error']]);
        }

        if ($isOnline && ! empty($result['snapToken'])) {
            return redirect()
                ->route('konsumen.reservasi')
                ->with('snap_token', $result['snapToken'])
                ->with('snap_order_id', $result['midtransOrderId'])
                ->with('success', "Checkout online berhasil ({$result['jumlahTiket']} item). Silakan selesaikan pembayaran melalui popup Midtrans Snap.");
        }

        return redirect()
            ->route('konsumen.reservasi')
            ->with('success', "Checkout berhasil. {$result['jumlahTiket']} item pesanan telah dikunci stoknya (batas ambil {$validated['durasi_menit']} menit). Silakan ambil dan bayar di warung tujuan.");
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

        $result = $midtrans->applyTransactionStatus($orderId, $txStatus, $fraudStatus, $paymentType);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'payment_status' => $result['payment_status'],
                'message' => $result['message'],
            ]);
        }

        if ($result['payment_status'] === 'paid') {
            return back()->with('success', $result['message']);
        }

        if (in_array($result['payment_status'], ['expired', 'failed'], true)) {
            return back()->withErrors(['reservasi' => $result['message']]);
        }

        return back()->with('success', $result['message']);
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

    public function batalReservasi(Reservation $reservation): RedirectResponse
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $result = DB::transaction(function () use ($reservation): array {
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

            if ($locked->payment_status === 'paid') {
                return [
                    'success' => null,
                    'error' => "Reservasi {$locked->kode_reservasi} sudah lunas dibayar online sehingga tidak dapat dibatalkan sendiri. Silakan hubungi pemilik warung.",
                ];
            }

            $update = ['status' => 'cancelled'];
            if ($locked->payment_status === 'pending_payment') {
                $update['payment_status'] = 'failed';
            }

            $locked->update($update);
            Product::whereKey($locked->product_id)
                ->lockForUpdate()
                ->first()
                ?->increment('stok', $locked->jumlah);

            return [
                'success' => "Reservasi {$locked->kode_reservasi} dibatalkan dan kuota stok dikembalikan.",
                'error' => null,
            ];
        });

        if ($result['error'] !== null) {
            return back()->withErrors(['reservasi' => $result['error']]);
        }

        return back()->with('success', $result['success']);
    }

    public function ulasan(Request $request): View
    {
        $selectedStoreId = $request->query('store_id');

<<<<<<< HEAD
        $stores = Store::all();

        $productsForVote = Product::with('store')
            ->when($selectedStoreId, fn ($q) => $q->where('store_id', $selectedStoreId))
            ->take(6)
            ->get();

        $products = Product::orderBy('nama_produk')->get();

        $reviews = Review::with(['user', 'store', 'product'])
=======
        $reviews = Review::with(['user', 'store'])
>>>>>>> origin/main
            ->when($selectedStoreId, fn ($q) => $q->where('store_id', $selectedStoreId))
            ->latest()
            ->get();

<<<<<<< HEAD
        return view('konsumen.ulasan', compact(
            'stores', 'products', 'productsForVote', 'reviews', 'selectedStoreId'
        ));
=======
        $eligibleStoreIds = Reservation::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->pluck('store_id')
            ->unique()
            ->values()
            ->all();

        return view('konsumen.ulasan', compact('stores', 'reviews', 'selectedStoreId', 'eligibleStoreIds'));
>>>>>>> origin/main
    }

    public function storeUlasan(Request $request): RedirectResponse
    {
        $pilihanStatus = $request->input('jenis_rating') === 'produk'
            ? self::STATUS_PRODUK_OPTIONS
            : self::STATUS_TOKO_OPTIONS;

        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'jenis_rating' => ['required', 'in:toko,produk'],
            // Wajib untuk rating produk, diabaikan untuk rating toko
            'product_id' => ['nullable', 'required_if:jenis_rating,produk', 'exclude_if:jenis_rating,toko', Rule::exists('products', 'id')->where('store_id', $request->input('store_id'))],
            'status_akurasi' => ['required', Rule::in($pilihanStatus)],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        unset($validated['jenis_rating']); // tidak ada kolomnya di tabel

        Review::create($validated + ['user_id' => Auth::id()]);

        return redirect()
            ->route('konsumen.ulasan')
            ->with('success', 'Ulasan berhasil dikirim.');
    }

    public function voteProduk(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'tipe' => ['required', 'in:sesuai,kosong'],
        ]);

        if ($validated['tipe'] === 'sesuai') {
            $product->increment('vote_sesuai');
            $pesan = "Terima kasih. Voting Stok Sesuai untuk {$product->nama_produk} berhasil dicatat.";
        } else {
            $product->increment('vote_kosong');
            $pesan = "Laporan Stok Kosong untuk {$product->nama_produk} telah dicatat.";
        }

        return back()->with('success', $pesan);
    }

    /**
     * Poin 7 & Poin 8: Pengaturan Profil, Foto Profil, & Penggantian User Role (Konsumen <-> Merchant) tanpa verifikasi Admin
     */
    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:konsumen,merchant'],
            'nama_toko' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_identitas' => ['required', 'string', 'max:100'],
            'foto_profil_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'foto_profil_url' => ['nullable', 'url', 'max:500'],
            'password_baru' => ['nullable', 'string', 'min:6'],
        ]);

        $fotoProfil = $user->foto_profil;
        if ($request->hasFile('foto_profil_file')) {
            $dir = public_path('uploads/avatars');
            if (! File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('foto_profil_file');
            $fname = 'av_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $fname);
            $fotoProfil = 'uploads/avatars/' . $fname;
        } elseif (! empty($validated['foto_profil_url'])) {
            $fotoProfil = trim($validated['foto_profil_url']);
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat'],
            'no_identitas' => $validated['no_identitas'],
            'foto_profil' => $fotoProfil,
            'status_verifikasi' => 'approved',
        ];

        if (! empty($validated['password_baru'])) {
            $updateData['password'] = Hash::make($validated['password_baru']);
        }

        $user->update($updateData);

        if ($validated['role'] === 'merchant') {
            Store::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_toko' => ! empty($validated['nama_toko']) ? $validated['nama_toko'] : ($user->store->nama_toko ?? ('Warung ' . $user->name)),
                    'alamat_koordinat' => $validated['alamat'],
                    'latitude' => $user->store->latitude ?? -6.9738,
                    'longitude' => $user->store->longitude ?? 107.6310,
                    'nomor_legalitas' => $validated['no_identitas'],
                    'jarak_meter' => $user->store->jarak_meter ?? 220,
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