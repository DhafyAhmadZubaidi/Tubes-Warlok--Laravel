<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registrasi Akun — WarLok</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F5F5F5] text-[#2C3E50] min-h-screen flex items-center justify-center p-4 py-8">

    <div class="w-full max-w-2xl space-y-5">
        <!-- Header -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-[#E74C3C] text-white flex items-center justify-center text-xl shrink-0 shadow">
                🏪
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-[#2C3E50]">Registrasi Akun Konsumen & Merchant</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pendaftaran akan diverifikasi terlebih dahulu oleh Administrator sebelum akun diaktifkan.
                </p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form Registrasi Mengacu pada autentikasi.html (Tanpa Pilihan Admin) -->
        <div class="bg-white p-6 md:p-7 rounded-2xl border border-gray-200 shadow-sm">
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <!-- Pilih Peran Pengguna (Hanya Konsumen & Merchant) -->
                <div>
                    <label for="roleSelect" class="block font-bold mb-1.5 text-[#2C3E50]">Pilih Peran Pengguna (User Role)</label>
                    <select
                        id="roleSelect"
                        name="role"
                        onchange="sesuaikanFormRole()"
                        class="w-full p-3 bg-[#F5F5F5] border border-gray-300 rounded-xl font-bold text-[#2C3E50] focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                    >
                        <option value="konsumen" {{ old('role', 'konsumen') === 'konsumen' ? 'selected' : '' }}>
                            1. Konsumen (Mahasiswa / Pembeli Sekitar Kos)
                        </option>
                        <option value="merchant" {{ old('role') === 'merchant' ? 'selected' : '' }}>
                            2. Pemilik Toko / Pedagang (Merchant)
                        </option>
                    </select>
                </div>

                <!-- Data Akun Utama -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label id="labelNama" class="block font-bold mb-1.5">Nama Lengkap Pengguna</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Siti Aminah / Rakha Abdillah"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="block font-bold mb-1.5">Username Login</label>
                        <input
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Contoh: warung_berkah / rakha22"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold mb-1.5">Alamat Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="block font-bold mb-1.5">Password</label>
                        <input
                            type="password"
                            name="password"
                            placeholder="Minimal 6 karakter"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="block font-bold mb-1.5">Konfirmasi Password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                </div>

                <!-- Field Khusus Merchant (Nama Toko Fisik & Estimasi Radius) -->
                <div id="merchantOnlyFields" class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded-xl bg-[#fdecea]/50 border border-[#E74C3C]/20 hidden">
                    <div class="md:col-span-2">
                        <label class="block font-bold mb-1.5 text-[#E74C3C]">Nama Toko Fisik / Warung</label>
                        <input
                            type="text"
                            id="inputNamaToko"
                            name="nama_toko"
                            value="{{ old('nama_toko') }}"
                            placeholder="Contoh: Warung Sembako Berkah Jaya"
                            class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="block font-bold mb-1.5 text-[#E74C3C]">Jarak dari Kampus (Meter)</label>
                        <input
                            type="number"
                            name="jarak_meter"
                            value="{{ old('jarak_meter', 250) }}"
                            min="20"
                            max="10000"
                            class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none"
                        />
                    </div>
                </div>

                <!-- Alamat & Nomor Berkas Identitas/Legalitas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label id="labelAlamat" class="block font-bold mb-1.5">Alamat Kos / Tempat Tinggal</label>
                        <input
                            type="text"
                            id="inputAlamat"
                            name="alamat"
                            value="{{ old('alamat') }}"
                            placeholder="Contoh: Kos Sukapura Jl. Telekomunikasi No. 14"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                    <div>
                        <label id="labelIdentitas" class="block font-bold mb-1.5">Nomor Identitas (NIM / KTP)</label>
                        <input
                            type="text"
                            id="inputIdentitas"
                            name="no_identitas"
                            value="{{ old('no_identitas') }}"
                            placeholder="Contoh: NIM-1301220045 / KTP"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                </div>

                <button type="submit" class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl transition cursor-pointer shadow-sm">
                    Kirim Pendaftaran & Ajukan Verifikasi Admin
                </button>
            </form>

            <div class="pt-4 mt-4 border-t border-gray-100 text-center text-xs">
                <span class="text-gray-500">Sudah memiliki akun terverifikasi?</span>
                <a href="{{ route('login') }}" class="font-bold text-[#E74C3C] hover:underline ml-1">
                    Kembali ke Halaman Login
                </a>
            </div>
        </div>
    </div>

    <script>
        function sesuaikanFormRole() {
            const role = document.getElementById('roleSelect').value;
            const merchantBox = document.getElementById('merchantOnlyFields');
            const inputNamaToko = document.getElementById('inputNamaToko');
            const labelNama = document.getElementById('labelNama');
            const labelAlamat = document.getElementById('labelAlamat');
            const inputAlamat = document.getElementById('inputAlamat');
            const labelIdentitas = document.getElementById('labelIdentitas');
            const inputIdentitas = document.getElementById('inputIdentitas');

            if (role === 'merchant') {
                merchantBox.classList.remove('hidden');
                inputNamaToko.required = true;
                labelNama.textContent = 'Nama Pemilik Toko';
                labelAlamat.textContent = 'Alamat Lengkap & Koordinat Lokasi (Geolokasi)';
                inputAlamat.placeholder = 'Jl. Telekomunikasi No. 14 (-6.9740, 107.6308)';
                labelIdentitas.textContent = 'Nomor Berkas Legalitas (KTP / NIB / Surat Usaha)';
                inputIdentitas.placeholder = 'Contoh: NIB-32041100482';
            } else {
                merchantBox.classList.add('hidden');
                inputNamaToko.required = false;
                labelNama.textContent = 'Nama Lengkap Konsumen / Mahasiswa';
                labelAlamat.textContent = 'Alamat Kos / Tempat Tinggal';
                inputAlamat.placeholder = 'Contoh: Kos Sukapura No. 12, Bojongsoang';
                labelIdentitas.textContent = 'Nomor Identitas (NIM / KTP)';
                inputIdentitas.placeholder = 'Contoh: NIM-1301220045';
            }
        }
        sesuaikanFormRole();
    </script>
</body>
</html>
