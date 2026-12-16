<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KonsumenController extends Controller
{
    public function dashboard(): View
    {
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

        return view('konsumen.dashboard', compact(
            'user',
            'reservasiAktif',
            'riwayatReservasi',
            'totalBelanjaSelesai',
            'tokoTerdekat',
            'ulasanTerbaru'
        ));
    }

    public function showcase(): View
    {
        $products = Product::with(['store.reviews', 'store.user'])
            ->whereHas('store.user', fn ($q) => $q->where('status_verifikasi', 'approved'))
            ->get();

        $showcaseData = $products->map(function (Product $p) {
            $avgRating = $p->store->reviews->avg('rating');
            return [
                'id' => $p->id,
                'name' => $p->nama_produk,
                'store' => $p->store->nama_toko,
                'store_id' => $p->store_id,
                'address' => $p->store->alamat_koordinat,
                'ver' => 1,
                'rate' => $avgRating ? round((float) $avgRating, 1) : 4.5,
                'dist' => (int) $p->store->jarak_meter,
                'open' => $p->store->is_buka ? 1 : 0,
                'price' => (int) $p->harga,
                'stock' => $p->is_aktif ? (int) $p->stok : 0,
                'unit' => $p->satuan,
                'cat' => $p->kategori,
                'img' => $p->gambar ? asset('images/' . rawurlencode($p->gambar)) : '',
                'a' => (int) $p->store->sudut_peta,
                'rep' => (int) $p->vote_kosong,
            ];
        })->values();

        $categories = $products->pluck('kategori')->unique()->values();

        return view('konsumen.showcase', compact('showcaseData', 'categories'));
    }

    public function reservasi(Request $request): View
    {
        $stores = Store::with(['products' => fn ($q) => $q->where('is_aktif', true)->where('stok', '>', 0)])
            ->whereHas('user', fn ($q) => $q->where('status_verifikasi', 'approved'))
            ->orderBy('jarak_meter')
            ->get();

        $selectedProductId = $request->query('product_id');
        $selectedProduct = $selectedProductId
            ? Product::with('store')->find($selectedProductId)
            : null;

        $reservations = Reservation::with(['store', 'product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('konsumen.reservasi', compact('stores', 'selectedProduct', 'reservations'));
    }

    public function storeReservasi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:50'],
            'durasi_menit' => ['required', 'in:15,30'],
            'metode_bayar' => ['nullable', 'string', 'max:100'],
        ]);

        $product = Product::with('store.user')->findOrFail($validated['product_id']);

        if (! $product->store || $product->store->user->status_verifikasi !== 'approved') {
            return back()->withErrors(['product_id' => 'Toko tujuan belum terverifikasi.']);
        }

        if (! $product->is_aktif || $product->stok < $validated['jumlah']) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => "Stok {$product->nama_produk} tidak mencukupi (tersisa {$product->stok})."]);
        }

        $product->decrement('stok', $validated['jumlah']);

        do {
            $kode = 'WLK-' . rand(1000, 9999);
        } while (Reservation::where('kode_reservasi', $kode)->exists());

        Reservation::create([
            'kode_reservasi' => $kode,
            'user_id' => Auth::id(),
            'store_id' => $product->store_id,
            'product_id' => $product->id,
            'jumlah' => $validated['jumlah'],
            'total_harga' => $product->harga * $validated['jumlah'],
            'durasi_menit' => (int) $validated['durasi_menit'],
            'metode_bayar' => $validated['metode_bayar'] ?? 'Tunai / QRIS di Warung',
            'status' => 'pending',
            'batas_ambil' => now()->addMinutes((int) $validated['durasi_menit']),
        ]);

        return redirect()
            ->route('konsumen.reservasi')
            ->with('success', "Stok berhasil dikunci sementara dengan kode {$kode}. Silakan ambil barang di {$product->store->nama_toko} dalam {$validated['durasi_menit']} menit.");
    }

    public function selesaiReservasi(Reservation $reservation): RedirectResponse
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($reservation->status, ['pending', 'ready'], true)) {
            $reservation->update(['status' => 'completed']);
        }

        return back()->with('success', "Pesanan {$reservation->kode_reservasi} selesai diambil dan dibayar di lokasi.");
    }

    public function batalReservasi(Reservation $reservation): RedirectResponse
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($reservation->status, ['pending', 'ready'], true)) {
            $reservation->product?->increment('stok', $reservation->jumlah);
            $reservation->update(['status' => 'cancelled']);
        }

        return back()->with('success', "Reservasi {$reservation->kode_reservasi} dibatalkan dan kuota stok dikembalikan.");
    }

    public function ulasan(Request $request): View
    {
        $stores = Store::whereHas('user', fn ($q) => $q->where('status_verifikasi', 'approved'))
            ->orderBy('jarak_meter')
            ->get();

        $selectedStoreId = $request->query('store_id');

        $productsForVote = Product::with('store')
            ->whereHas('store.user', fn ($q) => $q->where('status_verifikasi', 'approved'))
            ->when($selectedStoreId, fn ($q) => $q->where('store_id', $selectedStoreId))
            ->latest()
            ->take(6)
            ->get();

        $reviews = Review::with(['user', 'store'])
            ->when($selectedStoreId, fn ($q) => $q->where('store_id', $selectedStoreId))
            ->latest()
            ->get();

        return view('konsumen.ulasan', compact('stores', 'productsForVote', 'reviews', 'selectedStoreId'));
    }

    public function storeUlasan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'status_akurasi' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'store_id' => $validated['store_id'],
            'rating' => $validated['rating'],
            'status_akurasi' => $validated['status_akurasi'],
            'komentar' => $validated['komentar'],
        ]);

        return redirect()
            ->route('konsumen.ulasan')
            ->with('success', 'Ulasan pelayanan toko dan laporan akurasi stok berhasil dikirim.');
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

    public function profil(): View
    {
        $user = Auth::user();
        return view('konsumen.profil', compact('user'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'alamat' => ['required', 'string', 'max:255'],
            'no_identitas' => ['required', 'string', 'max:100'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil dan alamat lokasi Konsumen berhasil diperbarui.');
    }
}
