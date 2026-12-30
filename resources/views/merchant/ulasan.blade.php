@extends('layouts.app')

@section('title', 'WarLok — Review Ulasan Konsumen Toko')

@section('content')
@php
    $statusPositif = \App\Http\Controllers\KonsumenController::STATUS_POSITIF_OPTIONS;
    $totalUlasan = $reviews->count();
    $belumDibalas = $reviews->filter(fn ($r) => empty($r->balasan_merchant))->count();
    $ulasanTokoCount = $reviews->whereNull('product_id')->count();
    $ulasanProdukCount = $reviews->whereNotNull('product_id')->count();
@endphp

<section class="space-y-6">

    <!-- Header Khusus Merchant -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[11px] font-bold uppercase tracking-wider">
                Mode Review Merchant
            </span>
            <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-2">Review Ulasan Konsumen — {{ $store->nama_toko }}</h2>
            <p class="text-sm text-gray-500">
                Pantau, saring, dan tanggapi ulasan pelayanan toko maupun penilaian produk yang dikirimkan oleh konsumen.
            </p>
        </div>
        <a href="{{ route('merchant.inventaris') }}"
           class="px-4 py-2.5 bg-[#2C3E50] hover:bg-slate-700 text-white text-xs font-bold rounded-xl shrink-0 inline-flex items-center gap-2 transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#ff8a7e]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
            </svg>
            <span>Buka Kelola Toko</span>
        </a>
    </div>

    <!-- Ringkasan Metrik Ulasan Toko -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Rating Toko</p>
            <div class="flex items-center gap-1.5 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-amber-400 shrink-0">
                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                </svg>
                <p class="text-2xl font-extrabold text-[#2C3E50]">
                    {{ $avgRating !== null ? number_format((float) $avgRating, 1) : '-' }}
                </p>
            </div>
            <p class="text-[11px] text-gray-500 mt-0.5">Rata-rata pelayanan & produk</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Total Ulasan Masuk</p>
            <p class="text-2xl font-extrabold text-[#2C3E50] mt-1">{{ $totalUlasan }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">{{ $ulasanTokoCount }} Toko &bull; {{ $ulasanProdukCount }} Produk</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Menunggu Tanggapan</p>
            <p class="text-2xl font-extrabold {{ $belumDibalas > 0 ? 'text-amber-500' : 'text-emerald-600' }} mt-1">{{ $belumDibalas }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">{{ $totalUlasan - $belumDibalas }} sudah ditanggapi</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Laporan / Keluhan</p>
            <p class="text-2xl font-extrabold {{ $laporanTidakAkurat > 0 ? 'text-[#E74C3C]' : 'text-emerald-600' }} mt-1">{{ $laporanTidakAkurat }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Laporan stok atau keluhan layanan</p>
        </div>
    </div>

    <!-- Filter Bar Ulasan -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-2" id="merchantReviewFilterGroup" role="group" aria-label="Filter Ulasan">
            <span class="font-bold text-gray-400 uppercase mr-1">Filter Ulasan:</span>
            <button type="button" data-review-filter="all" class="px-3 py-1.5 rounded-lg font-bold bg-[#2C3E50] text-white cursor-pointer transition">
                Semua ({{ $totalUlasan }})
            </button>
            <button type="button" data-review-filter="unreplied" class="px-3 py-1.5 rounded-lg font-semibold bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200 cursor-pointer transition">
                Belum Dibalas ({{ $belumDibalas }})
            </button>
            <button type="button" data-review-filter="toko" class="px-3 py-1.5 rounded-lg font-semibold bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200 cursor-pointer transition">
                Rating Toko ({{ $ulasanTokoCount }})
            </button>
            <button type="button" data-review-filter="produk" class="px-3 py-1.5 rounded-lg font-semibold bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200 cursor-pointer transition">
                Rating Produk ({{ $ulasanProdukCount }})
            </button>
            <button type="button" data-review-filter="laporan" class="px-3 py-1.5 rounded-lg font-semibold bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200 cursor-pointer transition">
                Laporan / Keluhan ({{ $laporanTidakAkurat }})
            </button>
        </div>
    </div>

    <!-- Daftar Ulasan Konsumen (Full Width & Responsif) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-[#2C3E50]">Daftar Ulasan Konsumen Masuk</h3>
                <p class="text-xs text-gray-500 mt-0.5">Berikan tanggapan atau tindak lanjut terhadap ulasan yang masuk ke {{ $store->nama_toko }}.</p>
            </div>
        </div>

        @forelse($reviews as $rev)
            @php
                $isPositif = in_array($rev->status_akurasi, $statusPositif, true);
                $isReplied = ! empty($rev->balasan_merchant);
                $jenisUlasan = $rev->product ? 'produk' : 'toko';
            @endphp
            <article data-review-card
                     data-jenis="{{ $jenisUlasan }}"
                     data-replied="{{ $isReplied ? '1' : '0' }}"
                     data-laporan="{{ $isPositif ? '0' : '1' }}"
                     class="p-5 bg-[#F5F5F5] rounded-2xl border border-gray-200/80 space-y-3.5 text-xs">
                <div class="flex flex-wrap justify-between items-start gap-3">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $rev->user->name ?? 'Konsumen' }}</span>
                            @if($rev->created_at)
                                <span class="text-gray-400">&bull; {{ $rev->created_at->diffForHumans() }}</span>
                            @endif
                            @if($isReplied)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">
                                    Sudah Ditanggapi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">
                                    Menunggu Tanggapan
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            @if($rev->product)
                                <span class="inline-block px-2.5 py-0.5 rounded bg-blue-100 text-blue-800 font-bold text-[11px]">
                                    Rating Produk: {{ $rev->product->nama_produk }}
                                </span>
                            @else
                                <span class="inline-block px-2.5 py-0.5 rounded bg-slate-200 text-[#2C3E50] font-bold text-[11px]">
                                    Rating Toko
                                </span>
                            @endif
                            <span class="inline-block px-2.5 py-0.5 rounded font-bold text-[11px] {{ $isPositif ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-[#E74C3C]' }}">
                                {{ $rev->status_akurasi }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 text-amber-500 font-bold shrink-0">
                        @for($i = 1; $i <= 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $i <= $rev->rating ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                            </svg>
                        @endfor
                        <span class="ml-1 text-[#2C3E50] text-sm">({{ $rev->rating }}.0)</span>
                    </div>
                </div>

                <p class="text-gray-700 leading-relaxed bg-white p-3.5 rounded-xl border border-gray-200">
                    "{{ $rev->komentar }}"
                </p>

                @if($rev->balasan_merchant)
                    <div class="p-3.5 bg-white border border-gray-200 border-l-4 border-l-emerald-500 rounded-xl space-y-1">
                        <p class="font-bold text-[#2C3E50]">Tanggapan Toko Anda:</p>
                        <p class="text-gray-600">{{ $rev->balasan_merchant }}</p>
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
                    <button type="submit" class="px-5 py-2.5 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition shrink-0">
                        {{ $rev->balasan_merchant ? 'Perbarui Tanggapan' : 'Kirim Tanggapan' }}
                    </button>
                </form>
            </article>
        @empty
            <div class="p-8 text-center bg-[#F5F5F5] rounded-xl text-xs text-gray-500">
                Belum ada ulasan dari konsumen untuk {{ $store->nama_toko }}.
            </div>
        @endforelse

        <div id="emptyFilterReviewMsg" class="hidden p-8 text-center bg-[#F5F5F5] rounded-xl text-xs text-gray-500">
            Tidak ada ulasan yang cocok dengan filter yang dipilih.
        </div>
    </div>

</section>

@push('scripts')
<script>
(() => {
    const group = document.getElementById('merchantReviewFilterGroup');
    const cards = [...document.querySelectorAll('[data-review-card]')];
    const emptyMsg = document.getElementById('emptyFilterReviewMsg');
    if (!group || !cards.length) return;

    const buttons = [...group.querySelectorAll('[data-review-filter]')];

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-review-filter');

            buttons.forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'px-3 py-1.5 rounded-lg font-bold bg-[#2C3E50] text-white cursor-pointer transition'
                    : 'px-3 py-1.5 rounded-lg font-semibold bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200 cursor-pointer transition';
            });

            let shown = 0;
            cards.forEach((card) => {
                let match = true;
                if (mode === 'unreplied') match = card.dataset.replied === '0';
                else if (mode === 'toko') match = card.dataset.jenis === 'toko';
                else if (mode === 'produk') match = card.dataset.jenis === 'produk';
                else if (mode === 'laporan') match = card.dataset.laporan === '1';

                card.classList.toggle('hidden', !match);
                if (match) shown++;
            });

            if (emptyMsg) {
                emptyMsg.classList.toggle('hidden', shown > 0);
            }
        });
    });
})();
</script>
@endpush
@endsection
