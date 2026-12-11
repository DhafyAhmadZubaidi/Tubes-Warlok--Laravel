<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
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
                'alamat_koordinat' => $user->alamat ?? 'Sekitar Kampus Telkom University',
                'nomor_legalitas' => $user->no_identitas ?? 'NIB-PENDING',
                'jarak_meter' => 200,
                'sudut_peta' => 60,
                'is_buka' => true,
                'target_bulanan' => 20000000,
            ]
        );
    }

    public function dashboard(): View
    {
        $store = $this->currentStore();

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
            'skorAkurasi'
        ));
    }

    public function toggleBuka(): RedirectResponse
    {
        $store = $this->currentStore();
        $store->update(['is_buka' => ! $store->is_buka]);

        $status = $store->is_buka ? 'BUKA' : 'TUTUP';
        return back()->with('success', "Status operasional {$store->nama_toko} diubah menjadi {$status}.");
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

        if ($validated['aksi'] === 'terima' && $reservation->status === 'pending') {
            $reservation->update(['status' => 'ready']);
            return back()->with('success', "Reservasi {$reservation->kode_reservasi} diterima dan siap diambil konsumen!");
        }

        if ($validated['aksi'] === 'selesai' && in_array($reservation->status, ['pending', 'ready'], true)) {
            $reservation->update(['status' => 'completed']);
            return back()->with('success', "Reservasi {$reservation->kode_reservasi} selesai diambil & dibayar!");
        }

        if ($validated['aksi'] === 'tolak' && in_array($reservation->status, ['pending', 'ready'], true)) {
            $reservation->product?->increment('stok', $reservation->jumlah);
            $reservation->update(['status' => 'rejected']);
            return back()->with('success', "Reservasi {$reservation->kode_reservasi} ditolak dan stok dikembalikan.");
        }

        return back();
    }

    public function inventaris(): View
    {
        $store = $this->currentStore();
        $products = $store->products()->latest()->get();

        return view('merchant.inventaris', compact('store', 'products'));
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
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:1'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);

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
                'gambar' => $validated['gambar'] ?: $product->gambar,
                'is_aktif' => $validated['stok'] > 0 ? true : false,
            ]);

            return redirect()
                ->route('merchant.inventaris')
                ->with('success', "Produk {$product->nama_produk} berhasil diperbarui!");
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
            'gambar' => $validated['gambar'] ?: null,
            'is_aktif' => $validated['stok'] > 0,
        ]);

        return redirect()
            ->route('merchant.inventaris')
            ->with('success', 'Produk baru berhasil ditambahkan ke inventaris toko!');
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

        $nama = $product->nama_produk;
        $product->delete();

        return back()->with('success', "Produk {$nama} berhasil dihapus dari inventaris.");
    }

    /**
     * Merchant HANYA bisa me-review (meninjau & membalas) ulasan konsumen terhadap toko milik merchant ini.
     */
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
}
