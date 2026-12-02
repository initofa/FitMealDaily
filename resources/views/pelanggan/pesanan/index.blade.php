@extends('layouts.fitmeal')
@section('title', 'Riwayat Pesanan')
@use('App\Support\Fmt')
@use('App\Http\Controllers\Pelanggan\PesananController')

@push('head')
<style>
  .fm-ord-wrap, .fm-ord-wrap *, .fm-ord-wrap *::before, .fm-ord-wrap *::after { box-sizing: border-box; }

  .fm-ord-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --sage: #5EA361;
    --mint: #D9EFDD;
    --gold: #F7BD53;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --ease: cubic-bezier(.22, .61, .36, 1);
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1040px;
    margin: 0 auto;
    padding: 18px 18px 64px;
    background: transparent !important;
    background-image: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ink);
  }

  /* ---------- Animasi ---------- */
  @keyframes ordRise { from { opacity: 0; transform: translateY(14px) scale(.985); } to { opacity: 1; transform: none; } }
  @keyframes ordCard { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
  @keyframes ordDrift { 0% { transform: translate(0, 0) scale(1); } 50% { transform: translate(18px, -12px) scale(1.08); } 100% { transform: translate(0, 0) scale(1); } }
  @keyframes ordBlink { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }
  @keyframes ordBar { from { transform: scaleX(0); } to { transform: scaleX(1); } }
  @keyframes ordShimmer { from { transform: translateX(-100%); } to { transform: translateX(100%); } }

  .ord-rise { animation: ordRise .55s var(--ease) both; animation-delay: calc(var(--i, 0) * 80ms); }

  @media (prefers-reduced-motion: reduce) {
    .fm-ord-wrap *, .fm-ord-wrap *::before, .fm-ord-wrap *::after { animation: none !important; transition: none !important; }
  }
  .fm-ord-wrap :focus-visible { outline: 3px solid rgba(247, 189, 83, .9); outline-offset: 2px; }

  /* ---------- Hero ---------- */
  .fm-ord-head {
    position: relative; overflow: hidden; isolation: isolate;
    display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;
    padding: 26px 30px; margin-bottom: 18px; border-radius: 28px; color: #fff;
    background: linear-gradient(125deg, #0B4A19 0%, #136222 55%, #1D7F31 100%);
    box-shadow: 0 18px 40px rgba(11, 74, 25, .22);
  }
  .fm-ord-head::before, .fm-ord-head::after { content: ""; position: absolute; border-radius: 50%; z-index: -1; }
  .fm-ord-head::before { width: 260px; height: 260px; right: -50px; top: -110px; background: radial-gradient(circle, rgba(247, 189, 83, .5), transparent 68%); animation: ordDrift 9s ease-in-out infinite; }
  .fm-ord-head::after { width: 220px; height: 220px; left: 38%; bottom: -140px; background: radial-gradient(circle, rgba(94, 163, 97, .55), transparent 70%); animation: ordDrift 12s ease-in-out infinite reverse; }

  .fm-ord-live {
    display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 999px;
    background: rgba(255, 255, 255, .13); border: 1px solid rgba(255, 255, 255, .18);
    font-size: 12.5px; font-weight: 700; color: rgba(255, 255, 255, .92); backdrop-filter: blur(6px);
  }
  .fm-ord-live i { width: 8px; height: 8px; border-radius: 50%; background: var(--gold); animation: ordBlink 1.6s ease-in-out infinite; }
  .fm-ord-head h1 { margin: 12px 0 0; font-size: clamp(26px, 4vw, 36px); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; color: #fff; }

  .fm-ord-count {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    min-width: 112px; padding: 12px 22px; border-radius: 20px;
    background: rgba(255, 255, 255, .13); border: 1px solid rgba(255, 255, 255, .2); backdrop-filter: blur(6px);
  }
  .fm-ord-count b { font-size: 32px; font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; color: var(--gold); }
  .fm-ord-count span { margin-top: 6px; font-size: 12px; font-weight: 700; color: rgba(255, 255, 255, .85); }

  /* ---------- Cari + filter ---------- */
  .fm-ord-bar {
    width: 100%; margin-bottom: 18px; padding: 16px 18px; border-radius: 24px;
    background: #fff; border: 1px solid var(--line); box-shadow: 0 8px 22px rgba(19, 98, 34, .06);
  }
  .fm-ord-search-box { position: relative; width: 100%; display: flex; align-items: center; margin-bottom: 12px; }
  .fm-ord-search-ico { position: absolute; left: 16px; color: var(--g); pointer-events: none; display: inline-flex; }
  .fm-ord-search-in {
    width: 100%; height: 48px; padding: 0 44px 0 46px; border-radius: 999px;
    border: 1.5px solid var(--line); background: #F7FBF8; color: var(--ink);
    font-family: inherit; font-size: 14px; font-weight: 500; outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
  }
  .fm-ord-search-in:focus { border-color: var(--g); background: #fff; box-shadow: 0 0 0 4px rgba(19, 98, 34, .12); }
  .fm-ord-clear {
    position: absolute; right: 11px; width: 28px; height: 28px; border-radius: 50%; border: 0;
    background: var(--mint); color: var(--g); font-size: 12px; font-weight: 700; cursor: pointer;
    display: none; align-items: center; justify-content: center; transition: background-color .18s ease, color .18s ease, transform .18s var(--ease);
  }
  .fm-ord-clear:hover { background: var(--g); color: #fff; transform: rotate(90deg); }

  .fm-ord-chips { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .fm-ord-chip {
    display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px;
    border: 1.5px solid var(--line); background: #fff; color: var(--ink);
    font-family: inherit; font-size: 13px; font-weight: 800; cursor: pointer;
    transition: transform .18s var(--ease), background-color .18s ease, color .18s ease, border-color .18s ease, box-shadow .18s ease;
  }
  .fm-ord-chip:hover { border-color: var(--g); background: #F1F9F3; transform: translateY(-2px); }
  .fm-ord-chip.is-active { background: var(--g); border-color: var(--g); color: #fff; box-shadow: 0 6px 14px rgba(19, 98, 34, .25); }
  .fm-ord-chip-n { font-size: 11px; padding: 2px 8px; border-radius: 999px; background: rgba(247, 189, 83, .32); color: #07260D; font-weight: 800; font-variant-numeric: tabular-nums; }
  .fm-ord-chip.is-active .fm-ord-chip-n { background: var(--gold); }

  /* ---------- Daftar pesanan ---------- */
  .fm-ord-list { width: 100%; min-height: 380px; display: grid; gap: 14px; align-content: start; }

  .fm-ord-card {
    position: relative; overflow: hidden; display: block; text-decoration: none; color: inherit;
    background: #fff; border: 1px solid var(--line); border-radius: 22px; padding: 18px 22px 18px 26px;
    box-shadow: 0 8px 22px rgba(19, 98, 34, .05);
    transition: transform .25s var(--ease), box-shadow .25s var(--ease), border-color .25s ease;
  }
  .fm-ord-card::before {
    content: ""; position: absolute; left: 0; top: 16px; bottom: 16px; width: 5px; border-radius: 0 5px 5px 0;
    background: linear-gradient(180deg, var(--gold), #E39B1D); transition: top .25s var(--ease), bottom .25s var(--ease);
  }
  .fm-ord-card::after {
    content: "›"; position: absolute; right: 18px; top: 50%; transform: translate(-8px, -50%);
    font-size: 26px; font-weight: 800; color: var(--g); opacity: 0; transition: opacity .25s ease, transform .25s var(--ease);
  }
  .fm-ord-card:hover { transform: translateY(-4px); border-color: rgba(19, 98, 34, .32); box-shadow: 0 18px 34px rgba(11, 74, 25, .13); }
  .fm-ord-card:hover::before { top: 0; bottom: 0; }
  .fm-ord-card:hover::after { opacity: 1; transform: translate(0, -50%); }

  .fm-ord-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
  .fm-ord-code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 16px; font-weight: 800; color: var(--g-deep); }

  .fm-ord-mid {
    display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px dashed var(--line);
  }
  .fm-ord-card:hover .fm-ord-mid { padding-right: 22px; }
  .fm-ord-mid { transition: padding .25s var(--ease); }
  .fm-ord-pkg { font-size: 15.5px; font-weight: 800; color: var(--ink); }
  .fm-ord-meta { font-size: 13px; font-weight: 500; color: var(--muted); margin-top: 3px; }
  .fm-ord-total { font-size: 19px; font-weight: 800; color: var(--g); font-variant-numeric: tabular-nums; letter-spacing: -.01em; white-space: nowrap; }

  /* progres hari pengantaran */
  .fm-ord-prog { margin-top: 10px; max-width: 320px; }
  .fm-ord-prog-l { display: flex; justify-content: space-between; gap: 10px; font-size: 12px; font-weight: 800; color: #8A5A07; margin-bottom: 6px; }
  .fm-ord-prog-bar { position: relative; height: 7px; border-radius: 999px; background: rgba(247, 189, 83, .28); overflow: hidden; }
  .fm-ord-prog-bar i {
    position: relative; display: block; height: 100%; width: var(--w, 0%); border-radius: inherit; overflow: hidden;
    background: linear-gradient(90deg, #FFD98A, var(--gold)); transform-origin: left; animation: ordBar .9s var(--ease) .3s both;
  }
  .fm-ord-prog-bar i::after { content: ""; position: absolute; inset: 0; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .6), transparent); animation: ordShimmer 2.2s ease-in-out 1.2s infinite; }

  /* ---------- Kosong ---------- */
  .fm-ord-empty {
    width: 100%; min-height: 380px; display: flex; flex-direction: column; align-items: center; justify-content: center;
    text-align: center; padding: 36px 20px; border-radius: 24px; background: #fff; border: 1.5px dashed rgba(19, 98, 34, .25);
  }
  .fm-ord-empty[hidden] { display: none !important; }
  .fm-ord-empty svg { color: var(--sage); }
  .fm-ord-empty b { font-size: 17px; font-weight: 800; color: var(--g); margin: 10px 0 4px; }
  .fm-ord-empty span { font-size: 13.5px; color: var(--muted); margin-bottom: 16px; }
  .fm-ord-empty-btn {
    display: inline-flex; align-items: center; padding: 11px 20px; border-radius: 999px; background: var(--g); color: #fff;
    font-family: inherit; font-size: 13px; font-weight: 800; text-decoration: none; border: 0;
    transition: transform .18s var(--ease), background-color .18s ease, box-shadow .18s ease;
  }
  .fm-ord-empty-btn:hover { background: var(--g-deep); transform: translateY(-2px); box-shadow: 0 8px 16px rgba(19, 98, 34, .25); }

  /* ---------- Pagination ---------- */
  .fm-ord-pager { width: 100%; margin-top: 22px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
  .fm-ord-pg-info { font-size: 13px; font-weight: 600; color: var(--muted); }
  .fm-ord-pg-info strong { color: var(--g-deep); }
  .fm-ord-pg-btns { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .fm-ord-pg-btn {
    min-width: 38px; height: 38px; padding: 0 12px; border-radius: 12px; border: 1.5px solid var(--line); background: #fff; color: var(--g);
    font-family: inherit; font-size: 13px; font-weight: 800; cursor: pointer;
    transition: transform .18s var(--ease), background-color .18s ease, color .18s ease, border-color .18s ease;
  }
  .fm-ord-pg-btn:hover:not(:disabled):not(.is-active) { border-color: var(--g); background: var(--mint); transform: translateY(-2px); }
  .fm-ord-pg-btn.is-active { background: var(--g); border-color: var(--g); color: #fff; box-shadow: 0 6px 14px rgba(19, 98, 34, .25); }
  .fm-ord-pg-btn:disabled { opacity: .4; cursor: not-allowed; }

  @media (max-width: 640px) {
    .fm-ord-head { padding: 22px 20px; }
    .fm-ord-bar { padding: 14px; }
    .fm-ord-card { padding: 16px 16px 16px 22px; }
    .fm-ord-card::after { display: none; }
    .fm-ord-card:hover .fm-ord-mid { padding-right: 0; }
    .fm-ord-pager { justify-content: center; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

<div class="fm-ord-wrap" id="pesananApp" data-per-page="6">
  <header class="fm-ord-head ord-rise" style="--i:0">
    <div>
      <span class="fm-ord-live"><i></i>Semua pesanan Anda</span>
      <h1>Riwayat Pesanan</h1>
    </div>
    <div class="fm-ord-count">
      <b data-count="{{ $pesanans->count() }}">{{ $pesanans->count() }}</b>
      <span>pesanan</span>
    </div>
  </header>

  <div class="fm-ord-bar ord-rise" style="--i:1">
    <div class="fm-ord-search-box">
      <span class="fm-ord-search-ico"><x-fp-i name="search" :size="18" /></span>
      <input
        type="text"
        id="pesananSearch"
        class="fm-ord-search-in"
        placeholder="Cari kode pesanan atau paket..."
        autocomplete="off"
      >
      <button type="button" id="pesananClear" class="fm-ord-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
    </div>

    <div class="fm-ord-chips" role="tablist" aria-label="Filter status pesanan">
      @foreach($tabs as $kode => $label)
        @php
          $n = ($kode === '') ? $pesanans->count() : ($jumlah[$kode] ?? 0);
          $isAct = ($kode === '') ? 'is-active' : '';
        @endphp
        <button type="button" class="fm-ord-chip {{ $isAct }}" data-f="{{ $kode }}">
          {{ $label }} <span class="fm-ord-chip-n">{{ $n }}</span>
        </button>
      @endforeach
    </div>
  </div>

  <section class="fm-ord-list" id="pesananList" aria-label="Daftar pesanan">
    @foreach($pesanans as $itemPesanan)
      @php
        $j = $itemPesanan->jadwalSekarang();
        $kelompok = PesananController::kelompok($itemPesanan->status_pesanan);
        $labelPaket = $itemPesanan->labelPaket();
        $tglMulai = Fmt::tgl($itemPesanan->tanggal_mulai, 'd M Y');
        $blob = strtolower(($itemPesanan->kode_pesanan ?? '') . ' ' . ($labelPaket ?? '') . ' ' . ($itemPesanan->status_label ?? '') . ' ' . ($tglMulai ?? ''));
        $pct = ($j && $itemPesanan->durasi_hari > 0) ? min(100, (int) round($j->hari_ke / $itemPesanan->durasi_hari * 100)) : 0;
      @endphp
      <a
        href="{{ route('pesanan.show', $itemPesanan) }}"
        class="fm-ord-card"
        data-ord-item
        data-f="{{ $kelompok }}"
        data-search="{{ $blob }}"
      >
        <div class="fm-ord-top">
          <span class="fm-ord-code">{{ $itemPesanan->kode_pesanan }}</span>
          <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
            @include('partials.fp-badge', ['s' => $itemPesanan->status_pesanan, 'label' => $itemPesanan->status_label])
            @if($itemPesanan->sudahLunas())
              <span class="fp-b done">Lunas</span>
            @endif
          </div>
        </div>

        <div class="fm-ord-mid">
          <div style="min-width:0;flex:1 1 240px">
            <div class="fm-ord-pkg">{{ $labelPaket }}</div>
            <div class="fm-ord-meta">Mulai {{ $tglMulai }} &bull; {{ $itemPesanan->durasi_hari }} hari</div>
            @if($j && $itemPesanan->status_pesanan === 'diproses')
              <div class="fm-ord-prog">
                <div class="fm-ord-prog-l">
                  <span>Hari ke-{{ $j->hari_ke }}: {{ $j->status_label }}</span>
                  <span>{{ $j->hari_ke }}/{{ $itemPesanan->durasi_hari }}</span>
                </div>
                <div class="fm-ord-prog-bar" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $itemPesanan->durasi_hari }}" aria-valuenow="{{ $j->hari_ke }}"><i style="--w:{{ $pct }}%"></i></div>
              </div>
            @endif
          </div>
          <div class="fm-ord-total">{{ Fmt::rp($itemPesanan->total_harga) }}</div>
        </div>
      </a>
    @endforeach
  </section>

  <div class="fm-ord-empty" id="pesananEmpty" hidden>
    <x-fp-i name="inbox" :size="36" />
    <b>Belum ada pesanan</b>
    <span>Tidak ada pesanan yang cocok dengan pencarian atau filter ini.</span>
    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center">
      <button type="button" id="pesananResetAll" class="fm-ord-empty-btn" style="background:#FFF6DC;color:#6B4300;border:1.5px solid rgba(247,189,83,.8);cursor:pointer">Reset filter</button>
      <a class="fm-ord-empty-btn" href="{{ route('katalog.index') }}">Lihat paket katering</a>
    </div>
  </div>

  <nav class="fm-ord-pager" id="pesananPager" aria-label="Navigasi halaman"></nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('pesananApp');
  if (!app) return;
  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* hitung naik untuk jumlah pesanan */
  if (!reduceMotion) {
    const nf = new Intl.NumberFormat('id-ID');
    app.querySelectorAll('[data-count]').forEach((el) => {
      const target = parseInt(el.dataset.count, 10);
      if (isNaN(target)) return;
      const original = el.textContent;
      const t0 = performance.now();
      (function frame(now) {
        const t = Math.min((now - t0) / 1000, 1);
        const v = Math.round(target * (1 - Math.pow(1 - t, 3)));
        el.textContent = t < 1 ? nf.format(v) : original;
        if (t < 1) requestAnimationFrame(frame);
      })(t0);
    });
  }

  const perPage = parseInt(app.dataset.perPage || '6', 10);
  const searchInput = document.getElementById('pesananSearch');
  const clearBtn = document.getElementById('pesananClear');
  const resetAllBtn = document.getElementById('pesananResetAll');
  const chips = Array.from(app.querySelectorAll('.fm-ord-chip'));
  const cards = Array.from(app.querySelectorAll('[data-ord-item]'));
  const list = document.getElementById('pesananList');
  const emptyBox = document.getElementById('pesananEmpty');
  const pager = document.getElementById('pesananPager');

  let activeFilter = '';
  let currentPage = 1;

  function render() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (clearBtn) clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    const filtered = cards.filter((c) => {
      const okFilter = activeFilter === '' || c.dataset.f === activeFilter;
      const okSearch = q === '' || (c.dataset.search || '').includes(q);
      return okFilter && okSearch;
    });

    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    cards.forEach((c) => (c.style.display = 'none'));
    filtered.slice(start, end).forEach((c, idx) => {
      c.style.display = 'block';
      if (reduceMotion) return;
      c.style.animation = 'none';
      c.offsetHeight;
      c.style.animation = `ordCard .4s cubic-bezier(.22,.61,.36,1) ${Math.min(idx, 8) * 0.06}s both`;
    });

    list.style.display = total > 0 ? 'grid' : 'none';
    emptyBox.hidden = total > 0;

    if (total === 0) {
      pager.style.display = 'none';
      pager.innerHTML = '';
      return;
    }

    pager.style.display = 'flex';
    const fromNum = start + 1;
    const toNum = Math.min(end, total);

    let btns = `<button type="button" class="fm-ord-pg-btn" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>‹</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="fm-ord-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}" ${p === currentPage ? 'aria-current="page"' : ''}>${p}</button>`;
    }
    btns += `<button type="button" class="fm-ord-pg-btn" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>›</button>`;

    pager.innerHTML = `
      <div class="fm-ord-pg-info">Menampilkan <strong>${fromNum}–${toNum}</strong> dari <strong>${total}</strong> pesanan</div>
      <div class="fm-ord-pg-btns">${btns}</div>
    `;

    pager.querySelectorAll('[data-p]').forEach((b) => {
      b.addEventListener('click', () => {
        const target = parseInt(b.dataset.p, 10);
        if (target >= 1 && target <= totalPages && target !== currentPage) {
          currentPage = target;
          render();
          list.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        }
      });
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', () => { currentPage = 1; render(); });
  }
  if (clearBtn && searchInput) {
    clearBtn.addEventListener('click', () => {
      searchInput.value = '';
      currentPage = 1;
      searchInput.focus();
      render();
    });
  }
  if (resetAllBtn) {
    resetAllBtn.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      activeFilter = '';
      chips.forEach((c) => c.classList.toggle('is-active', (c.dataset.f || '') === ''));
      currentPage = 1;
      render();
      if (searchInput) searchInput.focus();
    });
  }
  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      chips.forEach((c) => c.classList.remove('is-active'));
      chip.classList.add('is-active');
      activeFilter = chip.dataset.f || '';
      currentPage = 1;
      render();
    });
  });

  render();
});
</script>
@endsection
