@extends('layouts.fitmeal')
@section('title', 'Riwayat Pesanan')
@use('App\Support\Fmt')
@use('App\Http\Controllers\Pelanggan\PesananController')

@push('head')
<style>
  .fm-ord-wrap, .fm-ord-wrap *, .fm-ord-wrap *::before, .fm-ord-wrap *::after {
    box-sizing: border-box;
  }

  .fm-ord-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --mint: #D9EFDD;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --surface: #FFFFFF;
    --soft-green: #E8F4EA;
    --soft-gold: #FFFDF6;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);

    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1040px;
    margin: 0 auto;
    padding: 18px 18px 64px;
    background: transparent !important;
    background-image: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  :has(> .fm-ord-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  /* Sembunyikan ikon detail mata otomatis jika disuntikkan partials.fp */
  .fm-ord-wrap [data-fp-detail],
  .fm-ord-wrap .fp-iconbtn.is-detail,
  .fm-ord-wrap .fp-detail-btn {
    display: none !important;
  }

  .fm-ord-wrap a:focus-visible,
  .fm-ord-wrap button:focus-visible,
  .fm-ord-wrap input:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  /* ---------- Animasi ---------- */
  @keyframes ordRise {
    from { opacity: 0; transform: translateY(18px); }
    to { opacity: 1; transform: none; }
  }
  @keyframes ordCard {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: none; }
  }
  @keyframes ordSpin {
    to { transform: rotate(360deg); }
  }
  @keyframes ordBlink {
    0%, 100% { opacity: 1; }
    50% { opacity: .35; }
  }
  @keyframes ordBar {
    from { transform: scaleX(0); }
    to { transform: scaleX(1); }
  }
  @keyframes ordShimmer {
    from { transform: translateX(-100%); }
    to { transform: translateX(100%); }
  }

  .ord-rise {
    animation: ordRise .6s var(--ease) both;
    animation-delay: calc(var(--i, 0) * 70ms);
  }

  @media (prefers-reduced-motion: reduce) {
    .fm-ord-wrap *, .fm-ord-wrap *::before, .fm-ord-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  /* ---------- Efek sorot kursor & kartu dasar ---------- */
  .ad-spot {
    position: relative;
    isolation: isolate;
    overflow: hidden;
  }
  .ad-spot::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .16), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .ad-spot:hover::before { opacity: 1; }

  /* ---------- Hero (tema kartu utama hijau tua Dashboard) ---------- */
  .fm-ord-head {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    padding: 24px 28px;
    margin-bottom: 18px;
    border-radius: 24px;
    color: #FFFFFF;
    background:
      radial-gradient(85% 110% at 0% 0%, #1D7F30 0%, rgba(29, 127, 48, 0) 62%),
      #0B4A19;
    box-shadow: 0 20px 36px -20px rgba(11, 74, 25, .8);
  }
  .fm-ord-head::after {
    content: "";
    position: absolute;
    right: -65px;
    top: -65px;
    width: 260px;
    height: 260px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.09'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    animation: ordSpin 90s linear infinite;
  }
  .fm-ord-head.ad-spot::before {
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, .14), transparent 65%);
  }

  .fm-ord-live {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 32px;
    padding: 0 13px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .18);
    font-size: 12.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, .92);
    backdrop-filter: blur(6px);
  }
  .fm-ord-live i {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--gold);
    animation: ordBlink 1.6s ease-in-out infinite;
  }
  .fm-ord-head h1 {
    margin: 12px 0 0;
    font-size: clamp(26px, 4vw, 34px);
    font-weight: 800;
    letter-spacing: -.025em;
    line-height: 1.12;
    color: #FFFFFF;
  }

  .fm-ord-count {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 116px;
    padding: 13px 22px;
    border-radius: 20px;
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .18);
    backdrop-filter: blur(6px);
  }
  .fm-ord-count b {
    font-size: 30px;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -.02em;
    font-variant-numeric: tabular-nums;
    color: var(--gold);
  }
  .fm-ord-count span {
    margin-top: 5px;
    font-size: 12px;
    font-weight: 700;
    color: rgba(255, 255, 255, .78);
  }

  /* ---------- Cari + filter ---------- */
  .fm-ord-bar {
    width: 100%;
    margin-bottom: 18px;
    padding: 18px 20px;
    border-radius: 24px;
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
  }
  .fm-ord-search-box {
    position: relative;
    width: 100%;
    display: flex;
    align-items: center;
    margin-bottom: 14px;
  }
  .fm-ord-search-ico {
    position: absolute;
    left: 16px;
    color: var(--g);
    pointer-events: none;
    display: inline-flex;
  }
  .fm-ord-search-in {
    width: 100%;
    height: 46px;
    padding: 0 44px 0 46px;
    border-radius: 14px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: #F4FAF5;
    color: var(--ink);
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
  }
  .fm-ord-search-in:focus {
    border-color: var(--g);
    background: var(--surface);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }
  .fm-ord-clear {
    position: absolute;
    right: 11px;
    width: 28px;
    height: 28px;
    border-radius: 10px;
    border: 0;
    background: var(--soft-green);
    color: var(--g);
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    transition: background-color .18s ease, color .18s ease, transform .2s var(--spring);
  }
  .fm-ord-clear:hover {
    background: var(--g);
    color: #FFFFFF;
    transform: rotate(90deg);
  }

  .fm-ord-chips {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .fm-ord-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 38px;
    padding: 0 14px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: var(--surface);
    color: var(--g);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .2s var(--spring), background-color .18s ease, color .18s ease, border-color .18s ease, box-shadow .2s ease;
  }
  .fm-ord-chip:hover {
    background: #F4FAF5;
    border-color: var(--g);
    transform: translateY(-2px);
  }
  .fm-ord-chip.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }
  .fm-ord-chip-n {
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--soft-green);
    color: var(--g-deep);
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .fm-ord-chip.is-active .fm-ord-chip-n {
    background: var(--gold);
    color: var(--g-ink);
  }

  /* ---------- Daftar pesanan ---------- */
  .fm-ord-list {
    width: 100%;
    min-height: 360px;
    display: grid;
    gap: 14px;
    align-content: start;
  }

  .fm-ord-card {
    position: relative;
    overflow: hidden;
    display: block;
    text-decoration: none;
    color: inherit;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 22px;
    padding: 18px 22px 18px 25px;
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
    transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .2s ease;
  }
  .fm-ord-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 14px;
    bottom: 14px;
    width: 4px;
    border-radius: 0 4px 4px 0;
    background: var(--g);
    transition: top .25s var(--ease), bottom .25s var(--ease), background-color .2s ease;
  }
  .fm-ord-card::after {
    content: "→";
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translate(-8px, -50%);
    font-size: 18px;
    font-weight: 800;
    color: var(--g);
    opacity: 0;
    transition: opacity .2s ease, transform .25s var(--spring);
  }
  .fm-ord-card:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }
  .fm-ord-card:hover::before {
    top: 0;
    bottom: 0;
    background: var(--gold);
  }
  .fm-ord-card:hover::after {
    opacity: 1;
    transform: translate(0, -50%);
  }

  .fm-ord-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }
  .fm-ord-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 14px;
    font-weight: 800;
    color: var(--g-deep);
  }

  .fm-ord-mid {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-top: 12px;
    border-top: 1px dashed var(--line);
    transition: padding .25s var(--ease);
  }
  .fm-ord-card:hover .fm-ord-mid { padding-right: 26px; }
  .fm-ord-pkg {
    font-size: 15.5px;
    font-weight: 800;
    color: var(--g-ink);
  }
  .fm-ord-meta {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--muted);
    margin-top: 3px;
  }
  .fm-ord-total {
    font-size: 19px;
    font-weight: 800;
    color: var(--g-deep);
    font-variant-numeric: tabular-nums;
    letter-spacing: -.02em;
    white-space: nowrap;
  }

  /* Progres hari pengantaran */
  .fm-ord-prog {
    margin-top: 11px;
    max-width: 340px;
  }
  .fm-ord-prog-l {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 12px;
    font-weight: 800;
    color: var(--gold-deep);
    margin-bottom: 6px;
  }
  .fm-ord-prog-bar {
    position: relative;
    height: 7px;
    border-radius: 999px;
    background: #E3F0E5;
    overflow: hidden;
  }
  .fm-ord-prog-bar i {
    position: relative;
    display: block;
    height: 100%;
    width: var(--w, 0%);
    border-radius: inherit;
    overflow: hidden;
    background: linear-gradient(90deg, var(--g), var(--gold));
    transform-origin: left;
    animation: ordBar .9s var(--ease) .25s both;
  }
  .fm-ord-prog-bar i::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .6), transparent);
    animation: ordShimmer 2.2s ease-in-out 1.2s infinite;
  }

  /* ---------- Kosong ---------- */
  .fm-ord-empty {
    width: 100%;
    min-height: 340px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 34px 20px;
    border-radius: 24px;
    background: var(--soft-gold);
    border: 1.5px dashed rgba(247, 189, 83, .75);
    box-shadow: 0 14px 30px -20px rgba(138, 90, 7, .45);
  }
  .fm-ord-empty[hidden] { display: none !important; }
  .fm-ord-empty svg { color: var(--g); }
  .fm-ord-empty b {
    font-size: 16px;
    font-weight: 800;
    color: var(--g-ink);
    margin: 10px 0 4px;
  }
  .fm-ord-empty span {
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    margin-bottom: 16px;
  }
  .fm-ord-empty-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 0 18px;
    border-radius: 12px;
    background: var(--g);
    color: #FFFFFF;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 800;
    text-decoration: none;
    border: 0;
    cursor: pointer;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
    transition: transform .2s var(--spring), background-color .18s ease;
  }
  .fm-ord-empty-btn:hover {
    background: var(--g-deep);
    transform: translateY(-2px);
  }
  .fm-ord-empty-btn.soft {
    background: var(--surface);
    color: var(--gold-deep);
    border: 1.5px solid rgba(247, 189, 83, .8);
    box-shadow: none;
  }
  .fm-ord-empty-btn.soft:hover {
    background: #FFF8E6;
  }

  /* ---------- Pagination ---------- */
  .fm-ord-pager {
    width: 100%;
    margin-top: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .fm-ord-pg-info {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
    font-variant-numeric: tabular-nums;
  }
  .fm-ord-pg-info strong { color: var(--g-deep); }
  .fm-ord-pg-btns {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .fm-ord-pg-btn {
    min-width: 38px;
    height: 38px;
    padding: 0 11px;
    border-radius: 11px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: var(--surface);
    color: var(--g);
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-variant-numeric: tabular-nums;
    transition: transform .2s var(--spring), background-color .18s ease, color .18s ease, border-color .18s ease;
  }
  .fm-ord-pg-btn:hover:not(:disabled):not(.is-active) {
    border-color: var(--g);
    background: #F4FAF5;
    transform: translateY(-2px);
  }
  .fm-ord-pg-btn.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }
  .fm-ord-pg-btn:disabled {
    opacity: .4;
    cursor: not-allowed;
  }

  @media (max-width: 640px) {
    .fm-ord-head { padding: 20px; border-radius: 22px; }
    .fm-ord-bar { padding: 14px; border-radius: 20px; }
    .fm-ord-card { padding: 16px 16px 16px 20px; }
    .fm-ord-card::after { display: none; }
    .fm-ord-card:hover .fm-ord-mid { padding-right: 0; }
    .fm-ord-pager { justify-content: center; }
    .fm-ord-pg-btn { min-width: 44px; height: 44px; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

<div class="fm-ord-wrap" id="pesananApp" data-per-page="6">
  <header class="fm-ord-head ad-spot ord-rise" style="--i:0">
    <div>
      <span class="fm-ord-live"><i></i>Semua pesanan Anda</span>
      <h1>Riwayat Pesanan</h1>
    </div>
    <div class="fm-ord-count">
      <b data-count="{{ $pesanans->count() }}">{{ $pesanans->count() }}</b>
      <span>pesanan</span>
    </div>
  </header>

  <div class="fm-ord-bar ad-spot ord-rise" style="--i:1">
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
        class="fm-ord-card ad-spot"
        data-no-detail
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
      <button type="button" id="pesananResetAll" class="fm-ord-empty-btn soft">Reset filter</button>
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

  /* Bersihkan ikon mata otomatis jika disuntikkan partials.fp */
  function cleanEyeButtons() {
    app.querySelectorAll('[data-fp-detail], .fp-iconbtn.is-detail, .fp-detail-btn').forEach((el) => el.remove());
  }
  cleanEyeButtons();
  const observer = new MutationObserver(cleanEyeButtons);
  observer.observe(app, { childList: true, subtree: true });

  /* Efek sorot kursor */
  if (!reduceMotion && window.matchMedia && window.matchMedia('(hover: hover)').matches) {
    app.querySelectorAll('.ad-spot').forEach((el) => {
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        el.style.setProperty('--my', (e.clientY - r.top) + 'px');
      });
    });
  }

  /* Hitung naik untuk jumlah pesanan */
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
