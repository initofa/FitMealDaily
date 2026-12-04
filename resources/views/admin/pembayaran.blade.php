@extends('layouts.fitmeal')
@section('title', 'Pembayaran')
@use('App\Support\Fmt')

@push('head')
<style>
  /* ---------- Tabel (tidak diubah) ---------- */
  .fm-bayar-table th,
  .fm-bayar-table td,
  .fm-bayar-table th.r,
  .fm-bayar-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  .fm-bayar-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
  }
  @media (max-width: 768px) {
    .fm-bayar-table th,
    .fm-bayar-table td,
    .fm-bayar-table th.r,
    .fm-bayar-table td.r {
      text-align: left !important;
    }
    .fm-bayar-acts {
      justify-content: flex-start !important;
    }
  }

  /* ---------- Toolbar: filter, pencarian, tampil (sama dengan Paket & Menu) ---------- */
  .fm-byr,
  .fm-byr *,
  .fm-byr *::before,
  .fm-byr *::after { box-sizing: border-box; }

  .fm-byr {
    --g: #136222;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --yellow: #F7BD53;
    --g-tint: #F1F8F2;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --line-strong: rgba(19, 98, 34, .26);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    min-width: 0;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  .fm-byr a:focus-visible,
  .fm-byr button:focus-visible,
  .fm-byr input:focus-visible,
  .fm-byr select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  @keyframes fmByrRise {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
  }
  .fm-byr-in {
    animation: fmByrRise .6s var(--ease) both;
    animation-delay: calc(var(--d, 0) * 70ms);
  }

  @media (prefers-reduced-motion: reduce) {
    .fm-byr *, .fm-byr *::before, .fm-byr *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  .fm-byr-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 10px 12px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .74);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
  }

  /* Filter status */
  .fm-byr .fm-filter-tabs {
    position: relative;
    display: flex;
    align-items: stretch;
    gap: 8px;
    flex: 1 1 100%;
    max-width: 100%;
    padding: 6px;
    border-radius: 18px;
    background: #F1F8F2;
    overflow-x: auto;
    scrollbar-width: none;
  }
  .fm-byr .fm-filter-tabs::-webkit-scrollbar { display: none; }

  .fm-byr .fm-filter-ind {
    position: absolute;
    top: 6px;
    bottom: 6px;
    left: 0;
    width: 0;
    border-radius: 14px;
    background: var(--g-deep);
    box-shadow: 0 10px 18px -12px rgba(11, 74, 25, .8);
    transition: transform .42s var(--ease), width .42s var(--ease);
    pointer-events: none;
  }

  .fm-byr .fm-filter-tab {
    --dot: var(--sage);
    position: relative;
    z-index: 1;
    display: flex;
    flex: 1 0 auto;
    min-width: 122px;
    flex-direction: column-reverse;
    align-items: flex-start;
    justify-content: center;
    gap: 6px;
    padding: 12px 16px;
    border-radius: 14px;
    border: 1px solid var(--line);
    background: #FFFFFF;
    color: var(--muted);
    font-size: 12.5px;
    font-weight: 700;
    text-align: left;
    white-space: nowrap;
    cursor: pointer;
    font-family: inherit;
    transition: color .25s ease, background-color .25s ease, border-color .25s ease, transform .22s var(--spring);
  }
  .fm-byr .fm-filter-tab:nth-of-type(5n+2) { --dot: var(--yellow); }
  .fm-byr .fm-filter-tab:nth-of-type(5n+3) { --dot: #2F80B5; }
  .fm-byr .fm-filter-tab:nth-of-type(5n+4) { --dot: #7A5BC0; }
  .fm-byr .fm-filter-tab:nth-of-type(5n+5) { --dot: #C0392B; }
  .fm-byr .fm-filter-tab:nth-of-type(5n+6) { --dot: var(--g); }

  .fm-byr .fm-filter-tab > span:first-child {
    display: inline-flex;
    align-items: center;
    gap: 7px;
  }
  .fm-byr .fm-filter-tab > span:first-child::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--dot);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .07);
    transition: transform .3s var(--spring);
  }
  .fm-byr .fm-filter-tab:hover { color: var(--g-ink); border-color: var(--line-strong); transform: translateY(-2px); }
  .fm-byr .fm-filter-tab:hover > span:first-child::before { transform: scale(1.25); }
  .fm-byr .fm-filter-tab:active { transform: scale(.97); }
  .fm-byr .fm-filter-tab.is-active {
    background: transparent;
    border-color: transparent;
    color: #FFFFFF;
    font-weight: 800;
  }
  .fm-byr .fm-filter-tab.is-active > span:first-child::before { box-shadow: 0 0 0 3px rgba(255, 255, 255, .18); }
  .fm-byr .fm-filter-tab[data-filter=""].is-active { --dot: var(--yellow); }

  .fm-byr .fm-filter-tab-cnt {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
    color: var(--g-ink);
    font-variant-numeric: tabular-nums;
    transition: color .25s ease;
  }
  .fm-byr .fm-filter-tab.is-active .fm-filter-tab-cnt { color: var(--yellow); }

  /* Pencarian & Tampil */
  .fm-byr-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 100%;
    justify-content: flex-end;
  }

  .fm-byr-search-wrap {
    position: relative;
    margin-right: auto;
    flex: 1 1 230px;
    max-width: 340px;
    min-width: 0;
    display: flex;
    align-items: center;
  }
  .fm-byr-search-ic {
    position: absolute;
    left: 13px;
    color: var(--muted);
    pointer-events: none;
    display: inline-flex;
  }
  .fm-byr-search {
    width: 100%;
    height: 40px;
    padding: 0 38px 0 38px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
    color: var(--ink);
    font-size: 13px;
    font-weight: 600;
    font-family: inherit;
    outline: none;
    transition: border-color .18s ease, box-shadow .2s ease;
  }
  .fm-byr-search::placeholder { color: #7D9181; font-weight: 500; }
  .fm-byr-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }
  .fm-byr-kbd {
    position: absolute;
    right: 10px;
    min-width: 22px;
    height: 22px;
    padding: 0 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    border: 1px solid var(--line-strong);
    background: var(--g-tint);
    color: var(--muted);
    font-family: inherit;
    font-size: 11.5px;
    font-weight: 800;
    pointer-events: none;
  }
  .fm-byr-search:focus ~ .fm-byr-kbd,
  .fm-byr-search:not(:placeholder-shown) ~ .fm-byr-kbd { display: none; }

  .fm-byr-clear {
    position: absolute;
    right: 8px;
    width: 24px;
    height: 24px;
    border-radius: 8px;
    border: 0;
    background: var(--g-tint);
    color: var(--g);
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    transition: background-color .18s ease, color .18s ease;
  }
  .fm-byr-clear:hover { background: var(--g); color: #FFFFFF; }

  .fm-byr-field {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 40px;
    padding: 0 12px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .14);
    background: #FFFFFF;
    font-size: 12px;
    font-weight: 700;
    color: var(--muted);
    transition: border-color .18s ease;
  }
  .fm-byr-field:hover { border-color: var(--line-strong); }
  .fm-byr-select {
    border: 0;
    background: transparent;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 800;
    font-family: inherit;
    outline: none;
    cursor: pointer;
    max-width: 165px;
  }

  .fm-byr-reset {
    display: none;
    align-items: center;
    height: 40px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
    color: var(--g);
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    transition: background-color .18s ease, border-color .18s ease, transform .2s var(--spring);
  }
  .fm-byr-reset:hover { background: #F4FAF5; border-color: var(--g); transform: translateY(-2px); }

  /* Paginasi */
  .fm-byr-pager {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 22px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
  }
  .fm-byr-pager strong { color: var(--g-deep); font-weight: 800; font-variant-numeric: tabular-nums; }
  .fm-byr-pages { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .fm-byr-pg {
    min-width: 38px;
    height: 38px;
    padding: 0 12px;
    border-radius: 11px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FFFFFF;
    color: var(--g);
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    font-variant-numeric: tabular-nums;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease;
  }
  .fm-byr-pg:hover:not(:disabled):not(.is-active) {
    border-color: var(--g);
    background: #F4FAF5;
    transform: translateY(-2px);
  }
  .fm-byr-pg:active:not(:disabled) { transform: scale(.94); }
  .fm-byr-pg.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    cursor: default;
  }
  .fm-byr-pg:disabled { opacity: .4; cursor: not-allowed; }
  .fm-byr-dots { padding: 0 4px; color: var(--muted); font-weight: 800; }

  @media (max-width: 620px) {
    .fm-byr-bar { justify-content: stretch; width: 100%; }
    .fm-byr-search-wrap { max-width: none; }
    .fm-byr-controls { padding: 10px; }
    .fm-byr .fm-filter-tabs { width: 100%; }
    .fm-byr-pager { justify-content: center; }
    .fm-byr-pg { min-width: 44px; height: 44px; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $st = ['' => 'Semua', 'berhasil' => 'Lunas', 'pending' => 'Pending', 'gagal' => 'Gagal', 'expire' => 'Kadaluarsa'];
    $chips = [];
    foreach ($st as $v => $l) { $chips[] = ['label' => $l, 'value' => $v, 'n' => $v === '' ? $items->count() : $items->where('status', $v)->count()]; }
@endphp
<div class="fp">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">Riwayat Pembayaran</h1></div>
        <span class="fp-tag gold">{{ $items->count() }} transaksi</span>
    </div>

    <div class="fm-byr" id="fmByrApp">
        {{-- Filter, Pencarian & Tampil --}}
        <div class="fm-byr-controls fm-byr-in" style="--d:1">
            <nav class="fm-filter-tabs" id="fmByrTabs" aria-label="Filter status pembayaran">
                <span class="fm-filter-ind" id="fmByrInd" aria-hidden="true"></span>
                @foreach($chips as $c)
                    <button type="button" class="fm-filter-tab {{ $loop->first ? 'is-active' : '' }}" data-filter="{{ $c['value'] }}">
                        <span>{{ $c['label'] }}</span>
                        <span class="fm-filter-tab-cnt" data-count="{{ $c['n'] }}">{{ $c['n'] }}</span>
                    </button>
                @endforeach
            </nav>

            <div class="fm-byr-bar">
                <div class="fm-byr-search-wrap">
                    <span class="fm-byr-search-ic" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="fmByrSearch"
                        class="fm-byr-search"
                        placeholder="Cari order ID, kode pesanan, atau pelanggan..."
                        autocomplete="off"
                        aria-label="Cari pembayaran"
                    >
                    <kbd class="fm-byr-kbd" aria-hidden="true">/</kbd>
                    <button type="button" id="fmByrClear" class="fm-byr-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
                </div>

                <label class="fm-byr-field">
                    <span>Tampil</span>
                    <select id="fmByrPerPage" class="fm-byr-select" aria-label="Jumlah transaksi per halaman">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </label>

                <button type="button" id="fmByrReset" class="fm-byr-reset">Reset</button>
            </div>
        </div>

        <div class="fp-tablewrap fp-rise" id="fmByrTableWrap">
            <table class="fp-table fm-bayar-table">
                <thead><tr><th>Order ID</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Dibayar</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody data-fp-items>
                    @foreach($items as $b)
                        <tr data-fp-item data-f="{{ $b->status }}">
                            <td data-label="Order ID" class="mono xs">{{ $b->midtrans_order_id ?? ('PAY-'.$b->id) }}</td>
                            <td data-label="Pesanan"><b class="mono">{{ $b->pesanan->kode_pesanan ?? '-' }}</b></td>
                            <td data-label="Pelanggan">{{ $b->pesanan->user->name ?? 'Pelanggan' }}</td>
                            <td data-label="Metode">{{ $b->metode_label ?? 'Midtrans' }}</td>
                            <td data-label="Dibayar" class="num">{{ $b->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td data-label="Nominal" class="num b">{{ Fmt::rp($b->nominal) }}</td>
                            <td data-label="Status">@include('partials.fp-badge', ['s' => $b->status, 'label' => $b->status === 'berhasil' ? 'Lunas' : ucfirst($b->status)])</td>
                            <td class="acts-td">
                                <div class="fm-bayar-acts">
                                    @if($b->pesanan_id)<x-fp-icon-btn type="view" :href="route('admin.pesanan.show', $b->pesanan_id)" label="Lihat detail pesanan" />@endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="fp-empty" id="fmByrEmpty" hidden>
            <x-fp-i name="wallet" :size="34" />
            <b>Transaksi tidak ditemukan</b>
            <span>Transaksi dari Midtrans otomatis tercatat di sini.</span>
            <button type="button" class="fp-btn line sm" id="fmByrEmptyReset" style="margin-top:8px">Reset filter</button>
        </div>

        <nav class="fm-byr-pager" id="fmByrPager" aria-label="Navigasi halaman"></nav>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('fmByrApp');
  if (!app) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const searchIn = document.getElementById('fmByrSearch');
  const clearBtn = document.getElementById('fmByrClear');
  const perPageSel = document.getElementById('fmByrPerPage');
  const resetBtn = document.getElementById('fmByrReset');
  const emptyResetBtn = document.getElementById('fmByrEmptyReset');
  const tabs = Array.from(app.querySelectorAll('#fmByrTabs .fm-filter-tab'));
  const indEl = document.getElementById('fmByrInd');
  const tableWrap = document.getElementById('fmByrTableWrap');
  const emptyBox = document.getElementById('fmByrEmpty');
  const pagerNav = document.getElementById('fmByrPager');
  const rows = Array.from(app.querySelectorAll('tbody tr[data-fp-item]'));

  rows.forEach((r) => {
    r.dataset.search = (r.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
  });

  let activeFilter = '';
  let currentPage = 1;

  function moveInd() {
    if (!indEl) return;
    const a = tabs.find((t) => t.classList.contains('is-active'));
    if (!a) return;
    indEl.style.width = a.offsetWidth + 'px';
    indEl.style.transform = 'translateX(' + a.offsetLeft + 'px)';
  }
  window.addEventListener('resize', moveInd);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveInd);

  if (!reduceMotion) {
    const nf = new Intl.NumberFormat('id-ID');
    app.querySelectorAll('.fm-filter-tab-cnt[data-count]').forEach((el) => {
      const target = parseFloat(el.dataset.count);
      if (!isFinite(target) || target === 0) return;
      const orig = el.textContent.trim();
      const t0 = performance.now();
      el.textContent = '0';
      (function frame(now) {
        const t = Math.min(1, (now - t0) / 900);
        el.textContent = nf.format(Math.round(target * (1 - Math.pow(1 - t, 3))));
        if (t < 1) requestAnimationFrame(frame);
        else el.textContent = orig;
      })(t0);
    });
  }

  document.addEventListener('keydown', (e) => {
    const tag = document.activeElement?.tagName;
    if (e.key === '/' && document.activeElement !== searchIn && !['INPUT', 'TEXTAREA', 'SELECT'].includes(tag)) {
      e.preventDefault();
      searchIn?.focus();
    } else if (e.key === 'Escape' && document.activeElement === searchIn && searchIn.value) {
      searchIn.value = '';
      currentPage = 1;
      render();
    }
  });

  function render() {
    const q = (searchIn ? searchIn.value : '').trim().toLowerCase();

    if (clearBtn) clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    tabs.forEach((t) => t.classList.toggle('is-active', t.dataset.filter === activeFilter));
    moveInd();

    const hasFilter = activeFilter !== '' || q !== '';
    if (resetBtn) resetBtn.style.display = hasFilter ? 'inline-flex' : 'none';

    const matched = rows.filter((row) => {
      const okTab = activeFilter === '' || row.dataset.f === activeFilter;
      const okSearch = q === '' || (row.dataset.search || '').includes(q);
      return okTab && okSearch;
    });

    const perPage = Math.max(1, parseInt(perPageSel ? perPageSel.value : '10', 10) || 10);
    const total = matched.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    rows.forEach((r) => { r.style.display = 'none'; });
    matched.slice(start, end).forEach((r) => { r.style.display = ''; });

    if (tableWrap) tableWrap.style.display = total > 0 ? '' : 'none';
    if (emptyBox) emptyBox.hidden = total > 0;

    if (!pagerNav) return;
    if (total === 0) {
      pagerNav.style.display = 'none';
      pagerNav.innerHTML = '';
      return;
    }

    pagerNav.style.display = 'flex';
    const fromN = start + 1;
    const toN = Math.min(end, total);

    const nums = [];
    for (let p = 1; p <= totalPages; p++) {
      if (p === 1 || p === totalPages || (p >= currentPage - 1 && p <= currentPage + 1)) {
        nums.push(p);
      } else if (nums[nums.length - 1] !== '...') {
        nums.push('...');
      }
    }

    let html = `<button type="button" class="fm-byr-pg" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    nums.forEach((n) => {
      if (n === '...') {
        html += `<span class="fm-byr-dots">…</span>`;
      } else {
        html += `<button type="button" class="fm-byr-pg ${n === currentPage ? 'is-active' : ''}" data-p="${n}" ${n === currentPage ? 'aria-current="page"' : ''}>${n}</button>`;
      }
    });
    html += `<button type="button" class="fm-byr-pg" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerNav.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> transaksi</div>
      <div class="fm-byr-pages">${html}</div>
    `;

    pagerNav.querySelectorAll('[data-p]').forEach((b) => {
      b.addEventListener('click', () => {
        const target = parseInt(b.dataset.p, 10);
        if (target >= 1 && target <= totalPages && target !== currentPage) {
          currentPage = target;
          render();
        }
      });
    });
  }

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      activeFilter = tab.dataset.filter || '';
      currentPage = 1;
      render();
    });
  });

  searchIn?.addEventListener('input', () => { currentPage = 1; render(); });
  clearBtn?.addEventListener('click', () => {
    if (searchIn) searchIn.value = '';
    currentPage = 1;
    searchIn?.focus();
    render();
  });
  perPageSel?.addEventListener('change', () => { currentPage = 1; render(); });

  function resetFilters() {
    if (searchIn) searchIn.value = '';
    activeFilter = '';
    currentPage = 1;
    render();
  }
  resetBtn?.addEventListener('click', resetFilters);
  emptyResetBtn?.addEventListener('click', resetFilters);

  render();
});
</script>
@endsection
