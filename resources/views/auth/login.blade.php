<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login — WarLok</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F5F5F5] text-[#2C3E50] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md space-y-5">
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
                        placeholder="Masukkan username (contoh: admin)"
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

                <button type="submit" class="w-full py-3 bg-[#2C3E50] hover:bg-slate-700 text-white font-bold rounded-xl transition cursor-pointer shadow-sm">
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

        <!-- Info Akun Uji Coba -->
        <div class="bg-[#2C3E50] text-white p-4 rounded-2xl text-[11px] space-y-1.5 shadow-sm">
            <p class="font-bold text-[#ff8a7e] uppercase tracking-wider">Daftar Akun Login:</p>
            <p>Admin: username <code class="bg-white/15 px-1.5 py-0.5 rounded">admin</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">WarlokPro123</code></p>
            <p>Konsumen: username <code class="bg-white/15 px-1.5 py-0.5 rounded">Dhafy</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">12345678</code></p>
            <p>Merchant: <code class="bg-white/15 px-1.5 py-0.5 rounded">warungberkah</code> / <code class="bg-white/15 px-1.5 py-0.5 rounded">kiosmajujaya</code> / <code class="bg-white/15 px-1.5 py-0.5 rounded">sembakomandiri</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">12345678</code></p>
        </div>
    </div>

</body>
</html>
