<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Services\MidtransPaymentService;
use App\Services\ReservationExpirationService;
use App\Support\SafeImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MerchantController extends Controller
{
    private function currentStore(): Store
    {
        $user = Auth::user();

        return Store::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_toko' => 'Warung ' . $user->name,
                'alamat_koordinat' => $user->alamat ?: 'Jl. Telekomunikasi Bojongsoang',
                'latitude' => -6.9740,
                'longitude' => 107.6308,
                'nomor_legalitas' => $user->no_identitas ?: 'NIB-AUTO',
                'sudut_peta' => 45,
                'is_buka' => true,
                'jam_buka' => '07:00',
                'jam_tutup' => '22:00',
                'hari_operasional' => 'Senin - Minggu',
                'target_bulanan' => 20000000,
            ]
        );
    }

    public function dashboard(): View
    {
        $store = $this->currentStore();
        app(ReservationExpirationService::class)->expireOverdue(storeId: $store->id);

        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        // Scope monthly omzet to current month using completed_at (fallback updated_at for legacy rows).
        $omzetSelesai = (int) Reservation::where('store_id', $store->id)
            ->where('status', 'completed')
            ->where(function ($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('completed_at', [$monthStart, $monthEnd])
                    ->orWhere(function ($q2) use ($monthStart, $monthEnd) {
                        $q2->whereNull('completed_at')
                            ->whereBetween('updated_at', [$monthStart, $monthEnd]);
                    });
            })
            ->sum('total_harga');

        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();

        $pendapatanHariIni = (int) Reservation::where('store_id', $store->id)
            ->where('status', 'completed')
            ->where(function ($q) use ($todayStart, $todayEnd) {
                $q->whereBetween('completed_at', [$todayStart, $todayEnd])
                    ->orWhere(function ($q2) use ($todayStart, $todayEnd) {
                        $q2->whereNull('completed_at')
                            ->whereBetween('updated_at', [$todayStart, $todayEnd]);
                    });
            })
            ->sum('total_harga');

        $yesterdayStart = $now->copy()->subDay()->startOfDay();
        $yesterdayEnd = $now->copy()->subDay()->endOfDay();
        $pendapatanKemarin = (int) Reservation::where('store_id', $store->id)
            ->where('status', 'completed')
            ->where(function ($q) use ($yesterdayStart, $yesterdayEnd) {
                $q->whereBetween('completed_at', [$yesterdayStart, $yesterdayEnd])
                    ->orWhere(function ($q2) use ($yesterdayStart, $yesterdayEnd) {
                        $q2->whereNull('completed_at')
                            ->whereBetween('updated_at', [$yesterdayStart, $yesterdayEnd]);
                    });
            })
            ->sum('total_harga');

        $pertumbuhanHarian = $pendapatanKemarin > 0
            ? round((($pendapatanHariIni - $pendapatanKemarin) / $pendapatanKemarin) * 100, 1)
            : ($pendapatanHariIni > 0 ? 100.0 : 0.0);

        // Real 7-day reservation activity trend from database (replaces static placeholder bars).
        $dayLabels = ['MIN', 'SEN', 'SEL', 'RAB', 'KAM', 'JUM', 'SAB'];
        $dayFullNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $trendHarian = [];
        $maxCount = 0;

        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $count = Reservation::where('store_id', $store->id)
                ->whereBetween('created_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
                ->count();
            if ($count > $maxCount) {
                $maxCount = $count;
            }
            $trendHarian[] = [
                'label' => $dayLabels[$day->dayOfWeek],
                'day_name' => $dayFullNames[$day->dayOfWeek],
                'date' => $day->format('d M'),
                'count' => $count,
            ];
        }

        $peakDayName = '-';
        foreach ($trendHarian as &$entry) {
            $entry['height_pct'] = $maxCount > 0 ? max(12, (int) round(($entry['count'] / $maxCount) * 92)) : 12;
            $entry['is_peak'] = $maxCount > 0 && $entry['count'] === $maxCount;
            if ($entry['is_peak']) {
                $peakDayName = $entry['day_name'] . ' (' . $entry['count'] . ' reservasi)';
            }
        }
        unset($entry);

        $totalReservasi7Hari = array_sum(array_column($trendHarian, 'count'));

        $antreanReservasi = Reservation::with(['user', 'product'])
            ->where('store_id', $store->id)
            ->whereIn('status', ['pending', 'ready'])
            ->latest()
            ->get();

        $estimasiAntrean = $antreanReservasi->sum('total_harga');

        $stokUrgent = Product::where('store_id', $store->id)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $produkValidasi = Product::where('store_id', $store->id)
            ->orderByDesc('updated_at')
            ->take(4)
            ->get();

        $ulasanTerbaru = Review::with('user')
            ->where('store_id', $store->id)
            ->latest()
            ->take(3)
            ->get();

        $totalVoteSesuai = Product::where('store_id', $store->id)->sum('vote_sesuai');
        $totalVoteKosong = Product::where('store_id', $store->id)->sum('vote_kosong');
        $totalVotes = $totalVoteSesuai + $totalVoteKosong;
        $skorAkurasi = $totalVotes > 0 ? round(($totalVoteSesuai / $totalVotes) * 100) : 100;

        return view('merchant.dashboard', compact(
            'store',
            'omzetSelesai',
            'pendapatanHariIni',
            'pertumbuhanHarian',
            'trendHarian',
            'totalReservasi7Hari',
            'peakDayName',
            'antreanReservasi',
            'estimasiAntrean',
            'stokUrgent',
            'produkValidasi',
            'ulasanTerbaru',
            'skorAkurasi',
            'totalVotes'
        ));
    }

    public function toggleBuka(): RedirectResponse
    {
        $store = $this->currentStore();
        $store->update(['is_buka' => ! $store->is_buka]);

        $status = $store->is_buka ? 'BUKA' : 'TUTUP';

        return back()->with('success', "Status operasional {$store->nama_toko} diubah menjadi {$status}.");
    }

    public function inventaris(): View
    {
        $store = $this->currentStore();
        $products = $store->products()->latest()->get();

        return view('merchant.inventaris', compact('store', 'products'));
    }

    public function updateOperasional(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $validated = $request->validate([
            'nama_toko' => ['required', 'string', 'max:255'],
            'alamat_koordinat' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i'],
            'hari_operasional' => ['required', 'string', Rule::in(Store::HARI_OPERASIONAL_OPTIONS)],
            'is_buka' => ['nullable', 'boolean'],
            'target_bulanan' => ['nullable', 'integer', 'min:100000'],
        ]);

        $lat = (float) $validated['latitude'];
        $lng = (float) $validated['longitude'];

        $store->update([
            'nama_toko' => $validated['nama_toko'],
            'alamat_koordinat' => $validated['alamat_koordinat'],
            'latitude' => $lat,
            'longitude' => $lng,
            'jam_buka' => $validated['jam_buka'],
            'jam_tutup' => $validated['jam_tutup'],
            'hari_operasional' => $validated['hari_operasional'],
            'is_buka' => $request->boolean('is_buka', true),
            'target_bulanan' => $validated['target_bulanan'] ?? $store->target_bulanan,
        ]);

        return back()->with('success', "Pengaturan jam kerja ({$store->jamKerjaLabel()}) dan titik lokasi peta {$store->nama_toko} berhasil disimpan.");
    }

    public function storeProduk(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $validated = $request->validate([
            'product_id' => ['nullable', 'integer'],
            'sku' => ['nullable', 'string', 'max:50'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:100', 'max:50000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'stok_minimum' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:4096'],
            'foto_url' => ['nullable', 'url:http,https', 'max:500'],
            'gambar_katalog' => ['nullable', 'string', Rule::in(Product::CATALOG_IMAGES)],
        ]);

        $existingProduct = ! empty($validated['product_id'])
            ? Product::where('store_id', $store->id)->findOrFail($validated['product_id'])
            : null;

        $gambarValue = null;

        if ($request->hasFile('foto_file')) {
            $gambarValue = SafeImageUpload::store(
                $request->file('foto_file'),
                'products',
                'prd_' . $store->id,
                $existingProduct?->gambar
            );
        } elseif (! empty($validated['foto_url'])) {
            SafeImageUpload::delete($existingProduct?->gambar);
            $gambarValue = trim($validated['foto_url']);
        } elseif (! empty($validated['gambar_katalog'])) {
            SafeImageUpload::delete($existingProduct?->gambar);
            $gambarValue = $validated['gambar_katalog'];
        }

        if ($existingProduct !== null) {
            // Preserve merchant manual toggle state unless stock drops to 0 or restocks from 0.
            $nextActive = $validated['stok'] === 0
                ? false
                : ($existingProduct->stok === 0 ? true : $existingProduct->is_aktif);

            $existingProduct->update([
                'sku' => ! empty($validated['sku']) ? strtoupper($validated['sku']) : $existingProduct->sku,
                'nama_produk' => $validated['nama_produk'],
                'kategori' => $validated['kategori'],
                'satuan' => $validated['satuan'],
                'harga' => $validated['harga'],
                'stok' => $validated['stok'],
                'stok_minimum' => $validated['stok_minimum'] ?? $existingProduct->stok_minimum,
                'gambar' => $gambarValue !== null ? $gambarValue : $existingProduct->gambar,
                'is_aktif' => $nextActive,
            ]);

            return redirect()
                ->route('merchant.inventaris')
                ->with('success', "Produk {$existingProduct->nama_produk} berhasil diperbarui.");
        }

        $sku = ! empty($validated['sku'])
            ? strtoupper($validated['sku'])
            : strtoupper(Str::substr(preg_replace('/[^A-Za-z]/', '', $validated['nama_produk']), 0, 3) ?: 'PRD') . '-' . random_int(100, 999);

        Product::create([
            'store_id' => $store->id,
            'sku' => $sku,
            'nama_produk' => $validated['nama_produk'],
            'kategori' => $validated['kategori'],
            'satuan' => $validated['satuan'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'stok_minimum' => $validated['stok_minimum'] ?? 5,
            'gambar' => $gambarValue,
            'is_aktif' => $validated['stok'] > 0,
        ]);

        return redirect()
            ->route('merchant.inventaris')
            ->with('success', 'Produk baru beserta foto berhasil ditambahkan ke toko.');
    }

    public function toggleProduk(Product $product): RedirectResponse
    {
        $store = $this->currentStore();

        if ($product->store_id !== $store->id) {
            abort(403, 'Anda tidak berhak mengubah produk toko lain.');
        }

        $product->update([
            'is_aktif' => ! $product->is_aktif,
        ]);

        $label = $product->is_aktif ? 'Aktif (Tersedia)' : 'Nonaktif (Habis)';

        return back()->with('success', "Status {$product->nama_produk} diubah menjadi {$label}.");
    }

    public function destroyProduk(Product $product): RedirectResponse
    {
        $store = $this->currentStore();

        if ($product->store_id !== $store->id) {
            abort(403, 'Anda tidak berhak menghapus produk toko lain.');
        }

        if ($product->reservations()->exists()) {
            return back()->withErrors([
                'produk' => "Produk {$product->nama_produk} tidak dapat dihapus karena sudah terhubung dengan data reservasi. Gunakan fitur Nonaktifkan produk agar riwayat reservasi dan omzet toko tetap terjaga.",
            ]);
        }

        $nama = $product->nama_produk;
        $gambar = $product->gambar;
        $product->delete();
        SafeImageUpload::delete($gambar);

        return back()->with('success', "Produk {$nama} berhasil dihapus dari toko.");
    }

    public function reservasi(Request $request): View
    {
        $store = $this->currentStore();
        app(ReservationExpirationService::class)->expireOverdue(storeId: $store->id);
        $filterStatus = $request->query('status', 'all');

        $query = Reservation::with(['user', 'product'])
            ->where('store_id', $store->id)
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'ready' THEN 2 WHEN 'completed' THEN 3 WHEN 'rejected' THEN 4 WHEN 'cancelled' THEN 5 ELSE 6 END")
            ->latest();

        if (in_array($filterStatus, ['pending', 'ready', 'completed', 'rejected', 'cancelled'], true)) {
            $query->where('status', $filterStatus);
        }

        $reservations = $query->get();

        $counts = [
            'pending' => Reservation::where('store_id', $store->id)->where('status', 'pending')->count(),
            'ready' => Reservation::where('store_id', $store->id)->where('status', 'ready')->count(),
            'completed' => Reservation::where('store_id', $store->id)->where('status', 'completed')->count(),
            'rejected' => Reservation::where('store_id', $store->id)->where('status', 'rejected')->count(),
            'cancelled' => Reservation::where('store_id', $store->id)->where('status', 'cancelled')->count(),
        ];

        return view('merchant.reservasi', compact('store', 'reservations', 'filterStatus', 'counts'));
    }

    public function updateReservasi(Request $request, Reservation $reservation, MidtransPaymentService $midtrans): RedirectResponse
    {
        $store = $this->currentStore();

        if ($reservation->store_id !== $store->id) {
            abort(403, 'Anda hanya dapat mengelola reservasi untuk toko Anda sendiri.');
        }

        $validated = $request->validate([
            'aksi' => ['required', 'in:terima,selesai,tolak'],
        ]);

        $cancelOrderId = null;

        $result = DB::transaction(function () use ($reservation, $store, $validated, &$cancelOrderId): array {
            $locked = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->store_id !== $store->id) {
                abort(403, 'Anda hanya dapat mengelola reservasi untuk toko Anda sendiri.');
            }

            if (in_array($locked->status, ['completed', 'rejected', 'cancelled'], true)) {
                return [
                    'success' => null,
                    'error' => "Reservasi {$locked->kode_reservasi} sudah berstatus final ({$locked->status}) dan tidak dapat diubah lagi.",
                ];
            }

            if ($validated['aksi'] === 'terima') {
                if ($locked->status !== 'pending') {
                    return [
                        'success' => null,
                        'error' => "Reservasi {$locked->kode_reservasi} hanya dapat diterima saat berstatus Menunggu Konfirmasi.",
                    ];
                }

                $locked->update(['status' => 'ready']);

                return [
                    'success' => "Reservasi {$locked->kode_reservasi} diterima dan stok dikunci untuk pembeli.",
                    'error' => null,
                ];
            }

            if ($validated['aksi'] === 'selesai') {
                if ($locked->status !== 'ready') {
                    return [
                        'success' => null,
                        'error' => "Reservasi {$locked->kode_reservasi} harus diterima terlebih dahulu (Siap Ambil) sebelum ditandai selesai.",
                    ];
                }

                if ($locked->isOnlinePayment() && ! $locked->isPaid()) {
                    return [
                        'success' => null,
                        'error' => "Pembayaran online untuk tiket {$locked->kode_reservasi} belum lunas. Pastikan konsumen telah menyelesaikan pembayaran Midtrans sebelum menandai selesai.",
                    ];
                }

                $now = now();
                $updateData = [
                    'status' => 'completed',
                    'completed_at' => $now,
                ];
                if (! $locked->isPaid()) {
                    $updateData['payment_status'] = 'paid';
                    $updateData['paid_at'] = $now;
                    $updateData['payment_type'] = $locked->payment_type ?: 'bayar_di_warung';
                }

                $locked->update($updateData);

                return [
                    'success' => "Pesanan {$locked->kode_reservasi} selesai diambil dan transaksi dinyatakan lunas.",
                    'error' => null,
                ];
            }

            if ($validated['aksi'] === 'tolak' && in_array($locked->status, ['pending', 'ready'], true)) {
                // Block unrefunded merchant rejection of already-paid online orders.
                if ($locked->isOnlinePayment() && $locked->isPaid()) {
                    return [
                        'success' => null,
                        'error' => "Reservasi online {$locked->kode_reservasi} sudah lunas dibayar dan tidak dapat ditolak langsung tanpa proses pengembalian dana (refund).",
                    ];
                }

                if ($locked->payment_status === 'pending_payment' && ! empty($locked->midtrans_order_id)) {
                    $siblings = Reservation::where('midtrans_order_id', $locked->midtrans_order_id)
                        ->where('store_id', $store->id)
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
                                'status' => 'rejected',
                                'payment_status' => 'failed',
                            ]);
                            $products->get($item->product_id)?->increment('stok', $item->jumlah);
                        }
                    }

                    $cancelOrderId = $locked->midtrans_order_id;

                    return [
                        'success' => "Order online {$locked->midtrans_order_id} ditolak dan stok telah dikembalikan.",
                        'error' => null,
                    ];
                }

                $locked->update(['status' => 'rejected']);
                Product::whereKey($locked->product_id)
                    ->lockForUpdate()
                    ->first()
                    ?->increment('stok', $locked->jumlah);

                return [
                    'success' => "Reservasi {$locked->kode_reservasi} ditolak dan stok telah dikembalikan.",
                    'error' => null,
                ];
            }

            return [
                'success' => null,
                'error' => "Transisi status untuk reservasi {$locked->kode_reservasi} tidak valid.",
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

    public function ulasan(): View
    {
        $store = $this->currentStore();

        $reviews = Review::with(['user', 'product'])
            ->where('store_id', $store->id)
            ->latest()
            ->get();

        $products = Product::where('store_id', $store->id)
            ->orderByDesc('vote_kosong')
            ->get();

        $avgRating = (float) ($store->averageRating($reviews) ?? 0.0);
        $statusPositif = KonsumenController::STATUS_POSITIF_OPTIONS;
        $laporanTidakAkurat = $reviews->filter(fn ($r) => ! in_array($r->status_akurasi, $statusPositif, true))->count();

        return view('merchant.ulasan', compact('store', 'reviews', 'products', 'avgRating', 'laporanTidakAkurat'));
    }

    public function balasUlasan(Request $request, Review $review): RedirectResponse
    {
        $store = $this->currentStore();

        if ($review->store_id !== $store->id) {
            abort(403, 'Anda hanya dapat menanggapi ulasan konsumen untuk toko Anda sendiri.');
        }

        $validated = $request->validate([
            'balasan_merchant' => ['required', 'string', 'max:1000'],
        ]);

        $review->update([
            'balasan_merchant' => $validated['balasan_merchant'],
            'dibalas_pada' => now(),
        ]);

        return back()->with('success', 'Tanggapan toko atas ulasan konsumen berhasil disimpan.');
    }

    public function profil(): View
    {
        $user = Auth::user();
        $store = $this->currentStore();

        return view('merchant.profil', compact('user', 'store'));
    }

    /**
     * Pengaturan Profil, Foto Profil, & Penggantian User Role (Merchant <-> Konsumen).
     */
    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $store = $this->currentStore();
        $emailChanged = strtolower(trim((string) $request->input('email', ''))) !== strtolower((string) $user->email);
        $passwordChanged = filled($request->input('password_baru'));

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:merchant,konsumen'],
            'nomor_legalitas' => ['required', 'string', 'max:100'],
            'alamat_koordinat' => ['required', 'string', 'max:255'],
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

        // Do not write status_verifikasi from self-service profile updates.
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat_koordinat'],
            'no_identitas' => $validated['nomor_legalitas'],
            'foto_profil' => $fotoProfil,
        ];

        if ($passwordChanged) {
            $updateData['password'] = Hash::make($validated['password_baru']);
        }

        $user->update($updateData);

        $storeUpdate = [
            'alamat_koordinat' => $validated['alamat_koordinat'],
            'nomor_legalitas' => $validated['nomor_legalitas'],
        ];
        if ($validated['role'] === 'konsumen') {
            $storeUpdate['is_buka'] = false;
        }
        $store->update($storeUpdate);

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

        if ($validated['role'] === 'konsumen') {
            return redirect()
                ->route('konsumen.dashboard')
                ->with('success', 'Pengaturan akun disimpan, toko dinonaktifkan sementara, dan peran Anda berhasil dialihkan menjadi Konsumen.');
        }

        return back()->with('success', 'Profil, identitas, dan pengaturan akun Merchant berhasil diperbarui.');
    }
}
