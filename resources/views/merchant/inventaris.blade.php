@extends('layouts.app')

@section('title', 'WarLok — Kelola Toko & Master Produk')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    #merchantMapPicker { height: 220px; width: 100%; border-radius: 14px; z-index: 10; }
</style>
@endpush

@section('content')
<section class="space-y-6">

    <!-- Header Kelola Toko (Poin 5, 9, 10) -->
    <div class="wl-vt-header bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-[#fdecea] text-[#E74C3C] text-[10px] font-extrabold uppercase tracking-wider">Kelola Toko</span>
                <span class="text-xs font-bold {{ $store->isOperatingNow() ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $store->isOperatingNow() ? 'Sedang Beroperasi' : 'Di Luar Jam Operasional / Tutup' }} ({{ $store->jamKerjaLabel() }})
                </span>
            </div>
            <h2 class="text-2xl font-extrabold text-[#2C3E50]">Kelola Toko — {{ $store->nama_toko }}</h2>
            <p class="text-sm text-gray-500">Atur jam kerja operasional warung, titik koordinat peta akurat, serta kelola katalog produk beserta foto.</p>
        </div>
        <button type="button" data-magnetic onclick="resetFormProduk()" class="px-4 py-2.5 bg-[#E74C3C] hover:bg-red-700 text-white text-xs font-bold rounded-xl cursor-pointer transition shrink-0 inline-flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Produk Baru</span>
        </button>
    </div>

    <!-- ================= PANEL 1: PENGATURAN JAM KERJA & TITIK PETA LEAFLET TOKO (POIN 4 & 9) ================= -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-[#2C3E50]">Pengaturan Jam Kerja & Titik Peta Warung</h3>
                <p class="text-xs text-gray-500">Data jam kerja dan koordinat peta ini ditampilkan langsung pada halaman Showcase konsumen.</p>
            </div>
        </div>

        <form action="{{ route('merchant.toko.operasional') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-5 text-xs"
              data-verify-title="Simpan Pengaturan Jam Kerja & Lokasi Toko"
              data-verify-message="Perubahan jam kerja operasional dan titik lokasi peta warung akan langsung diperbarui pada Showcase Konsumen."
              data-verify-button="Ya, Simpan Pengaturan Toko">
            @csrf
            @method('PUT')

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label class="block font-bold mb-1">Nama Toko / Warung</label>
                    <input type="text" name="nama_toko" value="{{ old('nama_toko', $store->nama_toko) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Jam Buka Operasional (WIB)</label>
                    <input type="time" name="jam_buka" value="{{ old('jam_buka', $store->jam_buka ?: '07:00') }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none font-bold" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Jam Tutup Operasional (WIB)</label>
                    <input type="time" name="jam_tutup" value="{{ old('jam_tutup', $store->jam_tutup ?: '22:00') }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none font-bold" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Hari Operasional</label>
                    <select name="hari_operasional" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        @foreach(['Senin - Minggu', 'Senin - Sabtu', 'Senin - Jumat', 'Setiap Hari (24 Jam)'] as $hari)
                            <option value="{{ $hari }}" {{ old('hari_operasional', $store->hari_operasional) === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1">Status Buka Toko</label>
                    <select name="is_buka" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none font-bold">
                        <option value="1" {{ $store->is_buka ? 'selected' : '' }}>Aktif (Mengikuti Jam Kerja)</option>
                        <option value="0" {{ ! $store->is_buka ? 'selected' : '' }}>Tutup Sementara (Libur)</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                        <label class="block font-bold">Alamat Lengkap Warung</label>
                        <button type="button" id="btnMerchantGeocode" class="px-2.5 py-1 rounded-lg bg-[#E74C3C] hover:bg-red-700 text-white text-[11px] font-bold cursor-pointer transition">
                            Cari Alamat di Peta
                        </button>
                    </div>
                    <input type="text" id="inputAlamatToko" name="alamat_koordinat" value="{{ old('alamat_koordinat', $store->alamat_koordinat) }}" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    <p id="merchantGeocodeStatus" class="hidden mt-1 text-[11px] font-semibold"></p>
                </div>

                <div>
                    <label class="block font-bold mb-1">Latitude Peta</label>
                    <input type="text" id="inputLat" name="latitude" value="{{ old('latitude', $store->latitude ?: -6.9740) }}" required readonly
                           class="w-full p-2.5 bg-slate-100 border border-gray-300 rounded-xl font-mono" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Longitude Peta</label>
                    <input type="text" id="inputLng" name="longitude" value="{{ old('longitude', $store->longitude ?: 107.6308) }}" required readonly
                           class="w-full p-2.5 bg-slate-100 border border-gray-300 rounded-xl font-mono" />
                </div>
            </div>

            <!-- Pemilih Titik Peta Leaflet Interaktif -->
            <div class="lg:col-span-5 flex flex-col justify-between space-y-3">
                <div>
                    <label class="block font-bold mb-1">Klik atau Geser Pin di Peta untuk Menentukan Lokasi Warung</label>
                    <div id="merchantMapPicker" class="border border-gray-300"></div>
                </div>
                <button type="submit" data-magnetic class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition">
                    Simpan Jam Kerja & Lokasi Toko
                </button>
            </div>
        </form>
    </div>

    <!-- ================= PANEL 2: FORM TAMBAH / UPDATE PRODUK + HYBRID FOTO JPG / URL (POIN 10) ================= -->
    <div id="panelFormProduk" class="scroll-mt-28 bg-white p-6 rounded-2xl border border-gray-200">
        <h3 id="judulFormProduk" class="text-base font-extrabold text-[#2C3E50] mb-4">Form Tambah / Update Produk Toko</h3>

        <form action="{{ route('merchant.inventaris.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-5 text-xs">
            @csrf
            <input type="hidden" name="product_id" id="f_product_id" value="">

            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                <div>
                    <label class="block font-bold mb-1">Kode SKU (Opsional)</label>
                    <input type="text" name="sku" id="f_sku" placeholder="Otomatis jika kosong"
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-bold mb-1">Nama Produk & Ukuran</label>
                    <input type="text" name="nama_produk" id="f_nama" placeholder="Contoh: Indomie Goreng 85g" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Kategori</label>
                    <select name="kategori" id="f_kategori" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        <option value="Makanan instan">Makanan instan</option>
                        <option value="Bahan pokok">Bahan pokok</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Kebersihan">Kebersihan</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1">Varian / Satuan</label>
                    <select name="satuan" id="f_satuan" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        <option value="Bungkus (Satuan)">Bungkus (Satuan)</option>
                        <option value="Renceng (10 Sachet)">Renceng (10 Sachet)</option>
                        <option value="Kilogram (kg)">Kilogram (kg)</option>
                        <option value="Karung 5kg">Karung 5kg</option>
                        <option value="Botol">Botol</option>
                        <option value="Pouch">Pouch</option>
                        <option value="Kaleng">Kaleng</option>
                        <option value="Kotak">Kotak</option>
                        <option value="Tabung">Tabung</option>
                        <option value="Galon 19L">Galon 19L</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1">Harga Jual (Rp)</label>
                    <input type="number" name="harga" id="f_harga" value="3500" min="100" max="50000000" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Jumlah Stok</label>
                    <input type="number" name="stok" id="f_stok" value="25" min="0" max="100000" required
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Batas Stok Minimum</label>
                    <input type="number" name="stok_minimum" id="f_min" value="5" min="1" max="10000"
                           class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                </div>

                <div>
                    <label class="block font-bold mb-1">Atau Pilih Katalog Bawaan</label>
                    <select name="gambar_katalog" id="f_gambar_katalog" onchange="previewCatalogImg(this.value)" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                        <option value="">-- Tidak Pakai Katalog --</option>
                        <option value="beras.jpeg">Beras Karung / Eceran</option>
                        <option value="minyak-goreng.jpg">Minyak Goreng Kemasan</option>
                        <option value="telur.jpeg">Telur Ayam Ras</option>
                        <option value="gula-pasir.jpg">Gula Pasir Putih</option>
                        <option value="tepung-terigu.jpg">Tepung Terigu Serbaguna</option>
                        <option value="garam-dapur.jpg">Garam Dapur Beryodium</option>
                        <option value="margarin.jpg">Margarin Serbaguna</option>
                        <option value="kecap-manis.jpg">Kecap Manis</option>
                        <option value="saus-sambal.jpg">Saus Sambal Botol</option>
                        <option value="gas-lpg-3kg.jpg">Tabung Gas LPG</option>
                        <option value="air-galon.jpg">Air Galon 19L</option>
                        <option value="air kemasan.jpeg">Air Mineral Botol</option>
                        <option value="indomie goreng cabe ijo.jpeg">Mie Instan Goreng</option>
                        <option value="indomie soto.jpeg">Mie Instan Kuah Soto</option>
                        <option value="sarden-kaleng.jpg">Sarden Kaleng</option>
                        <option value="kopi-renceng.jpg">Kopi Sachet Renceng</option>
                        <option value="teh-celup.jpg">Teh Celup Kotak</option>
                        <option value="susu-kental-manis.jpg">Susu Kental Manis</option>
                        <option value="sabun.jpeg">Sabun Cuci Piring</option>
                        <option value="deterjen-bubuk.jpg">Deterjen Bubuk Pakaian</option>
                    </select>
                </div>
            </div>

            <!-- Kolom Input Foto Hybrid: Upload File JPG/PNG ATAU Link URL + Live Preview -->
            <div class="lg:col-span-4 p-4 rounded-2xl bg-[#F5F5F5] border border-gray-200 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-extrabold text-[#2C3E50]">Foto Produk (Upload JPG / Link URL)</span>
                    <div class="inline-flex rounded-lg bg-white border border-gray-300 p-0.5 text-[10px] font-bold">
                        <button type="button" id="tabFotoUpload" onclick="switchFotoMode('upload')" class="px-2 py-1 rounded-md bg-[#E74C3C] text-white cursor-pointer">File JPG/PNG</button>
                        <button type="button" id="tabFotoUrl" onclick="switchFotoMode('url')" class="px-2 py-1 rounded-md text-[#2C3E50] cursor-pointer">Link URL</button>
                    </div>
                </div>

                <div id="boxFotoUpload">
                    <input type="file" name="foto_file" id="f_foto_file" accept=".jpg,.jpeg,.png,.webp" onchange="previewUploadedFile(this)"
                           class="w-full text-[11px] file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-[#2C3E50] file:text-white hover:file:bg-slate-700 cursor-pointer" />
                    <p class="text-[10px] text-gray-500 mt-1">Format JPG, JPEG, PNG, atau WEBP (Maks. 4 MB).</p>
                </div>

                <div id="boxFotoUrl" class="hidden">
                    <input type="url" name="foto_url" id="f_foto_url" placeholder="https://contoh.com/foto-produk.jpg" oninput="previewUrlImg(this.value)"
                           class="w-full p-2.5 bg-white border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
                    <p class="text-[10px] text-gray-500 mt-1">Tempelkan tautan langsung gambar produk.</p>
                </div>

                <!-- Kotak Live Preview Foto -->
                <div class="h-28 rounded-xl bg-white border border-dashed border-gray-300 flex items-center justify-center overflow-hidden">
                    <img id="imgPreviewBox" src="" alt="Preview Foto" class="hidden h-full w-full object-contain p-1.5">
                    <span id="imgPreviewPlaceholder" class="text-[11px] text-gray-400 font-semibold">Pratinjau Foto Produk</span>
                </div>
            </div>

            <div class="lg:col-span-12 flex justify-end gap-2 pt-1">
                <button type="button" id="btnBatalEdit" onclick="resetFormProduk()" class="hidden px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-[#2C3E50] font-bold rounded-xl cursor-pointer">
                    Batal Edit
                </button>
                <button type="submit" id="btnSubmitProduk" data-magnetic class="px-6 py-2.5 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-xl cursor-pointer transition shadow-sm">
                    Simpan Produk ke Toko
                </button>
            </div>
        </form>
    </div>

    <!-- ================= PANEL 3: TABEL PRODUK TOKO ================= -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200">
        <h3 class="text-base font-extrabold text-[#2C3E50] mb-4">Daftar Katalog & Stok {{ $store->nama_toko }} ({{ $products->count() }} Produk)</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-400 uppercase">
                        <th class="py-3 px-2">FOTO</th>
                        <th class="py-3 px-2">SKU</th>
                        <th class="py-3 px-2">NAMA BARANG & VARIAN</th>
                        <th class="py-3 px-2">HARGA</th>
                        <th class="py-3 px-2">STOK SAAT INI</th>
                        <th class="py-3 px-2">PERINGATAN STOK</th>
                        <th class="py-3 px-2">STATUS ETALASE</th>
                        <th class="py-3 px-2 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody data-stagger class="divide-y divide-gray-100">
                    @forelse($products as $p)
                        @php
                            $pData = $p->toArray();
                            $pData['resolved_img'] = $p->imageUrl();
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-2">
                                <div class="w-11 h-11 rounded-xl bg-[#F5F5F5] border border-gray-200 flex items-center justify-center overflow-hidden">
                                    @if($p->imageUrl())
                                        <img src="{{ $p->imageUrl() }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-contain p-1">
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5 text-slate-400">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-2 font-mono font-semibold">{{ $p->sku }}</td>
                            <td class="py-3.5 px-2">
                                <p class="font-bold text-[#2C3E50]">{{ $p->nama_produk }}</p>
                                <p class="text-[11px] text-gray-400">{{ $p->kategori }} &bull; {{ $p->satuan }}</p>
                            </td>
                            <td class="py-3.5 px-2 font-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-2 font-bold {{ $p->stok == 0 ? 'text-gray-400' : ($p->stok <= $p->stok_minimum ? 'text-[#E74C3C]' : 'text-[#2C3E50]') }}">
                                {{ $p->stok }} (Min: {{ $p->stok_minimum }})
                            </td>
                            <td class="py-3.5 px-2">
                                @if($p->stok == 0)
                                    <span class="inline-flex items-center gap-1 bg-gray-200 text-gray-700 font-bold px-2.5 py-1 rounded">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-600"></span>
                                        <span>Stok Habis</span>
                                    </span>
                                @elseif($p->stok <= $p->stok_minimum)
                                    <span class="inline-flex items-center gap-1 bg-red-100 text-[#E74C3C] font-bold px-2.5 py-1 rounded">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#E74C3C]"></span>
                                        <span>Stok Menipis</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 font-bold px-2.5 py-1 rounded">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                                        <span>Stok Aman</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-2">
                                <form action="{{ route('merchant.inventaris.toggle', $p) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 font-bold rounded-full cursor-pointer transition text-white {{ $p->is_aktif ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-400 hover:bg-gray-500' }}">
                                        {{ $p->is_aktif ? 'Aktif (Tersedia)' : 'Nonaktif (Habis)' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-2 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            onclick='isiFormEdit(@json($pData))'
                                            class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-[#2C3E50] font-bold rounded-lg cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('merchant.inventaris.destroy', $p) }}" method="POST"
                                          data-verify-title="Verifikasi Hapus Produk Toko"
                                          data-verify-message="Produk {{ $p->nama_produk }} ({{ $p->sku }}) akan dihapus permanen dari katalog toko Anda."
                                          data-verify-button="Ya, Hapus Produk">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 bg-red-50 hover:bg-red-100 text-[#E74C3C] font-bold rounded-lg cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-500">
                                Belum ada produk di katalog toko Anda. Silakan tambahkan melalui form di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
const CATALOG_BASE_URL = @json(asset('images')) + '/';

// ================= 1. LEAFLET PICKER LOKASI WARUNG =================
(function () {
    const latInput = document.getElementById('inputLat');
    const lngInput = document.getElementById('inputLng');
    const initLat = parseFloat(latInput.value) || -6.9740;
    const initLng = parseFloat(lngInput.value) || 107.6308;

    const map = L.map('merchantMapPicker').setView([initLat, initLng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const storeIcon = L.divIcon({
        className: 'custom-store-pin',
        html: '<div style="width:28px;height:28px;border-radius:9999px;background:#E74C3C;border:3px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,.3);"></div>',
        iconSize: [28, 28],
        iconAnchor: [14, 14]
    });

    const marker = L.marker([initLat, initLng], { draggable: true, icon: storeIcon }).addTo(map);

    function syncCoords(latlng) {
        latInput.value = latlng.lat.toFixed(7);
        lngInput.value = latlng.lng.toFixed(7);
    }

    marker.on('dragend', function () {
        syncCoords(marker.getLatLng());
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        syncCoords(e.latlng);
    });

    const geocodeBtn = document.getElementById('btnMerchantGeocode');
    const alamatInput = document.getElementById('inputAlamatToko');
    const statusEl = document.getElementById('merchantGeocodeStatus');
    const GEOCODE_SEARCH_URL = @json(route('geocode.search'));

    if (geocodeBtn && alamatInput) {
        geocodeBtn.addEventListener('click', async function () {
            const q = alamatInput.value.trim();
            if (q.length < 3) {
                statusEl.textContent = 'Masukkan alamat lengkap minimal 3 karakter.';
                statusEl.className = 'mt-1 text-[11px] font-semibold text-red-600';
                return;
            }
            geocodeBtn.disabled = true;
            statusEl.textContent = 'Mencari alamat di peta...';
            statusEl.className = 'mt-1 text-[11px] font-semibold text-gray-500';
            try {
                const res = await fetch(GEOCODE_SEARCH_URL + '?q=' + encodeURIComponent(q), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const payload = await res.json();
                const best = (Array.isArray(payload.results) && payload.results.length > 0) ? payload.results[0] : null;
                if (!best) {
                    statusEl.textContent = 'Alamat tidak ditemukan otomatis. Geser pin merah langsung di peta.';
                    statusEl.className = 'mt-1 text-[11px] font-semibold text-red-600';
                    return;
                }
                marker.setLatLng([best.lat, best.lng]);
                map.flyTo([best.lat, best.lng], 16, { duration: 0.45 });
                latInput.value = Number(best.lat).toFixed(7);
                lngInput.value = Number(best.lng).toFixed(7);
                statusEl.textContent = 'Pin peta dipindahkan ke: ' + best.display_name;
                statusEl.className = 'mt-1 text-[11px] font-semibold text-emerald-600';
            } catch (_) {
                statusEl.textContent = 'Gagal mencari alamat. Geser pin langsung di peta.';
                statusEl.className = 'mt-1 text-[11px] font-semibold text-red-600';
            } finally {
                geocodeBtn.disabled = false;
            }
        });
    }
})();

// ================= 2. HYBRID FOTO PRODUK & LIVE PREVIEW =================
function showPreviewImage(src) {
    const img = document.getElementById('imgPreviewBox');
    const ph = document.getElementById('imgPreviewPlaceholder');
    if (src) {
        img.src = src;
        img.classList.remove('hidden');
        ph.classList.add('hidden');
    } else {
        img.src = '';
        img.classList.add('hidden');
        ph.classList.remove('hidden');
    }
}

function switchFotoMode(mode) {
    const isUpload = mode === 'upload';
    const upBox = document.getElementById('boxFotoUpload');
    const urlBox = document.getElementById('boxFotoUrl');
    upBox.classList.toggle('hidden', !isUpload);
    urlBox.classList.toggle('hidden', isUpload);
    if (window.WarlokMotion) {
        window.WarlokMotion.panelIn(isUpload ? upBox : urlBox);
    }
    document.getElementById('tabFotoUpload').className = isUpload
        ? 'px-2 py-1 rounded-md bg-[#E74C3C] text-white cursor-pointer'
        : 'px-2 py-1 rounded-md text-[#2C3E50] cursor-pointer';
    document.getElementById('tabFotoUrl').className = !isUpload
        ? 'px-2 py-1 rounded-md bg-[#E74C3C] text-white cursor-pointer'
        : 'px-2 py-1 rounded-md text-[#2C3E50] cursor-pointer';
}

function previewUploadedFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => showPreviewImage(e.target.result);
        reader.readAsDataURL(input.files[0]);
    }
}

function previewUrlImg(url) {
    showPreviewImage(url.trim());
}

function previewCatalogImg(val) {
    if (val) {
        showPreviewImage(CATALOG_BASE_URL + encodeURIComponent(val));
    }
}

function isiFormEdit(p) {
    document.getElementById('judulFormProduk').textContent = 'Edit Produk: ' + p.nama_produk;
    document.getElementById('f_product_id').value = p.id;
    document.getElementById('f_sku').value = p.sku || '';
    document.getElementById('f_nama').value = p.nama_produk || '';
    document.getElementById('f_kategori').value = p.kategori || 'Bahan pokok';
    document.getElementById('f_satuan').value = p.satuan || 'Bungkus (Satuan)';
    document.getElementById('f_harga').value = p.harga || 0;
    document.getElementById('f_stok').value = p.stok || 0;
    document.getElementById('f_min').value = p.stok_minimum || 5;

    document.getElementById('f_foto_file').value = '';
    if (p.gambar && (p.gambar.startsWith('http://') || p.gambar.startsWith('https://'))) {
        switchFotoMode('url');
        document.getElementById('f_foto_url').value = p.gambar;
        document.getElementById('f_gambar_katalog').value = '';
    } else {
        switchFotoMode('upload');
        document.getElementById('f_foto_url').value = '';
        document.getElementById('f_gambar_katalog').value = (!p.gambar || p.gambar.startsWith('uploads/')) ? '' : p.gambar;
    }

    showPreviewImage(p.resolved_img || '');
    document.getElementById('btnSubmitProduk').textContent = 'Perbarui Data Produk';
    document.getElementById('btnBatalEdit').classList.remove('hidden');
    const panel = document.getElementById('panelFormProduk');
    panel.scrollIntoView({ behavior: (window.WarlokMotion && window.WarlokMotion.reducedMotion) ? 'auto' : 'smooth' });
    panel.classList.remove('wl-edit-highlight');
    void panel.offsetWidth;
    panel.classList.add('wl-edit-highlight');
}

function resetFormProduk() {
    document.getElementById('judulFormProduk').textContent = 'Form Tambah / Update Produk Toko';
    document.getElementById('f_product_id').value = '';
    document.getElementById('f_sku').value = '';
    document.getElementById('f_nama').value = '';
    document.getElementById('f_harga').value = 3500;
    document.getElementById('f_stok').value = 25;
    document.getElementById('f_min').value = 5;
    document.getElementById('f_foto_file').value = '';
    document.getElementById('f_foto_url').value = '';
    document.getElementById('f_gambar_katalog').value = '';
    showPreviewImage('');
    document.getElementById('btnSubmitProduk').textContent = 'Simpan Produk ke Toko';
    document.getElementById('btnBatalEdit').classList.add('hidden');
}
</script>
@endpush
