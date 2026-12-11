@extends('layouts.app')

@section('title', 'WarLok — Dasbor Pemilik Warung')

@section('content')
@php
    $persenTarget = $store->target_bulanan > 0
        ? min(100, round(($omzetSelesai / $store->target_bulanan) * 100, 1))
        : 0;
@endphp

<!-- BENTO GRID 3-COLUMN LAYOUT (Mengacu langsung pada dashboard.html) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

    <!-- ================= CARD 1: STATUS WARLOK & TARGET (COL-SPAN-4) ================= -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Target Penjualan Bulan Ini</span>
                <form action="{{ route('merchant.toko.toggle') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs font-bold px-3 py-1 rounded-full cursor-pointer transition {{ $store->is_buka ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-[#FDEAEA] text-[#E74C3C] hover:bg-red-200' }}">
                        {{ $store->is_buka ? '● Toko Buka (Klik Tutup)' : '● Toko Tutup (Klik Buka)' }}
                    </button>
                </form>
            </div>

            <!-- DIGITAL MERCHANT CARD -->
            <div class="rounded-3xl p-6 bg-gradient-to-br from-[#2C3E50] via-[#243342] to-[#1A252F] text-white shadow-lg shadow-[#2C3E50]/25 relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="absolute -right-2 -top-6 w-28 h-28 rounded-full bg-white/10 pointer-events-none"></div>

                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest">Digital Merchant Card</p>
                        <p class="text-base font-extrabold tracking-tight">WarLok Digital</p>
                    </div>
                    <div class="w-8 h-6 rounded-md bg-amber-300/85 border border-amber-200/50 flex items-center justify-center">
                        <div class="w-4 h-3 border border-amber-900/40 rounded-sm"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-slate-300 font-medium mb-1">Capaian Omzet Reservasi Selesai</p>
                    <div class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($omzetSelesai, 0, ',', '.') }}</div>
                    <div class="text-xs text-slate-300/90 font-medium mt-0.5">
                        Target: Rp {{ number_format($store->target_bulanan, 0, ',', '.') }} ({{ $persenTarget }}%)
                    </div>
                </div>

                <div class="w-full bg-black/25 h-2 rounded-full overflow-hidden mb-4 p-0.5">
                    <div class="bg-[#E74C3C] h-full rounded-full" style="width: {{ max(5, $persenTarget) }}%"></div>
                </div>

                <div class="flex justify-between items-center text-[11px] font-semibold tracking-wider text-slate-300 pt-2 border-t border-white/10">
                    <span class="truncate pr-2">{{ strtoupper($store->nama_toko) }}</span>
                    <span>{{ $store->nomor_legalitas }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Pendapatan Hari Ini</p>
                <p class="text-xl font-extrabold text-[#2C3E50] tracking-tight mt-0.5">+Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            </div>
            <span class="bg-[#FDEAEA] text-[#E74C3C] px-3 py-1.5 rounded-full text-xs font-bold">
                Radius {{ $store->jarak_meter }}m
            </span>
        </div>
    </section>

    <!-- ================= CARD 2: TREN KUNJUNGAN & PENCARIAN (COL-SPAN-4) ================= -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Tren Kunjungan Mahasiswa</h3>
                    <p class="text-xs text-slate-400 font-medium">Berdasarkan pencarian stok terdekat</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-[#E74C3C] text-white text-xs font-bold">Mingguan</span>
            </div>

            <div class="flex items-baseline gap-2 mb-6">
                <span class="text-3xl font-extrabold text-[#2C3E50] tracking-tight">1.428</span>
                <span class="text-xs font-semibold text-slate-400">Pencarian / Minggu</span>
            </div>

            <div class="h-44 flex items-end justify-between gap-2.5 pt-4 px-1">
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div class="w-full bar-stripes rounded-full" style="height: 55%;"></div>
                    <span class="text-[10px] font-bold text-slate-400">SEN</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div class="w-full bar-stripes rounded-full" style="height: 40%;"></div>
                    <span class="text-[10px] font-bold text-slate-400">SEL</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div class="w-full bar-stripes rounded-full" style="height: 70%;"></div>
                    <span class="text-[10px] font-bold text-slate-400">RAB</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end relative">
                    <div class="absolute -top-6 px-1.5 py-0.5 rounded-full bg-[#E74C3C] text-white text-[9px] font-extrabold">+17.8%</div>
                    <div class="w-full bg-[#E74C3C] rounded-full shadow-md" style="height: 92%;"></div>
                    <span class="text-[10px] font-extrabold text-[#E74C3C]">KAM</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div class="w-full bar-stripes rounded-full" style="height: 80%;"></div>
                    <span class="text-[10px] font-bold text-slate-400">JUM</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div class="w-full bar-stripes rounded-full" style="height: 60%;"></div>
                    <span class="text-[10px] font-bold text-slate-400">SAB</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div class="w-full bar-stripes rounded-full" style="height: 35%;"></div>
                    <span class="text-[10px] font-bold text-slate-400">MIN</span>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 flex items-center justify-between text-xs text-slate-500 font-medium">
            <span class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#E74C3C]"></span> Hari terpadat: Kamis
            </span>
            <span class="font-bold text-[#2C3E50]">Akurasi: {{ $skorAkurasi }}%</span>
        </div>
    </section>

    <!-- ================= CARD 3: ANTREAN RESERVASI AKTIF (COL-SPAN-4) ================= -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-extrabold text-[#2C3E50] text-base">Antrean Reservasi Aktif</h3>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#FDEAEA] text-[#E74C3C]">
                    Pick-Up Toko
                </span>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-4">Pesanan hold-stok konsumen yang menunggu disiapkan</p>

            <div class="bg-slate-50 border border-slate-200/70 rounded-2xl p-4 mb-4 flex items-baseline justify-between">
                <div>
                    <span class="text-3xl font-extrabold tracking-tight text-[#2C3E50]">{{ $antreanReservasi->count() }}</span>
                    <span class="text-sm font-bold text-[#E74C3C] ml-1">Pesanan</span>
                </div>
                <span class="text-xs font-bold text-slate-600 bg-white px-2.5 py-1 rounded-full border border-slate-200">
                    Est. Rp {{ number_format($estimasiAntrean, 0, ',', '.') }}
                </span>
            </div>

            <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                @forelse($antreanReservasi as $antrean)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="font-mono font-bold bg-[#2C3E50] text-white px-2 py-0.5 rounded">{{ $antrean->kode_reservasi }}</span>
                            <span class="font-bold text-[#E74C3C]">Rp {{ number_format($antrean->total_harga, 0, ',', '.') }}</span>
                        </div>
                        <p class="font-bold text-[#2C3E50]">{{ $antrean->product->nama_produk ?? '-' }} (x{{ $antrean->jumlah }})</p>
                        <p class="text-gray-500">Pemesan: <b>{{ $antrean->user->name ?? 'Konsumen' }}</b></p>

                        <div class="flex gap-1.5 pt-1">
                            @if($antrean->status === 'pending')
                                <form action="{{ route('merchant.reservasi.update', $antrean) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="aksi" value="terima">
                                    <button type="submit" class="w-full py-1.5 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-lg cursor-pointer">Terima</button>
                                </form>
                            @endif
                            <form action="{{ route('merchant.reservasi.update', $antrean) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="selesai">
                                <button type="submit" class="w-full py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg cursor-pointer">✔ Selesai Ambil</button>
                            </form>
                            <form action="{{ route('merchant.reservasi.update', $antrean) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="tolak">
                                <button type="submit" class="px-2.5 py-1.5 bg-[#E74C3C] hover:bg-red-700 text-white font-bold rounded-lg cursor-pointer">✕</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-6">Tidak ada antrean reservasi yang menunggu saat ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ================= CARD 4: VALIDASI KOMUNITAS TERHADAP TOKO INI (COL-SPAN-7) ================= -->
    <section class="card-bubble p-6 lg:col-span-7 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Aktivitas Validasi Stok & Ulasan Toko Anda</h3>
                    <p class="text-xs text-slate-400 font-medium">Laporan konsumen terhadap produk di {{ $store->nama_toko }}</p>
                </div>
                <a href="{{ route('merchant.ulasan') }}" class="text-xs font-bold text-[#E74C3C] hover:underline">
                    Review Semua Ulasan →
                </a>
            </div>

            <div class="space-y-3">
                @forelse($produkValidasi as $pv)
                    <div class="p-3.5 rounded-2xl {{ $pv->vote_kosong > 0 ? 'bg-[#FDEAEA]/60 border-[#E74C3C]/20' : 'bg-slate-50/70 border-slate-100' }} flex items-center justify-between border">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl {{ $pv->vote_kosong > 0 ? 'bg-[#FDEAEA] text-[#E74C3C]' : 'bg-slate-200 text-[#2C3E50]' }} font-bold flex items-center justify-center text-sm">
                                {{ $pv->vote_kosong > 0 ? '⚠️' : '📦' }}
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#2C3E50]">{{ $pv->nama_produk }}</h4>
                                <p class="text-xs text-slate-500 font-medium">{{ $pv->kategori }} • 👍 {{ $pv->vote_sesuai }} Sesuai | 👎 {{ $pv->vote_kosong }} Kosong</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            @if($pv->vote_kosong > $pv->vote_sesuai)
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#FDEAEA] text-[#E74C3C]">Dilaporkan Kosong</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Stok Sesuai</span>
                            @endif
                            <span class="text-xs font-extrabold text-[#2C3E50]">Stok: {{ $pv->stok }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 py-4 text-center">Belum ada produk terdaftar di inventaris toko.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Total ulasan konsumen masuk: <b>{{ $store->reviews()->count() }} ulasan</b></span>
            <span class="font-semibold text-[#2C3E50]">Skor Akurasi Warung: {{ $skorAkurasi }}%</span>
        </div>
    </section>

    <!-- ================= CARD 5: KEBUTUHAN STOK URGENT (COL-SPAN-5) ================= -->
    <section class="card-bubble p-6 lg:col-span-5 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Peringatan Kebutuhan</span>
                    <h3 class="font-extrabold text-[#2C3E50] text-base mt-0.5">Total Item Hampir Habis</h3>
                </div>
                <span class="w-8 h-8 rounded-full bg-[#FDEAEA] text-[#E74C3C] flex items-center justify-center font-bold text-xs">⚠️</span>
            </div>

            <div class="flex items-baseline justify-between mb-5">
                <div>
                    <span class="text-4xl font-extrabold tracking-tight text-[#E74C3C]">{{ $stokUrgent->count() }}</span>
                    <span class="text-lg font-bold text-[#2C3E50] ml-1.5">Barang Urgent</span>
                </div>
                <span class="text-xs font-semibold text-slate-400">Stok ≤ batas minimum</span>
            </div>

            <div class="bg-[#FDEAEA]/50 border border-[#E74C3C]/20 rounded-3xl p-4 mb-4">
                <span class="text-xs font-bold text-[#E74C3C] uppercase tracking-wider block mb-2.5">Daftar Restock Segera</span>
                <div class="space-y-2">
                    @forelse($stokUrgent->take(4) as $urgent)
                        <div class="flex items-center justify-between text-xs py-1.5 border-b border-[#E74C3C]/15 last:border-0">
                            <span class="font-bold text-[#2C3E50]">{{ $urgent->nama_produk }}</span>
                            <span class="font-extrabold text-[#E74C3C] bg-[#FDEAEA] px-2.5 py-0.5 rounded-full">
                                Sisa {{ $urgent->stok }} (Min {{ $urgent->stok_minimum }})
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-emerald-700 font-semibold py-2">✔ Seluruh stok barang berada di atas batas minimum aman!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <a href="{{ route('merchant.inventaris') }}" class="w-full py-3 rounded-full bg-[#2C3E50] text-white font-bold text-xs hover:bg-[#1A252F] transition flex items-center justify-center gap-2">
            <span>📦</span>
            <span>Kelola & Tambah Stok Inventaris</span>
        </a>
    </section>

</div>
@endsection
