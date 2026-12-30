@extends('layouts.app')

@section('title', 'WarLok — Kelola Akun & Pengaturan User Role')

@section('content')
<section class="space-y-6">

    <!-- Header Panel Admin: Kelola Akun & Pengaturan User Role (Poin 7) -->
    <div class="wl-vt-header bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[11px] font-bold uppercase tracking-wider">Manajemen Pengguna</span>
            <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-2">Kelola Akun & Pengaturan User Role</h2>
            <p class="text-sm text-gray-500">Pendaftaran akun Konsumen & Merchant kini langsung aktif otomatis. Administrator dapat mengelola atau mengubah peran pengguna terdaftar di sini.</p>
        </div>
        <div class="bg-[#2C3E50] text-white px-4 py-3 rounded-xl text-xs font-bold shrink-0 inline-flex items-center gap-2">
            <span>Total Pengguna:</span>
            <span data-roll class="bg-[#E74C3C] text-white px-2 py-0.5 rounded">{{ $stats['total_akun'] }} Akun</span>
        </div>
    </div>

    <!-- Ringkasan Statistik Pengguna -->
    <div data-stagger class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div data-spotlight class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Merchant Terdaftar</p>
            <p data-roll class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved_merchant'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Mitra warung aktif</p>
        </div>
        <div data-spotlight class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Konsumen Terdaftar</p>
            <p data-roll class="text-2xl font-extrabold text-[#2C3E50] mt-1">{{ $stats['approved_konsumen'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Mahasiswa & pembeli sekitar</p>
        </div>
        <div data-spotlight class="bg-white p-5 rounded-2xl border border-gray-200">
            <p class="text-xs text-gray-400 font-bold uppercase">Akun Dinonaktifkan</p>
            <p data-roll class="text-2xl font-extrabold text-[#E74C3C] mt-1">{{ $stats['rejected_total'] }}</p>
            <p class="text-[11px] text-gray-500 mt-0.5">Moderasi sistem</p>
        </div>
    </div>

    <!-- Filter Peran -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-bold text-gray-400 uppercase mr-1">Filter Peran:</span>
            <a href="{{ route('admin.verifikasi', ['role' => 'all', 'status' => $filterStatus]) }}"
               class="px-3 py-1.5 rounded-lg font-bold transition {{ $filterRole === 'all' ? 'bg-[#2C3E50] text-white' : 'bg-[#F5F5F5] text-[#2C3E50] hover:bg-gray-200' }}">
                Semua Akun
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
            @foreach(['all' => 'Semua', 'approved' => 'Aktif', 'rejected' => 'Nonaktif'] as $key => $label)
                <a href="{{ route('admin.verifikasi', ['role' => $filterRole, 'status' => $key]) }}"
                   class="px-3 py-1.5 rounded-lg font-semibold transition {{ $filterStatus === $key ? 'bg-[#2C3E50] text-white' : 'bg-[#F5F5F5] text-gray-600 hover:bg-gray-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Daftar Akun Pengguna & Form Edit User Role (Dengan 2-Verification) -->
    <div data-stagger class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
        <h3 class="text-base font-extrabold text-[#2C3E50]">Daftar Akun Terdaftar & Pengaturan Role</h3>

        @forelse($users as $u)
            <div class="p-4 rounded-xl border bg-[#F5F5F5] border-gray-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4 text-xs">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($u->role === 'merchant')
                            <span class="px-2.5 py-0.5 rounded bg-[#2C3E50] text-white font-bold uppercase text-[10px]">MERCHANT</span>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $u->store->nama_toko ?? ('Warung ' . $u->name) }}</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded bg-indigo-600 text-white font-bold uppercase text-[10px]">KONSUMEN</span>
                            <span class="font-extrabold text-sm text-[#2C3E50]">{{ $u->name }}</span>
                        @endif

                        @if($u->status_verifikasi === 'approved')
                            <span class="bg-green-100 text-green-700 font-bold px-2.5 py-0.5 rounded">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-700 font-bold px-2.5 py-0.5 rounded">Nonaktif</span>
                        @endif
                    </div>

                    <p class="text-gray-700">
                        Nama: <b>{{ $u->name }}</b> &bull;
                        Username: <code class="bg-white px-1.5 py-0.5 rounded border border-gray-200 font-bold">{{ $u->username }}</code> &bull;
                        Email: {{ $u->email }}
                    </p>

                    <p class="text-gray-600">
                        Identitas / Legalitas: <b>{{ $u->store->nomor_legalitas ?? ($u->no_identitas ?? '-') }}</b> &bull;
                        Alamat: {{ $u->store->alamat_koordinat ?? ($u->alamat ?? '-') }}
                        @if($u->store)
                            &bull; Jam Kerja: <b>{{ $u->store->jamKerjaLabel() }}</b>
                        @endif
                    </p>
                </div>

                <!-- Kontrol Ubah Role & Status Akun dengan 2-Verification -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <form action="{{ route('admin.users.role', $u) }}" method="POST" class="inline-flex items-center gap-2"
                          data-verify-title="Verifikasi Perubahan User Role"
                          data-verify-message="Anda akan mengubah peran akun {{ $u->name }} ({{ '@' . $u->username }}). Pastikan perubahan role sudah benar."
                          data-verify-button="Ya, Ubah Role Pengguna">
                        @csrf
                        @method('PATCH')
                        <select name="role" class="p-2 bg-white border border-gray-300 rounded-lg font-bold text-[#2C3E50]">
                            <option value="konsumen" {{ $u->role === 'konsumen' ? 'selected' : '' }}>Role: Konsumen</option>
                            <option value="merchant" {{ $u->role === 'merchant' ? 'selected' : '' }}>Role: Merchant</option>
                        </select>
                        <button type="submit" class="px-3.5 py-2 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-lg transition cursor-pointer">
                            Simpan Role
                        </button>
                    </form>

                    @if($u->status_verifikasi === 'approved')
                        <form action="{{ route('admin.verifikasi.reject', $u) }}" method="POST"
                              data-verify-title="Konfirmasi Nonaktifkan Akun"
                              data-verify-message="Akun {{ $u->name }} tidak akan bisa masuk sementara hingga diaktifkan kembali."
                              data-verify-button="Ya, Nonaktifkan">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-2 bg-red-100 hover:bg-red-200 text-[#E74C3C] font-bold rounded-lg transition cursor-pointer">
                                Nonaktifkan
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.verifikasi.approve', $u) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition cursor-pointer">
                                Aktifkan Kembali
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
