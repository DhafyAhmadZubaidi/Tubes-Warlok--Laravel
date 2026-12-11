@extends('layouts.app')

@section('title', 'WarLok — Review Ulasan Konsumen Toko')

@section('content')
<section class="space-y-6">

    <!-- Header Khusus Merchant: Hanya Review Ulasan Konsumen Terhadap Toko Merchant Sendiri -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[11px] font-bold uppercase tracking-wider">
                Mode Review Merchant
            </span>
            <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-2">Review Ulasan Konsumen — {{ $store->nama_toko }}</h2>
            <p class="text-sm text-gray-500">
                Pantau dan tinjau ulasan pelayanan serta laporan akurasi stok yang diberikan konsumen terhadap toko Anda.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <div class="bg-[#2C3E50] text-white px-4 py-3 rounded-xl text-center">
                <p class="text-[10px] uppercase text-gray-300 font-bold">Rating Toko</p>
                <p class="text-lg font-extrabold text-amber-400">★ {{ number_format($avgRating, 1) }}</p>
            </div>
            <div class="bg-white border border-gray-200 px-4 py-3 rounded-xl text-center">
                <p class="text-[10px] uppercase text-gray-400 font-bold">Laporan Stok</p>
                <p class="text-lg font-extrabold text-[#E74C3C]">{{ $laporanTidakAkurat }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri (7 Col): Daftar Ulasan Konsumen Terhadap Toko Ini + Tanggapan Review Merchant -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-[#2C3E50]">Ulasan Konsumen Masuk ke {{ $store->nama_toko }} ({{ $reviews->count() }})</h3>
                <p class="text-xs text-gray-500 mt-0.5">Merchant hanya dapat me-review dan menanggapi ulasan konsumen untuk tokonya sendiri.</p>
            </div>

            @forelse($reviews as $rev)
                <div class="p-4 bg-[#F5F5F5] rounded-2xl border border-gray-200/80 space-y-3 text-xs">
                    <div class="flex flex-wrap justify-between items-center gap-2">
                        <div>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $rev->user->name ?? 'Konsumen' }}</span>
                            <span class="text-gray-400 ml-1">• {{ $rev->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="font-bold text-amber-500 text-sm">
                            {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }} ({{ $rev->rating }}.0)
                        </span>
                    </div>

                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded font-bold text-[11px] {{ str_contains($rev->status_akurasi, 'Akurat Sesuai') ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-[#E74C3C]' }}">
                            {{ $rev->status_akurasi }}
                        </span>
                    </div>

                    <p class="text-gray-700 leading-relaxed bg-white p-3 rounded-xl border border-gray-200">
                        "{{ $rev->komentar }}"
                    </p>

                    @if($rev->balasan_merchant)
                        <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl space-y-1">
                            <p class="font-bold text-emerald-900">✔ Hasil Review / Tanggapan Toko Anda:</p>
                            <p class="text-emerald-800">{{ $rev->balasan_merchant }}</p>
                        </div>
                    @endif

                    <!-- Form Tanggapan / Review Merchant atas Ulasan Konsumen -->
                    <form action="{{ route('merchant.ulasan.balas', $rev) }}" method="POST" class="flex flex-col sm:flex-row gap-2 pt-1">
                        @csrf
                        @method('PATCH')
                        <input
                            type="text"
                            name="balasan_merchant"
                            value="{{ old('balasan_merchant', $rev->balasan_merchant) }}"
                            placeholder="Tulis tanggapan atau tindak lanjut review toko..."
                            required
                            class="flex-1 p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none"
                        />
                        <button type="submit" class="px-4 py-2.5 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition shrink-0">
                            {{ $rev->balasan_merchant ? 'Perbarui Tanggapan' : 'Kirim Tanggapan' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="p-8 text-center bg-[#F5F5F5] rounded-xl text-xs text-gray-500">
                    Belum ada ulasan dari konsumen untuk {{ $store->nama_toko }}.
                </div>
            @endforelse
        </div>

        <!-- Kolom Kanan (5 Col): Rekap Voting Ketersediaan Produk Toko Ini (Read-Only Monitoring) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <div>
                <h3 class="text-base font-extrabold text-[#2C3E50]">Hasil Voting Stok Produk Anda</h3>
                <p class="text-xs text-gray-500 mt-0.5">Rekap penilaian konsumen terhadap akurasi stok barang di {{ $store->nama_toko }}.</p>
            </div>

            <div class="space-y-2.5 text-xs">
                @forelse($products as $prod)
                    <div class="p-3.5 bg-[#F5F5F5] rounded-xl flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-[#2C3E50]">{{ $prod->nama_produk }}</p>
                            <p class="text-gray-500">Stok sistem saat ini: <b>{{ $prod->stok }}</b></p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-bold">
                                👍 {{ $prod->vote_sesuai }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg {{ $prod->vote_kosong > 0 ? 'bg-red-100 text-[#E74C3C]' : 'bg-gray-200 text-gray-600' }} font-bold">
                                👎 {{ $prod->vote_kosong }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada produk di inventaris toko.</p>
                @endforelse
            </div>

            <a href="{{ route('merchant.inventaris') }}" class="block w-full py-3 bg-[#E74C3C] hover:bg-red-700 text-white text-xs font-bold rounded-xl text-center transition">
                📦 Perbarui Stok di Menu Inventaris
            </a>
        </div>

    </div>

</section>
@endsection
