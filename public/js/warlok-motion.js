/**
 * WarLok Motion Design & Interaction System
 * Modular Vanilla ES6+ controllers for Admin, Merchant, and Consumer roles.
 * Zero external dependencies. Respects Leaflet, 2-step verification, dark mode,
 * rem font scaling, sticky/fixed layout invariants, and prefers-reduced-motion.
 */
(function () {
    'use strict';

    /* ======================================================================
       1. ReducedMotionGuard
       Dynamically tracks OS prefers-reduced-motion preference.
       ====================================================================== */
    const ReducedMotionGuard = {
        mq: window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null,
        isReduced: false,
        listeners: [],

        init() {
            this.isReduced = Boolean(this.mq && this.mq.matches);
            this.syncClass();
            if (this.mq && typeof this.mq.addEventListener === 'function') {
                this.mq.addEventListener('change', (e) => {
                    this.isReduced = e.matches;
                    this.syncClass();
                    this.listeners.forEach((fn) => fn(this.isReduced));
                });
            }
        },

        syncClass() {
            document.documentElement.classList.toggle('wl-reduced-motion', this.isReduced);
        },

        onChange(fn) {
            if (typeof fn === 'function') this.listeners.push(fn);
        },

        canUseFinePointer() {
            return !this.isReduced && Boolean(
                window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches
            );
        }
    };

    /* ======================================================================
       2. HeaderScrollEffects
       Enhances existing sticky <header> with scroll elevation & backdrop.
       ====================================================================== */
    const HeaderScrollEffects = {
        header: null,
        ticking: false,

        init() {
            this.header = document.querySelector('header.sticky');
            if (!this.header) return;
            this.update();
            window.addEventListener('scroll', () => {
                if (!this.ticking) {
                    this.ticking = true;
                    window.requestAnimationFrame(() => {
                        this.update();
                        this.ticking = false;
                    });
                }
            }, { passive: true });
        },

        update() {
            if (!this.header) return;
            const scrolled = window.scrollY > 12;
            this.header.classList.toggle('wl-header-scrolled', scrolled);
        }
    };

    /* ======================================================================
       3. BackToTop
       Global floating button coordinating with Showcase #cmpbar & #toast.
       ====================================================================== */
    const BackToTop = {
        btn: null,
        cmpbar: null,
        cmpObserver: null,
        cmpCloseTimer: null,
        ticking: false,

        init() {
            this.btn = document.getElementById('warlokBackToTop');
            if (!this.btn) return;

            this.btn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: ReducedMotionGuard.isReduced ? 'auto' : 'smooth'
                });
            });

            const scheduleUpdate = () => {
                if (!this.ticking) {
                    this.ticking = true;
                    window.requestAnimationFrame(() => {
                        this.update();
                        this.ticking = false;
                    });
                }
            };

            window.addEventListener('scroll', scheduleUpdate, { passive: true });
            window.addEventListener('resize', () => {
                if (this.cmpbar && document.documentElement.classList.contains('wl-cmpbar-open')) {
                    this.updateCmpbarOffset();
                }
                scheduleUpdate();
            }, { passive: true });

            // Observe Showcase #cmpbar visibility so Back-to-Top & #toast never collide
            this.cmpbar = document.getElementById('cmpbar');
            if (this.cmpbar && typeof MutationObserver !== 'undefined') {
                this.syncCmpbar(this.cmpbar);
                this.cmpObserver = new MutationObserver(() => this.syncCmpbar(this.cmpbar));
                this.cmpObserver.observe(this.cmpbar, { attributes: true, attributeFilter: ['class'] });
            }

            this.update();
        },

        updateCmpbarOffset() {
            if (!this.cmpbar) return;
            const h = Math.ceil(this.cmpbar.offsetHeight || 56);
            document.documentElement.style.setProperty('--wl-cmpbar-offset', (h + 16) + 'px');
        },

        syncCmpbar(cmpbar) {
            const isOpen = !cmpbar.classList.contains('translate-y-full');
            if (isOpen) {
                if (this.cmpCloseTimer) {
                    clearTimeout(this.cmpCloseTimer);
                    this.cmpCloseTimer = null;
                }
                this.updateCmpbarOffset();
                document.documentElement.classList.add('wl-cmpbar-open');
                this.updateAvoidance();
            } else {
                // Hold offset until #cmpbar finishes its 200ms slide-down exit
                if (ReducedMotionGuard.isReduced) {
                    if (this.cmpCloseTimer) {
                        clearTimeout(this.cmpCloseTimer);
                        this.cmpCloseTimer = null;
                    }
                    document.documentElement.classList.remove('wl-cmpbar-open');
                    this.updateAvoidance();
                } else if (!this.cmpCloseTimer) {
                    this.cmpCloseTimer = setTimeout(() => {
                        this.cmpCloseTimer = null;
                        document.documentElement.classList.remove('wl-cmpbar-open');
                        this.updateAvoidance();
                    }, 190);
                }
            }
        },

        updateAvoidance() {
            if (!this.btn) return;
            const targets = document.querySelectorAll('#btnSubmitProduk, [data-btt-avoid]');
            if (!targets.length || window.scrollY <= 360) {
                document.documentElement.style.setProperty('--wl-btt-extra-bottom', '0px');
                return;
            }

            const rootFont = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
            const isCmpOpen = document.documentElement.classList.contains('wl-cmpbar-open');
            const baseBottomPx = isCmpOpen
                ? ((this.cmpbar ? this.cmpbar.offsetHeight : 56) + 16)
                : (1.25 * rootFont);
            const rightPx = 1.25 * rootFont;
            const btnW = this.btn.offsetWidth || (2.75 * rootFont);
            const btnH = this.btn.offsetHeight || (2.75 * rootFont);

            const bttLeft = window.innerWidth - rightPx - btnW;
            const bttRight = window.innerWidth - rightPx;
            const bttBottom = window.innerHeight - baseBottomPx;
            const bttTop = bttBottom - btnH;

            let maxExtra = 0;
            targets.forEach((el) => {
                if (el.offsetParent === null) return;
                const r = el.getBoundingClientRect();
                const horizOverlap = r.right >= bttLeft - 10 && r.left <= bttRight + 10;
                const vertOverlap = r.bottom >= bttTop - 10 && r.top <= bttBottom + 10;
                if (horizOverlap && vertOverlap) {
                    const needed = Math.ceil(bttBottom - r.top + 12);
                    if (needed > maxExtra) maxExtra = needed;
                }
            });

            document.documentElement.style.setProperty('--wl-btt-extra-bottom', maxExtra + 'px');
        },

        update() {
            if (!this.btn) return;
            const show = window.scrollY > 360;
            this.btn.classList.toggle('wl-btt-visible', show);
            this.btn.tabIndex = show ? 0 : -1;
            this.btn.setAttribute('aria-hidden', show ? 'false' : 'true');
            document.documentElement.classList.toggle('wl-btt-shown', show);
            this.updateAvoidance();
        }
    };

    /* ======================================================================
       4. DialogAndDropdownMotion
       Controlled entrance & exit lifecycles for <dialog>, dropdown, flashes,
       and Showcase #toast without breaking native focus/keyboard management.
       ====================================================================== */
    const DialogAndDropdownMotion = {
        init() {
            this.enhanceDialogs();
            this.enhanceDropdown();
            this.enhanceFlashAlerts();
        },

        enhanceDialogs() {
            const dialogs = document.querySelectorAll('dialog');
            dialogs.forEach((dlg) => {
                if (dlg.dataset.wlDialogBound === '1') return;
                dlg.dataset.wlDialogBound = '1';

                const origClose = HTMLDialogElement.prototype.close;
                const origShowModal = HTMLDialogElement.prototype.showModal;
                let closeTimer = null;

                dlg.showModal = function () {
                    if (closeTimer) {
                        clearTimeout(closeTimer);
                        closeTimer = null;
                    }
                    dlg.classList.remove('wl-dialog-closing');
                    origShowModal.apply(dlg, arguments);
                };

                dlg.close = function (returnValue) {
                    if (!dlg.open) return;
                    if (ReducedMotionGuard.isReduced) {
                        dlg.classList.remove('wl-dialog-closing');
                        origClose.call(dlg, returnValue);
                        return;
                    }
                    if (dlg.classList.contains('wl-dialog-closing')) return;
                    dlg.classList.add('wl-dialog-closing');
                    closeTimer = setTimeout(() => {
                        closeTimer = null;
                        dlg.classList.remove('wl-dialog-closing');
                        if (dlg.open) origClose.call(dlg, returnValue);
                    }, 150);
                };

                // Animate Escape-key dismissal
                dlg.addEventListener('cancel', (e) => {
                    if (ReducedMotionGuard.isReduced) return;
                    e.preventDefault();
                    dlg.close();
                });
            });
        },

        enhanceDropdown() {
            const btn = document.getElementById('topProfileDropdownBtn');
            const menu = document.getElementById('topProfileDropdownMenu');
            if (!btn || !menu || btn.dataset.wlDropBound === '1') return;
            btn.dataset.wlDropBound = '1';

            let hideTimer = null;
            btn.setAttribute('aria-haspopup', 'true');
            btn.setAttribute('aria-expanded', 'false');

            const openMenu = () => {
                if (hideTimer) {
                    clearTimeout(hideTimer);
                    hideTimer = null;
                }
                menu.classList.remove('hidden', 'wl-dropdown-out');
                // Restart entrance animation cleanly
                menu.classList.remove('wl-dropdown-in');
                void menu.offsetWidth;
                menu.classList.add('wl-dropdown-in');
                btn.setAttribute('aria-expanded', 'true');
            };

            const closeMenu = () => {
                if (menu.classList.contains('hidden')) return;
                btn.setAttribute('aria-expanded', 'false');
                if (ReducedMotionGuard.isReduced) {
                    menu.classList.add('hidden');
                    menu.classList.remove('wl-dropdown-in', 'wl-dropdown-out');
                    return;
                }
                if (menu.classList.contains('wl-dropdown-out')) return;
                menu.classList.remove('wl-dropdown-in');
                menu.classList.add('wl-dropdown-out');
                hideTimer = setTimeout(() => {
                    hideTimer = null;
                    menu.classList.add('hidden');
                    menu.classList.remove('wl-dropdown-out');
                }, 135);
            };

            // Override ui-widgets instant toggle safely via capture listeners
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                e.stopImmediatePropagation();
                if (menu.classList.contains('hidden') || menu.classList.contains('wl-dropdown-out')) {
                    openMenu();
                } else {
                    closeMenu();
                }
            }, true);

            document.addEventListener('click', (e) => {
                if (!menu.contains(e.target) && !btn.contains(e.target)) {
                    closeMenu();
                }
            }, true);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                    if (document.querySelector('dialog[open]')) return;
                    closeMenu();
                    btn.focus();
                }
            });

            // Expose so openBantuanWarung() can close dropdown with exit animation
            window.wlCloseProfileDropdown = closeMenu;
        },

        enhanceFlashAlerts() {
            document.querySelectorAll('.wl-flash-item').forEach((alert) => {
                if (alert.dataset.wlFlashBound === '1') return;
                alert.dataset.wlFlashBound = '1';
                const closeBtn = alert.querySelector('button[data-flash-close], button[onclick*="remove"]');
                if (!closeBtn) return;

                closeBtn.removeAttribute('onclick');
                closeBtn.addEventListener('click', () => {
                    if (ReducedMotionGuard.isReduced) {
                        alert.remove();
                        return;
                    }
                    alert.style.maxHeight = alert.offsetHeight + 'px';
                    void alert.offsetHeight;
                    alert.classList.add('wl-flash-closing');
                    setTimeout(() => alert.remove(), 220);
                });
            });
        },

        showToast(el, message, durationMs = 2800) {
            if (!el) return;
            clearTimeout(el._wlToastHide);
            clearTimeout(el._wlToastRemove);

            el.textContent = message;
            el.classList.remove('wl-toast-out');
            el.hidden = false;

            // Restart entrance animation on consecutive toasts
            el.classList.remove('wl-toast-in');
            void el.offsetWidth;
            el.classList.add('wl-toast-in');

            el._wlToastHide = setTimeout(() => {
                if (ReducedMotionGuard.isReduced) {
                    el.hidden = true;
                    el.classList.remove('wl-toast-in', 'wl-toast-out');
                    return;
                }
                el.classList.remove('wl-toast-in');
                el.classList.add('wl-toast-out');
                el._wlToastRemove = setTimeout(() => {
                    el.hidden = true;
                    el.classList.remove('wl-toast-out');
                }, 170);
            }, durationMs);
        }
    };

    /* ======================================================================
       5. ButtonMorph
       Idle -> Loading -> Success morphing for buttons.
       STRICTLY respects data-verify-title: checks e.defaultPrevented so
       buttons never lock in loading while #twoStepModal awaits confirmation.
       ====================================================================== */
    const ButtonMorph = {
        SPINNER_HTML: '<span class="wl-spinner" aria-hidden="true"></span>',
        CHECK_HTML: '<svg class="wl-check-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="wl-check-path" d="M5 13l4 4L19 7"/></svg>',

        init() {
            // Listen in bubble phase so ui-widgets' 2-step submit interceptor runs first
            document.addEventListener('submit', (e) => {
                if (e.defaultPrevented) return;
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.dataset.wlSubmitting === '1') {
                    e.preventDefault();
                    return;
                }
                if (form.dataset.wlNoMorph === '1' || form.hasAttribute('data-ajax-cart')) return;

                const submitBtn = e.submitter || form.querySelector('button[type="submit"]:not(:disabled)');
                if (!submitBtn) return;

                form.dataset.wlSubmitting = '1';
                const loadingText = submitBtn.dataset.morphLoading || this.guessLoadingText(submitBtn.textContent);
                this.setState(submitBtn, 'loading', loadingText);
            });

            // Reset buttons when restored from browser back-forward cache (bfcache)
            window.addEventListener('pageshow', (e) => {
                if (!e.persisted) return;
                document.querySelectorAll('form[data-wl-submitting="1"]').forEach((form) => {
                    delete form.dataset.wlSubmitting;
                });
                document.querySelectorAll('[data-morph-state]').forEach((btn) => {
                    this.setState(btn, 'idle');
                });
            });
        },

        guessLoadingText(rawText) {
            const t = (rawText || '').trim().toLowerCase();
            if (t.includes('simpan')) return 'Menyimpan...';
            if (t.includes('checkout') || t.includes('kunci')) return 'Memproses...';
            if (t.includes('logout') || t.includes('keluar')) return 'Keluar...';
            if (t.includes('hapus')) return 'Menghapus...';
            if (t.includes('terima')) return 'Menerima...';
            if (t.includes('tolak')) return 'Menolak...';
            if (t.includes('selesai') || t.includes('proses')) return 'Menyelesaikan...';
            if (t.includes('kirim')) return 'Mengirim...';
            if (t.includes('masuk')) return 'Memeriksa...';
            if (t.includes('daftar')) return 'Mendaftarkan...';
            return 'Memproses...';
        },

        setState(btn, state, label) {
            if (!btn) return;
            if (!btn.dataset.wlOrigHtml) {
                btn.dataset.wlOrigHtml = btn.innerHTML;
            }
            if (!btn.dataset.wlOrigMinW && state === 'loading') {
                btn.dataset.wlOrigMinW = btn.style.minWidth || '';
                const rect = btn.getBoundingClientRect();
                if (rect.width > 0) {
                    btn.style.minWidth = rect.width + 'px';
                }
            }

            btn.classList.add('wl-btn-morph');

            if (state === 'loading') {
                btn.dataset.morphState = 'loading';
                btn.setAttribute('aria-busy', 'true');
                btn.innerHTML = `<span class="wl-morph-inner">${this.SPINNER_HTML}<span>${label || 'Memproses...'}</span></span>`;
                return;
            }

            if (state === 'success') {
                btn.dataset.morphState = 'success';
                btn.removeAttribute('aria-busy');
                btn.innerHTML = `<span class="wl-morph-inner">${this.CHECK_HTML}<span>${label || 'Tersimpan'}</span></span>`;
                return;
            }

            // Reset to idle
            btn.removeAttribute('data-morph-state');
            btn.removeAttribute('aria-busy');
            if (btn.dataset.wlOrigHtml) {
                btn.innerHTML = btn.dataset.wlOrigHtml;
                delete btn.dataset.wlOrigHtml;
            }
            if (btn.dataset.wlOrigMinW !== undefined) {
                btn.style.minWidth = btn.dataset.wlOrigMinW;
                delete btn.dataset.wlOrigMinW;
            }
        }
    };

    /* ======================================================================
       6. RollingNumbers
       Animates numeric metrics using Indonesian (id-ID) formatting.
       NEVER touches .warlok-live-time or .warlok-live-date.
       ====================================================================== */
    const RollingNumbers = {
        observer: null,
        activeEls: new Set(),

        init() {
            if (typeof IntersectionObserver !== 'undefined') {
                this.observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        this.observer.unobserve(el);
                        this.rollInitial(el);
                    });
                }, { threshold: 0.1 });
            }
            ReducedMotionGuard.onChange((reduced) => {
                if (!reduced) return;
                this.activeEls.forEach((el) => {
                    if (el._wlRollRaf) {
                        cancelAnimationFrame(el._wlRollRaf);
                        el._wlRollRaf = null;
                    }
                    if (el._wlRollFinal !== undefined) {
                        el.textContent = el._wlRollFinal;
                    }
                });
                this.activeEls.clear();
            });
            this.scan(document);
        },

        isExcluded(el) {
            return !el || el.classList.contains('warlok-live-time') || el.classList.contains('warlok-live-date');
        },

        parseFormatted(text) {
            const raw = String(text || '').trim();
            // Matches optional prefix, number (e.g. 1.428 or 4,5 or 4.5), and optional suffix
            const m = raw.match(/^([^\d\-+]*)([+\-]?\d[\d.,]*)(.*)$/);
            if (!m) return null;
            const prefix = m[1];
            const numStr = m[2];
            const suffix = m[3];

            let decimals = 0;
            let normalized = numStr;
            if (/^\d{1,3}(\.\d{3})+$/.test(numStr.replace(/^[+\-]/, ''))) {
                normalized = numStr.replace(/\./g, '');
            } else if (/,\d+$/.test(numStr)) {
                decimals = numStr.split(',')[1].length;
                normalized = numStr.replace(/\./g, '').replace(',', '.');
            } else if (/\.\d{1,2}$/.test(numStr)) {
                decimals = numStr.split('.')[1].length;
                normalized = numStr.replace(/,/g, '');
            } else {
                normalized = numStr.replace(/[^\d\-+.]/g, '');
            }

            const value = parseFloat(normalized);
            if (!Number.isFinite(value)) return null;
            const sign = numStr.startsWith('+') ? '+' : '';
            return { prefix: prefix + sign, value: Math.abs(value) * (numStr.startsWith('-') ? -1 : 1), suffix, decimals, raw };
        },

        formatValue(value, decimals, useIdGrouping = true) {
            if (decimals > 0) {
                return value.toFixed(decimals);
            }
            const rounded = Math.round(value);
            return useIdGrouping ? rounded.toLocaleString('id-ID') : String(rounded);
        },

        scan(container) {
            const root = container || document;
            root.querySelectorAll('[data-roll]').forEach((el) => {
                if (this.isExcluded(el) || el.dataset.wlRollDone === '1') return;
                el.dataset.wlRollDone = '1';
                el.classList.add('wl-rolling');

                if (ReducedMotionGuard.isReduced) return;

                if (this.observer) {
                    this.observer.observe(el);
                } else {
                    this.rollInitial(el);
                }
            });
        },

        rollInitial(el) {
            if (ReducedMotionGuard.isReduced || this.isExcluded(el)) return;
            const parsed = this.parseFormatted(el.textContent);
            if (!parsed || parsed.value === 0) return;
            // Start large numbers near 65% so figures remain instantly legible
            const from = Math.abs(parsed.value) >= 1000 ? parsed.value * 0.65 : 0;
            this.tween(el, from, parsed.value, parsed.prefix, parsed.suffix, parsed.decimals, 460, parsed.raw);
        },

        rollTo(el, targetRawText, durationMs = 380) {
            if (!el || this.isExcluded(el)) return;
            const targetText = String(targetRawText);
            if (ReducedMotionGuard.isReduced) {
                el.textContent = targetText;
                return;
            }
            const prev = this.parseFormatted(el.textContent);
            const next = this.parseFormatted(targetText);
            if (!next) {
                el.textContent = targetText;
                return;
            }
            const startVal = prev ? prev.value : 0;
            if (startVal === next.value && el.textContent.trim() === targetText.trim()) return;
            this.tween(el, startVal, next.value, next.prefix, next.suffix, next.decimals, durationMs, targetText);
        },

        tween(el, from, to, prefix, suffix, decimals, durationMs, exactFinalText) {
            if (el._wlRollRaf) cancelAnimationFrame(el._wlRollRaf);
            const finalStr = exactFinalText !== undefined
                ? exactFinalText
                : `${prefix}${this.formatValue(to, decimals, el.dataset.rollFormat !== 'plain' && (Math.abs(to) >= 1000 || Math.abs(from) >= 1000))}${suffix}`;
            el._wlRollFinal = finalStr;
            this.activeEls.add(el);
            const startTime = performance.now();
            const isYearLike = el.dataset.rollFormat === 'plain';
            const useGrouping = !isYearLike && (Math.abs(to) >= 1000 || Math.abs(from) >= 1000);

            const step = (now) => {
                const elapsed = now - startTime;
                const t = Math.min(1, elapsed / durationMs);
                // Exponential ease-out
                const eased = t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
                const current = from + (to - from) * eased;
                if (t < 1 && !ReducedMotionGuard.isReduced) {
                    el.textContent = `${prefix}${this.formatValue(current, decimals, useGrouping)}${suffix}`;
                    el._wlRollRaf = requestAnimationFrame(step);
                } else {
                    el._wlRollRaf = null;
                    el.textContent = finalStr;
                    this.activeEls.delete(el);
                }
            };
            el._wlRollRaf = requestAnimationFrame(step);
        },

        popBadge(el) {
            if (!el || ReducedMotionGuard.isReduced) return;
            el.classList.remove('wl-badge-pop');
            void el.offsetWidth;
            el.classList.add('wl-badge-pop');
        }
    };

    /* ======================================================================
       7. StaggerAndScrollReveal
       Viewport-based once-only reveal with capped stagger delay (max 280ms).
       Explicitly skips sticky/fixed/Leaflet ancestors.
       ====================================================================== */
    const StaggerAndScrollReveal = {
        observer: null,

        init() {
            if (ReducedMotionGuard.isReduced) {
                document.querySelectorAll('[data-wl-reveal]').forEach((el) => {
                    el.classList.add('wl-revealed', 'wl-reveal-done');
                });
                return;
            }

            document.documentElement.classList.add('wl-motion-ready');

            if (typeof IntersectionObserver !== 'undefined') {
                this.observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        this.reveal(entry.target);
                        this.observer.unobserve(entry.target);
                    });
                }, { rootMargin: '0px 0px -30px 0px', threshold: 0.05 });
            }

            this.scan(document);

            // Safety net: never leave any element permanently invisible
            setTimeout(() => {
                document.querySelectorAll('[data-wl-reveal]:not(.wl-revealed)').forEach((el) => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight + 120) {
                        this.reveal(el);
                    }
                });
            }, 900);
        },

        isSafeTarget(el) {
            if (!el) return false;
            const forbidden = ['BODY', 'HTML', 'ASIDE', 'HEADER', 'MAIN'];
            if (forbidden.includes(el.tagName)) return false;
            if (el.id === 'leafletShowcaseMap' || el.id === 'merchantMapPicker' || el.id === 'mapAside') return false;
            if (el.querySelector && (el.querySelector('#leafletShowcaseMap') || el.querySelector('#merchantMapPicker'))) return false;
            if (el.classList.contains('lg:sticky') || el.classList.contains('sticky') || el.classList.contains('fixed')) return false;
            return true;
        },

        scan(container) {
            const root = container || document;

            // Auto-assign stagger delays to children of [data-stagger] groups
            root.querySelectorAll('[data-stagger]').forEach((group) => {
                const step = parseInt(group.dataset.staggerStep || '35', 10);
                const maxDelay = parseInt(group.dataset.staggerMax || '280', 10);
                const items = Array.from(group.children).filter((child) => this.isSafeTarget(child));
                items.forEach((item, idx) => {
                    if (item.dataset.wlRevealedOnce === '1') return;
                    item.setAttribute('data-wl-reveal', '');
                    item.style.setProperty('--wl-stagger-delay', Math.min(idx * step, maxDelay) + 'ms');
                });
            });

            // Observe all [data-wl-reveal] elements
            root.querySelectorAll('[data-wl-reveal]').forEach((el) => {
                if (el.dataset.wlRevealedOnce === '1' || !this.isSafeTarget(el)) {
                    if (el.hasAttribute('data-wl-reveal')) {
                        el.classList.add('wl-revealed', 'wl-reveal-done');
                    }
                    return;
                }

                if (ReducedMotionGuard.isReduced) {
                    this.reveal(el);
                    return;
                }

                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
                    requestAnimationFrame(() => this.reveal(el));
                } else if (this.observer) {
                    this.observer.observe(el);
                } else {
                    this.reveal(el);
                }
            });
        },

        reveal(el) {
            if (!el || el.dataset.wlRevealedOnce === '1') return;
            el.dataset.wlRevealedOnce = '1';
            el.classList.add('wl-revealed');
            const delayMs = parseInt(getComputedStyle(el).getPropertyValue('--wl-stagger-delay'), 10) || 0;
            setTimeout(() => {
                el.classList.add('wl-reveal-done');
                el.style.removeProperty('--wl-stagger-delay');
            }, delayMs + 420);
        }
    };

    /* ======================================================================
       8. PointerEffects (Desktop pointer: fine ONLY, disabled on reduced motion)
       - Spotlight Card (--spot-x / --spot-y) via delegated pointermove
       - 3D Tilt Card (max ±3.5deg) strictly on [data-tilt-card] navy hero cards
       - Magnetic Button (max ±3.5px) strictly on [data-magnetic] primary CTAs
       ====================================================================== */
    const PointerEffects = {
        activeSpot: null,
        activeTilt: null,
        activeMagnet: null,
        rafId: null,
        lastEvent: null,

        init() {
            if (!window.matchMedia) return;

            // Mark spotlight cards globally without touching backgrounds or Leaflet maps
            this.tagSpotlightCards(document);

            document.addEventListener('pointermove', (e) => {
                if (!ReducedMotionGuard.canUseFinePointer()) return;
                if (e.pointerType !== 'mouse') return;
                this.lastEvent = e;
                if (!this.rafId) {
                    this.rafId = requestAnimationFrame(() => {
                        this.rafId = null;
                        this.handleMove(this.lastEvent);
                    });
                }
            }, { passive: true });

            document.addEventListener('pointerleave', () => {
                this.clearTilt();
                this.clearMagnet();
            }, { passive: true });

            document.addEventListener('pointerout', (e) => {
                if (!e.relatedTarget) {
                    this.clearTilt();
                    this.clearMagnet();
                }
            }, { passive: true });

            ReducedMotionGuard.onChange((reduced) => {
                if (reduced) {
                    this.clearTilt();
                    this.clearMagnet();
                }
            });
        },

        tagSpotlightCards(container) {
            const root = container || document;
            root.querySelectorAll('.card-bubble, .showcase-card, [data-spotlight]').forEach((el) => {
                if (el.closest('.leaflet-container')) return;
                if (el.querySelector('#leafletShowcaseMap') || el.querySelector('#merchantMapPicker')) return;
                el.classList.add('wl-spotlight');
            });
        },

        handleMove(e) {
            if (!e || !e.target) return;

            // 1. Spotlight Card
            const spotEl = e.target.closest('.wl-spotlight');
            if (spotEl && !spotEl.closest('.leaflet-container')) {
                const r = spotEl.getBoundingClientRect();
                spotEl.style.setProperty('--spot-x', (e.clientX - r.left).toFixed(1) + 'px');
                spotEl.style.setProperty('--spot-y', (e.clientY - r.top).toFixed(1) + 'px');
            }

            // 2. 3D Tilt Card (max ±3.5 deg, ONLY 3 hero digital cards)
            const tiltEl = e.target.closest('[data-tilt-card]');
            if (tiltEl) {
                if (this.activeTilt && this.activeTilt !== tiltEl) this.clearTilt();
                this.activeTilt = tiltEl;
                const r = tiltEl.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width;
                const py = (e.clientY - r.top) / r.height;
                const ry = (px - 0.5) * 7;  // -3.5deg to +3.5deg
                const rx = (0.5 - py) * 7;  // -3.5deg to +3.5deg
                tiltEl.classList.add('wl-tilting');
                tiltEl.style.transform = `perspective(900px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
                tiltEl.style.setProperty('--tilt-glare-x', (px * 100).toFixed(1) + '%');
                tiltEl.style.setProperty('--tilt-glare-y', (py * 100).toFixed(1) + '%');
            } else if (this.activeTilt) {
                this.clearTilt();
            }

            // 3. Magnetic Button (max ±3.5px, curated primary CTAs only)
            const magEl = e.target.closest('[data-magnetic]');
            if (magEl && !magEl.disabled && !magEl.closest('.leaflet-container')) {
                if (this.activeMagnet && this.activeMagnet !== magEl) this.clearMagnet();
                this.activeMagnet = magEl;
                const r = magEl.getBoundingClientRect();
                const dx = Math.max(-3.5, Math.min(3.5, (e.clientX - (r.left + r.width / 2)) * 0.16));
                const dy = Math.max(-3.5, Math.min(3.5, (e.clientY - (r.top + r.height / 2)) * 0.2));
                magEl.classList.add('wl-magnet-active');
                magEl.style.transform = `translate3d(${dx.toFixed(2)}px, ${dy.toFixed(2)}px, 0)`;
            } else if (this.activeMagnet) {
                this.clearMagnet();
            }
        },

        clearTilt() {
            if (!this.activeTilt) return;
            this.activeTilt.classList.remove('wl-tilting');
            this.activeTilt.style.transform = '';
            this.activeTilt = null;
        },

        clearMagnet() {
            if (!this.activeMagnet) return;
            this.activeMagnet.classList.remove('wl-magnet-active');
            this.activeMagnet.style.transform = '';
            this.activeMagnet = null;
        }
    };

    /* ======================================================================
       9. ShowcaseLayoutTransition
       Lightweight FLIP layout animation & View Transition helper for dynamic
       innerHTML re-renders on Consumer Showcase (without keystroke jank).
       ====================================================================== */
    const ShowcaseLayoutTransition = {
        runFlip(container, selector, mutateFn, opts = {}) {
            if (!container || typeof mutateFn !== 'function') return;
            const isTyping = Boolean(opts.isTyping);
            if (ReducedMotionGuard.isReduced) {
                mutateFn();
                return;
            }

            // Record FIRST positions of existing keyed elements
            const firstMap = new Map();
            container.querySelectorAll(selector).forEach((el) => {
                const key = el.dataset.id || el.dataset.storeCardId;
                if (key !== undefined) {
                    firstMap.set(String(key), el.getBoundingClientRect());
                }
            });

            // Apply DOM mutation
            mutateFn();

            // Measure LAST positions and animate INVERT -> PLAY
            const duration = isTyping ? 170 : 260;
            const newNodes = container.querySelectorAll(selector);
            const animations = [];

            newNodes.forEach((el) => {
                const key = el.dataset.id || el.dataset.storeCardId;
                const first = key !== undefined ? firstMap.get(String(key)) : null;
                if (first) {
                    const last = el.getBoundingClientRect();
                    const dx = first.left - last.left;
                    const dy = first.top - last.top;
                    if (Math.abs(dx) > 1 || Math.abs(dy) > 1) {
                        animations.push({ el, dx, dy });
                    }
                } else if (!isTyping) {
                    el.classList.add('wl-card-filter-in');
                }
            });

            // Batch write transforms cleanly (avoid layout thrashing)
            animations.forEach(({ el, dx, dy }) => {
                el.style.transition = 'none';
                el.style.transform = `translate3d(${dx}px, ${dy}px, 0)`;
            });

            if (animations.length > 0) {
                void container.offsetHeight;
                animations.forEach(({ el }) => {
                    el.style.transition = `transform ${duration}ms cubic-bezier(0.16, 1, 0.3, 1)`;
                    el.style.transform = '';
                    setTimeout(() => {
                        el.style.removeProperty('transition');
                    }, duration + 30);
                });
            }
        },

        viewTransition(mutateFn) {
            if (typeof mutateFn !== 'function') return;
            if (!ReducedMotionGuard.isReduced && typeof document.startViewTransition === 'function') {
                document.startViewTransition(() => mutateFn());
            } else {
                mutateFn();
            }
        },

        animatePanelReveal(el) {
            if (!el || ReducedMotionGuard.isReduced) return;
            el.classList.remove('wl-panel-out', 'wl-panel-in');
            void el.offsetWidth;
            el.classList.add('wl-panel-in');
        },

        animatePanelHide(el, onDone) {
            if (!el) return;
            if (ReducedMotionGuard.isReduced || el.classList.contains('hidden')) {
                el.classList.add('hidden');
                if (typeof onDone === 'function') onDone();
                return;
            }
            if (el.classList.contains('wl-panel-out')) return;
            el.classList.remove('wl-panel-in');
            el.classList.add('wl-panel-out');
            setTimeout(() => {
                el.classList.add('hidden');
                el.classList.remove('wl-panel-out');
                if (typeof onDone === 'function') onDone();
            }, 165);
        }
    };

    /* ======================================================================
       Public API & Initialization
       ====================================================================== */
    window.WarlokMotion = {
        get reducedMotion() { return ReducedMotionGuard.isReduced; },
        refresh(container) {
            PointerEffects.tagSpotlightCards(container);
            RollingNumbers.scan(container);
            DialogAndDropdownMotion.enhanceDialogs();
            DialogAndDropdownMotion.enhanceFlashAlerts();
        },
        rollTo(el, targetText, durationMs) {
            RollingNumbers.rollTo(el, targetText, durationMs);
        },
        popBadge(el) {
            RollingNumbers.popBadge(el);
        },
        morphButton(btn, state, label) {
            ButtonMorph.setState(btn, state, label);
        },
        showToast(el, message, durationMs) {
            DialogAndDropdownMotion.showToast(el, message, durationMs);
        },
        flip(container, selector, mutateFn, opts) {
            ShowcaseLayoutTransition.runFlip(container, selector, mutateFn, opts);
        },
        transition(mutateFn) {
            ShowcaseLayoutTransition.viewTransition(mutateFn);
        },
        panelIn(el) {
            ShowcaseLayoutTransition.animatePanelReveal(el);
        },
        panelHide(el, onDone) {
            ShowcaseLayoutTransition.animatePanelHide(el, onDone);
        }
    };

    function boot() {
        ReducedMotionGuard.init();
        HeaderScrollEffects.init();
        BackToTop.init();
        DialogAndDropdownMotion.init();
        ButtonMorph.init();
        StaggerAndScrollReveal.init();
        RollingNumbers.init();
        PointerEffects.init();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
