@extends('layouts.app')

@section('title', 'WarLok — Dashboard Administrator')

@section('content')
@php
    $totalTerdaftar = $stats['pending_total'] + $stats['approved_merchant'] + $stats['approved_konsumen'];
    $rasioVerifikasi = $totalTerdaftar > 0
        ? round((($stats['approved_merchant'] + $stats['approved_konsumen']) / $totalTerdaftar) * 100, 1)
        : 100;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

    <!-- CARD 1: KARTU INTEGRITAS SISTEM ADMIN (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Integritas Ekosistem</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Sistem Aktif</span>
            </div>

            <div class="rounded-3xl p-6 bg-gradient-to-br from-[#2C3E50] via-[#243342] to-[#1A252F] text-white shadow-lg relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest">Administrator Panel</p>
                        <p class="text-base font-extrabold tracking-tight">WarLok Governance</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-[#ff8a7e]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-slate-300 font-medium mb-1">Rasio Akun Terverifikasi</p>
                    <div class="text-2xl font-extrabold tracking-tight">{{ $rasioVerifikasi }}%</div>
                    <div class="text-xs text-slate-300/90 font-medium mt-0.5">
                        {{ $stats['approved_merchant'] }} Toko Aktif &bull; {{ $stats['approved_konsumen'] }} Konsumen Aktif
                    </div>
                </div>

                <div class="w-full bg-black/25 h-2 rounded-full overflow-hidden mb-4 p-0.5">
                    <div class="bg-[#E74C3C] h-full rounded-full" style="width: {{ max(8, $rasioVerifikasi) }}%"></div>
                </div>

                <div class="flex justify-between items-center text-[11px] font-semibold tracking-wider text-slate-300 pt-2 border-t border-white/10">
                    <span>ADMIN UTAMA</span>
                    <span>{{ $stats['total_produk'] }} SKU PRODUK</span>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Menunggu Verifikasi</p>
                <p class="text-xl font-extrabold text-[#2C3E50] mt-0.5">{{ $stats['pending_total'] }} Pendaftar</p>
            </div>
            <a href="{{ route('admin.verifikasi') }}" class="bg-[#FDEAEA] text-[#E74C3C] hover:bg-red-100 px-3.5 py-2 rounded-full text-xs font-bold transition">
                Tinjau Berkas
            </a>
        </div>
    </section>

    <!-- CARD 2: RINGKASAN METRIK EKOSISTEM (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <h3 class="font-extrabold text-[#2C3E50] text-base mb-1">Statistik Ekosistem WarLok</h3>
            <p class="text-xs text-slate-400 font-medium mb-5">Aktivitas lintas peran dalam sistem</p>

            <div class="grid grid-cols-2 gap-3">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Pending Toko</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending_merchant'] }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Pending Konsumen</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending_konsumen'] }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Total Reservasi</p>
                    <p class="text-2xl font-extrabold text-[#2C3E50] mt-1">{{ $stats['total_reservasi'] }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Ulasan & Laporan</p>
                    <p class="text-2xl font-extrabold text-[#E74C3C] mt-1">{{ $stats['total_ulasan'] }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Hold-stok aktif saat ini: <b class="text-[#2C3E50]">{{ $stats['reservasi_aktif'] }} tiket</b></span>
            <span class="text-emerald-600 font-bold">Realtime</span>
        </div>
    </section>

    <!-- CARD 3: ANTREAN VERIFIKASI CEPAT (COL-SPAN-4) -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-extrabold text-[#2C3E50] text-base">Antrean Verifikasi Akun</h3>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#FDEAEA] text-[#E74C3C]">
                    {{ $stats['pending_total'] }} Baru
                </span>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-4">Pendaftaran Merchant dan Konsumen terbaru</p>

            <div class="space-y-2.5">
                @forelse($pengajuanTerbaru as $p)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#2C3E50]">
                                {{ $p->role === 'merchant' ? ($p->store->nama_toko ?? $p->name) : $p->name }}
                            </span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $p->role === 'merchant' ? 'bg-[#2C3E50] text-white' : 'bg-indigo-100 text-indigo-700' }}">
                                {{ $p->role }}
                            </span>
                        </div>
                        <p class="text-gray-500 truncate">Berkas: {{ $p->store->nomor_legalitas ?? $p->no_identitas }}</p>
                        <div class="flex gap-2">
                            <form action="{{ route('admin.verifikasi.approve', $p) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full py-1.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg cursor-pointer">
                                    Setujui
                                </button>
                            </form>
                            <form action="{{ route('admin.verifikasi.reject', $p) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full py-1.5 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-lg cursor-pointer">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 rounded-2xl bg-slate-50 text-center text-xs text-gray-500">
                        Seluruh pendaftaran akun telah selesai diverifikasi.
                    </div>
                @endforelse
            </div>
        </div>

        <a href="{{ route('admin.verifikasi') }}" class="mt-4 w-full py-3 rounded-full bg-[#2C3E50] hover:bg-slate-700 text-white font-bold text-xs text-center transition block">
            Buka Panel Verifikasi Lengkap
        </a>
    </section>

    <!-- CARD 4: DAFTAR MITRA TOKO TERDAFTAR (COL-SPAN-7) -->
    <section class="card-bubble p-6 lg:col-span-7">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-extrabold text-[#2C3E50] text-base">Daftar Toko Kelontong Terdaftar</h3>
                <p class="text-xs text-slate-400 font-medium">Status verifikasi dan titik lokasi mitra warung</p>
            </div>
            <a href="{{ route('admin.verifikasi', ['role' => 'merchant']) }}" class="text-xs font-bold text-[#E74C3C] hover:underline">Kelola Toko</a>
        </div>

        <div class="space-y-2.5">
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
                            <p class="text-gray-500">Pemilik: {{ $toko->user->name ?? '-' }} &bull; Radius {{ $toko->jarak_meter }}m</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full font-bold text-[11px] {{ ($toko->user->status_verifikasi ?? '') === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ ($toko->user->status_verifikasi ?? '') === 'approved' ? 'Terverifikasi Aktif' : 'Menunggu Verifikasi' }}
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

        <div class="space-y-3 text-xs">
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
