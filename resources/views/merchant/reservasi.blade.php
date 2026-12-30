@extends('layouts.app')

@section('title', 'WarLok — Antrean Reservasi Masuk')

@section('content')
<section class="space-y-6">

    <!-- Header Mengacu pada reservasi.html -->
    <div class="wl-vt-header bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#2C3E50]">Daftar Antrean Reservasi Pick-Up — {{ $store->nama_toko }}</h2>
            <p class="text-sm text-gray-500">Pemilik toko dapat menerima atau menolak reservasi masuk, dan menandai pesanan selesai saat konsumen membayar di lokasi.</p>
        </div>
        <div class="bg-[#2C3E50] text-white px-4 py-2.5 rounded-xl text-xs font-bold shrink-0 inline-flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#ff8a7e]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>Batas Hold Aktif:</span>
            <span class="text-[#E74C3C] bg-white px-2 py-0.5 rounded">30 Menit</span>
        </div>
    </div>

    <!-- Filter Status Reservasi -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-wrap items-center gap-2 text-xs">
        <span class="font-bold text-gray-400 uppercase mr-2">Filter Status:</span>
        @foreach([
            'all' => 'Semua Tiket',
            'pending' => 'Menunggu Konfirmasi (' . $counts['pending'] . ')',
            'ready' => 'Siap Diambil (' . $counts['ready'] . ')',
            'completed' => 'Selesai (' . $counts['completed'] . ')'
        ] as $key => $label)
            <a href="{{ route('merchant.reservasi', ['status' => $key]) }}"
               class="px-3.5 py-1.5 rounded-lg font-bold transition {{ $filterStatus === $key ? 'bg-[#2C3E50] text-white' : 'bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Daftar Tiket Reservasi Masuk -->
    <div data-stagger class="bg-white p-6 rounded-2xl border border-gray-200 space-y-3 text-xs">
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
                            <span class="bg-red-100 text-red-700 font-bold px-2.5 py-0.5 rounded">Ditolak</span>
                        @else
                            <span class="bg-gray-200 text-gray-600 font-bold px-2.5 py-0.5 rounded">Dibatalkan Konsumen</span>
                        @endif
                    </div>

                    <p class="text-gray-700">
                        Pemesan: <b>{{ $res->user->name ?? 'Konsumen' }}</b> ({{ $res->user->alamat ?? 'Sekitar Kampus' }})
                        @if($res->batas_ambil && in_array($res->status, ['pending', 'ready']))
                            &bull; Batas Ambil: <b>{{ $res->batas_ambil->format('H:i') }} WIB</b>
                        @endif
                    </p>
                    <p class="text-gray-600">
                        Total Bayar di Lokasi: <b class="text-[#E74C3C] text-sm">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</b> ({{ $res->metode_bayar }})
                    </p>
                </div>

                <!-- Tombol Aksi Merchant sesuai reservasi.html -->
                <div class="flex flex-wrap gap-2 shrink-0">
                    @if($res->status === 'pending')
                        <form action="{{ route('merchant.reservasi.update', $res) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="aksi" value="terima">
                            <button type="submit" class="px-3.5 py-2 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-lg cursor-pointer transition">
                                Terima
                            </button>
                        </form>
                        <form action="{{ route('merchant.reservasi.update', $res) }}" method="POST"
                              data-verify-title="Verifikasi Penolakan Reservasi"
                              data-verify-message="Reservasi {{ $res->kode_reservasi }} milik {{ $res->user->name ?? 'Konsumen' }} akan ditolak dan stok dikembalikan ke toko."
                              data-verify-button="Ya, Tolak Reservasi">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="aksi" value="tolak">
                            <button type="submit" class="px-3.5 py-2 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-lg cursor-pointer transition">
                                Tolak
                            </button>
                        </form>
                    @elseif($res->status === 'ready')
                        <form action="{{ route('merchant.reservasi.update', $res) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="aksi" value="selesai">
                            <button type="submit" class="px-3.5 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg cursor-pointer transition inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span>Selesai Ambil</span>
                            </button>
                        </form>
                        <form action="{{ route('merchant.reservasi.update', $res) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="aksi" value="tolak">
                            <button type="submit" class="px-3.5 py-2 bg-gray-300 hover:bg-gray-400 text-[#2C3E50] font-bold rounded-lg cursor-pointer transition">
                                Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center bg-[#F5F5F5] rounded-xl text-gray-500">
                Belum ada tiket reservasi pada filter ini.
            </div>
        @endforelse
    </div>

</section>
@endsection
