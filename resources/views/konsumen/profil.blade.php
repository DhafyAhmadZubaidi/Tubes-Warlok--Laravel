@extends('layouts.app')

@section('title', 'WarLok — Profil & Lokasi Konsumen')

@section('content')
<section class="space-y-6">

    <!-- Header Mengacu pada autentikasi.html -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200">
        <h2 class="text-2xl font-extrabold text-[#2C3E50]">Profil Konsumen & Alamat Lokasi Kos</h2>
        <p class="text-sm text-gray-500">Kelola data identitas mahasiswa/pembeli serta titik lokasi kos sebagai acuan pencarian radius toko terdekat.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">

        <!-- Form Update Profil Konsumen -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Form Pembaruan Profil Konsumen</h3>

            <form action="{{ route('konsumen.profil.update') }}" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-bold mb-1">Nama Lengkap Konsumen</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Alamat Kos / Titik Lokasi Sekitar Kampus</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Nomor Identitas (NIM / KTP)</label>
                    <input type="text" name="no_identitas" value="{{ old('no_identitas', $user->no_identitas) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none" />
                </div>

                <button type="submit" class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition">
                    Simpan Profil Konsumen
                </button>
            </form>
        </div>

        <!-- Ringkasan Status Akun Konsumen -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Status Verifikasi Akun</h3>
            <p class="text-gray-500">Akun konsumen yang telah terverifikasi dapat melakukan reservasi hold-stok dan memberikan voting akurasi stok komunitas.</p>

            <div class="p-5 bg-[#F5F5F5] rounded-2xl space-y-2.5 border border-gray-200/80">
                <div class="flex justify-between items-center">
                    <span class="font-extrabold text-sm text-[#2C3E50]">{{ $user->name }}</span>
                    <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 font-bold px-2.5 py-1 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Terverifikasi Aktif</span>
                    </span>
                </div>
                <p class="text-gray-700">Username: <b>{{ $user->username }}</b> &bull; Peran: <b class="uppercase">{{ $user->role }}</b></p>
                <p class="text-gray-600">Nomor Identitas: <b>{{ $user->no_identitas ?? '-' }}</b></p>
                <p class="text-gray-600">Alamat Kos: {{ $user->alamat ?? '-' }}</p>
            </div>
        </div>

    </div>

</section>
@endsection
