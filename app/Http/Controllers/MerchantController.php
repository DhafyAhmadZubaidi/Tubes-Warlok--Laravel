<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use App\Services\ReservationExpirationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MerchantController extends Controller
{
    private const CAMPUS_LAT = -6.9733;
    private const CAMPUS_LNG = 107.6305;

    private function currentStore(): Store
    {
        $user = Auth::user();

        return Store::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_toko' => 'Warung ' . $user->name,
                'alamat_koordinat' => $user->alamat ?? 'Sekitar Kampus Telkom University',
                'latitude' => -6.9740,
                'longitude' => 107.6308,
                'nomor_legalitas' => $user->no_identitas ?? 'NIB-TERDAFTAR',
                'jarak_meter' => 200,
                'sudut_peta' => 60,
                'is_buka' => true,
                'jam_buka' => '07:00',
                'jam_tutup' => '22:00',
                'hari_operasional' => 'Senin - Minggu',
                'target_bulanan' => 20000000,
            ]
        );
    }

    private function calculateDistanceMeters(float $lat, float $lng): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat - self::CAMPUS_LAT);
        $dLng = deg2rad($lng - self::CAMPUS_LNG);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad(self::CAMPUS_LAT)) * cos(deg2rad($lat))
            * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return max(20, (int) round($earthRadius * $c));
    }

    public function dashboard(): View
    {
        $store = $this->currentStore();
        app(ReservationExpirationService::class)->expireOverdue(storeId: $store->id);

        $omzetSelesai = Reservation::where('store_id', $store->id)
            ->where('status', 'completed')
            ->sum('total_harga');

        $pendapatanHariIni = Reservation::where('store_id', $store->id)
            ->where('status', 'completed')
            ->whereDate('updated_at', today())
            ->sum('total_harga');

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

    /**
     * Poin 5 & Poin 9: Halaman Kelola Toko (Pengaturan Jam Kerja, Lokasi Peta Leaflet & Master Produk)
     */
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
            'jam_buka' => ['required', 'string', 'max:10'],
            'jam_tutup' => ['required', 'string', 'max:10'],
            'hari_operasional' => ['required', 'string', 'max:100'],
            'is_buka' => ['nullable', 'boolean'],
            'target_bulanan' => ['nullable', 'integer', 'min:100000'],
        ]);

        $lat = (float) $validated['latitude'];
        $lng = (float) $validated['longitude'];
        $jarak = $this->calculateDistanceMeters($lat, $lng);

        $store->update([
            'nama_toko' => $validated['nama_toko'],
            'alamat_koordinat' => $validated['alamat_koordinat'],
            'latitude' => $lat,
            'longitude' => $lng,
            'jarak_meter' => $jarak,
            'jam_buka' => $validated['jam_buka'],
            'jam_tutup' => $validated['jam_tutup'],
            'hari_operasional' => $validated['hari_operasional'],
            'is_buka' => $request->boolean('is_buka', true),
            'target_bulanan' => $validated['target_bulanan'] ?? $store->target_bulanan,
        ]);

        return back()->with('success', "Pengaturan jam kerja ({$store->jamKerjaLabel()}) dan titik lokasi peta {$store->nama_toko} berhasil disimpan.");
    }

    /**
     * Poin 10: Tambah / Update Produk dengan dukungan Upload File Foto JPG/PNG ATAU Link URL Gambar.
     */
    public function storeProduk(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $validated = $request->validate([
            'product_id' => ['nullable', 'integer'],
            'sku' => ['nullable', 'string', 'max:50'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:1'],
            'foto_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'foto_url' => ['nullable', 'url', 'max:500'],
            'gambar_katalog' => ['nullable', 'string', 'max:255'],
        ]);

        $gambarValue = null;

        if ($request->hasFile('foto_file')) {
            $uploadDir = public_path('uploads/products');
            if (! File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }
            $file = $request->file('foto_file');
            $filename = 'prd_' . $store->id . '_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $gambarValue = 'uploads/products/' . $filename;
        } elseif (! empty($validated['foto_url'])) {
            $gambarValue = trim($validated['foto_url']);
        } elseif (! empty($validated['gambar_katalog'])) {
            $gambarValue = $validated['gambar_katalog'];
        }

        if (! empty($validated['product_id'])) {
            $product = Product::where('store_id', $store->id)->findOrFail($validated['product_id']);
            $product->update([
                'sku' => $validated['sku'] ?: $product->sku,
                'nama_produk' => $validated['nama_produk'],
                'kategori' => $validated['kategori'],
                'satuan' => $validated['satuan'],
                'harga' => $validated['harga'],
                'stok' => $validated['stok'],
                'stok_minimum' => $validated['stok_minimum'] ?? $product->stok_minimum,
                'gambar' => $gambarValue !== null ? $gambarValue : $product->gambar,
                'is_aktif' => $validated['stok'] > 0,
            ]);

            return redirect()
                ->route('merchant.inventaris')
                ->with('success', "Produk {$product->nama_produk} berhasil diperbarui.");
        }

        $sku = ! empty($validated['sku'])
            ? strtoupper($validated['sku'])
            : strtoupper(Str::substr(preg_replace('/[^A-Za-z]/', '', $validated['nama_produk']), 0, 3) ?: 'PRD') . '-' . rand(100, 999);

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
        $product->delete();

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

    public function updateReservasi(Request $request, Reservation $reservation): RedirectResponse
    {
        $store = $this->currentStore();

        if ($reservation->store_id !== $store->id) {
            abort(403, 'Anda hanya dapat mengelola reservasi untuk toko Anda sendiri.');
        }

        $validated = $request->validate([
            'aksi' => ['required', 'in:terima,selesai,tolak'],
        ]);

        $result = DB::transaction(function () use ($reservation, $store, $validated): array {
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

                $updateData = ['status' => 'completed'];
                if (! $locked->isPaid()) {
                    $updateData['payment_status'] = 'paid';
                    $updateData['paid_at'] = now();
                    $updateData['payment_type'] = $locked->payment_type ?: 'bayar_di_warung';
                }

                $locked->update($updateData);
                return [
                    'success' => "Pesanan {$locked->kode_reservasi} selesai diambil dan transaksi dinyatakan lunas.",
                    'error' => null,
                ];
            }

            if ($validated['aksi'] === 'tolak' && in_array($locked->status, ['pending', 'ready'], true)) {
                $updateData = ['status' => 'rejected'];
                if ($locked->payment_status === 'pending_payment') {
                    $updateData['payment_status'] = 'failed';
                }
                $locked->update($updateData);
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

        if ($result['error'] !== null) {
            return back()->withErrors(['reservasi' => $result['error']]);
        }

        return back()->with('success', $result['success']);
    }

    public function ulasan(): View
    {
        $store = $this->currentStore();

        $reviews = Review::with('user')
            ->where('store_id', $store->id)
            ->latest()
            ->get();

        $products = Product::where('store_id', $store->id)
            ->orderByDesc('vote_kosong')
            ->get();

        $avgRating = $reviews->count() > 0 ? round((float) $reviews->avg('rating'), 1) : 0.0;
        $laporanTidakAkurat = $reviews->filter(fn ($r) => ! str_contains($r->status_akurasi, 'Akurat Sesuai'))->count();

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
     * Poin 7 & Poin 8: Pengaturan Profil, Foto Profil, & Penggantian User Role (Merchant <-> Konsumen)
     */
    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $store = $this->currentStore();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:merchant,konsumen'],
            'nomor_legalitas' => ['required', 'string', 'max:100'],
            'alamat_koordinat' => ['required', 'string', 'max:255'],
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
            'alamat' => $validated['alamat_koordinat'],
            'no_identitas' => $validated['nomor_legalitas'],
            'foto_profil' => $fotoProfil,
            'status_verifikasi' => 'approved',
        ];

        if (! empty($validated['password_baru'])) {
            $updateData['password'] = Hash::make($validated['password_baru']);
        }

        $user->update($updateData);

        $store->update([
            'alamat_koordinat' => $validated['alamat_koordinat'],
            'nomor_legalitas' => $validated['nomor_legalitas'],
        ]);

        if ($validated['role'] === 'konsumen') {
            return redirect()
                ->route('konsumen.dashboard')
                ->with('success', 'Pengaturan akun disimpan dan peran Anda berhasil dialihkan menjadi Konsumen.');
        }

        return back()->with('success', 'Profil, identitas, dan pengaturan akun Merchant berhasil diperbarui.');
    }
}
