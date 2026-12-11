@extends('layouts.app')

@section('title', 'WarLok — Reservasi Barang (Hold Stok)')

@section('content')
<section class="space-y-6">

    <!-- Header Mengacu pada reservasi.html -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#2C3E50]">Reservasi Barang (Hold Stok Ambil di Tempat)</h2>
            <p class="text-sm text-gray-500">Konsumen dapat mengunci (hold) kuota stok barang sementara sebelum pengambilan fisik dan pembayaran langsung di warung.</p>
        </div>
        <div class="bg-[#2C3E50] text-white px-4 py-2.5 rounded-xl text-xs font-bold shrink-0">
            ⏱️ Batas Waktu Hold Aktif: <span class="text-[#E74C3C] bg-white px-2 py-0.5 rounded ml-1">15 - 30 Menit</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">

        <!-- Form Booking / Hold Barang Sementara -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Form Hold Barang Sementara</h3>

            <form action="{{ route('konsumen.reservasi.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block font-bold mb-1">Nama Konsumen</label>
                    <input type="text" value="{{ auth()->user()->name }} ({{ auth()->user()->alamat ?? 'Konsumen' }})" readonly
                           class="w-full p-2.5 bg-gray-100 border border-gray-300 rounded-xl text-gray-600 font-semibold" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Pilih Barang & Toko Tujuan</label>
                    <select name="product_id" required class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none">
                        <option value="">-- Pilih Barang yang Tersedia --</option>
                        @foreach($stores as $store)
                            @if($store->products->count() > 0)
                                <optgroup label="🏪 {{ $store->nama_toko }} (Radius {{ $store->jarak_meter }}m)">
                                    @foreach($store->products as $prod)
                                        <option value="{{ $prod->id }}"
                                            {{ (old('product_id', $selectedProduct?->id) == $prod->id) ? 'selected' : '' }}>
                                            {{ $prod->nama_produk }} — Rp {{ number_format($prod->harga, 0, ',', '.') }} (Stok: {{ $prod->stok }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Jumlah Barang</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="50" required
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
                    <label class="block font-bold mb-1">Rencana Metode Pembayaran di Lokasi</label>
                    <select name="metode_bayar" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        <option value="Tunai / QRIS di Warung">Tunai / QRIS di Warung</option>
                        <option value="Bayar Tunai di Tempat">Bayar Tunai di Tempat</option>
                        <option value="QRIS di Warung">QRIS di Warung</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-3 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-xl transition cursor-pointer shadow-sm">
                    🔒 Kunci (Hold) Stok Sekarang
                </button>
            </form>
        </div>

        <!-- Daftar Reservasi Aktif & Riwayat Konsumen -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
            <div>
                <h3 class="text-base font-extrabold text-[#2C3E50]">Daftar Tiket Reservasi Pick-Up Saya</h3>
                <p class="text-gray-500 mt-0.5">Tunjukkan kode tiket saat mengambil barang dan bayar langsung di warung tujuan.</p>
            </div>

            @forelse($reservations as $res)
                <div class="p-4 bg-[#F5F5F5] rounded-xl border border-gray-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="bg-[#2C3E50] text-white font-mono font-bold px-2.5 py-0.5 rounded">{{ $res->kode_reservasi }}</span>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $res->product->nama_produk ?? 'Produk' }} ({{ $res->jumlah }} item)</span>

                            @if($res->status === 'ready')
                                <span class="bg-green-100 text-green-700 font-bold px-2.5 py-0.5 rounded">✔ Siap Ambil di Warung</span>
                            @elseif($res->status === 'pending')
                                <span class="bg-yellow-100 text-yellow-800 font-bold px-2.5 py-0.5 rounded">⏳ Menunggu Konfirmasi Toko</span>
                            @elseif($res->status === 'completed')
                                <span class="bg-emerald-600 text-white font-bold px-2.5 py-0.5 rounded">✔ Selesai Diambil</span>
                            @elseif($res->status === 'rejected')
                                <span class="bg-red-100 text-red-700 font-bold px-2.5 py-0.5 rounded">✖ Ditolak Toko</span>
                            @else
                                <span class="bg-gray-200 text-gray-600 font-bold px-2.5 py-0.5 rounded">Dibatalkan</span>
                            @endif
                        </div>

                        <p class="text-gray-700">
                            Toko Tujuan: <b>{{ $res->store->nama_toko ?? '-' }}</b>
                            @if($res->batas_ambil && in_array($res->status, ['pending', 'ready']))
                                • Batas Ambil: <b>{{ $res->batas_ambil->format('H:i') }} WIB</b>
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
                                <button type="submit" class="px-3.5 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg cursor-pointer transition">
                                    ✔ Selesai Ambil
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
