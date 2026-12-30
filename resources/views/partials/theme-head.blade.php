<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
    (function () {
        localStorage.removeItem('warlok_fontsize');
        var savedPx = parseFloat(localStorage.getItem('warlok_font_px') || '16');
        if (isNaN(savedPx)) savedPx = 16;
        savedPx = Math.min(24, Math.max(12, Math.round(savedPx)));
        document.documentElement.style.fontSize = savedPx + 'px';

        var savedTheme = localStorage.getItem('warlok_theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.classList.add('dark');
        }
    })();
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
    };
</script>
<style>
    html {
        background-color: #F5F5F5;
        transition: font-size 0.12s ease-out;
    }
    html.dark {
        background-color: #0F172A;
    }

    .sidebar-scroll::-webkit-scrollbar { width: 5px; }
    .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.35); border-radius: 9999px; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #F5F5F5;
        color: #2C3E50;
        -webkit-font-smoothing: antialiased;
        overflow-wrap: break-word;
    }

    /* Pastikan teks mikro juga ikut membesar/mengecil proporsional dengan root font-size */
    .text-\[9px\]  { font-size: 0.58rem !important; }
    .text-\[10px\] { font-size: 0.65rem !important; }
    .text-\[11px\] { font-size: 0.72rem !important; }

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

    /* ================= DARK MODE GLOBAL THEME ================= */
    html.dark body {
        background-color: #0F172A !important;
        color: #F1F5F9 !important;
    }
    html.dark .bg-\[\#F5F5F5\],
    html.dark .bg-\[\#F5F5F5\]\/60,
    html.dark .bg-\[\#F5F5F5\]\/70 {
        background-color: #0F172A !important;
    }
    html.dark .bg-white {
        background-color: #1E293B !important;
    }
    html.dark .card-bubble {
        background-color: #1E293B !important;
        border-color: #334155 !important;
        box-shadow: 0 6px 24px -4px rgba(0, 0, 0, 0.35);
    }
    html.dark .bg-slate-50,
    html.dark .bg-slate-50\/70,
    html.dark .bg-slate-50\/80,
    html.dark .bg-slate-100,
    html.dark .bg-gray-100 {
        background-color: #0F172A !important;
    }
    html.dark .text-\[\#2C3E50\] {
        color: #F1F5F9 !important;
    }
    html.dark aside .bg-white.text-\[\#2C3E50\] {
        background-color: #E74C3C !important;
        color: #FFFFFF !important;
    }
    html.dark .text-gray-700,
    html.dark .text-gray-600,
    html.dark .text-slate-600 {
        color: #CBD5E1 !important;
    }
    html.dark .text-gray-500,
    html.dark .text-slate-500,
    html.dark .text-slate-400,
    html.dark .text-gray-400 {
        color: #94A3B8 !important;
    }
    html.dark .border-gray-200,
    html.dark .border-gray-200\/80,
    html.dark .border-gray-300,
    html.dark .border-gray-100,
    html.dark .border-slate-100,
    html.dark .border-slate-200,
    html.dark .border-slate-200\/70,
    html.dark .border-slate-200\/80,
    html.dark .border-\[\#2C3E50\]\/10,
    html.dark .border-\[\#2C3E50\]\/15 {
        border-color: #334155 !important;
    }
    html.dark .divide-gray-100 > :not([hidden]) ~ :not([hidden]) {
        border-color: #334155 !important;
    }
    html.dark input:not([type="checkbox"]):not([type="radio"]),
    html.dark select,
    html.dark textarea {
        background-color: #0F172A !important;
        color: #F8FAFC !important;
        border-color: #475569 !important;
    }
    html.dark input::placeholder,
    html.dark textarea::placeholder {
        color: #64748B !important;
    }
    html.dark dialog {
        background-color: #1E293B !important;
        color: #F1F5F9 !important;
    }
    html.dark .bar-stripes {
        background: repeating-linear-gradient(
            45deg,
            #334155,
            #334155 6px,
            #475569 6px,
            #475569 12px
        );
    }
    html.dark .bg-\[\#fdecea\],
    html.dark .bg-\[\#FDEAEA\],
    html.dark .bg-\[\#FDEAEA\]\/50,
    html.dark .bg-\[\#FDEAEA\]\/60 {
        background-color: rgba(231, 76, 60, 0.16) !important;
    }
    html.dark .leaflet-popup-content-wrapper,
    html.dark .leaflet-popup-tip {
        background-color: #1E293B !important;
        color: #F1F5F9 !important;
    }
</style>
<link rel="stylesheet" href="{{ asset('css/warlok-motion.css') }}?v={{ filemtime(public_path('css/warlok-motion.css')) }}">
