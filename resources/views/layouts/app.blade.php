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
            border-radius: 24px;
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
        'admin' => 'Panel verifikasi pendaftaran akun Merchant & Konsumen WarLok',
        'merchant' => 'Ringkasan performa, inventaris barang, dan review ulasan toko harian',
        default => 'Temukan stok kebutuhan sekitar kos, bandingkan harga, dan kunci stok barang',
    };
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">

    <!-- ================= 1. SIDEBAR KIRI (MENU UTAMA SESUAI ROLE) ================= -->
    <aside class="w-full lg:w-64 bg-[#2C3E50] text-white flex flex-col justify-between p-4 shrink-0 lg:min-h-screen">
        <div>
            <!-- Logo Aplikasi -->
            <div class="flex items-center gap-3 pb-4 border-b border-slate-600">
                <div class="w-10 h-10 rounded-xl bg-[#E74C3C] flex items-center justify-center font-bold text-lg shadow">🏪</div>
                <div>
                    <h1 class="text-base font-extrabold leading-none tracking-tight">WarLok Dasbor</h1>
                    <p class="text-[11px] text-[#ff8a7e] font-bold mt-1 uppercase tracking-wider">{{ $roleLabel }}</p>
                </div>
            </div>

            <!-- Kartu Info User Aktif -->
            <div class="my-4 bg-slate-800/90 p-3 rounded-xl border border-slate-700">
                <p class="text-[10px] text-gray-400 uppercase font-bold mb-1">Akun Sedang Login</p>
                <p class="text-xs font-bold text-white truncate">{{ $currentUser->name }}</p>
                <p class="text-[11px] text-gray-300 truncate">{{ '@' . $currentUser->username }}</p>
                <div class="mt-2 flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-[#E74C3C] text-[10px] font-bold uppercase">{{ $currentUser->role }}</span>
                    <span class="px-2 py-0.5 rounded bg-emerald-600/30 text-emerald-300 text-[10px] font-semibold">✔ Aktif</span>
                </div>
            </div>

            <!-- Menu Navigasi Berdasarkan Role -->
            <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 px-2 mb-2">MENU UTAMA</p>
            <nav class="space-y-1.5">
                @if($currentUser->isAdmin())
                    <a href="{{ route('admin.verifikasi') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('admin.verifikasi*') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>🛡️</span>
                        <span>Verifikasi Akun</span>
                    </a>
                @endif

                @if($currentUser->isKonsumen())
                    <a href="{{ route('konsumen.dashboard') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.dashboard') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>📊</span>
                        <span>Overview (Dashboard)</span>
                    </a>
                    <a href="{{ route('konsumen.showcase') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.showcase*') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>🧭</span>
                        <span>Showcase & Radius</span>
                    </a>
                    <a href="{{ route('konsumen.reservasi') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.reservasi*') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>🔒</span>
                        <span>Reservasi Barang</span>
                    </a>
                    <a href="{{ route('konsumen.ulasan') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('konsumen.ulasan*') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>💬</span>
                        <span>Ulasan Komunitas</span>
                    </a>
                @endif

                @if($currentUser->isMerchant())
                    <a href="{{ route('merchant.dashboard') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.dashboard') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>📊</span>
                        <span>Overview (Dashboard)</span>
                    </a>
                    <a href="{{ route('merchant.inventaris') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.inventaris*') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>📦</span>
                        <span>Kelola Stok (Inventaris)</span>
                    </a>
                    <a href="{{ route('merchant.ulasan') }}"
                       class="w-full text-left px-4 py-2.5 rounded-xl text-xs flex items-center gap-2.5 transition {{ request()->routeIs('merchant.ulasan*') ? 'font-bold bg-white text-[#2C3E50] shadow-sm' : 'font-medium text-gray-300 hover:bg-white/10' }}">
                        <span>⭐</span>
                        <span>Review Ulasan Toko</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Bagian Bawah Sidebar: Logout & Bantuan -->
        <div class="pt-4 border-t border-slate-600 mt-6 space-y-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#E74C3C] hover:bg-red-700 text-white text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer shadow-sm">
                    <span>🚪</span>
                    <span>Logout Keluar</span>
                </button>
            </form>

            <div class="bg-slate-800 p-3 rounded-xl flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-sm">🎧</span>
                <div>
                    <p class="text-xs font-bold">Bantuan WarLok</p>
                    <p class="text-[10px] text-gray-400">Ekosistem Warung Kampus</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ================= 2. AREA KANAN (HEADER & KONTEN BLADE) ================= -->
    <div class="flex-1 flex flex-col min-h-screen min-w-0">

        <!-- Header Atas -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-extrabold text-[#2C3E50]">{{ $displayGreeting }}</h2>
                <p class="text-xs text-gray-500">{{ $displaySub }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1.5 bg-[#F5F5F5] border border-gray-300 rounded-lg text-xs font-semibold">
                    📅 {{ now()->translatedFormat('d M Y') }}
                </span>
                <div class="flex items-center gap-2 bg-[#F5F5F5] border border-gray-200 px-3 py-1.5 rounded-full">
                    <span class="w-6 h-6 rounded-full bg-[#2C3E50] text-white flex items-center justify-center text-[11px] font-bold">
                        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                    </span>
                    <span class="text-xs font-bold text-[#2C3E50] hidden sm:inline">{{ $currentUser->username }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Notifications -->
        <div class="px-6 pt-4 max-w-7xl w-full mx-auto space-y-2">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center justify-between shadow-sm">
                    <span>✔ {{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold ml-4">✕</button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1 shadow-sm">
                    @foreach($errors->all() as $err)
                        <p>⚠️ {{ $err }}</p>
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
