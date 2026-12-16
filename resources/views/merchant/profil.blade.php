@extends('layouts.app')

@section('title', 'WarLok — Profil & Verifikasi Toko')

@section('content')
<section class="space-y-6">

    <!-- Header Mengacu pada autentikasi.html -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200">
        <h2 class="text-2xl font-extrabold text-[#2C3E50]">Profil Pemilik, Titik Koordinat & Legalitas Toko</h2>
        <p class="text-sm text-gray-500">Kelola data identitas pemilik warung, nama toko fisik, alamat koordinat geolokasi, serta berkas legalitas usaha (NIB / KTP).</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">

        <!-- Form Pengelolaan Profil & Data Toko -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Form Pengelolaan Profil & Data Toko Fisik</h3>

            <form action="{{ route('merchant.profil.update') }}" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Nama Pengguna / Pemilik</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Nama Toko Fisik</label>
                        <input type="text" name="nama_toko" value="{{ old('nama_toko', $store->nama_toko) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                    </div>
                </div>

                <div>
                    <label class="block font-bold mb-1">Email Akun Merchant</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Alamat Lengkap & Koordinat Lokasi (Geolokasi)</label>
                    <input type="text" name="alamat_koordinat" value="{{ old('alamat_koordinat', $store->alamat_koordinat) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Nomor Berkas Legalitas (KTP / NIB / Surat Usaha)</label>
                    <input type="text" name="nomor_legalitas" value="{{ old('nomor_legalitas', $store->nomor_legalitas) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Radius dari Kampus (Meter)</label>
                        <input type="number" name="jarak_meter" value="{{ old('jarak_meter', $store->jarak_meter) }}" min="10" max="10000" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Target Omzet Bulanan (Rp)</label>
                        <input type="number" name="target_bulanan" value="{{ old('target_bulanan', $store->target_bulanan) }}" min="100000" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                    </div>
                </div>

                <button type="submit" class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition">
                    Simpan Pembaruan Profil Toko
                </button>
            </form>
        </div>

        <!-- Panel Status Verifikasi & Operasional Toko -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Status Verifikasi & Operasional Toko</h3>
            <p class="text-gray-500">Informasi status persetujuan toko Anda di dalam ekosistem WarLok.</p>

            <div class="p-5 bg-[#F5F5F5] rounded-2xl space-y-3 border border-gray-200/80">
                <div class="flex justify-between items-center">
                    <span class="font-extrabold text-sm text-[#2C3E50]">{{ $store->nama_toko }}</span>
                    <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 font-bold px-2.5 py-1 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Terverifikasi Aktif</span>
                    </span>
                </div>

                <p class="text-gray-700">Pemilik: <b>{{ $user->name }}</b> &bull; Username: <b>{{ $user->username }}</b></p>
                <p class="text-gray-600">Berkas Legalitas: <b>{{ $store->nomor_legalitas }}</b></p>
                <p class="text-gray-600">Lokasi: {{ $store->alamat_koordinat }} (Radius {{ $store->jarak_meter }}m dari Kampus)</p>

                <div class="pt-3 border-t border-gray-200 flex items-center justify-between">
                    <span class="font-bold text-[#2C3E50]">Status Buka di Showcase:</span>
                    <form action="{{ route('merchant.toko.toggle') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3.5 py-1.5 rounded-lg font-bold text-white cursor-pointer transition {{ $store->is_buka ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-[#E74C3C] hover:bg-red-700' }}">
                            {{ $store->is_buka ? 'Sedang Buka (Ubah ke Tutup)' : 'Sedang Tutup (Ubah ke Buka)' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</section>
@endsection
