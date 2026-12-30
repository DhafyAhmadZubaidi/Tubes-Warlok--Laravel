@extends('layouts.app')

@section('title', 'WarLok — Dashboard Administrator')

@section('content')
<div data-stagger class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

    <!-- CARD 1: KARTU MANAJEMEN EKOSISTEM ADMIN (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Integritas Ekosistem</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Auto-Aktif</span>
            </div>

            <div data-tilt-card class="wl-vt-hero rounded-3xl p-6 bg-gradient-to-br from-[#2C3E50] via-[#243342] to-[#1A252F] text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest">Administrator Panel</p>
                        <p class="text-base font-extrabold tracking-tight">WarLok Governance</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-[#ff8a7e]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-slate-300 font-medium mb-1">Total Pengguna Terdaftar</p>
                    <div data-roll class="text-2xl font-extrabold tracking-tight">{{ $stats['total_user'] }} Akun</div>
                    <div class="text-xs text-slate-300/90 font-medium mt-0.5">
                        <span data-roll>{{ $stats['approved_merchant'] }}</span> Merchant &bull; <span data-roll>{{ $stats['approved_konsumen'] }}</span> Konsumen
                    </div>
                </div>

                <div class="flex justify-between items-center text-[11px] font-semibold tracking-wider text-slate-300 pt-2 border-t border-white/10">
                    <span>ADMIN UTAMA</span>
                    <span data-roll>{{ $stats['total_produk'] }} SKU PRODUK</span>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Manajemen Peran</p>
                <p class="text-sm font-extrabold text-[#2C3E50] mt-0.5">Konsumen & Merchant</p>
            </div>
            <a href="{{ route('admin.verifikasi') }}" data-magnetic class="bg-[#FDEAEA] text-[#E74C3C] hover:bg-red-100 px-3.5 py-2 rounded-full text-xs font-bold transition">
                Kelola Role User
            </a>
        </div>
    </section>

    <!-- CARD 2: RINGKASAN METRIK EKOSISTEM (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <h3 class="font-extrabold text-[#2C3E50] text-base mb-1">Statistik Ekosistem WarLok</h3>
            <p class="text-xs text-slate-400 font-medium mb-5">Ringkasan aktivitas lintas peran dalam sistem</p>

            <div data-stagger class="grid grid-cols-2 gap-3">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Merchant Aktif</p>
                    <p data-roll class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved_merchant'] }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Konsumen Aktif</p>
                    <p data-roll class="text-2xl font-extrabold text-[#2C3E50] mt-1">{{ $stats['approved_konsumen'] }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Total Reservasi</p>
                    <p data-roll class="text-2xl font-extrabold text-[#2C3E50] mt-1">{{ $stats['total_reservasi'] }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Ulasan Masuk</p>
                    <p data-roll class="text-2xl font-extrabold text-[#E74C3C] mt-1">{{ $stats['total_ulasan'] }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Hold-stok aktif saat ini: <b data-roll class="text-[#2C3E50]">{{ $stats['reservasi_aktif'] }} tiket</b></span>
            <span class="text-emerald-600 font-bold">Realtime</span>
        </div>
    </section>

    <!-- CARD 3: PENGGUNA TERDAFTAR TERBARU (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-extrabold text-[#2C3E50] text-base">Akun Terdaftar Terbaru</h3>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">
                    Langsung Aktif
                </span>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-4">Pendaftaran baru tidak lagi tertahan verifikasi</p>

            <div data-stagger class="space-y-2.5">
                @forelse($penggunaTerbaru as $p)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-bold text-[#2C3E50] truncate">
                                {{ $p->role === 'merchant' ? ($p->store->nama_toko ?? $p->name) : $p->name }}
                            </p>
                            <p class="text-gray-500 truncate">{{ '@' . $p->username }}</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 {{ $p->role === 'merchant' ? 'bg-[#2C3E50] text-white' : 'bg-indigo-100 text-indigo-700' }}">
                            {{ $p->role }}
                        </span>
                    </div>
                @empty
                    <div class="p-6 rounded-2xl bg-slate-50 text-center text-xs text-gray-500">
                        Belum ada pengguna terdaftar.
                    </div>
                @endforelse
            </div>
        </div>

        <a href="{{ route('admin.verifikasi') }}" data-magnetic class="mt-4 w-full py-3 rounded-full bg-[#2C3E50] hover:bg-slate-700 text-white font-bold text-xs text-center transition block">
            Kelola Semua Pengguna & Role
        </a>
    </section>

    <!-- CARD 4: DAFTAR MITRA TOKO TERDAFTAR (COL-SPAN-7) -->
    <section class="card-bubble p-6 lg:col-span-7">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-extrabold text-[#2C3E50] text-base">Daftar Toko Kelontong & Jam Operasional</h3>
                <p class="text-xs text-slate-400 font-medium">Titik lokasi dan jam kerja mitra warung aktif</p>
            </div>
            <a href="{{ route('admin.verifikasi', ['role' => 'merchant']) }}" class="text-xs font-bold text-[#E74C3C] hover:underline">Lihat Merchant</a>
        </div>

        <div data-stagger class="space-y-2.5">
            @foreach($tokoTerdaftar as $toko)
                <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-slate-200 text-[#2C3E50] flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-[#2C3E50]">{{ $toko->nama_toko }}</p>
                            <p class="text-gray-500">Pemilik: {{ $toko->user->name ?? '-' }} &bull; Jam Kerja: {{ $toko->jamKerjaLabel() }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full font-bold text-[11px] {{ $toko->isOperatingNow() ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                        {{ $toko->isOperatingNow() ? 'Beroperasi' : 'Tutup' }}
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- CARD 5: PEMANTAUAN LAPORAN KOMUNITAS (COL-SPAN-5) -->
    <section class="card-bubble p-6 lg:col-span-5">
        <div class="mb-4">
            <h3 class="font-extrabold text-[#2C3E50] text-base">Pemantauan Laporan Akurasi</h3>
            <p class="text-xs text-slate-400 font-medium">Ulasan terbaru konsumen terhadap mitra toko</p>
        </div>

        <div data-stagger class="space-y-3 text-xs">
            @foreach($ulasanLaporan as $ul)
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-[#2C3E50]">{{ $ul->store->nama_toko ?? '-' }}</span>
                        <span class="text-amber-600">Rating {{ $ul->rating }}.0 / 5.0</span>
                    </div>
                    <p class="text-[11px] font-semibold {{ str_contains($ul->status_akurasi, 'Akurat Sesuai') ? 'text-emerald-700' : 'text-[#E74C3C]' }}">
                        {{ $ul->status_akurasi }}
                    </p>
                    <p class="text-gray-600">"{{ $ul->komentar }}"</p>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
