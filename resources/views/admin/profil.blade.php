@extends('layouts.app')

@section('title', 'WarLok — Keamanan & Profil Administrator')

@section('content')
<section class="space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-gray-200">
        <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[10px] font-extrabold uppercase tracking-wider">Keamanan Akun Admin</span>
        <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-1.5">Profil & Penggantian Password Administrator</h2>
        <p class="text-sm text-gray-500">Ganti kata sandi Administrator secara berkala. Perubahan password akan otomatis mencabut sesi login lain yang aktif.</p>
    </div>

    <div class="max-w-2xl bg-white p-6 rounded-2xl border border-gray-200 text-xs">
        <form action="{{ route('admin.profil.update') }}" method="POST" class="space-y-4"
              data-verify-title="Verifikasi Perubahan Akun Administrator"
              data-verify-message="Pastikan data dan password baru akun Administrator sudah benar sebelum disimpan."
              data-verify-button="Ya, Simpan Pengaturan Admin">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block font-bold mb-1">Nama Administrator</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>
                <div>
                    <label class="block font-bold mb-1">Email Administrator</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">Password Saat Ini <span class="text-gray-400 font-normal">(wajib jika ganti email/password)</span></label>
                <input type="password" name="current_password" placeholder="Masukkan password saat ini"
                       class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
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

            <button type="submit" class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition shadow-sm">
                Simpan Pengaturan Administrator
            </button>
        </form>
    </div>
</section>
@endsection
