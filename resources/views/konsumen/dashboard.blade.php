@extends('layouts.app')

@section('title', 'WarLok — Dashboard Konsumen')

@section('content')
<div data-stagger class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

    <!-- CARD 1: KARTU DIGITAL KONSUMEN (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Kartu Konsumen WarLok</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Terverifikasi</span>
            </div>

            <div data-tilt-card class="wl-vt-hero rounded-3xl p-6 bg-gradient-to-br from-[#2C3E50] via-[#243342] to-[#1A252F] text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest">Digital Member Card</p>
                        <p class="text-base font-extrabold tracking-tight">{{ $user->name }}</p>
                    </div>
                    <div class="flex items-center gap-1.5 opacity-90">
                        <div class="w-8 h-6 rounded-md bg-amber-300/85 border border-amber-200/50 flex items-center justify-center">
                            <div class="w-4 h-3 border border-amber-900/40 rounded-sm"></div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-slate-300 font-medium mb-1">Total Transaksi Reservasi Selesai</p>
                    <div data-roll class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($totalBelanjaSelesai, 0, ',', '.') }}</div>
                    <div class="text-xs text-slate-300/90 font-medium mt-1 truncate">{{ $user->alamat ?? 'Sekitar Kampus' }}</div>
                </div>

                <div class="flex justify-between items-center text-[11px] font-semibold tracking-wider text-slate-300 pt-2 border-t border-white/10">
                    <span>{{ strtoupper($user->username) }}</span>
                    <span>{{ $user->no_identitas ?? 'KONSUMEN' }}</span>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2.5">
            <a href="{{ route('konsumen.showcase') }}" data-magnetic class="py-2.5 px-3 rounded-full bg-[#E74C3C] hover:bg-red-700 text-white font-bold text-xs text-center transition inline-flex items-center justify-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <span>Cari Barang</span>
            </a>
            <a href="{{ route('konsumen.reservasi') }}" data-magnetic class="py-2.5 px-3 rounded-full bg-[#2C3E50] hover:bg-slate-700 text-white font-bold text-xs text-center transition inline-flex items-center justify-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-3.5 h-3.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
                <span>Hold Stok</span>
            </a>
        </div>
    </section>

    <!-- CARD 2: ANTREAN RESERVASI AKTIF SAYA (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-extrabold text-[#2C3E50] text-base">Reservasi Aktif Saya</h3>
                <span data-roll class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C]">
                    {{ $reservasiAktif->count() }} Tiket
                </span>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-4">Barang yang sedang dikunci & menunggu diambil di warung</p>

            <div data-stagger class="space-y-2.5">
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
                        <p class="text-gray-500">{{ $res->store->nama_toko ?? '-' }} &bull; <b class="text-[#E74C3C]">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</b></p>
                    </div>
                @empty
                    <div class="p-6 rounded-2xl bg-slate-50 text-center text-xs text-gray-500">
                        Belum ada reservasi aktif saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <a href="{{ route('konsumen.reservasi') }}" class="mt-4 w-full py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-[#2C3E50] font-bold text-xs text-center transition block">
            Kelola Semua Reservasi
        </a>
    </section>

    <!-- CARD 3: WARUNG TERDEKAT TERVERIFIKASI (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Warung Terdekat</h3>
                    <p class="text-xs text-slate-400 font-medium">Mitra warung terverifikasi sekitar kos</p>
                </div>
                <span class="w-8 h-8 rounded-full bg-slate-100 text-[#2C3E50] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </span>
            </div>

            <div data-stagger class="space-y-2.5">
                @foreach($tokoTerdekat as $t)
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-[#2C3E50]">{{ $t->nama_toko }}</p>
                            <p class="text-gray-500 flex flex-wrap items-center gap-1.5 mt-0.5">
                                <span>{{ $t->jamKerjaLabel() }}</span>
                                <span>&bull;</span>
                                <span class="inline-flex items-center gap-0.5 text-amber-600 font-semibold">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
                                        <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $t->averageRating() !== null ? number_format($t->averageRating(), 1) : 'Baru' }}</span>
                                </span>
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-bold {{ $t->isOperatingNow() ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $t->isOperatingNow() ? 'bg-emerald-600' : 'bg-red-500' }}"></span>
                            <span>{{ $t->isOperatingNow() ? 'Buka' : 'Tutup' }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('konsumen.showcase') }}" data-magnetic class="mt-4 w-full py-3 rounded-full bg-[#2C3E50] hover:bg-slate-700 text-white font-bold text-xs text-center transition block">
            Buka Showcase & Peta Radius
        </a>
    </section>

    <!-- CARD 4: RIWAYAT RESERVASI TERAKHIR (COL-SPAN-7) -->
    <section class="card-bubble p-6 lg:col-span-7 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-extrabold text-[#2C3E50] text-base">Riwayat Reservasi Barang Terakhir</h3>
                <p class="text-xs text-slate-400 font-medium">Pantau status pengambilan barang di warung lokal</p>
            </div>
            <a href="{{ route('konsumen.reservasi') }}" class="text-xs font-bold text-[#E74C3C] hover:underline flex items-center gap-1">
                <span>Lihat Semua</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </a>
        </div>

        <div data-stagger class="space-y-2.5">
            @forelse($riwayatReservasi as $item)
                <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="font-mono font-bold text-[#2C3E50]">{{ $item->kode_reservasi }}</span>
                        <span class="font-bold text-[#2C3E50] ml-2">{{ $item->product->nama_produk ?? '-' }}</span>
                        <p class="text-gray-500 mt-0.5">{{ $item->store->nama_toko ?? '-' }} &bull; x{{ $item->jumlah }} &bull; Rp {{ number_format($item->total_harga, 0, ',', '.') }}</p>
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
    <section class="card-bubble p-6 lg:col-span-5 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Suara Komunitas</h3>
                    <p class="text-xs text-slate-400 font-medium">Validasi stok & rating warung terbaru</p>
                </div>
                <span class="w-8 h-8 rounded-full bg-[#fdecea] text-[#E74C3C] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                </span>
            </div>

            <div data-stagger class="space-y-3 text-xs">
                @foreach($ulasanTerbaru as $rev)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                        <div class="flex items-center justify-between font-bold">
                            <span class="text-[#2C3E50]">{{ $rev->store->nama_toko ?? '-' }}</span>
                            <span class="inline-flex items-center gap-1 text-amber-500">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5">
                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                </svg>
                                <span>{{ $rev->rating }}.0</span>
                            </span>
                        </div>
                        <p class="text-gray-600 line-clamp-2">"{{ $rev->komentar }}"</p>
                        <p class="text-[11px] text-gray-400">Oleh {{ $rev->user->name ?? 'Mahasiswa' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('konsumen.ulasan') }}" data-magnetic class="mt-4 w-full py-3 rounded-full bg-[#E74C3C] hover:bg-red-700 text-white font-bold text-xs text-center transition block">
            Tulis Ulasan & Voting Stok
        </a>
    </section>

</div>
@endsection
