@extends('layouts.fitmeal')
@section('title', 'Daftar Menu Dapur')

@push('head')
<style>
  .dm-wrap, .dm-wrap *, .dm-wrap *::before, .dm-wrap *::after {
    box-sizing: border-box;
  }

  .fp.dm-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --surface: #FFFFFF;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --line-strong: rgba(19, 98, 34, .26);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    min-width: 0;
    width: 100% !important;
    max-width: 1260px !important;
    margin: 0 auto !important;
    padding: 20px 24px 64px !important;
    color: var(--ink);
    background: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
  }

  /* Hilangkan kotak putih pembungkus dari layout */
  :has(> .dm-wrap),
  :has(> #dapurMenuApp) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }
  #dapurMenuApp {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
  }

  .dm-wrap a:focus-visible,
  .dm-wrap button:focus-visible,
  .dm-wrap input:focus-visible,
  .dm-wrap select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  @keyframes dmRise {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
  }
  .dm-in {
    animation: dmRise .6s var(--ease) both;
    animation-delay: calc(var(--d, 0) * 70ms);
  }

  @media (prefers-reduced-motion: reduce) {
    .dm-wrap *, .dm-wrap *::before, .dm-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  /* ---------- Header ---------- */
  .dm-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 14px;
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 16px;
  }
  .dm-title {
    margin: 0 0 4px;
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    color: var(--g-deep);
    letter-spacing: -.02em;
    line-height: 1.15;
  }
  .dm-sub {
    margin: 0;
    font-size: 13.5px;
    color: var(--muted);
    font-weight: 600;
  }
  .dm-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 38px;
    padding: 0 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .72);
    border: 1px solid var(--line);
    color: var(--g-deep);
    font-size: 12.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
  }
  .dm-chip-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--sage);
  }

  /* ---------- Kontrol (tabs + bar) ---------- */
  .dm-controls {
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

  /* Filter tabs (identik dengan Paket) */
  .dm-wrap .dm-filter-tabs {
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
  .dm-wrap .dm-filter-tabs::-webkit-scrollbar { display: none; }

  .dm-wrap .dm-filter-ind {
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

  .dm-wrap .dm-filter-tab {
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
  .dm-wrap .dm-filter-tab:nth-of-type(5n+2) { --dot: var(--gold); }
  .dm-wrap .dm-filter-tab:nth-of-type(5n+3) { --dot: #2F80B5; }
  .dm-wrap .dm-filter-tab:nth-of-type(5n+4) { --dot: #7A5BC0; }
  .dm-wrap .dm-filter-tab:nth-of-type(5n+5) { --dot: #C0392B; }
  .dm-wrap .dm-filter-tab:nth-of-type(5n+6) { --dot: var(--g); }

  .dm-wrap .dm-filter-tab > span:first-child {
    display: inline-flex;
    align-items: center;
    gap: 7px;
  }
  .dm-wrap .dm-filter-tab > span:first-child::before {
    content: "";
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--dot);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .07);
    transition: transform .3s var(--spring);
  }
  .dm-wrap .dm-filter-tab:hover { color: var(--g-ink); border-color: var(--line-strong); transform: translateY(-2px); }
  .dm-wrap .dm-filter-tab:hover > span:first-child::before { transform: scale(1.25); }
  .dm-wrap .dm-filter-tab:active { transform: scale(.97); }
  .dm-wrap .dm-filter-tab.is-active {
    background: transparent;
    border-color: transparent;
    color: #FFFFFF;
    font-weight: 800;
  }
  .dm-wrap .dm-filter-tab.is-active > span:first-child::before { box-shadow: 0 0 0 3px rgba(255, 255, 255, .18); }
  .dm-wrap .dm-filter-tab[data-filter="all"].is-active { --dot: var(--gold); }

  .dm-wrap .dm-filter-tab-cnt {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
    color: var(--g-ink);
    font-variant-numeric: tabular-nums;
    transition: color .25s ease;
  }
  .dm-wrap .dm-filter-tab.is-active .dm-filter-tab-cnt { color: var(--gold); }

  .dm-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 100%;
    justify-content: flex-end;
  }

  .dm-search-wrap {
    position: relative;
    margin-right: auto;
    flex: 1 1 230px;
    max-width: 340px;
    min-width: 0;
    display: flex;
    align-items: center;
  }
  .dm-search-ic {
    position: absolute;
    left: 13px;
    color: var(--muted);
    pointer-events: none;
    display: inline-flex;
  }
  .dm-search {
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
  .dm-search::placeholder { color: #7D9181; font-weight: 500; }
  .dm-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }
  .dm-clear {
    position: absolute;
    right: 8px;
    width: 24px;
    height: 24px;
    border-radius: 8px;
    border: 0;
    background: #F1F8F2;
    color: var(--g);
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    transition: background-color .18s ease, color .18s ease;
  }
  .dm-clear:hover { background: var(--g); color: #FFFFFF; }

  .dm-field {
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
  .dm-field:hover { border-color: var(--line-strong); }
  .dm-select {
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

  /* ---------- Grid Kartu ---------- */
  .dm-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
  }
  @media (max-width: 1020px) {
    .dm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  }
  @media (max-width: 620px) {
    .dm-grid { grid-template-columns: minmax(0, 1fr); }
  }

  .dm-card {
    position: relative;
    isolation: isolate;
    display: flex;
    flex-direction: column;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
    transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .2s ease;
    animation: dmCard .55s var(--ease) backwards;
    animation-delay: calc(var(--r, 0) * 55ms);
  }
  @keyframes dmCard {
    from { opacity: 0; transform: translateY(18px) scale(.985); }
    to   { opacity: 1; transform: none; }
  }
  .dm-card::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .18), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .dm-card:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }
  .dm-card:hover::before { opacity: 1; }

  .dm-media {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    background: #F1F8F2;
    overflow: hidden;
  }
  .dm-card-img {
    width: 100%;
    height: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    display: block;
    transition: transform .6s var(--ease);
  }
  .dm-card:hover .dm-card-img { transform: scale(1.06); }

  .dm-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #F1F8F2;
    color: var(--sage);
    font-size: 12.5px;
    font-weight: 700;
  }

  .dm-overlay-pills {
    position: absolute;
    top: 12px;
    left: 12px;
    right: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    pointer-events: none;
  }
  .dm-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    background: rgba(255, 255, 255, .94);
    color: var(--g-deep);
    box-shadow: 0 4px 12px -4px rgba(7, 46, 16, .3);
    font-variant-numeric: tabular-nums;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
  }
  .dm-pill.is-kcal::before {
    content: "";
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--gold);
  }
  .dm-pill.is-jenis { margin-left: auto; color: var(--g); }

  .dm-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 9px;
    padding: 16px 20px 14px;
  }
  .dm-meta-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 700;
  }
  .dm-kat {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    background: #E8F4EA;
    color: var(--g);
  }
  .dm-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--g);
    margin-left: auto;
    font-weight: 800;
  }
  .dm-status::before {
    content: "";
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--g);
  }
  .dm-status.is-hidden { color: var(--gold-deep); }
  .dm-status.is-hidden::before { background: var(--gold); }

  .dm-name {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -.015em;
    color: var(--g-ink);
    line-height: 1.3;
    transition: color .15s ease;
  }
  .dm-card:hover .dm-name { color: var(--g); }

  .dm-desc {
    margin: 0;
    font-size: 13px;
    font-weight: 500;
    color: var(--muted);
    line-height: 1.55;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .dm-takaran {
    margin-top: auto;
    padding-top: 6px;
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .dm-takaran strong { color: var(--g-deep); font-weight: 800; flex-shrink: 0; }
  .dm-takaran span { overflow: hidden; text-overflow: ellipsis; }

  .dm-foot-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 20px 15px;
    border-top: 1.5px dashed var(--line);
  }
  .dm-price {
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
  }
  .dm-price small { font-size: 12px; font-weight: 700; letter-spacing: 0; color: var(--muted); }

  /* ============================================================
     Tombol "Lihat resep" / "Buka detail" — paksa teks & ikon PUTIH
     ============================================================ */
  .dm-wrap .dm-link,
  .dm-wrap a.dm-link,
  .dm-wrap a.dm-link:link,
  .dm-wrap a.dm-link:visited,
  .dm-wrap a.dm-link:active,
  .dm-wrap .dm-card a.dm-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 11px;
    background: var(--g);
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    font-size: 12px;
    font-weight: 800;
    text-decoration: none !important;
    border: 0;
    transition: transform .2s var(--spring), background-color .18s ease;
  }

  .dm-wrap .dm-link *,
  .dm-wrap .dm-link svg,
  .dm-wrap .dm-link svg * {
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    stroke: currentColor !important;
    fill: none !important;
  }

  .dm-wrap .dm-link:hover,
  .dm-wrap a.dm-link:hover {
    background: var(--g-deep);
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    transform: translateY(-2px);
  }

  .dm-wrap .dm-link:active { transform: scale(.96); }

  .dm-wrap .dm-link svg { transition: transform .3s var(--spring); }
  .dm-wrap .dm-link:hover svg { transform: translateX(3px); }

  /* Override tambahan — kalau layout punya a { color: ... !important } */
  .dm-wrap .dm-card a:not(.dm-link) { color: inherit; }
  .dm-wrap .dm-card a.dm-link,
  .dm-wrap .dm-card a.dm-link:link,
  .dm-wrap .dm-card a.dm-link:visited,
  .dm-wrap .dm-card a.dm-link:active,
  .dm-wrap .dm-card a.dm-link:hover {
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    text-decoration: none !important;
  }

  /* Empty */
  .dm-empty {
    text-align: center;
    padding: 56px 20px;
    border-radius: 24px;
    border: 1.5px dashed rgba(19, 98, 34, .22);
    background: #F7FBF8;
    color: var(--muted);
  }
  .dm-empty[hidden] { display: none !important; }
  .dm-empty-ic {
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    border-radius: 16px;
    background: #E8F4EA;
    color: var(--g);
    display: flex;
    align-items: center;
    justify-content: center;
    animation: dmFloat 3.2s ease-in-out infinite;
  }
  @keyframes dmFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
  }
  .dm-empty b { display: block; font-size: 15px; font-weight: 800; color: var(--g-ink); margin-bottom: 4px; }
  .dm-empty span { display: block; font-size: 13px; font-weight: 600; margin-bottom: 14px; }
  .dm-empty-btn {
    display: inline-flex;
    align-items: center;
    height: 40px;
    padding: 0 18px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
    color: var(--g);
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    transition: background-color .18s ease, border-color .18s ease, transform .2s var(--spring);
  }
  .dm-empty-btn:hover { background: #F4FAF5; border-color: var(--g); transform: translateY(-2px); }

  /* Paginasi */
  .dm-pager {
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
  .dm-pager strong { color: var(--g-deep); font-weight: 800; font-variant-numeric: tabular-nums; }
  .dm-pages { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .dm-pg {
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
  .dm-pg:hover:not(:disabled):not(.is-active) {
    border-color: var(--g);
    background: #F4FAF5;
    transform: translateY(-2px);
  }
  .dm-pg:active:not(:disabled) { transform: scale(.94); }
  .dm-pg.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    cursor: default;
  }
  .dm-pg:disabled { opacity: .4; cursor: not-allowed; }
  .dm-dots { padding: 0 4px; color: var(--muted); font-weight: 800; }

  @media (max-width: 620px) {
    .fp.dm-wrap { padding: 16px 14px 56px !important; }
    .dm-bar { justify-content: stretch; width: 100%; }
    .dm-search-wrap { max-width: none; }
    .dm-controls { padding: 10px; }
    .dm-wrap .dm-filter-tabs { width: 100%; }
    .dm-link { height: 44px; }
    .dm-pager { justify-content: center; }
    .dm-pg { min-width: 44px; height: 44px; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
  /*
   * View ini kompatibel dengan controller yang mengirim:
   *   - $menus  (Dapur\DashboardController@menu biasanya pakai ini)
   *   - $items  (fallback umum di project ini)
   *   - $menuList (kalau controller sudah memetakan)
   * Tidak akan error "Undefined variable" lagi.
   */
  $rawSource = null;
  foreach (['menus', 'items', 'menuList', 'daftarMenu'] as $varName) {
      if (isset($$varName)) { $rawSource = $$varName; break; }
  }
  if ($rawSource === null) { $rawSource = collect(); }

  $menuList = method_exists($rawSource, 'getCollection')
      ? $rawSource->getCollection()
      : collect($rawSource);

  $totalAll = $menuList->count();

  $isMinuman = fn ($m) => ($m->jenis ?? 'makanan') === 'minuman';
  $cntMinuman = $menuList->filter($isMinuman)->count();
  $cntMakanan = $totalAll - $cntMinuman;
@endphp

<div class="fp dm-wrap" id="dapurMenuApp">
  <div class="dm-head dm-in" style="--d:1">
    <div>
      <h1 class="dm-title">Daftar Menu</h1>
    </div>
    <span class="dm-chip">
      <span class="dm-chip-dot"></span>
      <span data-count="{{ $totalAll }}">{{ $totalAll }}</span> menu
    </span>
  </div>

  <div class="dm-controls dm-in" style="--d:2">
    <nav class="dm-filter-tabs" id="dmTabs" aria-label="Filter jenis menu">
      <span class="dm-filter-ind" id="dmInd" aria-hidden="true"></span>
      <button type="button" class="dm-filter-tab is-active" data-filter="all">
        <span>Semua</span>
        <span class="dm-filter-tab-cnt" data-count="{{ $totalAll }}">{{ $totalAll }}</span>
      </button>
      <button type="button" class="dm-filter-tab" data-filter="jenis-makanan">
        <span>Makanan</span>
        <span class="dm-filter-tab-cnt" data-count="{{ $cntMakanan }}">{{ $cntMakanan }}</span>
      </button>
      <button type="button" class="dm-filter-tab" data-filter="jenis-minuman">
        <span>Minuman</span>
        <span class="dm-filter-tab-cnt" data-count="{{ $cntMinuman }}">{{ $cntMinuman }}</span>
      </button>
    </nav>

    <div class="dm-bar">
      <div class="dm-search-wrap">
        <span class="dm-search-ic" aria-hidden="true">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </span>
        <input type="text" id="dmSearch" class="dm-search" placeholder="Cari nama menu, bahan, atau kategori..." autocomplete="off" aria-label="Cari menu">
        <button type="button" id="dmClear" class="dm-clear" aria-label="Hapus pencarian">✕</button>
      </div>

      <label class="dm-field">
        <span>Urutkan</span>
        <select id="dmSort" class="dm-select" aria-label="Urutkan daftar menu">
          <option value="default" selected>Nama A–Z</option>
          <option value="kalori-asc">Kalori Terendah</option>
          <option value="kalori-desc">Kalori Tertinggi</option>
        </select>
      </label>

      <label class="dm-field">
        <span>Tampil</span>
        <select id="dmPerPage" class="dm-select" aria-label="Jumlah menu per halaman">
          <option value="6">6</option>
          <option value="9" selected>9</option>
          <option value="12">12</option>
          <option value="24">24</option>
        </select>
      </label>
    </div>
  </div>

  <section class="dm-grid" id="dmGrid" aria-label="Daftar menu">
    @foreach($menuList as $idx => $item)
      @php
        $jenisRaw = ($item->jenis ?? 'makanan') === 'minuman' ? 'minuman' : 'makanan';
        $katFilter = 'jenis-' . $jenisRaw;
        $jenisLabel = $jenisRaw === 'minuman' ? 'Minuman' : 'Makanan';
        $katNama = $item->kategori->nama ?? $jenisLabel;
        $isAktif = (bool) ($item->aktif ?? true);
        $hasKalori = ! is_null($item->kalori);

        $searchBlob = strtolower(trim(
          $katNama . ' ' .
          ($item->nama ?? '') . ' ' .
          ($item->deskripsi ?? '') . ' ' .
          ($item->bahan_takaran ?? '') . ' ' .
          ($item->takaran ?? '') . ' ' .
          $jenisLabel . ' ' .
          ($isAktif ? 'aktif tampil' : 'nonaktif disembunyikan')
        ));
      @endphp

      <article
        class="dm-card"
        data-dm-card
        data-order="{{ $idx }}"
        data-kat="{{ $katFilter }}"
        data-kalori="{{ $hasKalori ? (int) $item->kalori : 999999 }}"
        data-nama="{{ strtolower(trim($item->nama)) }}"
        data-search="{{ $searchBlob }}"
        style="--r:{{ $idx % 12 }}"
      >
        <div class="dm-media">
          @php
            $fotoUrl = $item->foto_url ?? $item->gambar_url ?? null;
          @endphp
          @if($fotoUrl)
            <img
              src="{{ $fotoUrl }}"
              alt="{{ $item->nama }}"
              class="dm-card-img"
              loading="lazy"
              onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
            >
            <div class="dm-fallback" style="display:none">
              <x-fp-i name="utensils" :size="30" />
              <span>Foto belum tersedia</span>
            </div>
          @else
            <div class="dm-fallback">
              <x-fp-i name="utensils" :size="30" />
              <span>Belum ada foto</span>
            </div>
          @endif

          <div class="dm-overlay-pills">
            @if($hasKalori)
              <span class="dm-pill is-kcal">{{ $item->kalori }} kkal</span>
            @endif
            <span class="dm-pill is-jenis">{{ $jenisLabel }}</span>
          </div>
        </div>

        <div class="dm-body">
          <div class="dm-meta-line">
            <span class="dm-kat">{{ $katNama }}</span>
            <span class="dm-status {{ $isAktif ? '' : 'is-hidden' }}">
              {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
            </span>
          </div>

          <h2 class="dm-name">{{ $item->nama }}</h2>

          @if(!empty($item->deskripsi))
            <p class="dm-desc">{{ $item->deskripsi }}</p>
          @endif

          <div class="dm-takaran" title="{{ $item->bahan_takaran ?? $item->takaran ?? 'Takaran belum diisi' }}">
            <strong>Takaran:</strong>
            <span>{{ $item->bahan_takaran ?? $item->takaran ?? 'Belum diisi' }}</span>
          </div>
        </div>

        <div class="dm-foot-bar">
          <div class="dm-price">
            @if($hasKalori)
              {{ $item->kalori }} <small>kkal</small>
            @else
              — <small>kkal</small>
            @endif
          </div>

          @if($item->estimasi_waktu_masak)
            <a href="{{ route('dapur.resep', $item) }}" class="dm-link">
              Lihat resep
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>
          @else
            <a href="{{ route('dapur.resep', $item) }}" class="dm-link">
              Buka detail
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>
          @endif
        </div>
      </article>
    @endforeach
  </section>

  <div class="dm-empty" id="dmEmpty" @if($menuList->isNotEmpty()) hidden @endif>
    <div class="dm-empty-ic">
      <x-fp-i name="utensils" :size="24" />
    </div>
    <b>Tidak ada menu ditemukan</b>
    <span>Coba kata kunci atau filter lain.</span>
    <button type="button" id="dmEmptyReset" class="dm-empty-btn">Tampilkan semua menu</button>
  </div>

  <nav class="dm-pager" id="dmPager" aria-label="Navigasi halaman menu"></nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('dapurMenuApp');
  if (!app) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const searchIn = document.getElementById('dmSearch');
  const clearBtn = document.getElementById('dmClear');
  const sortSel = document.getElementById('dmSort');
  const perPageSel = document.getElementById('dmPerPage');
  const emptyResetBtn = document.getElementById('dmEmptyReset');
  const tabs = Array.from(app.querySelectorAll('#dmTabs .dm-filter-tab'));
  const indEl = document.getElementById('dmInd');
  const gridEl = document.getElementById('dmGrid');
  const cards = Array.from(app.querySelectorAll('[data-dm-card]'));
  const emptyBox = document.getElementById('dmEmpty');
  const pagerNav = document.getElementById('dmPager');

  let activeFilter = 'all';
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
    app.querySelectorAll('.dm-filter-tab-cnt[data-count]').forEach((el) => {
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

  if (!reduceMotion && window.matchMedia('(hover: hover)').matches && gridEl) {
    gridEl.addEventListener('pointermove', (e) => {
      const card = e.target.closest('.dm-card');
      if (!card) return;
      const r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  }

  document.addEventListener('keydown', (e) => {
    const tag = document.activeElement?.tagName;
    if (e.key === '/' && document.activeElement !== searchIn && !['INPUT','TEXTAREA','SELECT'].includes(tag)) {
      e.preventDefault();
      searchIn?.focus();
    } else if (e.key === 'Escape' && document.activeElement === searchIn && searchIn.value) {
      searchIn.value = '';
      currentPage = 1;
      render(true);
    }
  });

  function render(animate) {
    const q = (searchIn ? searchIn.value : '').trim().toLowerCase();
    const sortBy = sortSel ? sortSel.value : 'default';

    if (clearBtn) clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    tabs.forEach((t) => t.classList.toggle('is-active', t.dataset.filter === activeFilter));
    moveInd();

    const matched = cards.filter((card) => {
      const okTab = activeFilter === 'all' || card.dataset.kat === activeFilter;
      const okSearch = q === '' || (card.dataset.search || '').includes(q);
      return okTab && okSearch;
    });

    matched.sort((a, b) => {
      if (sortBy === 'kalori-asc') {
        return parseInt(a.dataset.kalori || '999999', 10) - parseInt(b.dataset.kalori || '999999', 10);
      }
      if (sortBy === 'kalori-desc') {
        const ka = parseInt(a.dataset.kalori || '999999', 10);
        const kb = parseInt(b.dataset.kalori || '999999', 10);
        if (ka === 999999 && kb === 999999) return 0;
        if (ka === 999999) return 1;
        if (kb === 999999) return -1;
        return kb - ka;
      }
      return (a.dataset.nama || '').localeCompare(b.dataset.nama || '', 'id');
    });

    const perPage = Math.max(1, parseInt(perPageSel ? perPageSel.value : '9', 10) || 9);
    const total = matched.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    cards.forEach((c) => { c.style.display = 'none'; });
    matched.slice(start, end).forEach((c, i) => {
      gridEl.appendChild(c);
      c.style.display = 'flex';
      c.style.setProperty('--r', i % 12);
      if (animate) {
        c.style.animation = 'none';
        void c.offsetWidth;
        c.style.animation = '';
      }
    });

    if (gridEl) gridEl.style.display = total > 0 ? 'grid' : 'none';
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

    let html = `<button type="button" class="dm-pg" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    nums.forEach((n) => {
      if (n === '...') {
        html += `<span class="dm-dots">…</span>`;
      } else {
        html += `<button type="button" class="dm-pg ${n === currentPage ? 'is-active' : ''}" data-p="${n}" ${n === currentPage ? 'aria-current="page"' : ''}>${n}</button>`;
      }
    });
    html += `<button type="button" class="dm-pg" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerNav.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> menu</div>
      <div class="dm-pages">${html}</div>
    `;

    pagerNav.querySelectorAll('[data-p]').forEach((b) => {
      b.addEventListener('click', () => {
        const target = parseInt(b.dataset.p, 10);
        if (target >= 1 && target <= totalPages && target !== currentPage) {
          currentPage = target;
          render(true);
        }
      });
    });
  }

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      activeFilter = tab.dataset.filter || 'all';
      currentPage = 1;
      render(true);
    });
  });

  searchIn?.addEventListener('input', () => { currentPage = 1; render(true); });
  clearBtn?.addEventListener('click', () => {
    if (searchIn) searchIn.value = '';
    currentPage = 1;
    searchIn?.focus();
    render(true);
  });
  sortSel?.addEventListener('change', () => { currentPage = 1; render(true); });
  perPageSel?.addEventListener('change', () => { currentPage = 1; render(true); });

  emptyResetBtn?.addEventListener('click', () => {
    if (searchIn) searchIn.value = '';
    if (sortSel) sortSel.value = 'default';
    activeFilter = 'all';
    currentPage = 1;
    render(true);
  });

  render(false);
});
</script>
@endsection
