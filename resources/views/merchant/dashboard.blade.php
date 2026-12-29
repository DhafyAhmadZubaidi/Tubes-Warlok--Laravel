@extends('layouts.app')

@section('title', 'WarLok — Dasbor Pemilik Warung')

@section('content')
@php
    $persenTarget = $store->target_bulanan > 0
        ? min(100, round(($omzetSelesai / $store->target_bulanan) * 100, 2))
        : 0;
    $firstPending = $antreanReservasi->first();
@endphp

<!-- 3. BENTO GRID 3-COLUMN LAYOUT (Mengacu penuh pada dashboard.html) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

    <!-- ================= CARD 1: STATUS WARLOK & TARGET (COL-SPAN-4) ================= -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Target Penjualan Bulan Ini</span>
                <form action="{{ route('merchant.toko.toggle') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="text-xs font-semibold px-2.5 py-0.5 rounded-full cursor-pointer transition {{ $store->is_buka ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-[#FDEAEA] text-[#E74C3C] hover:bg-red-200' }}">
                        {{ $store->is_buka ? 'Aktif (Buka)' : 'Tutup' }}
                    </button>
                </form>
            </div>

            <!-- DIGITAL MERCHANT CARD: DEEP ELEGANT NAVY BLUE -->
            <div class="rounded-3xl p-6 bg-gradient-to-br from-[#2C3E50] via-[#243342] to-[#1A252F] text-white shadow-lg shadow-[#2C3E50]/25 relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>
                <div class="absolute -right-2 -top-6 w-28 h-28 rounded-full bg-white/10 pointer-events-none"></div>

                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-[10px] font-semibold text-slate-300 uppercase tracking-widest">Digital Merchant Card</p>
                        <p class="text-base font-extrabold tracking-tight">WarLok Digital</p>
                    </div>
                    <!-- Chip & Contactless Icon -->
                    <div class="flex items-center gap-1.5 opacity-90">
                        <div class="w-8 h-6 rounded-md bg-amber-300/85 border border-amber-200/50 flex items-center justify-center">
                            <div class="w-4 h-3 border border-amber-900/40 rounded-sm"></div>
                        </div>
                        <svg class="w-5 h-5 text-white/80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M8.5 16.5a5 5 0 0 1 0-9"></path>
                            <path d="M12 19a9 9 0 0 0 0-14"></path>
                        </svg>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-slate-300 font-medium mb-1">Capaian Omzet Digital</p>
                    <div class="text-2xl font-extrabold tracking-tight">Rp {{ number_format($omzetSelesai, 0, ',', '.') }}</div>
                    <div class="text-xs text-slate-300/90 font-medium mt-0.5">
                        Target: Rp {{ number_format($store->target_bulanan, 0, ',', '.') }} ({{ $persenTarget }}%)
                    </div>
                </div>

                <!-- Progress bar -->
                <div class="w-full bg-black/25 h-2 rounded-full overflow-hidden mb-4 p-0.5">
                    <div class="bg-[#E74C3C] h-full rounded-full" style="width: {{ max(6, $persenTarget) }}%"></div>
                </div>

                <div class="flex justify-between items-center text-[11px] font-semibold tracking-wider text-slate-300 pt-2 border-t border-white/10">
                    <span class="truncate pr-2">{{ $store->is_buka ? 'AKTIF' : 'TUTUP' }} &bull; {{ strtoupper($store->nama_toko) }}</span>
                    <span>ID: WLK-{{ str_pad((string) $store->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        <!-- Pendapatan Hari Ini Stacked Below -->
        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500">Pendapatan Hari Ini</p>
                <p class="text-xl font-extrabold text-[#2C3E50] tracking-tight mt-0.5">+Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            </div>
            <div class="flex items-center gap-1 bg-[#FDEAEA] text-[#E74C3C] px-3 py-1.5 rounded-full text-xs font-bold">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" viewBox="0 0 24 24">
                    <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
                <span>+12.8%</span>
            </div>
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
                <div class="bg-slate-100 p-1 rounded-full flex text-xs font-bold">
                    <button type="button" id="btnBulanan" onclick="ubahPeriodeTren('bulanan')" class="px-3 py-1 rounded-full bg-[#E74C3C] text-white shadow-sm transition cursor-pointer">Bulanan</button>
                    <button type="button" id="btnTahunan" onclick="ubahPeriodeTren('tahunan')" class="px-3 py-1 rounded-full text-slate-500 hover:text-[#2C3E50] transition cursor-pointer">Tahunan</button>
                </div>
            </div>

            <div class="flex items-baseline gap-2 mb-6">
                <span id="angkaTren" class="text-3xl font-extrabold text-[#2C3E50] tracking-tight">1.428</span>
                <span id="labelTren" class="text-xs font-semibold text-slate-400">Pengunjung / Minggu</span>
            </div>

            <!-- BARS VISUALIZATION -->
            <div class="h-48 flex items-end justify-between gap-2.5 pt-4 px-1">
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div id="bar-0" class="w-full bar-stripes rounded-full transition-all hover:opacity-80" style="height: 55%;" title="Senin: 180 pengunjung"></div>
                    <span class="text-[10px] font-bold text-slate-400">SEN</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div id="bar-1" class="w-full bar-stripes rounded-full transition-all hover:opacity-80" style="height: 40%;" title="Selasa: 140 pengunjung"></div>
                    <span class="text-[10px] font-bold text-slate-400">SEL</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div id="bar-2" class="w-full bar-stripes rounded-full transition-all hover:opacity-80" style="height: 70%;" title="Rabu: 230 pengunjung"></div>
                    <span class="text-[10px] font-bold text-slate-400">RAB</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end relative">
                    <div class="absolute -top-7 px-1.5 py-0.5 rounded-full bg-[#E74C3C] text-white text-[9px] font-extrabold whitespace-nowrap shadow-sm">
                        +17.8%
                    </div>
                    <div id="bar-3" class="w-full bg-[#E74C3C] rounded-full shadow-md shadow-[#E74C3C]/25 transition-all hover:scale-105" style="height: 92%;" title="Kamis: 340 pengunjung (Paling Ramai)"></div>
                    <span class="text-[10px] font-extrabold text-[#E74C3C]">KAM</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div id="bar-4" class="w-full bar-stripes rounded-full transition-all hover:opacity-80" style="height: 80%;" title="Jumat: 290 pengunjung"></div>
                    <span class="text-[10px] font-bold text-slate-400">JUM</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div id="bar-5" class="w-full bar-stripes rounded-full transition-all hover:opacity-80" style="height: 60%;" title="Sabtu: 210 pengunjung"></div>
                    <span class="text-[10px] font-bold text-slate-400">SAB</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                    <div id="bar-6" class="w-full bar-stripes rounded-full transition-all hover:opacity-80" style="height: 35%;" title="Minggu: 110 pengunjung"></div>
                    <span class="text-[10px] font-bold text-slate-400">MIN</span>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-3 flex items-center justify-between text-xs text-slate-500 font-medium">
            <span class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#E74C3C]"></span>
                <span>Hari terpadat: Kamis (Pra-Kuliah Umum)</span>
            </span>
            <span class="text-slate-400">Radius {{ $store->jarak_meter }}m</span>
        </div>
    </section>

    <!-- ================= CARD 3: RESERVASI MENUNGGU PICK-UP (COL-SPAN-4) ================= -->
    <section class="card-bubble p-6 lg:col-span-4 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-extrabold text-[#2C3E50] text-base">Antrean Reservasi Aktif</h3>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#FDEAEA] text-[#E74C3C] border border-[#E74C3C]/20 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E74C3C]"></span>
                    <span>Siap Diambil</span>
                </span>
            </div>
            <p class="text-xs text-slate-400 font-medium mb-4">Antrean lock-stock aktif, menunggu pick-up</p>

            <!-- Big Gauge Number Style + Sparkline SVG Chart -->
            <div class="bg-slate-50 border border-slate-200/70 rounded-3xl p-5 mb-4">
                <div class="flex items-baseline justify-between">
                    <div>
                        <span class="text-4xl font-extrabold tracking-tight text-[#2C3E50]">{{ $antreanReservasi->count() }}</span>
                        <span class="text-base font-bold text-[#E74C3C] ml-1">Pesanan</span>
                    </div>
                    <span class="text-xs font-bold text-slate-600 bg-white px-2.5 py-1 rounded-full border border-slate-200">
                        Est. Rp {{ number_format($estimasiAntrean, 0, ',', '.') }}
                    </span>
                </div>

                <div class="mt-4">
                    <svg class="w-full h-12" fill="none" viewBox="0 0 200 40">
                        <path d="M0 30 Q 30 10, 60 25 T 120 15 T 160 8 T 200 18" stroke="#E74C3C" stroke-linecap="round" stroke-width="2.5"></path>
                        <path d="M0 30 Q 30 10, 60 25 T 120 15 T 160 8 T 200 18 L 200 40 L 0 40 Z" fill="url(#sparkline-grad-coral)" opacity="0.15"></path>
                        <circle cx="160" cy="8" fill="#E74C3C" r="4" stroke="#FFFFFF" stroke-width="2"></circle>
                        <defs>
                            <linearGradient gradientUnits="userSpaceOnUse" id="sparkline-grad-coral" x1="0" x2="0" y1="0" y2="40">
                                <stop stop-color="#E74C3C"></stop>
                                <stop offset="1" stop-color="#E74C3C" stop-opacity="0"></stop>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>

            @if($firstPending)
                <div class="text-xs text-slate-600 bg-slate-50 border border-slate-200/60 rounded-2xl p-3 mb-3 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <div class="truncate pr-2">
                            <span class="font-mono font-bold text-[#2C3E50]">{{ $firstPending->kode_reservasi }}</span>
                            <span class="text-gray-500 ml-1">{{ $firstPending->product->nama_produk ?? '' }} (x{{ $firstPending->jumlah }})</span>
                        </div>
                        <span class="font-bold text-[#E74C3C] shrink-0">{{ $firstPending->user->name ?? '' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-[10px]">
                        @if($firstPending->isPaid() && $firstPending->isOnlinePayment())
                            <span class="bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded">Lunas Online</span>
                        @elseif($firstPending->payment_status === 'pending_payment')
                            <span class="bg-amber-100 text-amber-800 font-bold px-2 py-0.5 rounded">Menunggu Pembayaran</span>
                        @else
                            <span class="bg-slate-200 text-[#2C3E50] font-bold px-2 py-0.5 rounded">Bayar di Warung</span>
                        @endif
                    </div>
                </div>
            @else
                <div class="text-xs text-slate-600 flex items-center justify-between mb-4 px-1">
                    <span>Rata-rata waktu tunggu: <strong class="text-[#2C3E50]">12 menit</strong></span>
                    <span class="text-[#2C3E50] font-semibold">Tepat Waktu 96%</span>
                </div>
            @endif
        </div>

        <!-- Bottom Action Buttons Pills -->
        <div class="grid grid-cols-2 gap-3 pt-2">
            @if($firstPending)
                @php
                    $firstBlockedOnline = $firstPending->status === 'ready' && $firstPending->isOnlinePayment() && ! $firstPending->isPaid();
                @endphp
                <form action="{{ route('merchant.reservasi.update', $firstPending) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    @if($firstPending->status === 'pending')
                        <input type="hidden" name="aksi" value="terima">
                        <button type="submit" class="w-full py-3 rounded-full bg-[#2C3E50] text-white font-bold text-xs hover:bg-slate-700 transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Terima</span>
                        </button>
                    @else
                        <input type="hidden" name="aksi" value="selesai">
                        <button type="submit" class="w-full py-3 rounded-full bg-[#E74C3C] text-white font-bold text-xs hover:bg-[#D63031] disabled:opacity-40 disabled:cursor-not-allowed transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer" {{ $firstBlockedOnline ? 'disabled' : '' }}>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>{{ $firstBlockedOnline ? 'Menunggu Lunas' : 'Selesai Ambil' }}</span>
                        </button>
                    @endif
                </form>
                <a href="{{ route('merchant.reservasi') }}" class="w-full py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-[#2C3E50] font-bold text-xs transition text-center">
                    Semua Antrean
                </a>
            @else
                <a href="{{ route('merchant.reservasi') }}" class="col-span-2 w-full py-3 rounded-full bg-slate-100 hover:bg-slate-200 text-[#2C3E50] font-bold text-xs transition text-center">
                    Lihat Riwayat Reservasi Toko
                </a>
            @endif
        </div>
    </section>

    <!-- ================= CARD 4: HISTORI VALIDASI KOMUNITAS (COL-SPAN-7) ================= -->
    <section class="card-bubble p-6 lg:col-span-7 flex flex-col justify-between hover:shadow-lg transition-shadow">
        <div>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-extrabold text-[#2C3E50] text-base">Aktivitas Terbaru & Validasi Komunitas</h3>
                    <p class="text-xs text-slate-400 font-medium">Laporan realtime mahasiswa sekitar kosan & kampus terhadap {{ $store->nama_toko }}</p>
                </div>
                <a href="{{ route('merchant.ulasan') }}" class="text-xs font-bold text-[#E74C3C] hover:underline flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            </div>

            <div class="space-y-3">
                @forelse($produkValidasi as $pv)
                    @php
                        $dilaporkanKosong = $pv->vote_kosong > $pv->vote_sesuai || (! $pv->is_aktif && $pv->vote_kosong > 0);
                    @endphp
                    <div class="p-3.5 rounded-2xl {{ $dilaporkanKosong ? 'bg-[#FDEAEA]/60 hover:bg-[#FDEAEA]/80 border-[#E74C3C]/20' : 'bg-slate-50/70 hover:bg-slate-100/70 border-slate-100' }} transition flex items-center justify-between border">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl {{ $dilaporkanKosong ? 'bg-[#FDEAEA] text-[#E74C3C]' : 'bg-slate-200 text-[#2C3E50]' }} font-bold flex items-center justify-center shrink-0">
                                @if($dilaporkanKosong)
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-[#2C3E50]">{{ $pv->nama_produk }}</h4>
                                <p class="text-xs text-slate-500 font-medium">{{ $pv->kategori }} &bull; {{ $pv->vote_sesuai }} Sesuai / {{ $pv->vote_kosong }} Kosong</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            @if($dilaporkanKosong)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#FDEAEA] text-[#E74C3C]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#E74C3C]"></span>
                                    <span>Dilaporkan Kosong</span>
                                </span>
                                <span class="text-xs md:text-sm font-extrabold text-[#E74C3C] w-24 text-right">
                                    x{{ $pv->stok }} Stok
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-[#2C3E50]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#2C3E50]"></span>
                                    <span>Sesuai</span>
                                </span>
                                <span class="text-xs md:text-sm font-extrabold text-[#2C3E50] w-24 text-right">
                                    x{{ $pv->stok }} Stok
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 py-4 text-center">Belum ada produk terdaftar di inventaris warung.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>Diverifikasi melalui {{ $totalVotes }} voting mahasiswa sekitar kampus</span>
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
                <span class="w-8 h-8 rounded-full bg-[#FDEAEA] text-[#E74C3C] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </span>
            </div>

            <div class="flex items-baseline justify-between mb-5">
                <div>
                    <span class="text-4xl font-extrabold tracking-tight text-[#E74C3C]">{{ $stokUrgent->count() }}</span>
                    <span class="text-lg font-bold text-[#2C3E50] ml-1.5">Barang Urgent</span>
                </div>
                <span class="text-xs font-semibold text-slate-400">Segera belanja ke grosir</span>
            </div>

            <!-- Paling Urgent Section with Avatars -->
            <div class="bg-[#FDEAEA]/50 border border-[#E74C3C]/20 rounded-3xl p-4 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-[#E74C3C] uppercase tracking-wider">Permintaan Mahasiswa</span>
                    <div class="flex items-center -space-x-2">
                        <div class="w-6 h-6 rounded-full bg-slate-300 text-[10px] font-bold text-slate-700 flex items-center justify-center border-2 border-white">R</div>
                        <div class="w-6 h-6 rounded-full bg-rose-200 text-[10px] font-bold text-[#E74C3C] flex items-center justify-center border-2 border-white">S</div>
                        <div class="w-6 h-6 rounded-full bg-amber-200 text-[10px] font-bold text-amber-900 flex items-center justify-center border-2 border-white">B</div>
                        <div class="w-6 h-6 rounded-full bg-[#2C3E50] text-[9px] font-bold text-white flex items-center justify-center border-2 border-white">+2</div>
                    </div>
                </div>

                <div class="space-y-2">
                    @forelse($stokUrgent->take(3) as $urgent)
                        <div class="flex items-center justify-between text-xs py-1.5 border-b border-[#E74C3C]/15 last:border-0">
                            <span class="font-bold text-[#2C3E50]">{{ $urgent->nama_produk }}</span>
                            <span class="font-extrabold text-[#E74C3C] bg-[#FDEAEA] px-2 py-0.5 rounded-full">
                                Sisa {{ $urgent->stok }} (Min {{ $urgent->stok_minimum }})
                            </span>
                        </div>
                    @empty
                        <div class="text-xs text-emerald-700 font-semibold py-2">
                            Seluruh item inventaris berada pada stok aman.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <a href="{{ route('merchant.inventaris') }}" class="w-full py-3 rounded-full bg-[#2C3E50] text-white font-bold text-xs hover:bg-[#1A252F] transition flex items-center justify-center gap-2">
            <svg class="w-4 h-4 text-[#E74C3C]" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" viewBox="0 0 24 24">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span>Buka Kelola Toko & Restock</span>
        </a>
    </section>

</div>
@endsection

@push('scripts')
<script>
function ubahPeriodeTren(mode) {
    const btnBulanan = document.getElementById('btnBulanan');
    const btnTahunan = document.getElementById('btnTahunan');
    const angka = document.getElementById('angkaTren');
    const label = document.getElementById('labelTren');
    const heights = mode === 'bulanan'
        ? ['55%', '40%', '70%', '92%', '80%', '60%', '35%']
        : ['65%', '52%', '78%', '96%', '85%', '72%', '48%'];

    if (mode === 'bulanan') {
        btnBulanan.className = 'px-3 py-1 rounded-full bg-[#E74C3C] text-white shadow-sm transition cursor-pointer';
        btnTahunan.className = 'px-3 py-1 rounded-full text-slate-500 hover:text-[#2C3E50] transition cursor-pointer';
        angka.textContent = '1.428';
        label.textContent = 'Pengunjung / Minggu';
    } else {
        btnTahunan.className = 'px-3 py-1 rounded-full bg-[#E74C3C] text-white shadow-sm transition cursor-pointer';
        btnBulanan.className = 'px-3 py-1 rounded-full text-slate-500 hover:text-[#2C3E50] transition cursor-pointer';
        angka.textContent = '18.640';
        label.textContent = 'Pengunjung / Tahun';
    }

    heights.forEach((h, idx) => {
        const el = document.getElementById('bar-' + idx);
        if (el) el.style.height = h;
    });
}
</script>
@endpush
