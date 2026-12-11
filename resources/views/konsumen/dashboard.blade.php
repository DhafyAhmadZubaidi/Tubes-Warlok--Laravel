@extends('layouts.app')

@section('title', 'WarLok — Dashboard Konsumen')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

    <!-- CARD 1: KARTU DIGITAL KONSUMEN (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Kartu Konsumen WarLok</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">✔ Terverifikasi</span>
            </div>

            <div class="rounded-3xl p-6 bg-gradient-to-br from-[#2C3E50] via-[#243342] to-[#1A252F] text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest">Digital Member Card</p>
                        <p class="text-base font-extrabold tracking-tight">{{ $user->name }}</p>
                    </div>
                    <span class="text-2xl">🎓</span>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-slate-300 font-medium mb-1">Total Transaksi Reservasi Selesai</p>
                    <div class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($totalBelanjaSelesai, 0, ',', '.') }}</div>
                    <div class="text-xs text-slate-300/90 font-medium mt-1">🏠 {{ $user->alamat ?? 'Sekitar Kampus' }}</div>
                </div>

                <div class="flex justify-between items-center text-[11px] font-semibold tracking-wider text-slate-300 pt-2 border-t border-white/10">
                    <span>{{ strtoupper($user->username) }}</span>
                    <span>{{ $user->no_identitas ?? 'KONSUMEN' }}</span>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2.5">
            <a href="{{ route('konsumen.showcase') }}" class="py-2.5 px-3 rounded-xl bg-[#E74C3C] hover:bg-red-700 text-white font-bold text-xs text-center transition">
                🧭 Cari Barang
            </a>
            <a href="{{ route('konsumen.reservasi') }}" class="py-2.5 px-3 rounded-xl bg-[#2C3E50] hover:bg-slate-700 text-white font-bold text-xs text-center transition">
                🔒 Hold Stok
            </a>
        </div>
    </section>

    <!-- CARD 2: ANTREAN RESERVASI AKTIF SAYA (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-extrabold text-[#2C3E50] text-base">Reservasi Aktif Saya</h3>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C]">
                    {{ $reservasiAktif->count() }} Tiket
                </span>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-4">Barang yang sedang dikunci & menunggu diambil di warung</p>

            <div class="space-y-2.5">
                @forelse($reservasiAktif->take(3) as $res)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold bg-[#2C3E50] text-white px-2 py-0.5 rounded">{{ $res->kode_reservasi }}</span>
                            @if($res->status === 'ready')
                                <span class="bg-green-100 text-green-700 font-bold px-2 py-0.5 rounded">Siap Ambil</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 font-bold px-2 py-0.5 rounded">Menunggu Toko</span>
                            @endif
                        </div>
                        <p class="font-bold text-[#2C3E50]">{{ $res->product->nama_produk ?? '-' }} (x{{ $res->jumlah }})</p>
                        <p class="text-gray-500">{{ $res->store->nama_toko ?? '-' }} • <b class="text-[#E74C3C]">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</b></p>
                    </div>
                @empty
                    <div class="p-6 rounded-2xl bg-slate-50 text-center text-xs text-gray-500">
                        Belum ada reservasi aktif saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <a href="{{ route('konsumen.reservasi') }}" class="mt-4 w-full py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-[#2C3E50] font-bold text-xs text-center transition block">
            Kelola Semua Reservasi →
        </a>
    </section>

    <!-- CARD 3: WARUNG TERDEKAT TERVERIFIKASI (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Warung Terdekat</h3>
                    <p class="text-xs text-slate-400 font-medium">Mitra warung terverifikasi sekitar kos</p>
                </div>
                <span class="text-lg">📍</span>
            </div>

            <div class="space-y-2.5">
                @foreach($tokoTerdekat as $t)
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-[#2C3E50]">{{ $t->nama_toko }}</p>
                            <p class="text-gray-500">Radius {{ $t->jarak_meter }}m • ⭐ {{ $t->averageRating() }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-bold {{ $t->is_buka ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' }}">
                            {{ $t->is_buka ? '● Buka' : '● Tutup' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('konsumen.showcase') }}" class="mt-4 w-full py-3 rounded-full bg-[#2C3E50] hover:bg-slate-700 text-white font-bold text-xs text-center transition block">
            Buka Showcase & Peta Radius
        </a>
    </section>

    <!-- CARD 4: RIWAYAT RESERVASI TERAKHIR (COL-SPAN-7) -->
    <section class="card-bubble p-6 lg:col-span-7">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-extrabold text-[#2C3E50] text-base">Riwayat Reservasi Barang Terakhir</h3>
                <p class="text-xs text-slate-400 font-medium">Pantau status pengambilan barang di warung lokal</p>
            </div>
            <a href="{{ route('konsumen.reservasi') }}" class="text-xs font-bold text-[#E74C3C] hover:underline">Lihat Semua</a>
        </div>

        <div class="space-y-2.5">
            @forelse($riwayatReservasi as $item)
                <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="font-mono font-bold text-[#2C3E50]">{{ $item->kode_reservasi }}</span>
                        <span class="font-bold text-[#2C3E50] ml-2">{{ $item->product->nama_produk ?? '-' }}</span>
                        <p class="text-gray-500 mt-0.5">{{ $item->store->nama_toko ?? '-' }} • x{{ $item->jumlah }} • Rp {{ number_format($item->total_harga, 0, ',', '.') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full font-bold uppercase text-[10px]
                        {{ $item->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'ready' ? 'bg-blue-100 text-blue-700' : ($item->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-gray-200 text-gray-600')) }}">
                        {{ $item->status }}
                    </span>
                </div>
            @empty
                <p class="text-xs text-gray-500 py-4 text-center">Belum ada riwayat reservasi barang.</p>
            @endforelse
        </div>
    </section>

    <!-- CARD 5: ULASAN KOMUNITAS TERBARU (COL-SPAN-5) -->
    <section class="card-bubble p-6 lg:col-span-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Suara Komunitas</h3>
                    <p class="text-xs text-slate-400 font-medium">Validasi stok & rating warung terbaru</p>
                </div>
                <span class="text-lg">💬</span>
            </div>

            <div class="space-y-3 text-xs">
                @foreach($ulasanTerbaru as $rev)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <div class="flex items-center justify-between font-bold">
                            <span class="text-[#2C3E50]">{{ $rev->store->nama_toko ?? '-' }}</span>
                            <span class="text-amber-500">{{ str_repeat('★', $rev->rating) }} ({{ $rev->rating }}.0)</span>
                        </div>
                        <p class="text-gray-600 line-clamp-2">"{{ $rev->komentar }}"</p>
                        <p class="text-[11px] text-gray-400">Oleh {{ $rev->user->name ?? 'Mahasiswa' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('konsumen.ulasan') }}" class="mt-4 w-full py-3 rounded-full bg-[#E74C3C] hover:bg-red-700 text-white font-bold text-xs text-center transition block">
            Tulis Ulasan & Voting Stok
        </a>
    </section>

</div>
@endsection
