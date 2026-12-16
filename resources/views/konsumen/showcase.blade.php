@extends('layouts.app')

@section('title', 'WarLok — Showcase & Radius')

@push('styles')
<style>
    article.showcase-card { transition: box-shadow .18s ease, transform .18s ease; }
    article.showcase-card:hover { box-shadow: 0 6px 24px rgba(44,62,80,.12); transform: translateY(-2px); }
    .chip-active { background:#E74C3C !important; color:#fff !important; border-color:#E74C3C !important; }
    #showcaseRoot[data-view="map"] #list { display: none; }
    #showcaseRoot[data-view="map"] #mapAside { display: block; }
    @media (min-width: 1024px) {
        #showcaseRoot[data-view="map"] #list { display: grid; }
        #mapAside { display: block !important; }
    }
</style>
@endpush

@section('content')
<div id="showcaseRoot" data-view="list">

    <!-- ===== CARI & LOKASI (Mengacu pada showcase.html, dengan SVG murni) ===== -->
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[240px]">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <input id="q" type="search" value="{{ request('q') }}" placeholder="Cari produk (telur, air, beras, dll) atau nama toko..."
                   class="w-full rounded-xl border-2 border-[#2C3E50]/15 bg-white pl-10 pr-4 py-2 text-sm text-[#2C3E50] placeholder-gray-400 focus:border-[#E74C3C] focus:outline-none shadow-sm transition-colors">
        </div>
        <button id="loc" type="button" class="rounded-xl border-2 border-[#2C3E50]/15 bg-white px-4 py-2 text-sm font-semibold text-[#2C3E50] hover:border-[#E74C3C] hover:text-[#E74C3C] flex items-center gap-2 shadow-sm transition-colors cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#E74C3C]">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            <span>Lokasi Saya</span>
        </button>
    </div>

    <!-- ===== FILTER ===== -->
    <section class="mb-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs sm:text-sm" aria-label="Filter">
        <div id="radius" class="flex flex-wrap gap-1.5" role="group" aria-label="Radius"></div>
        <select id="cat" class="rounded-lg border-2 border-[#2C3E50]/15 bg-white px-2.5 py-1.5 text-[#2C3E50] focus:border-[#E74C3C] focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach
        </select>
        <select id="sort" class="rounded-lg border-2 border-[#2C3E50]/15 bg-white px-2.5 py-1.5 text-[#2C3E50] focus:border-[#E74C3C] focus:outline-none">
            <option value="dist">Terdekat</option>
            <option value="price">Harga termurah</option>
            <option value="rate">Rating tertinggi</option>
        </select>
        <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" id="onlyStock" class="accent-[#E74C3C] w-4 h-4"> Stok tersedia saja
        </label>
        <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" id="onlyOpen" class="accent-[#E74C3C] w-4 h-4"> Toko buka sekarang
        </label>
    </section>

    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 id="count" aria-live="polite" class="text-lg font-extrabold text-[#2C3E50]"></h2>
        <!-- Toggle Daftar/Peta Mobile sesuai showcase.html -->
        <div class="seg flex overflow-hidden rounded-lg border-2 border-[#2C3E50]/15 bg-white lg:hidden" role="group" aria-label="Tampilan">
            <button type="button" data-v="list" id="btnViewList" class="px-4 py-1.5 text-xs font-bold bg-[#E74C3C] text-white cursor-pointer">Daftar</button>
            <button type="button" data-v="map" id="btnViewMap" class="px-4 py-1.5 text-xs font-bold text-[#2C3E50] cursor-pointer">Peta</button>
        </div>
    </div>

    <div class="gap-4 lg:grid lg:grid-cols-[1fr_360px] lg:items-start">
        <div id="list" class="grid gap-3 pb-24"></div>
        <aside id="mapAside" class="hidden rounded-2xl border border-[#2C3E50]/10 bg-white p-3 shadow-sm lg:sticky lg:top-6 lg:block">
            <svg id="map" viewBox="0 0 360 340" class="block h-auto w-full" role="img" aria-label="Peta lokasi toko"></svg>
        </aside>
    </div>

</div>

<!-- ===== BAR BANDINGKAN ===== -->
<div id="cmpbar" class="fixed inset-x-0 bottom-0 z-20 flex translate-y-full items-center justify-center gap-3 bg-[#2C3E50] px-4 py-3 text-white transition-transform shadow-lg">
    <span id="cmpn" class="font-bold text-sm"></span>
    <button id="cmpgo" type="button" class="rounded-lg bg-[#E74C3C] px-4 py-1.5 text-sm font-semibold text-white disabled:opacity-40 hover:opacity-90 cursor-pointer">Bandingkan</button>
    <button id="cmpclr" type="button" class="rounded-lg border border-white/30 px-3 py-1.5 text-sm hover:bg-white/10 cursor-pointer">Hapus</button>
</div>

<!-- ===== DIALOG TABEL BANDINGKAN ===== -->
<dialog id="dlg" class="w-[calc(100%-24px)] max-w-3xl rounded-2xl bg-white p-0 text-[#2C3E50] backdrop:bg-black/50 shadow-2xl">
    <div class="flex items-center justify-between border-b border-[#2C3E50]/10 px-5 py-4 bg-[#2C3E50] rounded-t-2xl">
        <h2 class="text-base font-bold text-white">Bandingkan Harga Antar Warung</h2>
        <button id="dclose" type="button" class="rounded-lg border border-white/30 px-3 py-1 text-xs text-white hover:bg-white/10 cursor-pointer">Tutup</button>
    </div>
    <div id="ctable" class="overflow-x-auto px-5 pb-5 pt-3"></div>
</dialog>

<!-- ===== DIALOG DETAIL TOKO ===== -->
<dialog id="storeDlg" class="w-[calc(100%-24px)] max-w-md rounded-2xl bg-white p-0 text-[#2C3E50] backdrop:bg-black/50 shadow-2xl">
    <div class="flex items-center justify-between border-b border-[#2C3E50]/10 px-5 py-4 bg-[#2C3E50] rounded-t-2xl">
        <h2 id="storeDlgTitle" class="text-base font-bold text-white">Informasi Toko</h2>
        <button id="storeDlgClose" type="button" class="rounded-lg border border-white/30 px-3 py-1 text-xs text-white hover:bg-white/10 cursor-pointer">Tutup</button>
    </div>
    <div id="storeDlgBody" class="p-5 text-xs space-y-3"></div>
</dialog>

<div id="toast" hidden class="fixed left-1/2 top-20 z-30 max-w-[90%] -translate-x-1/2 rounded-xl bg-[#2C3E50] px-4 py-2.5 text-xs font-semibold text-white shadow-xl"></div>
@endsection

@push('scripts')
<script>
const DATA = @json($showcaseData);
const RESERVASI_BASE_URL = @json(route('konsumen.reservasi'));
const ULASAN_URL = @json(route('konsumen.ulasan'));

const SVG_BOX = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-8 h-8 text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" /></svg>';
const SVG_CHECK = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5 inline"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>';
const SVG_STAR = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-amber-500 inline"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" /></svg>';
const SVG_PIN = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 inline text-[#2C3E50]/70"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>';
const SVG_WARN = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 inline text-amber-600"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>';
const SVG_SEARCH = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-10 h-10 mx-auto text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>';

const $ = (i) => document.getElementById(i);
let S = { q: $("q") ? $("q").value : "", radius: 0, cat: "", sort: "dist", onlyStock: false, onlyOpen: false, cmp: [] };

const rp = (n) => "Rp " + Number(n).toLocaleString("id-ID");
const km = (m) => m < 1000 ? m + " m" : (m / 1000).toFixed(1).replace(".", ",") + " km";
const stk = (n) => {
    if (n === 0) return ["Habis", "bg-red-100 text-red-700"];
    if (n <= 5) return ["Menipis (" + n + ")", "bg-amber-100 text-amber-700"];
    return ["Tersedia (" + n + ")", "bg-[#fdecea] text-[#E74C3C]"];
};

const BTN = "rounded-lg border-2 border-[#2C3E50]/15 bg-white px-3 py-1.5 text-xs font-bold text-[#2C3E50] hover:bg-[#F5F5F5] cursor-pointer";
const BTN_PRI = "rounded-lg bg-[#E74C3C] px-3 py-1.5 text-xs font-bold text-white hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer";

function toast(t) {
    const el = $("toast");
    if (!el) return;
    el.textContent = t;
    el.hidden = false;
    clearTimeout(toast.t);
    toast.t = setTimeout(() => { el.hidden = true; }, 2400);
}

function result() {
    const q = S.q.trim().toLowerCase();
    const r = DATA.filter((d) => {
        const matchQ = !q || d.name.toLowerCase().includes(q) || d.store.toLowerCase().includes(q) || d.cat.toLowerCase().includes(q);
        const matchDist = !S.radius || d.dist <= S.radius;
        const matchCat = !S.cat || d.cat === S.cat;
        const matchStock = !S.onlyStock || d.stock > 0;
        const matchOpen = !S.onlyOpen || d.open;
        return matchQ && matchDist && matchCat && matchStock && matchOpen;
    });
    r.sort((a, b) => {
        if (S.sort === "price") return a.price - b.price;
        if (S.sort === "rate") return b.rate - a.rate;
        return a.dist - b.dist;
    });
    return r;
}

function imgTag(d) {
    if (d.img) {
        return '<img src="' + d.img + '" alt="' + d.name + '" class="h-full w-full object-contain rounded-xl p-1">';
    }
    return '<div class="h-full w-full flex items-center justify-center">' + SVG_BOX + '</div>';
}

function card(d) {
    const s = stk(d.stock), on = S.cmp.indexOf(d.id) > -1;
    return '<article data-id="' + d.id + '" class="showcase-card grid grid-cols-[80px_1fr] gap-3.5 rounded-2xl border bg-white p-4 sm:grid-cols-[96px_1fr] ' +
        (on ? 'border-[#E74C3C] ring-1 ring-[#E74C3C]' : 'border-[#2C3E50]/10') + '">' +
        '<div class="h-[80px] w-[80px] sm:h-[96px] sm:w-[96px] rounded-xl overflow-hidden border border-[#2C3E50]/10 bg-[#F5F5F5] flex-shrink-0">' + imgTag(d) + '</div>' +
        '<div class="min-w-0">' +
            '<div class="flex items-start justify-between gap-2">' +
                '<h3 class="font-extrabold text-[#2C3E50] leading-snug text-sm sm:text-base">' + d.name + '</h3>' +
                '<span class="text-[11px] bg-[#2C3E50]/5 text-[#2C3E50]/70 px-2 py-0.5 rounded font-semibold shrink-0">' + d.cat + '</span>' +
            '</div>' +
            '<div class="flex flex-wrap items-center gap-x-3 text-xs text-[#2C3E50]/70 mt-1">' +
                '<span class="font-bold text-[#2C3E50]">' + d.store + '</span>' +
                (d.ver ? '<span class="font-bold text-[#E74C3C] inline-flex items-center gap-1">' + SVG_CHECK + '<span>Terverifikasi</span></span>' : '') +
                '<span class="inline-flex items-center gap-1 font-semibold">' + SVG_STAR + '<span>' + Number(d.rate).toFixed(1) + '</span></span>' +
            '</div>' +
            '<div class="text-xs text-[#2C3E50]/60 mt-1 flex items-center gap-2">' +
                '<span class="inline-flex items-center gap-1 font-bold text-[#2C3E50]">' + SVG_PIN + '<span>' + km(d.dist) + '</span></span>' +
                (d.open
                    ? '<span class="inline-flex items-center gap-1 text-emerald-600 font-bold"><span class="w-2 h-2 rounded-full bg-emerald-500"></span><span>Buka</span></span>'
                    : '<span class="inline-flex items-center gap-1 text-red-500 font-bold"><span class="w-2 h-2 rounded-full bg-red-500"></span><span>Tutup</span></span>') +
            '</div>' +
            '<div class="mt-2 flex items-center gap-3">' +
                '<span class="text-lg font-extrabold text-[#2C3E50]">' + rp(d.price) + '</span>' +
                '<span class="rounded-md px-2 py-0.5 text-xs font-bold ' + s[1] + '">' + s[0] + '</span>' +
            '</div>' +
            (d.rep > 0 ? '<p class="mt-1 text-xs text-amber-700 font-semibold flex items-center gap-1">' + SVG_WARN + '<span>' + d.rep + ' laporan stok tidak akurat</span></p>' : '') +
            '<div class="mt-3 flex flex-wrap gap-2">' +
                '<button type="button" data-a="store" data-id="' + d.id + '" class="' + BTN + '">Lihat toko</button>' +
                '<button type="button" data-a="cmp" data-id="' + d.id + '" class="' + BTN + (on ? ' !border-[#E74C3C] !text-[#E74C3C]' : '') + '">' + (on ? 'Dibandingkan' : 'Bandingkan') + '</button>' +
                '<button type="button" data-a="res" data-id="' + d.id + '" class="' + BTN_PRI + '"' + (d.stock === 0 || !d.open ? ' disabled' : '') + '>Reservasi</button>' +
            '</div>' +
        '</div></article>';
}

function drawMap(r) {
    const cx = 180, cy = 170, R = 140;
    let h = "";
    const maxDataDist = Math.max.apply(null, DATA.map((d) => d.dist).concat([500]));
    let effRadius = S.radius ? S.radius : (Math.max.apply(null, r.map((d) => d.dist).concat([500])) || maxDataDist);
    if (effRadius < 500) effRadius = 500;

    [1, 0.5].forEach((f) => {
        h += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R * f) + '" fill="none" stroke="#2C3E50" stroke-opacity="0.15" stroke-dasharray="4 4"/>';
    });
    h += '<text x="' + (cx + R * 0.5 + 4) + '" y="' + (cy - 4) + '" font-size="10" fill="#2C3E50" opacity="0.5">' + km(Math.round(effRadius / 2)) + '</text>' +
         '<text x="' + (cx + R - 34) + '" y="' + (cy - 4) + '" font-size="10" fill="#2C3E50" opacity="0.5">' + km(effRadius) + '</text>';

    r.forEach((d) => {
        const rad = d.a * Math.PI / 180;
        const rr = Math.min((d.dist / effRadius) * R, R);
        const x = cx + rr * Math.cos(rad), y = cy + rr * Math.sin(rad);
        const c = d.stock === 0 ? "#E74C3C" : d.stock <= 5 ? "#f59e0b" : "#2C3E50";
        h += '<g class="cursor-pointer" onclick="highlightItem(' + d.id + ')">' +
            '<circle cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) + '" r="10" fill="' + c + '" stroke="#fff" stroke-width="1.5" />' +
            '<text x="' + x.toFixed(1) + '" y="' + (y + 3.5).toFixed(1) + '" text-anchor="middle" font-size="9" font-weight="700" fill="#fff">' + d.id + '</text>' +
            '<title>' + d.name + ' - ' + d.store + ' (' + km(d.dist) + ')</title></g>';
    });

    h += '<circle cx="' + cx + '" cy="' + cy + '" r="8" fill="#E74C3C" stroke="#fff" stroke-width="2.5"/>' +
         '<text x="' + cx + '" y="' + (cy + 22) + '" text-anchor="middle" font-size="11" fill="#2C3E50" font-weight="700">Kamu</text>';
    $("map").innerHTML = h;
}

window.highlightItem = function (id) {
    const el = document.querySelector('article[data-id="' + id + '"]');
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('ring-4', 'ring-[#E74C3C]');
        setTimeout(() => el.classList.remove('ring-4', 'ring-[#E74C3C]'), 1500);
    }
};

function render() {
    const r = result();
    const subInfo = [];
    if (S.q) subInfo.push('"' + S.q + '"');
    if (S.radius) subInfo.push('radius maksimal ' + km(S.radius));
    else subInfo.push('semua jarak');
    if (S.cat) subInfo.push(S.cat);

    $("count").textContent = r.length
        ? "Menampilkan " + r.length + " produk (" + subInfo.join(" - ") + ")"
        : "Tidak ada produk (" + subInfo.join(" - ") + ")";

    $("list").innerHTML = r.length ? r.map(card).join("") :
        '<div class="rounded-2xl border-2 border-dashed border-[#2C3E50]/15 bg-white p-8 text-center">' +
        '<div class="mb-2">' + SVG_SEARCH + '</div>' +
        '<h3 class="mb-1 text-base font-bold text-[#2C3E50]">Tidak ada barang dalam filter ini</h3>' +
        '<p class="mb-3 text-xs text-[#2C3E50]/60">Perbesar radius atau hapus filter kata kunci.</p>' +
        '<button type="button" id="widen" class="' + BTN_PRI + '">Tampilkan Semua Produk & Jarak</button></div>';

    drawMap(r);
    const n = S.cmp.length;
    $("cmpbar").classList.toggle("translate-y-full", n === 0);
    $("cmpn").textContent = "Bandingkan (" + n + "/3)";
    $("cmpgo").disabled = n < 2;
}

function compare() {
    const items = S.cmp.map((id) => DATA.find((d) => d.id === id)).filter(Boolean);
    const minP = Math.min.apply(null, items.map((d) => d.price));
    const minD = Math.min.apply(null, items.map((d) => d.dist));
    const maxR = Math.max.apply(null, items.map((d) => d.rate));
    const TD = "border-b border-[#2C3E50]/10 px-3 py-2.5 text-xs ";
    const BEST = "bg-[#fdecea] font-bold ";
    const row = (label, f) => '<tr><th scope="row" class="' + TD + 'w-24 text-left font-semibold text-[#2C3E50]/60">' + label + '</th>' + items.map(f).join("") + '</tr>';

    $("ctable").innerHTML = '<table class="w-full min-w-[480px] border-collapse"><tr><th></th>' +
        items.map((d) => '<th scope="col" class="' + TD + 'text-left font-bold text-[#2C3E50]">' +
            (d.img ? '<img src="' + d.img + '" alt="' + d.name + '" class="w-10 h-10 object-contain mb-1 rounded">' : '') +
            d.name + '<div class="text-[11px] font-normal text-gray-500">' + d.store + '</div></th>').join("") + '</tr>' +
        row("Harga", (d) => '<td class="' + TD + (d.price === minP ? BEST : '') + '">' + rp(d.price) + (d.price === minP ? ' (Termurah)' : '') + '</td>') +
        row("Jarak", (d) => '<td class="' + TD + (d.dist === minD ? BEST : '') + '">' + km(d.dist) + (d.dist === minD ? ' (Terdekat)' : '') + '</td>') +
        row("Stok", (d) => { const s = stk(d.stock); return '<td class="' + TD + '"><span class="rounded-md px-2 py-0.5 text-xs font-bold ' + s[1] + '">' + s[0] + '</span></td>'; }) +
        row("Rating", (d) => '<td class="' + TD + (d.rate === maxR ? BEST : '') + '"><span class="inline-flex items-center gap-1">' + SVG_STAR + '<span>' + Number(d.rate).toFixed(1) + '</span></span></td>') +
        row("Aksi", (d) => '<td class="' + TD + '"><button type="button" data-a="res" data-id="' + d.id + '" class="' + BTN_PRI + '"' + (d.stock === 0 ? ' disabled' : '') + '>Reservasi</button></td>') +
        '</table>';
    $("dlg").showModal();
}

function showStoreModal(d) {
    $("storeDlgTitle").textContent = d.store;
    $("storeDlgBody").innerHTML =
        '<div class="p-3.5 bg-[#F5F5F5] rounded-xl space-y-1.5">' +
            '<p class="font-bold text-[#2C3E50] text-sm">' + d.store + '</p>' +
            '<p class="text-gray-600">Alamat & Koordinat: ' + (d.address || 'Sekitar Kampus') + '</p>' +
            '<p class="text-gray-600">Jarak: <b>' + km(d.dist) + '</b> &bull; Rating: <b>' + Number(d.rate).toFixed(1) + ' / 5.0</b></p>' +
            '<p class="font-bold ' + (d.open ? 'text-emerald-700' : 'text-red-600') + '">Status Saat Ini: ' + (d.open ? 'Sedang Buka' : 'Sedang Tutup') + '</p>' +
        '</div>' +
        '<div class="flex gap-2 pt-1">' +
            '<a href="' + ULASAN_URL + '?store_id=' + d.store_id + '" class="flex-1 py-2.5 rounded-xl bg-[#2C3E50] text-white font-bold text-center">Lihat Ulasan Toko</a>' +
            '<a href="' + RESERVASI_BASE_URL + '?product_id=' + d.id + '" class="flex-1 py-2.5 rounded-xl bg-[#E74C3C] text-white font-bold text-center">Reservasi Produk Ini</a>' +
        '</div>';
    $("storeDlg").showModal();
}

const CHIP = "rounded-full border-2 border-[#2C3E50]/15 bg-white px-3 py-1 text-xs font-bold text-[#2C3E50] hover:border-[#E74C3C] hover:text-[#E74C3C] transition-colors cursor-pointer";
const RADIUS_OPTIONS = [
    { val: 0, label: "Semua" },
    { val: 500, label: "500 m" },
    { val: 1000, label: "1 km" },
    { val: 3000, label: "3 km" },
    { val: 5000, label: "5 km" }
];

function buildChips() {
    $("radius").innerHTML = RADIUS_OPTIONS.map((opt) => {
        const active = opt.val === S.radius;
        return '<button type="button" data-r="' + opt.val + '" class="' + CHIP + (active ? ' chip-active' : '') + '">' + opt.label + '</button>';
    }).join("");
}

function setRadius(v) {
    S.radius = (S.radius === v && v !== 0) ? 0 : v;
    buildChips();
    render();
}

buildChips();

$("radius").onclick = (e) => {
    const b = e.target.closest("[data-r]");
    if (b) setRadius(+b.dataset.r);
};
$("q").oninput = (e) => { S.q = e.target.value; render(); };
$("cat").onchange = (e) => { S.cat = e.target.value; render(); };
$("sort").onchange = (e) => { S.sort = e.target.value; render(); };
$("onlyStock").onchange = (e) => { S.onlyStock = e.target.checked; render(); };
$("onlyOpen").onchange = (e) => { S.onlyOpen = e.target.checked; render(); };
$("loc").onclick = () => toast("Lokasi GPS aktif: Radius diurutkan dari titik lokasi kos Anda saat ini.");

const segEl = document.querySelector(".seg");
if (segEl) {
    segEl.onclick = (e) => {
        const b = e.target.closest("[data-v]");
        if (!b) return;
        $("showcaseRoot").dataset.view = b.dataset.v;
        $("btnViewList").className = b.dataset.v === 'list'
            ? "px-4 py-1.5 text-xs font-bold bg-[#E74C3C] text-white cursor-pointer"
            : "px-4 py-1.5 text-xs font-bold text-[#2C3E50] cursor-pointer";
        $("btnViewMap").className = b.dataset.v === 'map'
            ? "px-4 py-1.5 text-xs font-bold bg-[#E74C3C] text-white cursor-pointer"
            : "px-4 py-1.5 text-xs font-bold text-[#2C3E50] cursor-pointer";
    };
}

$("list").onclick = (e) => {
    if (e.target.id === "widen") {
        S.q = ""; $("q").value = "";
        S.cat = ""; $("cat").value = "";
        setRadius(0);
        return;
    }
    const b = e.target.closest("[data-a]");
    if (!b) return;
    const id = +b.dataset.id;
    const d = DATA.find((x) => x.id === id);
    if (b.dataset.a === "cmp") {
        const i = S.cmp.indexOf(id);
        if (i > -1) S.cmp.splice(i, 1);
        else if (S.cmp.length < 3) S.cmp.push(id);
        else toast("Maksimal 3 barang untuk dibandingkan.");
        render();
    }
    if (b.dataset.a === "store" && d) {
        showStoreModal(d);
    }
    if (b.dataset.a === "res") {
        window.location.href = RESERVASI_BASE_URL + "?product_id=" + id;
    }
};

$("ctable").onclick = (e) => {
    const b = e.target.closest("[data-a=res]");
    if (b) window.location.href = RESERVASI_BASE_URL + "?product_id=" + b.dataset.id;
};
$("cmpgo").onclick = compare;
$("cmpclr").onclick = () => { S.cmp = []; render(); };
$("dclose").onclick = () => $("dlg").close();
$("storeDlgClose").onclick = () => $("storeDlg").close();

render();
</script>
@endpush
