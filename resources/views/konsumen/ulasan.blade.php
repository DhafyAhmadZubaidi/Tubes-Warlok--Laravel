@extends('layouts.app')

@section('title', 'WarLok — Ulasan Komunitas & Pelayanan Toko')

@section('content')
@php
    $statusToko = \App\Http\Controllers\KonsumenController::STATUS_TOKO_OPTIONS;
    $statusProduk = \App\Http\Controllers\KonsumenController::STATUS_PRODUK_OPTIONS;
    $statusPositif = \App\Http\Controllers\KonsumenController::STATUS_POSITIF_OPTIONS;
@endphp
<section class="space-y-6">

    <!-- Header Ulasan Komunitas -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-extrabold text-[#2C3E50]">Ulasan Komunitas & Laporan Pelayanan Toko</h2>
            <p class="text-sm text-gray-500">Ulasan pelayanan warung lokal, penilaian kualitas produk, serta pelaporan apabila stok atau harga barang tidak akurat.</p>
        </div>
        @if($selectedStoreId)
            <a href="{{ route('konsumen.ulasan') }}" class="px-3.5 py-2 bg-[#F5F5F5] hover:bg-gray-200 rounded-xl text-xs font-bold text-[#2C3E50] shrink-0">
                Tampilkan Semua Toko
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri (7 Col): Daftar Ulasan Komunitas (Tanpa Bagian Voting Ketersediaan Barang) -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-gray-200 space-y-3 text-xs h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Ulasan & Rating Pelayanan Toko</h3>

            <div class="space-y-3 max-h-[36rem] overflow-y-auto pr-1">
                @forelse($reviews->sortByDesc('created_at') as $rev)
                    <div class="p-4 bg-[#F5F5F5] rounded-xl space-y-2">
                        <div class="flex flex-wrap justify-between items-center gap-2 font-bold">
                            <span class="text-[#2C3E50]">{{ $rev->user->name ?? 'Konsumen' }} — <span class="text-[#E74C3C]">{{ $rev->store->nama_toko ?? '-' }}</span></span>
                            <div class="flex items-center gap-0.5 text-amber-500">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="{{ $i <= $rev->rating ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                    </svg>
                                @endfor
                                <span class="ml-1 text-[#2C3E50]">({{ $rev->rating }}.0)</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            @if($rev->product)
                                <span class="inline-block px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[11px] font-semibold">Rating Produk: {{ $rev->product->nama_produk }}</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded bg-gray-200 text-[#2C3E50] text-[11px] font-semibold">Rating Toko</span>
                            @endif

                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold {{ in_array($rev->status_akurasi, $statusPositif, true) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ $rev->status_akurasi }}
                            </span>

                            @if($rev->created_at)
                                <span class="text-[11px] text-gray-400">&bull; {{ $rev->created_at->diffForHumans() }}</span>
                            @endif
                        </div>

                        <p class="text-gray-700 leading-relaxed">"{{ $rev->komentar }}"</p>

                        @if($rev->balasan_merchant)
                            <div class="mt-2 p-3 bg-white rounded-lg border-l-4 border-[#2C3E50]">
                                <p class="font-bold text-[11px] text-[#2C3E50]">Tanggapan {{ $rev->store->nama_toko ?? 'Merchant' }}:</p>
                                <p class="text-gray-600 mt-0.5">{{ $rev->balasan_merchant }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada ulasan komunitas.</p>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan (5 Col): Form Kirim Ulasan Toko / Produk & Lapor Stok Tidak Akurat -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-gray-200 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50] mb-4">Form Ulasan & Pelaporan Stok Tidak Akurat</h3>

            @if(empty($eligibleStoreIds))
                <div class="mb-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                    Ulasan hanya dapat dikirim untuk warung tempat Anda telah menyelesaikan minimal 1 transaksi reservasi.
                </div>
            @endif

            <form action="{{ route('konsumen.ulasan.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold mb-1">Pilih Nama Toko / Warung</label>
                    <select name="store_id" id="store_id" required class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        @foreach($stores as $store)
                            @php $isEligible = in_array($store->id, $eligibleStoreIds ?? [], true); @endphp
                            <option value="{{ $store->id }}" {{ old('store_id', $selectedStoreId) == $store->id ? 'selected' : '' }}>
                                {{ $store->nama_toko }} (Radius {{ $store->jarak_meter }}m){{ $isEligible ? ' — Sudah Pernah Belanja' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <span class="block font-bold mb-1">Yang Mau Dinilai</span>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach(['toko' => 'Rating Toko', 'produk' => 'Rating Produk'] as $jenis => $teks)
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_rating" value="{{ $jenis }}" class="peer sr-only" {{ old('jenis_rating', 'toko') === $jenis ? 'checked' : '' }}>
                                <span class="block text-center p-2.5 rounded-xl border border-gray-300 bg-[#F5F5F5] font-bold text-[#2C3E50] peer-checked:bg-[#2C3E50] peer-checked:text-white peer-checked:border-[#2C3E50] peer-focus-visible:ring-2 peer-focus-visible:ring-[#E74C3C]">{{ $teks }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div id="kotak_produk">
                    <label class="block font-bold mb-1">Produk yang Diulas</label>
                    <select name="product_id" id="product_id" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        <option value="">-- Pilih produk --</option>
                        @foreach($products as $item)
                            <option value="{{ $item->id }}" data-store="{{ $item->store_id }}" {{ old('product_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="kotak_status_toko">
                    <label class="block font-bold mb-1">Kondisi Toko & Pelayanan</label>
                    <select name="status_akurasi" id="status_toko" required class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        @foreach($statusToko as $status)
                            <option value="{{ $status }}" {{ old('status_akurasi') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="kotak_status_produk">
                    <label class="block font-bold mb-1">Status Akurasi Stok Saat Didatangi</label>
                    <select name="status_akurasi" id="status_produk" required class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        @foreach($statusProduk as $status)
                            <option value="{{ $status }}" {{ old('status_akurasi') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1" id="label_rating">Rating Pelayanan Toko</label>
                    <select name="rating" required class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        @foreach([5 => 'Sangat Memuaskan', 4 => 'Baik', 3 => 'Cukup', 2 => 'Kurang', 1 => 'Mengecewakan'] as $nilai => $label)
                            <option value="{{ $nilai }}" {{ old('rating', 5) == $nilai ? 'selected' : '' }}>{{ $nilai }}.0 - {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1">Tulis Ulasan / Keterangan Laporan</label>
                    <textarea name="komentar" rows="4" maxlength="1000" placeholder="Tuliskan ulasan pelayanan warung atau detail laporan stok..." required
                              class="w-full p-3 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none">{{ old('komentar') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-xl cursor-pointer transition shadow-sm">
                    Kirim Ulasan / Laporan Stok
                </button>
            </form>
        </div>

    </div>

</section>

<script>
    (() => {
        const toko = document.getElementById('store_id');
        const produk = document.getElementById('product_id');
        const semua = [...produk.querySelectorAll('option[data-store]')];

        function saring() {
            const dipilih = produk.value;
            semua.forEach(o => o.remove());
            semua.filter(o => o.dataset.store === toko.value).forEach(o => produk.add(o));
            produk.value = dipilih;
            if (produk.selectedIndex < 0) produk.value = '';
        }

        toko.addEventListener('change', saring);
        saring();

        const kotak = document.getElementById('kotak_produk');
        const label = document.getElementById('label_rating');
        const pilihan = document.querySelectorAll('input[name="jenis_rating"]');

        function aturJenis() {
            const checkedEl = document.querySelector('input[name="jenis_rating"]:checked');
            const nilaiProduk = checkedEl && checkedEl.value === 'produk';
            kotak.hidden = !nilaiProduk;
            produk.disabled = !nilaiProduk;
            produk.required = nilaiProduk;
            label.textContent = nilaiProduk ? 'Rating Produk' : 'Rating Pelayanan Toko';

            document.getElementById('kotak_status_produk').hidden = !nilaiProduk;
            document.getElementById('status_produk').disabled = !nilaiProduk;
            document.getElementById('kotak_status_toko').hidden = nilaiProduk;
            document.getElementById('status_toko').disabled = nilaiProduk;
        }

        pilihan.forEach(r => r.addEventListener('change', aturJenis));
        aturJenis();
    })();
</script>
@endsection
