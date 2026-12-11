<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Akses Dibatasi — WarLok</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F5F5] text-[#2C3E50] font-sans p-6 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl border border-red-200 text-center max-w-md shadow-lg space-y-4">
        <div class="w-16 h-16 bg-red-100 text-[#E74C3C] rounded-full flex items-center justify-center text-3xl mx-auto">🔒</div>
        <h3 class="text-xl font-bold text-[#2C3E50]">Akses Dibatasi (403)</h3>
        <p class="text-xs text-gray-600 leading-relaxed">
            {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>
        <div class="pt-2">
            <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-[#2C3E50] text-white text-xs font-bold rounded-xl hover:bg-slate-700 transition">
                Kembali ke Halaman Utama Peran Saya
            </a>
        </div>
    </div>
</body>
</html>
