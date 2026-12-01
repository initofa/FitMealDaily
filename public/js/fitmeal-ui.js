(function () {
    'use strict';

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function norm(s) { return (s || '').toString().toLowerCase().replace(/\s+/g, ' ').trim(); }

    function initScope(scope) {
        var box   = scope.querySelector('[data-fp-items]');
        if (!box) return;
        var items = Array.prototype.slice.call(box.querySelectorAll(':scope > [data-fp-item]'));
        var q     = scope.querySelector('[data-fp-q]');
        var reset = scope.querySelector('[data-fp-reset]');
        var chips = Array.prototype.slice.call(scope.querySelectorAll('[data-fp-chip]'));
        var per   = scope.querySelector('[data-fp-per]');
        var pager = scope.querySelector('[data-fp-pager]');
        var empty = scope.querySelector('[data-fp-empty]');
        var count = scope.querySelectorAll('[data-fp-count]');
        var state = { q: '', f: '', page: 1, size: parseInt(per ? per.value : scope.dataset.perPage, 10) || 8 };
        var text  = items.map(function (el) { return norm((el.dataset.search || '') + ' ' + el.textContent); });
        var matches = [];

        function filter() {
            var words = norm(state.q).split(' ').filter(Boolean);
            matches = items.filter(function (el, i) {
                if (state.f !== '' && (' ' + (el.dataset.f || '') + ' ').indexOf(' ' + state.f + ' ') < 0) return false;
                return words.every(function (w) { return text[i].indexOf(w) > -1; });
            });
        }

        function animate(list) {
            if (reduce) return;
            list.forEach(function (el, i) {
                el.classList.remove('fp-rise');
                el.style.setProperty('--i', Math.min(i, 10));
                void el.offsetWidth;
                el.classList.add('fp-rise');
            });
        }

        function pages() { return Math.max(1, Math.ceil(matches.length / state.size)); }

        function render(anim) {
            filter();
            if (state.page > pages()) state.page = pages();
            var start = (state.page - 1) * state.size, shown = matches.slice(start, start + state.size);
            items.forEach(function (el) { el.hidden = shown.indexOf(el) < 0; });
            if (anim) animate(shown);
            if (empty) empty.hidden = matches.length > 0;
            count.forEach(function (c) { c.textContent = matches.length; });
            if (reset) reset.hidden = state.q === '';
            chips.forEach(function (c) { var on = c.dataset.fpChip === state.f; c.classList.toggle('on', on); c.setAttribute('aria-pressed', on); });
            drawPager(start, shown.length);
        }

        function drawPager(start, n) {
            if (!pager) return;
            var total = matches.length, np = pages();
            if (total <= state.size && !per) { pager.hidden = true; pager.innerHTML = ''; return; }
            pager.hidden = total === 0;
            if (total <= state.size) { pager.className = 'fp-pager'; pager.innerHTML = '<span class="fp-pager-info">Menampilkan <b>' + (total ? 1 : 0) + '–' + total + '</b> dari <b>' + total + '</b> data</span>'; return; }
            var h = '<span class="fp-pager-info">Menampilkan <b>' + (start + 1) + '–' + (start + n) + '</b> dari <b>' + total + '</b> data</span><div class="fp-pager-btns">';
            h += btn(state.page - 1, '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg><span>Prev</span>', 'nav', state.page === 1, 'Halaman sebelumnya');
            var list = [], last = 0;
            for (var p = 1; p <= np; p++) if (p === 1 || p === np || Math.abs(p - state.page) <= 1) list.push(p);
            list.forEach(function (p) {
                if (last && p - last > 1) h += '<span class="fp-pg gap" aria-hidden="true">…</span>';
                h += btn(p, p, p === state.page ? 'on' : '', false, 'Ke halaman ' + p);
                last = p;
            });
            h += btn(state.page + 1, '<span>Next</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>', 'nav', state.page === np, 'Halaman berikutnya');
            pager.className = 'fp-pager';
            pager.innerHTML = h + '</div>';
        }

        function btn(p, label, cls, off, aria) {
            if (off) return '<span class="fp-pg ' + cls + ' off" aria-disabled="true">' + label + '</span>';
            return '<button type="button" class="fp-pg ' + cls + '" data-p="' + p + '" aria-label="' + aria + '"' + (cls === 'on' ? ' aria-current="page"' : '') + '>' + label + '</button>';
        }

        if (q) q.addEventListener('input', function () { state.q = q.value; state.page = 1; render(true); });
        if (reset) reset.addEventListener('click', function () { q.value = ''; state.q = ''; state.page = 1; render(true); q.focus(); });
        chips.forEach(function (c) { c.addEventListener('click', function () { state.f = c.dataset.fpChip; state.page = 1; render(true); }); });
        if (per) per.addEventListener('change', function () { state.size = parseInt(per.value, 10) || 10; state.page = 1; render(true); });
        if (pager) pager.addEventListener('click', function (e) {
            var b = e.target.closest('[data-p]');
            if (!b) return;
            state.page = parseInt(b.dataset.p, 10);
            render(true);
            var top = scope.getBoundingClientRect().top;
            if (top < 0) scope.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        });

        // Cetak: tampilkan semua item, lalu kembalikan paginasi.
        scope._fpPrint = function (on) {
            if (on) items.forEach(function (el) { el.hidden = false; });
            else render(false);
        };

        // Nilai awal dari ?q= (mis. tautan dari halaman lain) dan chip awal.
        var init = scope.dataset.initialFilter;
        if (init !== undefined) state.f = init;
        var pq = new URLSearchParams(location.search).get('q');
        if (pq && q && scope.hasAttribute('data-fp-url-q')) { q.value = pq; state.q = pq; }
        render(true);
    }

    function boot() {
        document.querySelectorAll('[data-fp-scope]').forEach(initScope);

        // Animasi masuk untuk elemen statis.
        document.querySelectorAll('.fp-rise:not([data-fp-item])').forEach(function (el, i) {
            if (!el.style.getPropertyValue('--i')) el.style.setProperty('--i', Math.min(i, 12));
        });

        window.addEventListener('beforeprint', function () { document.querySelectorAll('[data-fp-scope]').forEach(function (s) { s._fpPrint && s._fpPrint(true); }); });
        window.addEventListener('afterprint', function () { document.querySelectorAll('[data-fp-scope]').forEach(function (s) { s._fpPrint && s._fpPrint(false); }); });

        // Modal pratinjau label (iframe ke halaman label 80mm).
        var modal = document.getElementById('fpLabelModal');
        if (modal) {
            var frame = modal.querySelector('iframe'), printBtn = modal.querySelector('[data-print]'), openBtn = modal.querySelector('[data-open]');
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-label-url]');
                if (!b) return;
                frame.src = b.dataset.labelUrl;
                openBtn.href = b.dataset.labelUrl + (b.dataset.labelUrl.indexOf('?') > -1 ? '&' : '?') + 'auto=1';
                modal.classList.add('open');
            });
            var tutup = function () { modal.classList.remove('open'); frame.src = 'about:blank'; };
            modal.addEventListener('click', function (e) { if (e.target === modal || e.target.closest('[data-close]')) tutup(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });
            printBtn.addEventListener('click', function () { try { frame.contentWindow.focus(); frame.contentWindow.print(); } catch (err) { window.open(openBtn.href, '_blank'); } });
        }

        // Cetak rekap produksi: hanya area rekap yang tercetak.
        document.querySelectorAll('[data-print-rekap]').forEach(function (b) {
            b.addEventListener('click', function () {
                document.body.classList.add('fp-print-rekap');
                window.print();
                setTimeout(function () { document.body.classList.remove('fp-print-rekap'); }, 500);
            });
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
})();


/* =====================================================================
- v2.6: (1) konfirmasi yang pasti bisa dibatalkan, (2) tombol mata Detail + modal Detail lengkap tanpa duplikasi
- ===================================================================== */
(function () {
    'use strict';
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var EYE = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
    var XIC = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>';
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
    function lock(on) { document.documentElement.classList.toggle('fp-lock', on); }

    /* ---------- 1) KONFIRMASI ---------- */
    var cf = null, cfAksi = null, cfBalik = null;
    function buatCf() {
        if (cf) return cf;
        cf = document.createElement('div');
        cf.className = 'fp-cf'; cf.hidden = true;
        cf.setAttribute('role', 'alertdialog'); cf.setAttribute('aria-modal', 'true'); cf.setAttribute('aria-labelledby', 'fpCfT');
        cf.innerHTML = '<div class="fp-cf-box"><div class="fp-cf-ic" aria-hidden="true">?</div><h2 class="fp-cf-t" id="fpCfT"></h2><p class="fp-cf-p"></p>' +
            '<div class="fp-cf-act"><button type="button" class="fp-cf-btn line" data-no>Batal</button><button type="button" class="fp-cf-btn ok" data-yes>Ya</button></div></div>';
        document.body.appendChild(cf);
        cf.addEventListener('click', function (e) {
            if (e.target === cf || e.target.closest('[data-no]')) tutupCf(false);
            else if (e.target.closest('[data-yes]')) tutupCf(true);
        });
        return cf;
    }
    function bukaCf(judul, teks, oke, bahaya, aksi) {
        var d = buatCf();
        d.querySelector('.fp-cf-t').textContent = judul;
        d.querySelector('.fp-cf-p').textContent = teks || '';
        d.querySelector('.fp-cf-p').hidden = !teks;
        d.querySelector('[data-yes]').textContent = oke || 'Ya, lanjutkan';
        d.querySelector('.fp-cf-box').classList.toggle('bahaya', !!bahaya);
        d.querySelector('.fp-cf-ic').textContent = bahaya ? '!' : '?';
        cfAksi = aksi; cfBalik = document.activeElement;
        d.hidden = false; lock(true);
        d.querySelector('[data-no]').focus();
    }
    function tutupCf(ya) {
        if (!cf || cf.hidden) return;
        cf.hidden = true; lock(false);
        var f = cfAksi; cfAksi = null;
        if (!ya && cfBalik && cfBalik.focus) { try { cfBalik.focus(); } catch (e) {} }
        if (ya && f) f();
    }
    document.addEventListener('keydown', function (e) {
        if (!cf || cf.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); tutupCf(false); }
        if (e.key === 'Tab') {
            var b = cf.querySelectorAll('button'), first = b[0], last = b[b.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f || !f.matches || !f.matches('form[data-confirm]')) return;
        e.preventDefault(); e.stopPropagation();
        var judul = f.getAttribute('data-confirm') || 'Lanjutkan?';
        var bahaya = /hapus|keluar|batal/i.test(judul + ' ' + (f.getAttribute('data-confirm-ok') || ''));
        bukaCf(judul, f.getAttribute('data-confirm-text'), f.getAttribute('data-confirm-ok'), bahaya, function () { f.submit(); });
    }, true);

    /* ---------- 2) DETAIL LENGKAP ---------- */
    var dm = null, dmBalik = null;
    function buatDm() {
        if (dm) return dm;
        dm = document.createElement('div');
        dm.className = 'fp-dm'; dm.hidden = true;
        dm.setAttribute('role', 'dialog'); dm.setAttribute('aria-modal', 'true'); dm.setAttribute('aria-labelledby', 'fpDmT');
        dm.innerHTML = '<div class="fp-dm-box"><div class="fp-dm-head"><h2 id="fpDmT"></h2><button type="button" class="fp-dm-x" data-x title="Tutup" aria-label="Tutup detail">' + XIC + '</button></div>' +
            '<div class="fp-dm-body"></div><div class="fp-dm-foot"></div></div>';
        document.body.appendChild(dm);
        dm.addEventListener('click', function (e) { if (e.target === dm || e.target.closest('[data-x],[data-tutup]')) tutupDm(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && dm && !dm.hidden && (!cf || cf.hidden)) tutupDm(); });
        return dm;
    }
    function tutupDm() {
        if (!dm || dm.hidden) return;
        dm.classList.remove('open');
        setTimeout(function () { dm.hidden = true; }, reduce ? 0 : 200);
        lock(false);
        if (dmBalik && dmBalik.focus) { try { dmBalik.focus(); } catch (e) {} }
    }
    function teks(el) { return el ? el.textContent.replace(/\s+/g, ' ').trim() : ''; }

    function appendFullMeta(item, body) {
        var tpl = item.querySelector('template[data-fp-full-detail]');
        if (tpl && tpl.content) {
            body.appendChild(tpl.content.cloneNode(true));
            return true;
        }

        var rawJson = item.getAttribute('data-full') || item.getAttribute('data-detail');
        if (rawJson) {
            try {
                var parsed = JSON.parse(rawJson);
                if (parsed && typeof parsed === 'object') {
                    var dl = document.createElement('dl');
                    dl.className = 'fp-dm-list';
                    Object.keys(parsed).forEach(function (k) {
                        var val = parsed[k];
                        if (val === null || val === undefined || val === '') return;
                        var row = document.createElement('div');
                        var renderedVal = Array.isArray(val) ? val.join(', ') : String(val);
                        row.innerHTML = '<dt>' + esc(k) + '</dt><dd>' + esc(renderedVal) + '</dd>';
                        dl.appendChild(row);
                    });
                    if (dl.children.length > 0) {
                        body.appendChild(dl);
                        return true;
                    }
                }
            } catch (err) {
                // Abaikan jika bukan JSON valid
            }
        }
        return false;
    }

    function bukaDm(item, tombol) {
        var d = buatDm(), body = d.querySelector('.fp-dm-body'), foot = d.querySelector('.fp-dm-foot');
        var judul = item.getAttribute('data-d-title');
        body.innerHTML = ''; foot.innerHTML = '';

        if (item.tagName === 'TR') {
            var cells = item.querySelectorAll('td[data-label]');
            if (!judul && cells[0]) judul = teks(cells[0]);
            var hasCustomDetail = appendFullMeta(item, body);
            if (!hasCustomDetail) {
                var dl = document.createElement('dl'); dl.className = 'fp-dm-list';
                cells.forEach(function (td) {
                    var row = document.createElement('div');
                    row.innerHTML = '<dt>' + esc(td.getAttribute('data-label')) + '</dt><dd>' + td.innerHTML + '</dd>';
                    dl.appendChild(row);
                });
                body.appendChild(dl);
            }
        } else {
            var img = item.querySelector('img');
            if (img && img.src) {
                var im = document.createElement('img');
                im.className = 'fp-dm-img';
                im.src = img.src;
                im.alt = img.alt || '';
                body.appendChild(im);
            }
            if (!judul) judul = teks(item.querySelector('[data-d-title], .fp-food-title, .fp-q-code, h2, h3, b'));
            var clone = item.cloneNode(true);
            clone.querySelectorAll('.fp-acts, form, button, .fp-iconbtn, [data-fp-detail], [data-fp-full-detail], img, .fp-food-img, script, template').forEach(function (n) { n.remove(); });
            clone.querySelectorAll('[id]').forEach(function (n) { n.removeAttribute('id'); });
            clone.removeAttribute('hidden'); clone.removeAttribute('data-fp-item');
            var wrap = document.createElement('div'); wrap.className = 'fp-dm-clone'; wrap.appendChild(clone);
            body.appendChild(wrap);
            appendFullMeta(item, body);
        }

        d.querySelector('#fpDmT').textContent = judul || 'Detail';

        var buka = item.matches('a[href]') ? item : item.querySelector('a.is-view[href], a[data-d-open][href]');
        if (buka) {
            var a = document.createElement('a');
            a.href = buka.getAttribute('href');
            a.className = 'fp-btn g sm';
            a.textContent = 'Buka halaman lengkap';
            if (buka.target === '_blank') { a.target = '_blank'; a.rel = 'noopener'; }
            foot.appendChild(a);
        }
        var t = document.createElement('button');
        t.type = 'button';
        t.className = 'fp-btn line sm';
        t.setAttribute('data-tutup', '');
        t.textContent = 'Tutup';
        foot.appendChild(t);

        dmBalik = tombol || document.activeElement;
        d.hidden = false; lock(true);
        void d.offsetWidth; d.classList.add('open');
        d.querySelector('[data-x]').focus();
    }

    document.addEventListener('click', function (e) {
        var b = e.target.closest && e.target.closest('[data-fp-detail]');
        if (!b) return;
        e.preventDefault(); e.stopPropagation();
        var item = b.closest('[data-fp-item]');
        if (item) bukaDm(item, b);
    }, true);

    var LEWAT = '.fp-day, .fp-kv, .fp-alert-item, [data-no-detail]';
    function pasangTombol() {
        document.querySelectorAll('[data-fp-item]').forEach(function (item) {
            if (item.matches(LEWAT) || item.querySelector('[data-fp-detail]')) return;
            if (item.querySelector('a.is-view[href], a[data-d-open][href]')) return;

            var b = document.createElement('button');
            b.type = 'button'; b.className = 'fp-iconbtn is-detail'; b.setAttribute('data-fp-detail', '');
            b.title = 'Lihat detail'; b.setAttribute('aria-label', 'Lihat detail'); b.innerHTML = EYE;

            var acts = item.querySelector('.fp-acts') || item.querySelector('.acts-td');
            if (acts) { acts.insertBefore(b, acts.firstChild); return; }
            if (item.tagName === 'TR') {
                var td = item.querySelector('td:last-child'); if (td) td.appendChild(b); return;
            }
            b.classList.add('fp-dfloat'); item.classList.add('fp-has-dfloat'); item.appendChild(b);
        });
    }

    function boot2() { pasangTombol(); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot2); else boot2();
})();
