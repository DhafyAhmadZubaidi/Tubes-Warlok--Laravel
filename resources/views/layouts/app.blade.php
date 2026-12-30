<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'WarLok Dasbor')</title>
    @include('partials.theme-head')
    @stack('styles')
</head>
<body class="bg-[#F5F5F5] text-[#2C3E50]">

@php
    $currentUser = auth()->user();
    $roleLabel = match($currentUser->role) {
        'admin' => 'ADMINISTRATOR',
        'merchant' => 'MITRA WARUNG',
        default => 'KONSUMEN / MAHASISWA',
    };
    $displayGreeting = match($currentUser->role) {
        'admin' => 'Halo, ' . $currentUser->name,
        'merchant' => 'Selamat Datang, ' . ($currentUser->store->nama_toko ?? $currentUser->name),
        default => 'Halo, ' . $currentUser->name,
    };
    $displaySub = match($currentUser->role) {
        'admin' => 'Pengelolaan pengguna, pengaturan role akun, dan pemantauan ekosistem WarLok',
        'merchant' => 'Ringkasan performa, jam operasional, dan pengelolaan toko harian',
        default => 'Pilih warung lokal di sekitar kamu, belanja kebutuhan harian, dan reservasi ambil di tempat',
    };
    $profilRoute = $currentUser->isMerchant() ? route('merchant.profil') : route('konsumen.profil');
    $navCartQty = ($currentUser->isKonsumen() && \Illuminate\Support\Facades\Schema::hasTable('cart_items'))
        ? (int) $currentUser->cartItems()->sum('jumlah')
        : 0;
    $avatarUrl = $currentUser->avatarUrl();
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- ================= 1. SIDEBAR KIRI (MENU UTAMA SESUAI ROLE) ================= -->
    <aside class="w-full lg:w-64 lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:h-screen lg:overflow-y-auto bg-[#2C3E50] text-white flex flex-col justify-between p-4 shrink-0">
        <div>
            <!-- Logo Aplikasi -->
            <div class="wl-vt-brand flex items-center gap-3 pb-4 border-b border-slate-600">
                <div class="w-10 h-10 rounded-xl bg-[#E74C3C] flex items-center justify-center text-white shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-bold leading-none">WarLok Dasbor</h1>
                    <p class="text-[11px] text-gray-300 mt-1 uppercase">{{ $roleLabel }}</p>
                </div>
            </div>

            <!-- Kartu Ringkas Role Aktif -->
            <div class="my-4 bg-slate-800 p-3 rounded-xl border border-slate-700/80">
                <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Akun Aktif</p>
                <p class="text-xs font-bold text-white truncate">{{ $currentUser->name }}</p>
                <div class="mt-2 flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-[#E74C3C] text-[10px] font-bold uppercase text-white">{{ $currentUser->role }}</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Aktif</span>
                    </span>
                </div>
            </div>

            <!-- Menu Navigasi Berdasarkan Role -->
            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 px-2 mb-2">MENU UTAMA</p>
            <nav class="space-y-1">
                @if($currentUser->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Overview (Dashboard)</span>
                    </a>
                    <a href="{{ route('admin.verifikasi') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('admin.verifikasi*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <span>Kelola Akun & User Role</span>
                    </a>
                @endif

                @if($currentUser->isKonsumen())
                    <a href="{{ route('konsumen.dashboard') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.dashboard') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Overview (Dashboard)</span>
                    </a>
                    <a href="{{ route('konsumen.showcase') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.showcase*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>Showcase & Peta Warung</span>
                    </a>
                    <a href="{{ route('konsumen.reservasi') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center justify-between gap-2 transition {{ request()->routeIs('konsumen.reservasi*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            <span>Reservasi Barang</span>
                        </span>
                        <span id="sidebarCartBadge" class="{{ $navCartQty > 0 ? 'inline-flex' : 'hidden' }} items-center gap-1 px-2 py-0.5 rounded-full bg-[#E74C3C] text-white text-[10px] font-extrabold shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            <span id="sidebarCartCount">{{ $navCartQty }}</span>
                        </span>
                    </a>
                    <a href="{{ route('konsumen.ulasan') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.ulasan*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                        <span>Ulasan Komunitas</span>
                    </a>
                @endif

                @if($currentUser->isMerchant())
                    <a href="{{ route('merchant.dashboard') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.dashboard') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Overview (Dashboard)</span>
                    </a>
                    <!-- Poin 5: Kelola Stok diganti menjadi Kelola Toko -->
                    <a href="{{ route('merchant.inventaris') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.inventaris*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                        </svg>
                        <span>Kelola Toko</span>
                    </a>
                    <a href="{{ route('merchant.reservasi') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.reservasi*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span>Reservasi Masuk</span>
                    </a>
                    <a href="{{ route('merchant.ulasan') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.ulasan*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                        </svg>
                        <span>Review Ulasan Toko</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Poin 8: Logout & Bantuan Warung di Sidebar HANYA untuk Admin (Konsumen & Merchant pindah ke pojok kanan atas) -->
        @if($currentUser->isAdmin())
            <div class="pt-4 border-t border-slate-600 mt-6 space-y-3">
                <form action="{{ route('logout') }}" method="POST"
                      data-verify-title="Konfirmasi Logout Admin"
                      data-verify-message="Apakah Anda yakin ingin keluar dari sesi Administrator WarLok?"
                      data-verify-button="Ya, Logout Sekarang">
                    @csrf
                    <button type="submit" data-magnetic class="w-full px-4 py-2.5 rounded-xl bg-[#E74C3C] hover:bg-red-700 text-white text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>Logout Keluar</span>
                    </button>
                </form>

                <button type="button" onclick="openBantuanWarung()" class="w-full text-left bg-slate-800 hover:bg-slate-700 p-3 rounded-xl flex items-center gap-3 cursor-pointer transition">
                    <span class="w-8 h-8 rounded-full bg-[#E74C3C] flex items-center justify-center text-white shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold">Bantuan Warung</p>
                        <p class="text-[10px] text-gray-400">Layanan Sistem 24/7</p>
                    </div>
                </button>
            </div>
        @else
            <div class="pt-4 border-t border-slate-700/80 mt-6">
                <p class="text-[10px] text-slate-400 leading-relaxed px-1">
                    Pengaturan Profil, Role Akun, Bantuan Warung, dan Logout tersedia pada menu foto profil di pojok kanan atas.
                </p>
            </div>
        @endif
    </aside>

    <!-- ================= 2. AREA KANAN (HEADER & KONTEN BLADE) ================= -->
    <div class="flex-1 flex flex-col min-h-screen min-w-0 lg:ml-64">

        <!-- Header Atas dengan Ukuran Font, Dark Mode, Waktu Live, & Dropdown Profil -->
        <header class="bg-white border-b border-gray-200 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
            <div class="wl-vt-greeting">
                <h2 class="text-base font-extrabold text-[#2C3E50]">{{ $displayGreeting }}</h2>
                <p class="text-xs text-gray-500">{{ $displaySub }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">

                <!-- Poin 3: Waktu Live + Tanggal, Bulan, dan Tahun -->
                <div class="px-3 py-1.5 bg-[#F5F5F5] border border-gray-300 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-[#E74C3C] shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="warlok-live-date hidden sm:inline">{{ now()->translatedFormat('D, d F Y') }}</span>
                    <span class="hidden sm:inline text-gray-400">|</span>
                    <span class="warlok-live-time font-mono font-bold text-[#E74C3C]">{{ now()->format('H:i:s') }} WIB</span>
                </div>

                <!-- Poin 1: Pengatur Ukuran Font (A-, A, A+, A++) -->
                <div class="inline-flex items-center bg-[#F5F5F5] border border-gray-300 rounded-xl p-0.5 text-[11px] font-extrabold" role="group" aria-label="Ukuran Font">
                    <button type="button" data-set-font="sm" onclick="setWarlokFontSize('sm')" class="px-2 py-1 rounded-lg text-[#2C3E50] hover:bg-gray-200/60 cursor-pointer transition" title="Ukuran Font Kecil">A-</button>
                    <button type="button" data-set-font="md" onclick="setWarlokFontSize('md')" class="px-2 py-1 rounded-lg text-[#2C3E50] hover:bg-gray-200/60 cursor-pointer transition" title="Ukuran Font Normal">A</button>
                    <button type="button" data-set-font="lg" onclick="setWarlokFontSize('lg')" class="px-2 py-1 rounded-lg text-[#2C3E50] hover:bg-gray-200/60 cursor-pointer transition" title="Ukuran Font Besar">A+</button>
                    <button type="button" data-set-font="xl" onclick="setWarlokFontSize('xl')" class="px-2 py-1 rounded-lg text-[#2C3E50] hover:bg-gray-200/60 cursor-pointer transition" title="Ukuran Font Sangat Besar">A++</button>
                </div>

                <!-- Poin 2: Toggle Dark Mode -->
                <button type="button" data-theme-toggle onclick="toggleWarlokDarkMode(event, this)" class="p-2 rounded-xl bg-[#F5F5F5] border border-gray-300 text-[#2C3E50] hover:border-[#E74C3C] cursor-pointer transition" title="Ganti Tema Terang / Gelap">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 icon-theme-moon">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-amber-400 icon-theme-sun hidden">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>

                @if($currentUser->isKonsumen())
                    <!-- Notifikasi Simple Keranjang Reservasi -->
                    <a href="{{ route('konsumen.reservasi') }}"
                       id="headerCartLink"
                       class="relative px-3 py-1.5 rounded-xl border text-xs font-bold inline-flex items-center gap-1.5 transition {{ $navCartQty > 0 ? 'bg-[#fdecea] border-[#E74C3C]/30 text-[#E74C3C]' : 'bg-[#F5F5F5] border-gray-300 text-[#2C3E50] hover:border-[#2C3E50]' }}"
                       title="Keranjang Reservasi Barang">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                        </svg>
                        <span id="headerCartText">{{ $navCartQty > 0 ? $navCartQty . ' di Reservasi' : 'Reservasi' }}</span>
                        <span id="headerCartDot" class="{{ $navCartQty > 0 ? 'block' : 'hidden' }} absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-[#E74C3C] ring-2 ring-white"></span>
                    </a>
                @endif

                <!-- Poin 8: Foto Profil Pojok Kanan Atas (Dropdown Profil, Bantuan Warung, Logout untuk Semua User Kecuali Admin) -->
                @if(! $currentUser->isAdmin())
                    <div class="relative">
                        <button type="button" id="topProfileDropdownBtn"
                                class="flex items-center gap-2 pl-1.5 pr-2.5 py-1 rounded-full bg-[#F5F5F5] border border-gray-300 hover:border-[#E74C3C] cursor-pointer transition">
                            @if($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="{{ $currentUser->name }}" class="w-8 h-8 rounded-full object-cover border border-white">
                            @else
                                <span class="w-8 h-8 rounded-full bg-[#2C3E50] text-white flex items-center justify-center text-xs font-extrabold">
                                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="text-xs font-bold text-[#2C3E50] hidden md:inline max-w-[110px] truncate">{{ $currentUser->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-3.5 h-3.5 text-gray-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Menu Dropdown Pojok Kanan Atas -->
                        <div id="topProfileDropdownMenu"
                             class="hidden absolute right-0 mt-2 w-64 rounded-2xl bg-white border border-gray-200 shadow-xl py-2 z-50 text-xs">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="font-extrabold text-sm text-[#2C3E50] truncate">{{ $currentUser->name }}</p>
                                <p class="text-gray-500 truncate">{{ '@' . $currentUser->username }} &bull; {{ $currentUser->email }}</p>
                                <span class="inline-block mt-1.5 px-2 py-0.5 rounded bg-[#fdecea] text-[#E74C3C] text-[10px] font-extrabold uppercase">
                                    Peran: {{ $currentUser->role }}
                                </span>
                            </div>

                            <div class="py-1.5">
                                <a href="{{ $profilRoute }}" class="px-4 py-2.5 flex items-center gap-2.5 text-[#2C3E50] hover:bg-slate-50 font-semibold transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#E74C3C] shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <span>Profil, Identitas & Role Akun</span>
                                </a>

                                <button type="button" onclick="openBantuanWarung()" class="w-full text-left px-4 py-2.5 flex items-center gap-2.5 text-[#2C3E50] hover:bg-slate-50 font-semibold cursor-pointer transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#E74C3C] shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                    <span>Bantuan Warung 24/7</span>
                                </button>
                            </div>

                            <div class="pt-1.5 border-t border-gray-100 px-2">
                                <form action="{{ route('logout') }}" method="POST"
                                      data-verify-title="Konfirmasi Logout Akun"
                                      data-verify-message="Apakah Anda yakin ingin keluar dari akun WarLok sekarang?"
                                      data-verify-button="Ya, Logout">
                                    @csrf
                                    <button type="submit" class="w-full px-3 py-2 rounded-xl text-[#E74C3C] hover:bg-[#fdecea] font-extrabold flex items-center gap-2.5 cursor-pointer transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                        </svg>
                                        <span>Logout Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <span class="w-8 h-8 rounded-full bg-[#2C3E50] text-white flex items-center justify-center" title="{{ $currentUser->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </span>
                @endif
            </div>
        </header>

        <!-- Flash Notifications -->
        <div class="px-6 pt-4 max-w-7xl w-full mx-auto space-y-2">
            @if(session('success'))
                <div class="wl-flash-item bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4 text-emerald-600 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" data-flash-close aria-label="Tutup notifikasi" class="text-emerald-700 hover:text-emerald-950 ml-4 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="wl-flash-item bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1 shadow-sm">
                    @foreach($errors->all() as $err)
                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4 text-[#E74C3C] shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <span>{{ $err }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Konten Halaman -->
        <main class="flex-1 p-6 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>

    </div>
</div>

@include('partials.ui-widgets')
@stack('scripts')
</body>
</html>
