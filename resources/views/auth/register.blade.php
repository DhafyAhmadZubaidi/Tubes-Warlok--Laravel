<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registrasi Akun — WarLok</title>
    @include('partials.theme-head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <style>
        #registerMapPicker { height: 240px; width: 100%; border-radius: 14px; z-index: 10; }
    </style>
</head>
<body class="bg-[#F5F5F5] text-[#2C3E50] min-h-screen flex flex-col justify-between p-4">

    <!-- Top Bar: Waktu Live & Dark Mode -->
    <div class="w-full max-w-5xl mx-auto flex flex-wrap items-center justify-between gap-2 py-2">
        <div class="px-3 py-1.5 bg-white border border-gray-200 rounded-xl text-xs font-semibold inline-flex items-center gap-2 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-[#E74C3C]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span class="warlok-live-date">{{ now()->translatedFormat('D, d F Y') }}</span>
            <span class="text-gray-300">|</span>
            <span class="warlok-live-time font-mono font-bold text-[#E74C3C]">{{ now()->format('H:i:s') }} WIB</span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" data-theme-toggle onclick="toggleWarlokDarkMode(event, this)" class="p-2 rounded-xl bg-white border border-gray-200 text-[#2C3E50] hover:border-[#E74C3C] cursor-pointer shadow-sm" title="Tema Terang / Gelap">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 icon-theme-moon">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-amber-400 icon-theme-sun hidden">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </button>
        </div>
    </div>

    <div data-wl-reveal class="w-full max-w-2xl mx-auto space-y-5 my-6">
        <!-- Header -->
        <div class="bg-white p-6 rounded-2xl border border-gray-200 flex items-center gap-4 shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-[#E74C3C] text-white flex items-center justify-center shrink-0 shadow">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-[#2C3E50]">Registrasi Akun Konsumen & Merchant</h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Akun langsung aktif setelah konfirmasi pendaftaran 2 tahap, dan peran akun dapat diubah kapan saja di Pengaturan Akun.
                </p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4 text-[#E74C3C] shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Form Registrasi dengan Verifikasi 2 Tahap (Poin 6 & Poin 7) -->
        <div class="bg-white p-6 md:p-7 rounded-2xl border border-gray-200 shadow-sm">
            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4 text-xs"
                  data-verify-type="register"
                  data-verify-title="Verifikasi Pendaftaran Akun Baru"
                  data-verify-message="Periksa kembali data akun dan peran yang Anda pilih. Akun akan langsung diaktifkan setelah konfirmasi ini."
                  data-verify-button="Ya, Daftarkan & Aktifkan Akun">
                @csrf

                <div>
                    <label for="roleSelect" class="block font-bold mb-1.5 text-[#2C3E50]">Pilih Peran Pengguna Awal (Dapat Diubah di Pengaturan Akun)</label>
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
                            2. Pemilik Toko / Pedagang (Merchant Warung)
                        </option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label id="labelNama" class="block font-bold mb-1.5">Nama Pengguna / Pemilik</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Siti Aminah / Dhafy"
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
                            placeholder="Contoh: warung_berkah / dhafy22"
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
                            minlength="8"
                            placeholder="Minimal 8 karakter"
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

                <!-- Field Khusus Merchant -->
                <div id="merchantOnlyFields" class="space-y-4 p-4 rounded-xl bg-[#fdecea]/50 border border-[#E74C3C]/20 hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block font-bold mb-1.5 text-[#E74C3C]">Nama Toko / Warung Fisik</label>
                            <input
                                type="text"
                                id="inputNamaToko"
                                name="nama_toko"
                                value="{{ old('nama_toko') }}"
                                placeholder="Contoh: Warung Sembako Berkah"
                                class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none"
                            />
                        </div>
                        <div>
                            <label class="block font-bold mb-1.5 text-[#E74C3C]">Jam Buka Awal</label>
                            <input
                                type="time"
                                name="jam_buka"
                                value="{{ old('jam_buka', '07:00') }}"
                                class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none"
                            />
                        </div>
                        <div>
                            <label class="block font-bold mb-1.5 text-[#E74C3C]">Jam Tutup</label>
                            <input
                                type="time"
                                name="jam_tutup"
                                value="{{ old('jam_tutup', '22:00') }}"
                                class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none"
                            />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold mb-1.5 text-[#E74C3C]">Hari Operasional Warung</label>
                            <select
                                name="hari_operasional"
                                class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none font-semibold"
                            >
                                @foreach(\App\Models\Store::HARI_OPERASIONAL_OPTIONS as $hari)
                                    <option value="{{ $hari }}" {{ old('hari_operasional', 'Senin - Minggu') === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Alamat & Identitas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label id="labelAlamat" for="inputAlamat" class="block font-bold">Alamat Kos / Tempat Tinggal</label>
                            <div id="merchantAddressActions" class="hidden flex-wrap items-center gap-1.5">
                                <button type="button" id="btnGeocodeAddress" class="px-3 py-1 rounded-lg bg-[#E74C3C] hover:bg-red-700 text-white text-[11px] font-bold cursor-pointer transition inline-flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                    <span>Cari Alamat di Peta</span>
                                </button>
                                <button type="button" id="btnUseMyGps" class="px-3 py-1 rounded-lg border border-gray-300 bg-white hover:border-[#E74C3C] hover:text-[#E74C3C] text-[#2C3E50] text-[11px] font-bold cursor-pointer transition">
                                    Pakai GPS Saya
                                </button>
                            </div>
                        </div>
                        <input
                            type="text"
                            id="inputAlamat"
                            name="alamat"
                            value="{{ old('alamat') }}"
                            placeholder="Contoh: Jl. Telekomunikasi No. 14, Bojongsoang"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                        <div id="geocodeSuggestions" class="hidden mt-2 rounded-xl border border-gray-200 bg-white divide-y divide-gray-100 shadow-sm overflow-hidden"></div>
                        <p id="geocodeStatusText" class="hidden mt-1.5 text-[11px] font-semibold"></p>
                    </div>

                    <!-- Pemetaan Lokasi Warung di Peta Leaflet (Khusus Merchant) -->
                    <div id="merchantMapSection" class="md:col-span-2 hidden p-4 rounded-xl bg-slate-50 border border-gray-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="font-extrabold text-[#2C3E50] text-xs">Titik Lokasi Warung di Peta (Tampil di Showcase Konsumen)</p>
                                <p class="text-[11px] text-gray-500">Klik <b>Cari Alamat di Peta</b> atau klik/geser pin merah agar posisi warung tepat sesuai alamat lengkap Anda.</p>
                            </div>
                            <span id="coordStatusBadge" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                Otomatis dari alamat saat daftar
                            </span>
                        </div>

                        <div id="registerMapPicker" class="border border-gray-300"></div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="regLatitude" class="block font-bold mb-1 text-[11px] text-gray-600">Latitude Peta</label>
                                <input type="text" id="regLatitude" name="latitude" value="{{ old('latitude', '-6.9733000') }}" readonly
                                       class="w-full p-2 bg-white border border-gray-300 rounded-lg font-mono text-[11px]" />
                            </div>
                            <div>
                                <label for="regLongitude" class="block font-bold mb-1 text-[11px] text-gray-600">Longitude Peta</label>
                                <input type="text" id="regLongitude" name="longitude" value="{{ old('longitude', '107.6305000') }}" readonly
                                       class="w-full p-2 bg-white border border-gray-300 rounded-lg font-mono text-[11px]" />
                            </div>
                        </div>
                        <input type="hidden" id="regCoordsConfirmed" name="coords_confirmed" value="{{ old('coords_confirmed', '0') }}" />
                        <div id="reverseAddressOffer" class="hidden flex-wrap items-center justify-between gap-2 p-2.5 rounded-lg bg-white border border-gray-200 text-[11px]">
                            <span id="reverseAddressText" class="text-gray-600 truncate flex-1"></span>
                            <button type="button" id="btnApplyReverseAddress" class="px-2.5 py-1 rounded-lg bg-[#2C3E50] hover:bg-slate-700 text-white font-bold cursor-pointer shrink-0">
                                Gunakan Alamat Pin Ini
                            </button>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label id="labelIdentitas" class="block font-bold mb-1.5">Nomor Identitas (NIM / KTP)</label>
                        <input
                            type="text"
                            id="inputIdentitas"
                            name="no_identitas"
                            value="{{ old('no_identitas') }}"
                            placeholder="Contoh: NIM-1301220045"
                            required
                            class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none"
                        />
                    </div>
                </div>

                <button type="submit" data-magnetic class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl transition cursor-pointer shadow-sm">
                    Daftar & Aktifkan Akun Sekarang
                </button>
            </form>

            <div class="pt-4 mt-4 border-t border-gray-100 text-center text-xs">
                <span class="text-gray-500">Sudah memiliki akun terdaftar?</span>
                <a href="{{ route('login') }}" class="font-bold text-[#E74C3C] hover:underline ml-1">
                    Kembali ke Halaman Login
                </a>
            </div>
        </div>
    </div>

    <div></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        const GEOCODE_SEARCH_URL = @json(route('geocode.search'));
        const GEOCODE_REVERSE_URL = @json(route('geocode.reverse'));

        let regMap = null;
        let regMarker = null;
        let pendingReverseAddress = '';

        function initRegisterMap() {
            const mapEl = document.getElementById('registerMapPicker');
            if (!mapEl || typeof L === 'undefined') return;

            const latInput = document.getElementById('regLatitude');
            const lngInput = document.getElementById('regLongitude');
            const initLat = parseFloat(latInput.value) || -6.9733;
            const initLng = parseFloat(lngInput.value) || 107.6305;

            if (!regMap) {
                regMap = L.map('registerMapPicker').setView([initLat, initLng], 15);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(regMap);

                const pinIcon = L.divIcon({
                    className: 'register-warung-pin',
                    html: '<div style="width:28px;height:28px;border-radius:9999px;background:#E74C3C;border:3px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,.35);"></div>',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });

                regMarker = L.marker([initLat, initLng], { draggable: true, icon: pinIcon }).addTo(regMap);

                regMarker.on('dragend', function () {
                    const pos = regMarker.getLatLng();
                    setRegisterCoords(pos.lat, pos.lng, true, true);
                });

                regMap.on('click', function (e) {
                    regMarker.setLatLng(e.latlng);
                    setRegisterCoords(e.latlng.lat, e.latlng.lng, true, true);
                });
            }

            setTimeout(() => regMap.invalidateSize(), 150);
        }

        function setGeocodeStatus(msg, tone) {
            const el = document.getElementById('geocodeStatusText');
            if (!el) return;
            if (!msg) {
                el.classList.add('hidden');
                el.textContent = '';
                return;
            }
            el.textContent = msg;
            el.className = 'mt-1.5 text-[11px] font-semibold ' + (
                tone === 'error' ? 'text-red-600' : (tone === 'success' ? 'text-emerald-600' : 'text-gray-500')
            );
        }

        function updateCoordBadge(confirmed) {
            const badge = document.getElementById('coordStatusBadge');
            if (!badge) return;
            if (confirmed) {
                badge.textContent = 'Titik peta terkonfirmasi';
                badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700';
            } else {
                badge.textContent = 'Otomatis dari alamat saat daftar';
                badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800';
            }
        }

        function setRegisterCoords(lat, lng, confirmed, fetchReverse) {
            const latFixed = Number(lat).toFixed(7);
            const lngFixed = Number(lng).toFixed(7);
            document.getElementById('regLatitude').value = latFixed;
            document.getElementById('regLongitude').value = lngFixed;
            document.getElementById('regCoordsConfirmed').value = confirmed ? '1' : '0';
            updateCoordBadge(confirmed);

            if (regMap && regMarker) {
                regMarker.setLatLng([lat, lng]);
                regMap.flyTo([lat, lng], 16, { duration: 0.45 });
            }

            if (fetchReverse) {
                reverseGeocodePin(lat, lng);
            }
        }

        async function reverseGeocodePin(lat, lng) {
            const offerBox = document.getElementById('reverseAddressOffer');
            const offerText = document.getElementById('reverseAddressText');
            const alamatInput = document.getElementById('inputAlamat');
            try {
                const res = await fetch(GEOCODE_REVERSE_URL + '?lat=' + encodeURIComponent(lat) + '&lng=' + encodeURIComponent(lng), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const payload = await res.json();
                if (res.ok && payload.ok && payload.display_name) {
                    pendingReverseAddress = payload.display_name;
                    if (!alamatInput.value.trim()) {
                        alamatInput.value = pendingReverseAddress;
                        offerBox.classList.add('hidden');
                        offerBox.classList.remove('flex');
                        setGeocodeStatus('Alamat lengkap otomatis diisi dari titik pin peta.', 'success');
                    } else {
                        offerText.textContent = 'Alamat pin: ' + pendingReverseAddress;
                        offerBox.classList.remove('hidden');
                        offerBox.classList.add('flex');
                    }
                }
            } catch (_) {
                // Abaikan jika offline; koordinat pin tetap tersimpan.
            }
        }

        async function searchAddressOnMap() {
            const alamatInput = document.getElementById('inputAlamat');
            const suggBox = document.getElementById('geocodeSuggestions');
            const btn = document.getElementById('btnGeocodeAddress');
            const q = alamatInput.value.trim();

            if (q.length < 3) {
                setGeocodeStatus('Masukkan alamat minimal 3 karakter untuk dicari di peta.', 'error');
                return;
            }

            btn.disabled = true;
            setGeocodeStatus('Mencari lokasi alamat di peta...', 'info');
            suggBox.classList.add('hidden');
            suggBox.textContent = '';

            try {
                const res = await fetch(GEOCODE_SEARCH_URL + '?q=' + encodeURIComponent(q), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const payload = await res.json();
                const results = Array.isArray(payload.results) ? payload.results : [];

                if (!res.ok || results.length === 0) {
                    setGeocodeStatus('Alamat belum ditemukan otomatis. Coba tambahkan nama jalan/kecamatan atau klik langsung titik warung di peta.', 'error');
                    return;
                }

                // Langsung arahkan pin ke hasil pertama yang paling cocok
                const best = results[0];
                setRegisterCoords(best.lat, best.lng, true, false);
                document.getElementById('reverseAddressOffer').classList.add('hidden');
                setGeocodeStatus('Lokasi ditemukan di peta: ' + best.display_name + '. Geser pin jika ingin menyesuaikan posisi warung.', 'success');

                if (results.length > 1) {
                    results.forEach(function (item) {
                        const row = document.createElement('button');
                        row.type = 'button';
                        row.className = 'w-full text-left px-3 py-2 text-[11px] hover:bg-slate-50 text-[#2C3E50] cursor-pointer flex flex-col gap-0.5';
                        const title = document.createElement('span');
                        title.className = 'font-bold';
                        title.textContent = item.display_name;
                        const sub = document.createElement('span');
                        sub.className = 'text-[10px] text-gray-400 font-mono';
                        sub.textContent = item.lat.toFixed(6) + ', ' + item.lng.toFixed(6);
                        row.appendChild(title);
                        row.appendChild(sub);
                        row.addEventListener('click', function () {
                            setRegisterCoords(item.lat, item.lng, true, false);
                            setGeocodeStatus('Titik lokasi dipilih: ' + item.display_name, 'success');
                            suggBox.classList.add('hidden');
                        });
                        suggBox.appendChild(row);
                    });
                    suggBox.classList.remove('hidden');
                }
            } catch (_) {
                setGeocodeStatus('Gagal menghubungi layanan peta. Silakan klik/geser pin langsung di peta.', 'error');
            } finally {
                btn.disabled = false;
            }
        }

        function sesuaikanFormRole() {
            const role = document.getElementById('roleSelect').value;
            const merchantBox = document.getElementById('merchantOnlyFields');
            const merchantMapSection = document.getElementById('merchantMapSection');
            const merchantAddressActions = document.getElementById('merchantAddressActions');
            const inputNamaToko = document.getElementById('inputNamaToko');
            const labelNama = document.getElementById('labelNama');
            const labelAlamat = document.getElementById('labelAlamat');
            const inputAlamat = document.getElementById('inputAlamat');
            const labelIdentitas = document.getElementById('labelIdentitas');
            const inputIdentitas = document.getElementById('inputIdentitas');

            if (role === 'merchant') {
                merchantBox.classList.remove('hidden');
                if (window.WarlokMotion) window.WarlokMotion.panelIn(merchantBox);
                merchantMapSection.classList.remove('hidden');
                merchantAddressActions.classList.remove('hidden');
                merchantAddressActions.classList.add('flex');
                inputNamaToko.required = true;
                labelNama.textContent = 'Nama Pengguna / Pemilik Toko';
                labelAlamat.textContent = 'Alamat Lengkap Lokasi Warung (Akan Tampil di Peta)';
                inputAlamat.placeholder = 'Contoh: Jl. Sukabirus No. 25, Citeureup, Dayeuhkolot, Bandung';
                labelIdentitas.textContent = 'Nomor Berkas Legalitas (KTP / NIB / Surat Usaha)';
                inputIdentitas.placeholder = 'Contoh: NIB-32041100482';
                updateCoordBadge(document.getElementById('regCoordsConfirmed').value === '1');
                initRegisterMap();
            } else {
                merchantBox.classList.add('hidden');
                merchantMapSection.classList.add('hidden');
                merchantAddressActions.classList.add('hidden');
                merchantAddressActions.classList.remove('flex');
                inputNamaToko.required = false;
                labelNama.textContent = 'Nama Lengkap Konsumen / Mahasiswa';
                labelAlamat.textContent = 'Alamat Kos / Tempat Tinggal';
                inputAlamat.placeholder = 'Contoh: Kos Sukapura No. 12, Bojongsoang';
                labelIdentitas.textContent = 'Nomor Identitas (NIM / KTP)';
                inputIdentitas.placeholder = 'Contoh: NIM-1301220045';
            }
        }

        document.getElementById('btnGeocodeAddress').addEventListener('click', searchAddressOnMap);

        document.getElementById('btnUseMyGps').addEventListener('click', function () {
            if (!navigator.geolocation) {
                setGeocodeStatus('Browser tidak mendukung GPS. Klik langsung lokasi warung di peta.', 'error');
                return;
            }
            setGeocodeStatus('Mengambil titik GPS perangkat...', 'info');
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    setRegisterCoords(pos.coords.latitude, pos.coords.longitude, true, true);
                    setGeocodeStatus('Titik GPS berhasil diambil dan ditandai di peta.', 'success');
                },
                function () {
                    setGeocodeStatus('Izin GPS ditolak. Gunakan tombol Cari Alamat di Peta atau klik peta langsung.', 'error');
                }
            );
        });

        document.getElementById('btnApplyReverseAddress').addEventListener('click', function () {
            if (pendingReverseAddress) {
                document.getElementById('inputAlamat').value = pendingReverseAddress;
                document.getElementById('reverseAddressOffer').classList.add('hidden');
                document.getElementById('reverseAddressOffer').classList.remove('flex');
                setGeocodeStatus('Alamat lengkap diperbarui dari titik pin peta.', 'success');
            }
        });

        sesuaikanFormRole();
    </script>
    @include('partials.ui-widgets')
</body>
</html>
