<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login — WarLok</title>
    @include('partials.theme-head')
</head>
<body class="bg-[#F5F5F5] text-[#2C3E50] min-h-screen flex flex-col justify-between p-4">

    <!-- Top Bar: Waktu Live, Ukuran Font & Dark Mode -->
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
            <div class="inline-flex items-center bg-white border border-gray-200 rounded-xl p-0.5 text-[11px] font-extrabold shadow-sm">
                <button type="button" data-set-font="sm" onclick="setWarlokFontSize('sm')" class="px-2 py-1 rounded-lg text-[#2C3E50] cursor-pointer">A-</button>
                <button type="button" data-set-font="md" onclick="setWarlokFontSize('md')" class="px-2 py-1 rounded-lg text-[#2C3E50] cursor-pointer">A</button>
                <button type="button" data-set-font="lg" onclick="setWarlokFontSize('lg')" class="px-2 py-1 rounded-lg text-[#2C3E50] cursor-pointer">A+</button>
                <button type="button" data-set-font="xl" onclick="setWarlokFontSize('xl')" class="px-2 py-1 rounded-lg text-[#2C3E50] cursor-pointer">A++</button>
            </div>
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

    <div data-wl-reveal class="w-full max-w-md mx-auto space-y-5 my-6">
        <!-- Brand Header -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-[#E74C3C] text-white flex items-center justify-center mx-auto shadow-lg shadow-[#E74C3C]/25">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#2C3E50]">Masuk ke WarLok</h1>
            <p class="text-xs text-gray-500">Platform Pencarian Stok, Reservasi & Ekosistem Warung Lokal Sekitar Kampus</p>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4 text-emerald-600 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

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

        <!-- Login Form Card -->
        <div class="bg-white p-7 rounded-2xl border border-gray-200 shadow-sm space-y-4">
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label for="username" class="block font-bold mb-1.5 text-[#2C3E50]">Username atau Email</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        required
                        autofocus
                        class="w-full p-3 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none transition"
                    />
                </div>

                <div>
                    <label for="password" class="block font-bold mb-1.5 text-[#2C3E50]">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        class="w-full p-3 bg-[#F5F5F5] border border-gray-300 rounded-xl focus:border-[#E74C3C] focus:bg-white focus:outline-none transition"
                    />
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer select-none text-gray-600">
                        <input type="checkbox" name="remember" class="accent-[#E74C3C] rounded">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" data-magnetic class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl transition cursor-pointer shadow-sm">
                    Masuk Sekarang
                </button>
            </form>

            <div class="pt-4 border-t border-gray-100 text-center text-xs">
                <span class="text-gray-500">Belum punya akun Konsumen atau Merchant?</span>
                <a href="{{ route('register') }}" class="font-bold text-[#E74C3C] hover:underline ml-1">
                    Daftar Akun Baru
                </a>
            </div>
        </div>

        <!-- Info Akun Login -->
        <div class="bg-[#2C3E50] text-white p-4 rounded-2xl text-[11px] space-y-1.5 shadow-sm">
            <p class="font-bold text-[#ff8a7e] uppercase tracking-wider">Daftar Akun Login:</p>
            <p>Admin: username <code class="bg-white/15 px-1.5 py-0.5 rounded">admin</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">WarlokPro123</code></p>
            <p>Konsumen: username <code class="bg-white/15 px-1.5 py-0.5 rounded">Dhafy</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">12345678</code></p>
            <p>Merchant: <code class="bg-white/15 px-1.5 py-0.5 rounded">warungberkah</code> / <code class="bg-white/15 px-1.5 py-0.5 rounded">kiosmajujaya</code> / <code class="bg-white/15 px-1.5 py-0.5 rounded">sembakomandiri</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">12345678</code></p>
        </div>
    </div>

    <div></div>
    @include('partials.ui-widgets')
</body>
</html>
