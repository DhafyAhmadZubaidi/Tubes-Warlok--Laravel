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
            <div class="w-14 h-14 rounded-2xl bg-[#E74C3C] text-white flex items-center justify-center text-2xl mx-auto shadow-lg shadow-[#E74C3C]/25">
                🏪
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#2C3E50]">Masuk ke WarLok</h1>
            <p class="text-xs text-gray-500">Platform Pencarian Stok, Reservasi & Ekosistem Warung Lokal Sekitar Kampus</p>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
                ✔ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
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
            <p class="font-bold text-[#ff8a7e] uppercase tracking-wider">Panduan Akun Demo:</p>
            <p>• <b>Admin:</b> username <code class="bg-white/15 px-1.5 py-0.5 rounded">admin</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">admin123</code></p>
            <p>• <b>Merchant Aktif:</b> username <code class="bg-white/15 px-1.5 py-0.5 rounded">busiti</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">password123</code></p>
            <p>• <b>Konsumen Aktif:</b> username <code class="bg-white/15 px-1.5 py-0.5 rounded">rakha</code> | password <code class="bg-white/15 px-1.5 py-0.5 rounded">password123</code></p>
        </div>
    </div>

</body>
</html>
