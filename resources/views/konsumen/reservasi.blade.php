@extends('layouts.app')

@section('title', 'WarLok — Reservasi Barang (Hold Stok)')

@section('content')
@php
    $storesJson = $stores->map(fn ($s) => [
        'id' => $s->id,
        'nama_toko' => $s->nama_toko,
        'jarak_meter' => $s->jarak_meter,
        'products' => $s->products->map(fn ($p) => [
            'id' => $p->id,
            'nama_produk' => $p->nama_produk,
            'harga' => $p->harga,
            'stok' => $p->stok,
        ])->values(),
    ])->values();
@endphp

<section class="space-y-6">

    <!-- Header Mengacu pada reservasi.html -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#2C3E50]">Reservasi Barang (Hold Stok Ambil di Tempat)</h2>
            <p class="text-sm text-gray-500">Konsumen dapat mengunci (hold) kuota stok barang sementara sebelum pengambilan fisik dan pembayaran langsung di lokasi.</p>
        </div>
        <div class="bg-[#2C3E50] text-white px-4 py-2.5 rounded-xl text-xs font-bold shrink-0 inline-flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#ff8a7e]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>Batas Waktu Hold Aktif:</span>
            <span class="text-[#E74C3C] bg-white px-2 py-0.5 rounded">30 Menit</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">

        <!-- Form Booking / Hold Barang Sementara (Sesuai reservasi.html) -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Form Hold Barang Sementara</h3>

            <form action="{{ route('konsumen.reservasi.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block font-bold mb-1">Nama Konsumen (Mahasiswa)</label>
                    <input type="text" value="{{ auth()->user()->name }} ({{ auth()->user()->alamat ?? 'Konsumen' }})" readonly
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl text-gray-700 font-semibold" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Pilih Toko Tujuan</label>
                    <select id="selectTokoTujuan" onchange="muatProdukToko()" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none">
                        @foreach($stores as $store)
                            @if($store->products->count() > 0)
                                <option value="{{ $store->id }}" {{ ($selectedProduct && $selectedProduct->store_id === $store->id) ? 'selected' : '' }}>
                                    {{ $store->nama_toko }} (Radius {{ $store->jarak_meter }}m)
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1">Pilih Barang yang Di-Hold</label>
                    <select id="selectBarangHold" name="product_id" required class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none">
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Jumlah Barang</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 2) }}" min="1" max="50" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Durasi Hold</label>
                        <select name="durasi_menit" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                            <option value="15">15 Menit</option>
                            <option value="30" selected>30 Menit</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold mb-1">Metode Pembayaran di Lokasi</label>
                    <select name="metode_bayar" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        <option value="Tunai / QRIS di Warung">Tunai / QRIS di Warung</option>
                        <option value="Bayar Tunai di Tempat">Bayar Tunai di Tempat</option>
                        <option value="QRIS di Warung">QRIS di Warung</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-3 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-xl transition cursor-pointer shadow-sm inline-flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span>Kunci (Hold) Stok Sekarang</span>
                </button>
            </form>
        </div>

        <!-- Daftar Reservasi Aktif & Riwayat Konsumen -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-[#2C3E50]">Daftar Antrean Reservasi Pick-Up (Ambil di Tempat)</h3>
                <p class="text-gray-500 mt-0.5">Pemilik toko memverifikasi kesiapan barang, dan konsumen membayar langsung saat mengambil barang di lokasi.</p>
            </div>

            @forelse($reservations as $res)
                <div class="p-4 bg-[#F5F5F5] rounded-xl border border-gray-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="bg-[#2C3E50] text-white font-mono font-bold px-2.5 py-0.5 rounded">{{ $res->kode_reservasi }}</span>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $res->product->nama_produk ?? 'Produk' }} ({{ $res->jumlah }} item)</span>

                            @if($res->status === 'ready')
                                <span class="bg-green-100 text-green-700 font-bold px-2.5 py-0.5 rounded">Siap Ambil</span>
                            @elseif($res->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 font-bold px-2.5 py-0.5 rounded">Menunggu Konfirmasi Toko</span>
                            @elseif($res->status === 'completed')
                                <span class="bg-emerald-600 text-white font-bold px-2.5 py-0.5 rounded">Selesai Diambil</span>
                            @elseif($res->status === 'rejected')
                                <span class="bg-red-100 text-red-700 font-bold px-2.5 py-0.5 rounded">Ditolak Toko</span>
                            @else
                                <span class="bg-gray-200 text-gray-600 font-bold px-2.5 py-0.5 rounded">Dibatalkan</span>
                            @endif
                        </div>

                        <p class="text-gray-700">
                            Pemesan: <b>{{ auth()->user()->name }}</b> &bull; Toko: <b>{{ $res->store->nama_toko ?? '-' }}</b>
                            @if($res->batas_ambil && in_array($res->status, ['pending', 'ready']))
                                &bull; Batas Ambil: <b>{{ $res->batas_ambil->format('H:i') }} WIB</b>
                            @endif
                        </p>
                        <p class="text-gray-600">
                            Total Bayar di Lokasi: <b class="text-[#E74C3C] text-sm">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</b> ({{ $res->metode_bayar }})
                        </p>
                    </div>

                    @if(in_array($res->status, ['pending', 'ready']))
                        <div class="flex flex-wrap gap-2 shrink-0">
                            <form action="{{ route('konsumen.reservasi.selesai', $res) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3.5 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg cursor-pointer transition inline-flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    <span>Selesai Ambil</span>
                                </button>
                            </form>

                            <form action="{{ route('konsumen.reservasi.batal', $res) }}" method="POST" onsubmit="return confirm('Batalkan reservasi {{ $res->kode_reservasi }}?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3.5 py-2 bg-gray-300 hover:bg-gray-400 text-[#2C3E50] font-bold rounded-lg cursor-pointer transition">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center bg-[#F5F5F5] rounded-xl text-gray-500">
                    Belum ada tiket reservasi. Pilih produk di form sebelah kiri atau dari menu <b>Showcase & Radius</b>.
                </div>
            @endforelse
        </div>

    </div>

</section>
@endsection

@push('scripts')
<script>
const STORES_DATA = @json($storesJson);
const INITIAL_PRODUCT_ID = @json(old('product_id', $selectedProduct?->id));

function muatProdukToko(preselectId = null) {
    const tokoSelect = document.getElementById('selectTokoTujuan');
    const barangSelect = document.getElementById('selectBarangHold');
    if (!tokoSelect || !barangSelect) return;

    const storeId = Number(tokoSelect.value);
    const store = STORES_DATA.find((s) => s.id === storeId);
    const products = store ? store.products : [];

    barangSelect.innerHTML = products.map((p) => {
        const selected = preselectId && Number(preselectId) === p.id ? ' selected' : '';
        return '<option value="' + p.id + '"' + selected + '>' +
            p.nama_produk + ' (Rp ' + Number(p.harga).toLocaleString('id-ID') + ' - Stok: ' + p.stok + ')' +
            '</option>';
    }).join('');
}

muatProdukToko(INITIAL_PRODUCT_ID);
</script>
@endpush
