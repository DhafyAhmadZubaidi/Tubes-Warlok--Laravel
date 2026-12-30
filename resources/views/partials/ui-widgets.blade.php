<!-- ================= MODAL VERIFIKASI 2 TAHAP (2-STEP VERIFICATION) ================= -->
<dialog id="twoStepModal" class="w-[calc(100%-24px)] max-w-md rounded-2xl bg-white p-0 text-[#2C3E50] backdrop:bg-black/60 shadow-2xl border border-gray-200">
    <div class="px-5 py-4 bg-[#2C3E50] text-white rounded-t-2xl flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-[#E74C3C] flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
            </span>
            <div>
                <p class="text-[10px] uppercase tracking-wider text-slate-300 font-bold">Konfirmasi Keamanan Tahap 2</p>
                <h3 id="twoStepTitle" class="text-sm font-extrabold">Verifikasi Tindakan Penting</h3>
            </div>
        </div>
        <button type="button" id="twoStepCloseBtn" class="text-slate-300 hover:text-white cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="p-5 space-y-4 text-xs">
        <p id="twoStepMessage" class="text-gray-600 leading-relaxed"></p>

        <div id="twoStepSummary" class="hidden p-3.5 rounded-xl bg-[#F5F5F5] border border-gray-200 space-y-1.5 text-xs"></div>

        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-[#fdecea]/60 border border-[#E74C3C]/25 cursor-pointer select-none">
            <input type="checkbox" id="twoStepCheck" class="accent-[#E74C3C] w-4 h-4 mt-0.5 shrink-0">
            <span class="font-semibold text-[#2C3E50] leading-snug">
                Saya telah memeriksa kembali detail di atas dan yakin ingin melanjutkan tindakan ini.
            </span>
        </label>

        <div class="flex items-center justify-end gap-2 pt-1">
            <button type="button" id="twoStepCancelBtn" class="px-4 py-2.5 rounded-xl border border-gray-300 font-bold text-[#2C3E50] hover:bg-gray-100 cursor-pointer transition">
                Periksa Kembali
            </button>
            <button type="button" id="twoStepConfirmBtn" disabled
                    class="px-4 py-2.5 rounded-xl bg-[#E74C3C] hover:bg-red-700 text-white font-bold cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed transition shadow-sm">
                Ya, Verifikasi & Lanjutkan
            </button>
        </div>
    </div>
</dialog>

<!-- ================= MODAL BANTUAN WARUNG 24/7 ================= -->
<dialog id="bantuanModal" class="w-[calc(100%-24px)] max-w-md rounded-2xl bg-white p-0 text-[#2C3E50] backdrop:bg-black/60 shadow-2xl border border-gray-200">
    <div class="px-5 py-4 bg-[#2C3E50] text-white rounded-t-2xl flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-[#E74C3C] flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-extrabold">Pusat Bantuan WarLok 24/7</h3>
                <p class="text-[11px] text-slate-300">Dukungan Konsumen & Mitra Warung Lokal</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('bantuanModal').close()" class="text-slate-300 hover:text-white cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div class="p-5 space-y-3 text-xs">
        <div class="p-3.5 rounded-xl bg-[#F5F5F5] border border-gray-200 space-y-1">
            <p class="font-extrabold text-[#2C3E50]">Layanan Bantuan Operasional</p>
            <p class="text-gray-600">Email Resmi: <b>support@warlok-kampus.id</b></p>
            <p class="text-gray-600">Hotline Kampus: <b>(022) 7564-108 (24 Jam)</b></p>
        </div>
        <div class="p-3.5 rounded-xl bg-[#F5F5F5] border border-gray-200 space-y-1">
            <p class="font-extrabold text-[#2C3E50]">Panduan Singkat</p>
            <p class="text-gray-600">1. Gunakan pintasan <b>Ctrl + (+)</b> / <b>Ctrl + (-)</b> atau <b>Ctrl + Scroll Mouse Atas/Bawah</b> untuk memperbesar maupun memperkecil ukuran font secara otomatis (<b>Ctrl + 0</b> untuk reset).</p>
            <p class="text-gray-600">2. Anda dapat mengubah peran akun (Konsumen / Merchant) kapan saja melalui menu <b>Profil & Pengaturan Akun</b>.</p>
            <p class="text-gray-600">3. Reservasi barang mengunci stok warung sesuai durasi hold yang Anda pilih saat checkout.</p>
        </div>
        <div class="text-right pt-1">
            <button type="button" onclick="document.getElementById('bantuanModal').close()" class="px-4 py-2 rounded-xl bg-[#2C3E50] text-white font-bold cursor-pointer">
                Tutup Bantuan
            </button>
        </div>
    </div>
</dialog>

<!-- Indikator Ringkas Skala Font (Muncul Sesaat Saat Ctrl + (+)/(-) atau Ctrl + Scroll) -->
<div id="warlokFontScaleHud"
     aria-live="polite"
     class="pointer-events-none fixed bottom-5 right-5 z-50 hidden items-center gap-2 rounded-xl bg-[#2C3E50] px-3.5 py-2 text-xs font-bold text-white shadow-xl border border-white/15 transition-opacity duration-200 opacity-0">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#ff8a7e] shrink-0">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607ZM10.5 7.5v6m3-3h-6" />
    </svg>
    <span id="warlokFontScaleText">Ukuran Font: 100%</span>
</div>

<script>
(function () {
    // ================= 1. SKALA FONT TERINTEGRASI (CTRL + (+)/(-)/0 & CTRL + SCROLL MOUSE) =================
    const MIN_FONT_PX = 12;
    const DEFAULT_FONT_PX = 16;
    const MAX_FONT_PX = 24;
    const hudEl = document.getElementById('warlokFontScaleHud');
    const hudTextEl = document.getElementById('warlokFontScaleText');
    let hudTimer = null;
    let resizeTimer = null;

    function getCurrentFontPx() {
        const saved = parseFloat(localStorage.getItem('warlok_font_px') || String(DEFAULT_FONT_PX));
        if (isNaN(saved)) return DEFAULT_FONT_PX;
        return Math.min(MAX_FONT_PX, Math.max(MIN_FONT_PX, Math.round(saved)));
    }

    function showFontHud(px) {
        if (!hudEl || !hudTextEl) return;
        const pct = Math.round((px / DEFAULT_FONT_PX) * 100);
        hudTextEl.textContent = 'Ukuran Font: ' + pct + '% (' + px + 'px)' + (px !== DEFAULT_FONT_PX ? ' | Ctrl+0 Reset' : '');
        hudEl.classList.remove('hidden');
        hudEl.classList.add('inline-flex');
        requestAnimationFrame(function () {
            hudEl.classList.remove('opacity-0');
            hudEl.classList.add('opacity-100');
        });
        clearTimeout(hudTimer);
        hudTimer = setTimeout(function () {
            hudEl.classList.remove('opacity-100');
            hudEl.classList.add('opacity-0');
            setTimeout(function () {
                if (hudEl.classList.contains('opacity-0')) {
                    hudEl.classList.add('hidden');
                    hudEl.classList.remove('inline-flex');
                }
            }, 200);
        }, 1250);
    }

    function applyFontPx(nextPx, announce) {
        const clamped = Math.min(MAX_FONT_PX, Math.max(MIN_FONT_PX, Math.round(nextPx)));
        localStorage.setItem('warlok_font_px', String(clamped));
        document.documentElement.style.fontSize = clamped + 'px';

        if (announce) {
            showFontHud(clamped);
        }

        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            window.dispatchEvent(new Event('resize'));
        }, 140);
    }

    // Pintasan Keyboard: Ctrl + (+), Ctrl + (-), dan Ctrl + 0
    window.addEventListener('keydown', function (e) {
        if (!(e.ctrlKey || e.metaKey) || e.altKey) return;

        const isZoomIn = e.key === '+' || e.key === '=' || e.code === 'Equal' || e.code === 'NumpadAdd';
        const isZoomOut = e.key === '-' || e.key === '_' || e.code === 'Minus' || e.code === 'NumpadSubtract';
        const isZoomReset = e.key === '0' || e.code === 'Digit0' || e.code === 'Numpad0';

        if (isZoomIn) {
            e.preventDefault();
            applyFontPx(getCurrentFontPx() + 1, true);
        } else if (isZoomOut) {
            e.preventDefault();
            applyFontPx(getCurrentFontPx() - 1, true);
        } else if (isZoomReset) {
            e.preventDefault();
            applyFontPx(DEFAULT_FONT_PX, true);
        }
    });

    // Pintasan Mouse: Ctrl + Scroll Atas (Perbesar) & Ctrl + Scroll Bawah (Perkecil)
    let wheelAccum = 0;
    let lastWheelAt = 0;
    const WHEEL_THRESHOLD = 50;

    window.addEventListener('wheel', function (e) {
        if (!(e.ctrlKey || e.metaKey)) return;
        e.preventDefault();

        const now = Date.now();
        if (now - lastWheelAt > 260) {
            wheelAccum = 0;
        }
        lastWheelAt = now;

        let delta = e.deltaY;
        if (e.deltaMode === 1) delta *= 33;
        else if (e.deltaMode === 2) delta *= 100;

        if ((wheelAccum > 0 && delta < 0) || (wheelAccum < 0 && delta > 0)) {
            wheelAccum = 0;
        }

        if (Math.abs(delta) >= WHEEL_THRESHOLD) {
            wheelAccum = 0;
            applyFontPx(getCurrentFontPx() + (delta < 0 ? 1 : -1), true);
            return;
        }

        wheelAccum += delta;
        if (Math.abs(wheelAccum) >= WHEEL_THRESHOLD) {
            const dir = wheelAccum < 0 ? 1 : -1;
            wheelAccum -= (wheelAccum < 0 ? -WHEEL_THRESHOLD : WHEEL_THRESHOLD);
            applyFontPx(getCurrentFontPx() + dir, true);
        }
    }, { passive: false });

    // ================= 2. PENGATUR DARK MODE =================
    let isThemeTransitioning = false;

    function syncThemeIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        document.querySelectorAll('.icon-theme-sun').forEach((el) => el.classList.toggle('hidden', !isDark));
        document.querySelectorAll('.icon-theme-moon').forEach((el) => el.classList.toggle('hidden', isDark));
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
        });
    }

    function applyTheme(nextDark) {
        document.documentElement.classList.toggle('dark', nextDark);
        localStorage.setItem('warlok_theme', nextDark ? 'dark' : 'light');
        syncThemeIcons();
    }

    function resolveThemeOrigin(evt, triggerEl) {
        const resolvedBtn =
            (triggerEl instanceof Element ? triggerEl : null) ||
            (evt && evt.currentTarget instanceof Element ? evt.currentTarget : null) ||
            (evt && evt.target instanceof Element ? evt.target.closest('[data-theme-toggle], button') : null) ||
            document.querySelector('[data-theme-toggle]');

        let x;
        let y;

        if (resolvedBtn) {
            const rect = resolvedBtn.getBoundingClientRect();
            x = rect.left + rect.width / 2;
            y = rect.top + rect.height / 2;
        } else if (evt && typeof evt.clientX === 'number' && typeof evt.clientY === 'number' && (evt.clientX !== 0 || evt.clientY !== 0)) {
            x = evt.clientX;
            y = evt.clientY;
        } else {
            x = window.innerWidth / 2;
            y = window.innerHeight / 2;
        }

        const vw = Math.max(window.innerWidth, document.documentElement.clientWidth || 0);
        const vh = Math.max(window.innerHeight, document.documentElement.clientHeight || 0);
        const endRadius = Math.ceil(Math.hypot(Math.max(x, vw - x), Math.max(y, vh - y))) + 2;

        return { x, y, endRadius };
    }

    window.toggleWarlokDarkMode = function (evt, triggerEl) {
        if (isThemeTransitioning) return;

        const root = document.documentElement;
        const nextDark = !root.classList.contains('dark');
        const prefersReducedMotion =
            (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) ||
            root.classList.contains('wl-reduced-motion');

        if (typeof document.startViewTransition !== 'function' || prefersReducedMotion) {
            applyTheme(nextDark);
            return;
        }

        const { x, y, endRadius } = resolveThemeOrigin(evt, triggerEl);
        isThemeTransitioning = true;
        root.classList.add('wl-theme-transitioning');
        root.style.setProperty('--wl-theme-origin-x', `${x}px`);
        root.style.setProperty('--wl-theme-origin-y', `${y}px`);
        root.style.setProperty('--wl-theme-radius', `${endRadius}px`);

        const cleanup = function () {
            root.classList.remove('wl-theme-transitioning');
            root.style.removeProperty('--wl-theme-origin-x');
            root.style.removeProperty('--wl-theme-origin-y');
            root.style.removeProperty('--wl-theme-radius');
            isThemeTransitioning = false;
        };

        let transition;
        try {
            transition = document.startViewTransition(function () {
                applyTheme(nextDark);
            });
        } catch (err) {
            applyTheme(nextDark);
            cleanup();
            return;
        }

        transition.ready
            .then(function () {
                root.animate(
                    {
                        clipPath: [
                            `circle(0px at ${x}px ${y}px)`,
                            `circle(${endRadius}px at ${x}px ${y}px)`
                        ]
                    },
                    {
                        duration: 580,
                        easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                        pseudoElement: '::view-transition-new(root)',
                        fill: 'both'
                    }
                );
            })
            .catch(function () {
                // Transition skipped/aborted by browser (e.g. tab hidden); theme already applied
            });

        transition.finished.finally(cleanup);
    };

    syncThemeIcons();

    // ================= 3. WAKTU LIVE & TANGGAL LENGKAP (HARI, TANGGAL, BULAN, TAHUN) =================
    function updateLiveClock() {
        const now = new Date();
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            weekday: 'short',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
        const timeFormatter = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        const dateStr = dateFormatter.format(now);
        const timeStr = timeFormatter.format(now).replace(/\./g, ':') + ' WIB';

        document.querySelectorAll('.warlok-live-date').forEach((el) => { el.textContent = dateStr; });
        document.querySelectorAll('.warlok-live-time').forEach((el) => { el.textContent = timeStr; });
    }

    updateLiveClock();
    setInterval(updateLiveClock, 1000);

    // ================= 4. DROPDOWN PROFIL POJOK KANAN ATAS =================
    const profileBtn = document.getElementById('topProfileDropdownBtn');
    const profileMenu = document.getElementById('topProfileDropdownMenu');

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            profileMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
        });
    }

    window.openBantuanWarung = function () {
        if (typeof window.wlCloseProfileDropdown === 'function') {
            window.wlCloseProfileDropdown();
        } else if (profileMenu) {
            profileMenu.classList.add('hidden');
        }
        const dlg = document.getElementById('bantuanModal');
        if (dlg) dlg.showModal();
    };

    // ================= 5. SISTEM VERIFIKASI 2 TAHAP (2-STEP VERIFICATION) =================
    const modal = document.getElementById('twoStepModal');
    const titleEl = document.getElementById('twoStepTitle');
    const msgEl = document.getElementById('twoStepMessage');
    const sumEl = document.getElementById('twoStepSummary');
    const checkEl = document.getElementById('twoStepCheck');
    const confirmBtn = document.getElementById('twoStepConfirmBtn');
    const cancelBtn = document.getElementById('twoStepCancelBtn');
    const closeBtn = document.getElementById('twoStepCloseBtn');

    let pendingCallback = null;

    if (modal && checkEl && confirmBtn) {
        checkEl.addEventListener('change', function () {
            confirmBtn.disabled = !checkEl.checked;
        });

        function closeTwoStep() {
            modal.close();
            pendingCallback = null;
        }

        cancelBtn.addEventListener('click', closeTwoStep);
        closeBtn.addEventListener('click', closeTwoStep);
        modal.addEventListener('cancel', function () {
            pendingCallback = null;
        });

        confirmBtn.addEventListener('click', function () {
            if (!checkEl.checked || confirmBtn.disabled) return;
            confirmBtn.disabled = true;
            const cb = pendingCallback;
            closeTwoStep();
            if (typeof cb === 'function') cb();
        });

        window.warlokConfirm2Step = function (opts) {
            titleEl.textContent = opts.title || 'Verifikasi Tindakan Penting';
            msgEl.textContent = opts.message || 'Pastikan seluruh informasi sudah sesuai sebelum melanjutkan.';
            sumEl.textContent = '';

            if (Array.isArray(opts.summaryRows) && opts.summaryRows.length > 0) {
                opts.summaryRows.forEach(function (row) {
                    const p = document.createElement('p');
                    if (row.label) {
                        p.appendChild(document.createTextNode(row.label + ': '));
                    }
                    const b = document.createElement('b');
                    if (row.className) b.className = row.className;
                    b.textContent = String(row.value ?? '');
                    p.appendChild(b);
                    sumEl.appendChild(p);
                });
                sumEl.classList.remove('hidden');
            } else if (opts.summaryText) {
                const p = document.createElement('p');
                p.className = 'font-semibold';
                p.textContent = String(opts.summaryText);
                sumEl.appendChild(p);
                sumEl.classList.remove('hidden');
            } else {
                sumEl.classList.add('hidden');
            }
            checkEl.checked = false;
            confirmBtn.disabled = true;
            confirmBtn.textContent = opts.confirmText || 'Ya, Verifikasi & Lanjutkan';
            pendingCallback = opts.onConfirm || null;
            modal.showModal();
        };

        // Otomatis tangkap semua form yang memiliki atribut data-verify-title
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            if (!form.hasAttribute('data-verify-title')) return;
            if (form.dataset.verifiedPassed === '1') {
                form.dataset.verifiedPassed = '';
                form.dataset.submitting = '1';
                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                    btn.disabled = true;
                });
                return;
            }

            e.preventDefault();

            let summaryRows = [];
            let summaryText = '';
            if (form.dataset.verifyType === 'register') {
                const roleVal = form.querySelector('[name="role"]')?.value || '';
                const nameVal = form.querySelector('[name="name"]')?.value || '-';
                const userVal = form.querySelector('[name="username"]')?.value || '-';
                const tokoVal = form.querySelector('[name="nama_toko"]')?.value || '';
                const alamatVal = form.querySelector('[name="alamat"]')?.value || '';
                const latVal = form.querySelector('[name="latitude"]')?.value || '';
                const lngVal = form.querySelector('[name="longitude"]')?.value || '';
                const confirmedVal = form.querySelector('[name="coords_confirmed"]')?.value === '1';
                summaryRows = [
                    { label: 'Peran Dipilih', value: roleVal, className: 'uppercase' },
                    { label: 'Nama Lengkap', value: nameVal },
                    { label: 'Username Login', value: userVal }
                ];
                if (roleVal === 'merchant' && tokoVal) {
                    summaryRows.push({ label: 'Nama Toko Fisik', value: tokoVal });
                }
                if (alamatVal) {
                    summaryRows.push({ label: roleVal === 'merchant' ? 'Alamat Lengkap Warung' : 'Alamat', value: alamatVal });
                }
                if (roleVal === 'merchant') {
                    summaryRows.push({
                        label: 'Titik Peta',
                        value: confirmedVal && latVal && lngVal
                            ? (latVal + ', ' + lngVal + ' (Terkonfirmasi)')
                            : 'Akan dipetakan otomatis dari alamat lengkap'
                    });
                }
            } else if (form.dataset.verifySummary) {
                summaryText = form.dataset.verifySummary;
            }

            window.warlokConfirm2Step({
                title: form.getAttribute('data-verify-title'),
                message: form.getAttribute('data-verify-message') || 'Tindakan ini memerlukan konfirmasi tahap kedua agar tidak terjadi kesalahan input.',
                summaryRows: summaryRows,
                summaryText: summaryText,
                confirmText: form.getAttribute('data-verify-button') || 'Ya, Verifikasi & Lanjutkan',
                onConfirm: function () {
                    if (form.dataset.submitting === '1') return;
                    form.dataset.verifiedPassed = '1';
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.dataset.submitting = '1';
                        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                            btn.disabled = true;
                        });
                        form.submit();
                    }
                }
            });
        });
    }
})();
</script>

<!-- ================= TOMBOL BACK TO TOP GLOBAL ================= -->
<button type="button" id="warlokBackToTop" aria-label="Kembali ke atas" aria-hidden="true" tabindex="-1" title="Kembali ke atas">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
    </svg>
</button>
<script src="{{ asset('js/warlok-motion.js') }}" defer></script>
