@extends('layouts.app')

@section('title', 'WarLok — Kelola Inventaris Toko')

@section('content')
<section class="space-y-6">

    <!-- Header Mengacu pada inventaris.html -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#2C3E50]">Inventaris Toko & Master Data Produk</h2>
            <p class="text-sm text-gray-500">Kelola varian, harga, stok barang, fitur quick-toggle status, dan peringatan stok menipis untuk <b>{{ $store->nama_toko }}</b>.</p>
        </div>
        <button type="button" onclick="resetFormProduk()" class="px-4 py-2.5 bg-[#E74C3C] hover:bg-red-700 text-white text-xs font-bold rounded-xl cursor-pointer transition shrink-0 inline-flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Barang Baru</span>
        </button>
    </div>

    <!-- Form Tambah / Update Stok Cepat -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200">
        <h3 id="judulFormProduk" class="text-base font-extrabold text-[#2C3E50] mb-4">Form Tambah / Update Barang Kios</h3>

        <form action="{{ route('merchant.inventaris.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            @csrf
            <input type="hidden" name="product_id" id="f_product_id" value="">

            <div>
                <label class="block font-bold mb-1">Kode SKU (Opsional)</label>
                <input type="text" name="sku" id="f_sku" placeholder="Otomatis jika dikosongkan"
                       class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
            </div>

            <div>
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
                    <option value="Tabung">Tabung</option>
                </select>
            </div>

            <div>
                <label class="block font-bold mb-1">Harga Jual (Rp)</label>
                <input type="number" name="harga" id="f_harga" value="3500" min="100" required
                       class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
            </div>

            <div>
                <label class="block font-bold mb-1">Jumlah Stok</label>
                <input type="number" name="stok" id="f_stok" value="25" min="0" required
                       class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
            </div>

            <div>
                <label class="block font-bold mb-1">Batas Stok Minimum</label>
                <input type="number" name="stok_minimum" id="f_min" value="5" min="1"
                       class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none" />
            </div>

            <div>
                <label class="block font-bold mb-1">Gambar Katalog</label>
                <select name="gambar" id="f_gambar" class="w-full p-2.5 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:outline-none">
                    <option value="">Tanpa Gambar (Default)</option>
                    <option value="indomie goreng cabe ijo.jpeg">Indomie Goreng</option>
                    <option value="indomie soto.jpeg">Indomie Soto</option>
                    <option value="beras.jpeg">Beras Karung</option>
                    <option value="telur.jpeg">Telur Ayam</option>
                    <option value="air kemasan.jpeg">Air Mineral</option>
                    <option value="sabun.jpeg">Sabun Cuci Piring</option>
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-4 flex justify-end gap-2 pt-1">
                <button type="button" id="btnBatalEdit" onclick="resetFormProduk()" class="hidden px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-[#2C3E50] font-bold rounded-xl cursor-pointer">
                    Batal Edit
                </button>
                <button type="submit" id="btnSubmitProduk" class="px-6 py-2.5 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl cursor-pointer transition">
                    Simpan Stok ke Inventaris
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Inventaris Toko & Quick Toggle -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200">
        <h3 class="text-base font-extrabold text-[#2C3E50] mb-4">Daftar Inventaris {{ $store->nama_toko }}</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-400 uppercase">
                        <th class="py-3 px-2">SKU</th>
                        <th class="py-3 px-2">NAMA BARANG & VARIAN</th>
                        <th class="py-3 px-2">HARGA</th>
                        <th class="py-3 px-2">STOK SAAT INI</th>
                        <th class="py-3 px-2">PERINGATAN STOK</th>
                        <th class="py-3 px-2">QUICK-TOGGLE STATUS</th>
                        <th class="py-3 px-2 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $p)
                        <tr class="hover:bg-slate-50/80">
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
                                            onclick='isiFormEdit(@json($p))'
                                            class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-[#2C3E50] font-bold rounded-lg cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('merchant.inventaris.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->nama_produk }}?')">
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
                            <td colspan="7" class="py-8 text-center text-gray-500">
                                Belum ada produk di inventaris toko Anda. Silakan tambahkan melalui form di atas.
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
<script>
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
    document.getElementById('f_gambar').value = p.gambar || '';
    document.getElementById('btnSubmitProduk').textContent = 'Perbarui Data Produk';
    document.getElementById('btnBatalEdit').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetFormProduk() {
    document.getElementById('judulFormProduk').textContent = 'Form Tambah / Update Barang Kios';
    document.getElementById('f_product_id').value = '';
    document.getElementById('f_sku').value = '';
    document.getElementById('f_nama').value = '';
    document.getElementById('f_harga').value = 3500;
    document.getElementById('f_stok').value = 25;
    document.getElementById('f_min').value = 5;
    document.getElementById('f_gambar').value = '';
    document.getElementById('btnSubmitProduk').textContent = 'Simpan Stok ke Inventaris';
    document.getElementById('btnBatalEdit').classList.add('hidden');
}
</script>
@endpush
