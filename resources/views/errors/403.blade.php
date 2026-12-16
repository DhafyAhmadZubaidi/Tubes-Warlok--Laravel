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
        <div class="w-16 h-16 bg-red-100 text-[#E74C3C] rounded-full flex items-center justify-center mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>
        <h3 class="text-xl font-bold text-[#2C3E50]">Akses Dibatasi</h3>
        <p class="text-xs text-gray-600 leading-relaxed">
            {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki hak akses untuk membuka menu ini.' }}
        </p>
        <div class="pt-2">
            <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 bg-[#2C3E50] text-white text-xs font-bold rounded-xl hover:bg-slate-700 transition">
                Kembali ke Dashboard Utama
            </a>
        </div>
    </div>
</body>
</html>
