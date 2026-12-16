<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'WarLok Dasbor')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F5F5F5;
            color: #2C3E50;
            -webkit-font-smoothing: antialiased;
        }
        .card-bubble {
            background: #FFFFFF;
            border-radius: 28px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 20px -2px rgba(44, 62, 80, 0.05);
        }
        .bar-stripes {
            background: repeating-linear-gradient(
                45deg,
                #F1F5F9,
                #F1F5F9 6px,
                #E2E8F0 6px,
                #E2E8F0 12px
            );
        }
    </style>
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
        'admin' => 'Pemantauan integritas ekosistem dan verifikasi pendaftaran akun WarLok',
        'merchant' => 'Ringkasan performa dan operasional kios harian',
        default => 'Pilih warung lokal di sekitar kamu, belanja kebutuhan harian, dan reservasi ambil di tempat',
    };
    $searchAction = match($currentUser->role) {
        'admin' => route('admin.verifikasi'),
        'merchant' => route('merchant.inventaris'),
        default => route('konsumen.showcase'),
    };
    $navCartQty = ($currentUser->isKonsumen() && \Illuminate\Support\Facades\Schema::hasTable('cart_items'))
        ? (int) $currentUser->cartItems()->sum('jumlah')
        : 0;
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- ================= 1. SIDEBAR KIRI (MENU UTAMA SESUAI ROLE) ================= -->
    <aside class="w-full lg:w-64 bg-[#2C3E50] text-white flex flex-col justify-between p-4 shrink-0 lg:min-h-screen">
        <div>
            <!-- Logo Aplikasi -->
            <div class="flex items-center gap-3 pb-4 border-b border-slate-600">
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

            <!-- Kartu Info Peran Pengguna Aktif -->
            <div class="my-4 bg-slate-800 p-3 rounded-xl border border-slate-700/80">
                <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Peran Pengguna Aktif</p>
                <p class="text-xs font-bold text-white truncate">{{ $currentUser->name }}</p>
                <p class="text-[11px] text-gray-400 truncate">{{ '@' . $currentUser->username }}</p>
                <div class="mt-2 flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-[#E74C3C] text-[10px] font-bold uppercase text-white">{{ $currentUser->role }}</span>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Terverifikasi</span>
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <span>Verifikasi Akun & Toko</span>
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
                        <span>Showcase & Radius</span>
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
                    <a href="{{ route('konsumen.profil') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.profil*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <span>Profil & Identitas</span>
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
                    <a href="{{ route('merchant.inventaris') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.inventaris*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <span>Kelola Stok (Inventaris)</span>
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
                    <a href="{{ route('merchant.profil') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.profil*') ? 'font-bold bg-white text-[#2C3E50]' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        <span>Verifikasi & Profil Toko</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Bagian Bawah Sidebar: Logout & Kartu Bantuan -->
        <div class="pt-4 border-t border-slate-600 mt-6 space-y-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#E74C3C] hover:bg-red-700 text-white text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Logout Keluar</span>
                </button>
            </form>

            <div class="bg-slate-800 p-3 rounded-xl flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-[#E74C3C] flex items-center justify-center text-white shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-xs font-bold">Bantuan Warung</p>
                    <p class="text-[10px] text-gray-400">Hubungi Admin 24/7</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ================= 2. AREA KANAN (HEADER & KONTEN BLADE) ================= -->
    <div class="flex-1 flex flex-col min-h-screen min-w-0">

        <!-- Header Atas -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-[#2C3E50]">{{ $displayGreeting }}</h2>
                <p class="text-xs text-gray-500">{{ $displaySub }}</p>
            </div>
            <div class="flex items-center gap-3">
                <form action="{{ $searchAction }}" method="GET" class="relative hidden sm:flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-gray-400 absolute left-3.5 pointer-events-none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari barang, warung..." class="pl-9 pr-4 py-1.5 bg-[#F5F5F5] border border-gray-300 rounded-full text-xs w-52 focus:outline-none focus:border-[#2C3E50]" />
                </form>

                @if($currentUser->isKonsumen())
                    <!-- Notifikasi Simple Keranjang Reservasi di Header -->
                    <a href="{{ route('konsumen.reservasi') }}"
                       id="headerCartLink"
                       class="relative px-3 py-1.5 rounded-lg border text-xs font-bold inline-flex items-center gap-2 transition {{ $navCartQty > 0 ? 'bg-[#fdecea] border-[#E74C3C]/30 text-[#E74C3C]' : 'bg-[#F5F5F5] border-gray-300 text-[#2C3E50] hover:border-[#2C3E50]' }}"
                       title="Keranjang Reservasi Barang">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span id="headerCartText">{{ $navCartQty > 0 ? $navCartQty . ' di Reservasi' : 'Reservasi' }}</span>
                        <span id="headerCartDot" class="{{ $navCartQty > 0 ? 'block' : 'hidden' }} absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-[#E74C3C] ring-2 ring-white"></span>
                    </a>
                @endif

                <span class="px-3 py-1.5 bg-[#F5F5F5] border border-gray-300 rounded-lg text-xs font-semibold hidden md:inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-[#2C3E50]">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    <span>{{ now()->translatedFormat('d M Y') }}</span>
                </span>

                <span class="w-8 h-8 rounded-full bg-[#2C3E50] text-white flex items-center justify-center" title="{{ $currentUser->name }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
            </div>
        </header>

        <!-- Flash Notifications -->
        <div class="px-6 pt-4 max-w-7xl w-full mx-auto space-y-2">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4 text-emerald-600 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 ml-4 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1 shadow-sm">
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

@stack('scripts')
</body>
</html>
