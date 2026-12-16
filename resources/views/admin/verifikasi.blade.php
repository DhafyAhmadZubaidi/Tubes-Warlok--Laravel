@extends('layouts.app')

@section('title', 'WarLok — Panel Admin Verifikasi Akun & Toko')

@section('content')
<section class="space-y-6">

    <!-- Header Fitur Mengacu pada autentikasi.html -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[11px] font-bold uppercase tracking-wider">Panel Administrator</span>
            <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-2">Verifikasi & Persetujuan Pendaftaran Akun</h2>
            <p class="text-sm text-gray-500">Daftar pengajuan pendaftaran Merchant (toko fisik baru) dan Konsumen yang menunggu verifikasi berkas serta titik lokasi.</p>
        </div>
        <div class="bg-[#2C3E50] text-white px-4 py-3 rounded-xl text-xs font-bold shrink-0 inline-flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#ff8a7e]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>Menunggu Verifikasi:</span>
            <span class="bg-[#E74C3C] text-white px-2 py-0.5 rounded">{{ $stats['pending_total'] }} Akun</span>
        </div>
    </div>

    <!-- Ringkasan Statistik Verifikasi -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Pending Merchant</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending_merchant'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Pengajuan toko fisik</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Pending Konsumen</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending_konsumen'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Pendaftar mahasiswa</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Merchant Aktif</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved_merchant'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Toko terverifikasi</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Konsumen Aktif</p>
            <p class="text-2xl font-extrabold text-[#2C3E50] mt-1">{{ $stats['approved_konsumen'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Pengguna terverifikasi</p>
        </div>
    </div>

    <!-- Filter Role & Status -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-bold text-gray-400 uppercase mr-1">Filter Peran:</span>
            <a href="{{ route('admin.verifikasi', ['role' => 'all', 'status' => $filterStatus]) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ $filterRole === 'all' ? 'bg-[#2C3E50] text-white' : 'bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200' }}">
                Semua ({{ $stats['pending_total'] }} Pending)
            </a>
            <a href="{{ route('admin.verifikasi', ['role' => 'merchant', 'status' => $filterStatus]) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ $filterRole === 'merchant' ? 'bg-[#E74C3C] text-white' : 'bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200' }}">
                Merchant (Toko)
            </a>
            <a href="{{ route('admin.verifikasi', ['role' => 'konsumen', 'status' => $filterStatus]) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ $filterRole === 'konsumen' ? 'bg-[#E74C3C] text-white' : 'bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200' }}">
                Konsumen
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="font-bold text-gray-400 uppercase mr-1">Status:</span>
            @foreach(['all' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
                <a href="{{ route('admin.verifikasi', ['role' => $filterRole, 'status' => $key]) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold transition {{ $filterStatus === $key ? 'bg-[#2C3E50] text-white' : 'bg-[#F5F5F5] text-gray-600 hover:bg-gray-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Daftar Pengajuan & Akun Pengguna -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
        <h3 class="text-base font-extrabold text-[#2C3E50]">Daftar Pendaftaran Akun Merchant & Konsumen</h3>

        @forelse($users as $u)
            <div class="p-4 rounded-xl border {{ $u->status_verifikasi === 'pending' ? 'bg-amber-50/50 border-amber-200' : 'bg-[#F5F5F5] border-gray-200' }} flex flex-col lg:flex-row lg:items-center justify-between gap-4 text-xs">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($u->role === 'merchant')
                            <span class="px-2.5 py-0.5 rounded bg-[#2C3E50] text-white font-bold uppercase text-[10px]">MERCHANT</span>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $u->store->nama_toko ?? 'Toko ' . $u->name }}</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded bg-indigo-600 text-white font-bold uppercase text-[10px]">KONSUMEN</span>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $u->name }}</span>
                        @endif

                        @if($u->status_verifikasi === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 font-bold px-2.5 py-0.5 rounded">Menunggu Verifikasi</span>
                        @elseif($u->status_verifikasi === 'approved')
                            <span class="bg-green-100 text-green-700 font-bold px-2.5 py-0.5 rounded">Terverifikasi Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-700 font-bold px-2.5 py-0.5 rounded">Pengajuan Ditolak</span>
                        @endif
                    </div>

                    <p class="text-gray-700">
                        Pemilik / Nama: <b>{{ $u->name }}</b> &bull;
                        Username: <code class="bg-white px-1.5 py-0.5 rounded border border-gray-200 font-bold">{{ $u->username }}</code> &bull;
                        Email: {{ $u->email }}
                    </p>

                    @if($u->role === 'merchant')
                        <p class="text-gray-600 flex flex-wrap items-center gap-1.5">
                            <span>Berkas Legalitas: <b>{{ $u->store->nomor_legalitas ?? $u->no_identitas }}</b></span>
                            <span>&bull;</span>
                            <span class="inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-[#E74C3C]">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span>Koordinat: {{ $u->store->alamat_koordinat ?? $u->alamat }}</span>
                            </span>
                            @if($u->store)
                                <span>(Radius {{ $u->store->jarak_meter }}m dari Kampus)</span>
                            @endif
                        </p>
                    @else
                        <p class="text-gray-600">
                            Nomor Identitas (NIM/KTP): <b>{{ $u->no_identitas ?? '-' }}</b> &bull;
                            Alamat Kos: {{ $u->alamat ?? '-' }}
                        </p>
                    @endif

                    @if($u->catatan_verifikasi)
                        <p class="text-[11px] text-gray-500 italic">Catatan: {{ $u->catatan_verifikasi }}</p>
                    @endif
                </div>

                <!-- Tombol Aksi Verifikasi Admin (SVG Icons) -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if($u->status_verifikasi !== 'approved')
                        <form action="{{ route('admin.verifikasi.approve', $u) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3.5 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition cursor-pointer shadow-sm inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span>Setujui & Aktifkan</span>
                            </button>
                        </form>
                    @endif

                    @if($u->status_verifikasi !== 'rejected')
                        <form action="{{ route('admin.verifikasi.reject', $u) }}" method="POST" onsubmit="return confirm('Tolak pengajuan akun {{ $u->name }}?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="catatan" value="Berkas identitas atau titik lokasi belum sesuai ketentuan WarLok.">
                            <button type="submit" class="px-3.5 py-2 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-lg transition cursor-pointer shadow-sm inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                                <span>Tolak Pengajuan</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-gray-500 bg-[#F5F5F5] rounded-xl text-xs">
                Tidak ada data akun pada filter ini.
            </div>
        @endforelse
    </div>

</section>
@endsection
