@extends('layouts.app')

@section('title', 'WarLok — Profil, Identitas & Role Akun Merchant')

@section('content')
<section class="space-y-6">

    <!-- Header Profil & Pengaturan Role (Poin 7 & 8) -->
    <div class="wl-vt-header bg-white p-6 rounded-2xl border border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[10px] font-extrabold uppercase tracking-wider">Pengaturan Akun</span>
            <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-1.5">Profil, Identitas & Pengaturan Peran Akun</h2>
            <p class="text-sm text-gray-500">Kelola foto profil, data identitas pemilik warung, keamanan kata sandi, serta pengalihan peran pengguna (Merchant / Konsumen).</p>
        </div>
        <a href="{{ route('merchant.inventaris') }}" class="px-4 py-2.5 bg-[#2C3E50] hover:bg-slate-700 text-white text-xs font-bold rounded-xl shrink-0 transition">
            Buka Kelola Toko
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">

        <!-- Form Pengaturan Akun & Role (Col-Span-7) -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-gray-200">
            <h3 class="text-base font-extrabold text-[#2C3E50] mb-4">Form Pengaturan Profil & User Role</h3>

            <form action="{{ route('merchant.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4"
                  data-verify-title="Verifikasi Perubahan Pengaturan Akun"
                  data-verify-message="Pastikan perubahan profil, identitas, atau peran akun (User Role) yang Anda pilih sudah benar."
                  data-verify-button="Ya, Simpan Pengaturan Akun">
                @csrf
                @method('PUT')

                <!-- Poin 7: Edit Setting User Role -->
                <div class="p-4 rounded-xl bg-[#fdecea]/50 border border-[#E74C3C]/25 space-y-1.5">
                    <label class="block font-extrabold text-[#2C3E50]">Peran Pengguna Aktif (User Role)</label>
                    <select name="role" class="w-full p-2.5 bg-white border border-gray-300 rounded-xl font-bold text-[#2C3E50] focus:border-[#E74C3C] focus:outline-none">
                        <option value="merchant" selected>Merchant (Pemilik Warung / Toko Lokal)</option>
                        <option value="konsumen">Beralih menjadi Konsumen (Pembeli / Mahasiswa)</option>
                    </select>
                    <p class="text-[11px] text-gray-500">Anda dapat beralih peran kapan saja tanpa perlu menunggu verifikasi Admin.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold mb-1">Nama Lengkap Pemilik</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Email Akun</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold mb-1">Nomor Legalitas (NIB / KTP)</label>
                        <input type="text" name="nomor_legalitas" value="{{ old('nomor_legalitas', $store->nomor_legalitas) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Password Saat Ini <span class="text-gray-400 font-normal">(wajib jika ganti email/password)</span></label>
                        <input type="password" name="current_password" placeholder="Masukkan password saat ini"
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold mb-1">Password Baru (Opsional, min. 8 karakter)</label>
                        <input type="password" name="password_baru" placeholder="Kosongkan jika tidak diganti"
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation" placeholder="Ulangi password baru"
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                </div>

                <div>
                    <label class="block font-bold mb-1">Alamat Domisili / Lokasi Warung</label>
                    <input type="text" name="alamat_koordinat" value="{{ old('alamat_koordinat', $store->alamat_koordinat) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <!-- Foto Profil: Upload JPG atau Link URL -->
                <div class="p-4 rounded-xl bg-[#F5F5F5] border border-gray-200 space-y-2.5">
                    <label class="block font-bold text-[#2C3E50]">Foto Profil Akun (Upload JPG/PNG atau Link URL)</label>
                    <input type="file" name="foto_profil_file" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full text-[11px] file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-[#2C3E50] file:text-white cursor-pointer" />
                    <input type="url" name="foto_profil_url" value="{{ str_starts_with((string) $user->foto_profil, 'http') ? $user->foto_profil : '' }}"
                           placeholder="Atau tempel link URL foto profil (https://...)"
                           class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <button type="submit" data-magnetic class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition shadow-sm">
                    Simpan Pengaturan Profil & Role
                </button>
            </form>
        </div>

        <!-- Ringkasan Kartu Akun & Toko (Col-Span-5) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Ringkasan Identitas & Toko</h3>

            <div class="flex items-center gap-4 p-4 rounded-2xl bg-[#F5F5F5] border border-gray-200">
                @if($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-full object-cover border-2 border-[#E74C3C]">
                @else
                    <div class="w-14 h-14 rounded-full bg-[#2C3E50] text-white flex items-center justify-center text-lg font-extrabold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="font-extrabold text-sm text-[#2C3E50] truncate">{{ $user->name }}</p>
                    <p class="text-gray-500 truncate">{{ '@' . $user->username }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase">
                        Merchant Aktif
                    </span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-[#F5F5F5] border border-gray-200 space-y-1.5">
                <p class="font-extrabold text-[#2C3E50]">{{ $store->nama_toko }}</p>
                <p class="text-gray-600">Jam Operasional: <b>{{ $store->hari_operasional }}, {{ $store->jamKerjaLabel() }}</b></p>
                <p class="text-gray-600">Koordinat Peta: <b>{{ $store->latitude }}, {{ $store->longitude }}</b></p>
                <p class="text-gray-600">Legalitas: <b>{{ $store->nomor_legalitas }}</b></p>
            </div>
        </div>

    </div>

</section>
@endsection
