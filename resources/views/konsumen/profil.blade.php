@extends('layouts.app')

@section('title', 'WarLok — Profil, Identitas & Role Akun Konsumen')

@section('content')
<section class="space-y-6">

    <!-- Header Profil & Pengaturan Role (Poin 7 & 8) -->
    <div class="wl-vt-header bg-white p-6 rounded-2xl border border-gray-200">
        <span class="px-2.5 py-1 rounded-full bg-[#fdecea] text-[#E74C3C] text-[10px] font-extrabold uppercase tracking-wider">Pengaturan Akun</span>
        <h2 class="text-2xl font-extrabold text-[#2C3E50] mt-1.5">Profil, Identitas & Pengaturan Peran Akun</h2>
        <p class="text-sm text-gray-500">Kelola foto profil, alamat kos sekitar kampus, serta pengaturan peran akun (Konsumen / beralih menjadi Merchant Warung tanpa menunggu verifikasi Admin).</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">

        <!-- Form Update Profil & Ganti Role Konsumen (Col-Span-7) -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-gray-200">
            <h3 class="text-base font-extrabold text-[#2C3E50] mb-4">Form Pembaruan Profil & Pengaturan User Role</h3>

            <form action="{{ route('konsumen.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4"
                  data-verify-title="Verifikasi Perubahan Profil & Role Akun"
                  data-verify-message="Pastikan data profil dan pilihan peran akun (User Role) Anda sudah sesuai sebelum disimpan."
                  data-verify-button="Ya, Simpan Pengaturan Akun">
                @csrf
                @method('PUT')

                <!-- Poin 7: Pengaturan User Role -->
                <div class="p-4 rounded-xl bg-[#fdecea]/50 border border-[#E74C3C]/25 space-y-2.5">
                    <div>
                        <label class="block font-extrabold text-[#2C3E50] mb-1">Peran Pengguna Aktif (User Role)</label>
                        <select id="konsumenRoleSelect" name="role" onchange="toggleTokoUpgradeField()"
                                class="w-full p-2.5 bg-white border border-gray-300 rounded-xl font-bold text-[#2C3E50] focus:border-[#E74C3C] focus:outline-none">
                            <option value="konsumen" selected>Konsumen (Mahasiswa / Pembeli Sekitar Kos)</option>
                            <option value="merchant">Beralih menjadi Merchant (Buka / Kelola Toko Warung Lokal)</option>
                        </select>
                        <p class="text-[11px] text-gray-500 mt-1">Peralihan ke Merchant langsung aktif otomatis tanpa menunggu persetujuan Admin.</p>
                    </div>

                    <div id="namaTokoUpgradeBox" class="hidden">
                        <label class="block font-bold text-[#E74C3C] mb-1">Nama Toko / Warung Anda</label>
                        <input type="text" name="nama_toko" value="{{ old('nama_toko', $user->store->nama_toko ?? '') }}"
                               placeholder="Contoh: Warung Sembako {{ $user->name }}"
                               class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>

                    <div>
                        <label class="block font-bold mb-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-bold mb-1">Nomor Identitas (NIM / KTP)</label>
                        <input type="text" name="no_identitas" value="{{ old('no_identitas', $user->no_identitas) }}" required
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
                    <label class="block font-bold mb-1">Alamat Kos / Titik Lokasi Sekitar Kampus</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" required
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
                    Simpan Profil & Pengaturan Role
                </button>
            </form>
        </div>

        <!-- Ringkasan Kartu Akun Konsumen (Col-Span-5) -->
        <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-gray-200 space-y-4 h-fit">
            <h3 class="text-base font-extrabold text-[#2C3E50]">Ringkasan Identitas Akun</h3>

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
                        Konsumen Aktif
                    </span>
                </div>
            </div>

            <div class="p-4 bg-[#F5F5F5] rounded-2xl space-y-2 border border-gray-200">
                <p class="text-gray-700">Email: <b>{{ $user->email }}</b></p>
                <p class="text-gray-700">Nomor Identitas: <b>{{ $user->no_identitas ?? '-' }}</b></p>
                <p class="text-gray-700">Alamat Kos: <b>{{ $user->alamat ?? '-' }}</b></p>
            </div>
        </div>

    </div>

</section>
@endsection

@push('scripts')
<script>
function toggleTokoUpgradeField() {
    const sel = document.getElementById('konsumenRoleSelect');
    const box = document.getElementById('namaTokoUpgradeBox');
    if (sel && box) {
        const show = sel.value === 'merchant';
        if (show) {
            box.classList.remove('hidden');
            if (window.WarlokMotion) window.WarlokMotion.panelIn(box);
        } else if (window.WarlokMotion) {
            window.WarlokMotion.panelHide(box);
        } else {
            box.classList.add('hidden');
        }
    }
}
</script>
@endpush
