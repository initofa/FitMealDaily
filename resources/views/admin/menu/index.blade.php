@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Daftar Menu')

@push('head')
<style>
  /* Sembunyikan search & dropdown Tampil bawaan dari x-admin.index-page
     (sudah digantikan filter custom di bawah) */
  #menuPage .fp-toolbar,
  #menuPage .fp-searchbar,
  #menuPage .fp-filterbar,
  #menuPage .fp-controls,
  #menuPage .fp-search,
  #menuPage .fp-perpage,
  #menuPage [data-fp-toolbar] {
    display: none !important;
  }

  .fm-mnu,
  .fm-mnu *,
  .fm-mnu *::before,
  .fm-mnu *::after { box-sizing: border-box; }

  .fm-mnu {
    --g: #136222;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --gold: #F97B05;
    --gold-deep: #B85300;
    --yellow: #F7BD53;
    --g-tint: #F1F8F2;
    --surface: #FFFFFF;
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

  .fm-mnu a:focus-visible,
  .fm-mnu button:focus-visible,
  .fm-mnu input:focus-visible,
  .fm-mnu select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  @keyframes fmMnuRise {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
  }
  .fm-mnu-in {
    animation: fmMnuRise .6s var(--ease) both;
    animation-delay: calc(var(--d, 0) * 70ms);
  }

  @media (prefers-reduced-motion: reduce) {
    .fm-mnu *, .fm-mnu *::before, .fm-mnu *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  /* ---------- Kontrol (tabs + bar) ---------- */
  .fm-mnu-controls {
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

  /* ---------- Filter Kategori (disamakan dengan halaman Paket) ---------- */
  .fm-mnu .fm-filter-tabs {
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
  .fm-mnu .fm-filter-tabs::-webkit-scrollbar { display: none; }

  /* Latar hijau yang bergeser ke filter aktif */
  .fm-mnu .fm-filter-ind {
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

  .fm-mnu .fm-filter-tab {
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
  .fm-mnu .fm-filter-tab:nth-of-type(5n+2) { --dot: var(--yellow); }
  .fm-mnu .fm-filter-tab:nth-of-type(5n+3) { --dot: #2F80B5; }
  .fm-mnu .fm-filter-tab:nth-of-type(5n+4) { --dot: #7A5BC0; }
  .fm-mnu .fm-filter-tab:nth-of-type(5n+5) { --dot: #C0392B; }
  .fm-mnu .fm-filter-tab:nth-of-type(5n+6) { --dot: var(--g); }

  .fm-mnu .fm-filter-tab > span:first-child {
    display: inline-flex;
    align-items: center;
    gap: 7px;
  }
  .fm-mnu .fm-filter-tab > span:first-child::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--dot);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .07);
    transition: transform .3s var(--spring);
  }
  .fm-mnu .fm-filter-tab:hover { color: var(--g-ink); border-color: var(--line-strong); transform: translateY(-2px); }
  .fm-mnu .fm-filter-tab:hover > span:first-child::before { transform: scale(1.25); }
  .fm-mnu .fm-filter-tab:active { transform: scale(.97); }
  .fm-mnu .fm-filter-tab.is-active {
    background: transparent;
    border-color: transparent;
    color: #FFFFFF;
    font-weight: 800;
  }
  .fm-mnu .fm-filter-tab.is-active > span:first-child::before { box-shadow: 0 0 0 3px rgba(255, 255, 255, .18); }
  .fm-mnu .fm-filter-tab[data-filter="all"].is-active { --dot: var(--yellow); }

  .fm-mnu .fm-filter-tab-cnt {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
    color: var(--g-ink);
    font-variant-numeric: tabular-nums;
    transition: color .25s ease;
  }
  .fm-mnu .fm-filter-tab.is-active .fm-filter-tab-cnt { color: var(--yellow); }

  .fm-mnu-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 100%;
    justify-content: flex-end;
  }

  .fm-mnu-search-wrap {
    position: relative;
    margin-right: auto;
    flex: 1 1 230px;
    max-width: 320px;
    min-width: 0;
    display: flex;
    align-items: center;
  }
  .fm-mnu-search-ic {
    position: absolute;
    left: 13px;
    color: var(--muted);
    pointer-events: none;
    display: inline-flex;
  }
  .fm-mnu-search {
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
  .fm-mnu-search::placeholder { color: #7D9181; font-weight: 500; }
  .fm-mnu-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }
  .fm-mnu-kbd {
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
  .fm-mnu-search:focus ~ .fm-mnu-kbd,
  .fm-mnu-search:not(:placeholder-shown) ~ .fm-mnu-kbd { display: none; }

  .fm-mnu-clear {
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
  .fm-mnu-clear:hover { background: var(--g); color: #FFFFFF; }

  .fm-mnu-field {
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
  .fm-mnu-field:hover { border-color: var(--line-strong); }
  .fm-mnu-select {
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

  .fm-mnu-reset {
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
  .fm-mnu-reset:hover { background: #F4FAF5; border-color: var(--g); transform: translateY(-2px); }

  /* ---------- Grid Kartu ---------- */
  .fm-mnu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
  }
  @media (max-width: 1020px) {
    .fm-mnu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  }
  @media (max-width: 620px) {
    .fm-mnu-grid { grid-template-columns: minmax(0, 1fr); }
  }

  .fm-mnu-card {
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
    animation: fmMnuCard .55s var(--ease) backwards;
    animation-delay: calc(var(--r, 0) * 55ms);
  }
  @keyframes fmMnuCard {
    from { opacity: 0; transform: translateY(18px) scale(.985); }
    to   { opacity: 1; transform: none; }
  }
  .fm-mnu-card::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .18), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .fm-mnu-card:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }
  .fm-mnu-card:hover::before { opacity: 1; }

  .fm-mnu-media {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    background: var(--g-tint);
    overflow: hidden;
    cursor: pointer;
  }
  .fm-mnu-card-img {
    width: 100%;
    height: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    display: block;
    transition: transform .6s var(--ease);
  }
  .fm-mnu-card:hover .fm-mnu-card-img { transform: scale(1.06); }

  .fm-mnu-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--g-tint);
    color: var(--sage);
    font-size: 12.5px;
    font-weight: 700;
  }

  .fm-mnu-overlay-pills {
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
  .fm-mnu-pill {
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
  .fm-mnu-pill.is-kcal::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--gold);
  }
  .fm-mnu-pill.is-jenis { margin-left: auto; color: var(--g); }

  .fm-mnu-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 9px;
    padding: 16px 20px 14px;
  }
  .fm-mnu-meta-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 700;
  }
  .fm-mnu-kat {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    background: #E8F4EA;
    color: var(--g);
  }
  .fm-mnu-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--g);
    margin-left: auto;
    font-weight: 800;
  }
  .fm-mnu-status::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--g);
  }
  .fm-mnu-status.is-hidden { color: var(--gold-deep); }
  .fm-mnu-status.is-hidden::before { background: var(--gold); }

  .fm-mnu-name {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -.015em;
    color: var(--g-ink);
    line-height: 1.3;
    cursor: pointer;
    transition: color .15s ease;
  }
  .fm-mnu-name:hover { color: var(--g); }

  .fm-mnu-desc {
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

  .fm-mnu-takaran {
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
  .fm-mnu-takaran strong { color: var(--g-deep); font-weight: 800; flex-shrink: 0; }
  .fm-mnu-takaran span { overflow: hidden; text-overflow: ellipsis; }

  .fm-mnu-foot-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 20px 15px;
    border-top: 1.5px dashed var(--line);
  }
  .fm-mnu-price {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
  }
  .fm-mnu-price small { font-size: 12px; font-weight: 700; letter-spacing: 0; color: var(--muted); }

  .fm-mnu-acts { display: inline-flex; align-items: center; gap: 6px; }
  .fm-mnu-acts form { margin: 0; display: inline-flex; }

  .fm-mnu-detail-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 11px;
    border: 0;
    background: var(--g);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    transition: transform .2s var(--spring), background-color .18s ease;
  }
  .fm-mnu-detail-btn:hover { background: var(--g-deep); transform: translateY(-2px); }
  .fm-mnu-detail-btn:active { transform: scale(.96); }

  .fm-mnu-act {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FFFFFF;
    color: var(--muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    cursor: pointer;
    transition: transform .2s var(--spring), border-color .18s ease, background-color .18s ease, color .18s ease;
  }
  .fm-mnu-act:hover {
    border-color: var(--g);
    background: #F4FAF5;
    color: var(--g);
    transform: translateY(-2px);
  }
  .fm-mnu-act:active { transform: scale(.93); }
  .fm-mnu-act.is-danger:hover {
    border-color: #DC2626;
    background: #FEF2F2;
    color: #B91C1C;
  }

  /* Empty state */
  .fm-mnu-empty {
    text-align: center;
    padding: 56px 20px;
    border-radius: 24px;
    border: 1.5px dashed rgba(19, 98, 34, .22);
    background: #F7FBF8;
    color: var(--muted);
  }
  .fm-mnu-empty[hidden] { display: none !important; }
  .fm-mnu-empty-ic {
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    border-radius: 16px;
    background: #E8F4EA;
    color: var(--g);
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fmMnuFloat 3.2s ease-in-out infinite;
  }
  @keyframes fmMnuFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
  }
  .fm-mnu-empty b { display: block; font-size: 15px; font-weight: 800; color: var(--g-ink); margin-bottom: 4px; }
  .fm-mnu-empty span { display: block; font-size: 13px; font-weight: 600; margin-bottom: 14px; }

  /* Paginasi */
  .fm-mnu-pager {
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
  .fm-mnu-pager strong { color: var(--g-deep); font-weight: 800; font-variant-numeric: tabular-nums; }
  .fm-mnu-pages { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .fm-mnu-pg {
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
  .fm-mnu-pg:hover:not(:disabled):not(.is-active) {
    border-color: var(--g);
    background: #F4FAF5;
    transform: translateY(-2px);
  }
  .fm-mnu-pg:active:not(:disabled) { transform: scale(.94); }
  .fm-mnu-pg.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    cursor: default;
  }
  .fm-mnu-pg:disabled { opacity: .4; cursor: not-allowed; }
  .fm-mnu-dots { padding: 0 4px; color: var(--muted); font-weight: 800; }

  @media (max-width: 620px) {
    .fm-mnu-bar { justify-content: stretch; width: 100%; }
    .fm-mnu-search-wrap { max-width: none; }
    .fm-mnu-controls { padding: 10px; }
    .fm-mnu .fm-filter-tabs { width: 100%; }
    .fm-mnu-act, .fm-mnu-detail-btn { height: 44px; }
    .fm-mnu-act { width: 44px; }
    .fm-mnu-pager { justify-content: center; }
    .fm-mnu-pg { min-width: 44px; height: 44px; }
  }
</style>
@endpush

@section('content')
@php
  $menuList = method_exists($items, 'getCollection') ? $items->getCollection() : collect($items);
  $totalAll = $menuList->count();

  $isMinuman = fn ($m) => ($m->jenis ?? 'makanan') === 'minuman';
  $cntMinuman = $menuList->filter($isMinuman)->count();
  $cntMakanan = $totalAll - $cntMinuman;
@endphp

<div id="menuPage">
  <x-admin.index-page title="Daftar Menu" :count="$totalAll" :create="route('admin.menu.create')">
    <div class="fm-mnu" id="adminMenuApp">
      {{-- Filter & Pencarian --}}
      <div class="fm-mnu-controls fm-mnu-in" style="--d:1">
        <nav class="fm-filter-tabs" id="fmMnuTabs" aria-label="Filter kategori menu">
          <span class="fm-filter-ind" id="fmMnuInd" aria-hidden="true"></span>
          <button type="button" class="fm-filter-tab is-active" data-filter="all">
            <span>Semua</span>
            <span class="fm-filter-tab-cnt" data-count="{{ $totalAll }}">{{ $totalAll }}</span>
          </button>
          <button type="button" class="fm-filter-tab" data-filter="jenis-makanan">
            <span>Makanan</span>
            <span class="fm-filter-tab-cnt" data-count="{{ $cntMakanan }}">{{ $cntMakanan }}</span>
          </button>
          <button type="button" class="fm-filter-tab" data-filter="jenis-minuman">
            <span>Minuman</span>
            <span class="fm-filter-tab-cnt" data-count="{{ $cntMinuman }}">{{ $cntMinuman }}</span>
          </button>
        </nav>

        <div class="fm-mnu-bar">
          <div class="fm-mnu-search-wrap">
            <span class="fm-mnu-search-ic" aria-hidden="true">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
            </span>
            <input
              type="text"
              id="fmMnuSearch"
              class="fm-mnu-search"
              placeholder="Cari nama menu, kategori, atau bahan..."
              autocomplete="off"
              aria-label="Cari menu"
            >
            <kbd class="fm-mnu-kbd" aria-hidden="true">/</kbd>
            <button type="button" id="fmMnuClear" class="fm-mnu-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
          </div>

          <label class="fm-mnu-field">
            <span>Urutkan</span>
            <select id="fmMnuSort" class="fm-mnu-select" aria-label="Urutkan daftar menu">
              <option value="default" selected>Terbaru</option>
              <option value="kalori-asc">Kalori Terendah</option>
              <option value="kalori-desc">Kalori Tertinggi</option>
              <option value="nama-asc">Nama A–Z</option>
            </select>
          </label>

          <label class="fm-mnu-field">
            <span>Tampil</span>
            <select id="fmMnuPerPage" class="fm-mnu-select" aria-label="Jumlah menu per halaman">
              <option value="6">6</option>
              <option value="9" selected>9</option>
              <option value="12">12</option>
              <option value="24">24</option>
            </select>
          </label>

          <button type="button" id="fmMnuReset" class="fm-mnu-reset">Reset</button>
        </div>
      </div>

      {{-- Grid Kartu Menu --}}
      <section class="fm-mnu-grid" id="fmMnuGrid" aria-label="Daftar Menu">
        @foreach($menuList as $idx => $item)
          @php
            $katFilter = (($item->jenis ?? 'makanan') === 'minuman') ? 'jenis-minuman' : 'jenis-makanan';
            $katNama = $item->kategori->nama ?? 'Makanan';
            $isAktif = (bool) ($item->aktif ?? true);
            $hasKalori = ! is_null($item->kalori);
            $jenis = ($item->jenis ?? 'makanan') === 'minuman' ? 'Minuman' : 'Makanan';

            $searchBlob = strtolower(trim(
              $katNama . ' ' .
              ($item->nama ?? '') . ' ' .
              ($item->deskripsi ?? '') . ' ' .
              ($item->takaran ?? '') . ' ' .
              $jenis . ' ' .
              ($isAktif ? 'aktif tampil' : 'nonaktif disembunyikan')
            ));
          @endphp

          <article
            class="fm-mnu-card"
            data-mnu-card
            data-order="{{ $idx }}"
            data-kat="{{ $katFilter }}"
            data-kalori="{{ $hasKalori ? (int) $item->kalori : 999999 }}"
            data-nama="{{ strtolower(trim($item->nama)) }}"
            data-search="{{ $searchBlob }}"
            style="--r:{{ $idx % 12 }}"
          >
            <div class="fm-mnu-media">
              @php $menuFoto = $item->foto_url ?? $item->gambar_url ?? null; @endphp
              @if(!empty($menuFoto))
                <img
                  src="{{ $menuFoto }}"
                  alt="{{ $item->nama }}"
                  class="fm-mnu-card-img"
                  loading="lazy"
                  onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                >
                <div class="fm-mnu-fallback" style="display:none">
                  <x-fp-i name="utensils" :size="30" />
                  <span>Foto belum tersedia</span>
                </div>
              @else
                <div class="fm-mnu-fallback">
                  <x-fp-i name="utensils" :size="30" />
                  <span>Belum ada foto</span>
                </div>
              @endif

              @if($hasKalori || $jenis)
                <div class="fm-mnu-overlay-pills">
                  @if($hasKalori)
                    <span class="fm-mnu-pill is-kcal">{{ $item->kalori }} kkal</span>
                  @endif
                  <span class="fm-mnu-pill is-jenis">{{ $jenis }}</span>
                </div>
              @endif
            </div>

            <div class="fm-mnu-body">
              <div class="fm-mnu-meta-line">
                <span class="fm-mnu-kat">{{ $katNama }}</span>
                <span class="fm-mnu-status {{ $isAktif ? '' : 'is-hidden' }}">
                  {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                </span>
              </div>

              <h2 class="fm-mnu-name">{{ $item->nama }}</h2>

              @if($item->deskripsi)
                <p class="fm-mnu-desc">{{ $item->deskripsi }}</p>
              @endif

              <div class="fm-mnu-takaran" title="{{ $item->takaran ?: 'Takaran belum diisi' }}">
                <strong>Takaran:</strong>
                <span>{{ $item->takaran ?: 'Belum diisi' }}</span>
              </div>
            </div>

            <div class="fm-mnu-foot-bar">
              <div class="fm-mnu-price">
                {{ Fmt::rp($item->harga ?? 0) }} <small>/porsi</small>
              </div>

              <div class="fm-mnu-acts">
                <a
                  href="{{ route('admin.menu.edit', $item) }}"
                  class="fm-mnu-act"
                  title="Ubah menu"
                  aria-label="Ubah {{ $item->nama }}"
                >
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </a>

                <form
                  method="POST"
                  action="{{ route('admin.menu.destroy', $item) }}"
                  data-swal-confirm="Hapus menu {{ $item->nama }}?"
                  data-swal-text="Data menu yang dihapus tidak dapat dikembalikan."
                  data-swal-ok="Ya, hapus"
                >
                  @csrf
                  @method('DELETE')
                  <button
                    type="submit"
                    class="fm-mnu-act is-danger"
                    title="Hapus menu"
                    aria-label="Hapus {{ $item->nama }}"
                  >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="3 6 5 6 21 6"></polyline>
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                  </button>
                </form>
              </div>
            </div>
          </article>
        @endforeach
      </section>

      {{-- Empty State --}}
      <div class="fm-mnu-empty" id="fmMnuEmpty" @if($menuList->isNotEmpty()) hidden @endif>
        <div class="fm-mnu-empty-ic">
          <x-fp-i name="utensils" :size="24" />
        </div>
        <b>Tidak ada menu ditemukan</b>
        <span>Tambahkan menu baru, atau atur ulang pencarian dan filter yang aktif.</span>
        <button type="button" id="fmMnuEmptyReset" style="display:inline-flex;align-items:center;height:40px;padding:0 18px;border-radius:12px;border:1.5px solid rgba(19,98,34,.2);background:#fff;color:#136222;font-size:13px;font-weight:800;cursor:pointer;">
          Tampilkan semua menu
        </button>
      </div>

      {{-- Paginasi --}}
      <nav class="fm-mnu-pager" id="fmMnuPager" aria-label="Navigasi halaman menu"></nav>
    </div>
  </x-admin.index-page>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('adminMenuApp');
  if (!app) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function withSwal(cb) {
    if (typeof window.Swal !== 'undefined') { cb(window.Swal); return; }
    const existing = document.getElementById('swal2CdnScript');
    if (existing) {
      existing.addEventListener('load', () => {
        if (typeof window.Swal !== 'undefined') cb(window.Swal);
      }, { once: true });
      return;
    }
    const s = document.createElement('script');
    s.id = 'swal2CdnScript';
    s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
    s.async = true;
    s.onload = () => { if (typeof window.Swal !== 'undefined') cb(window.Swal); };
    document.head.appendChild(s);
  }

  // Konfirmasi Hapus Menu
  app.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-swal-confirm]');
    if (!form || form.dataset.swalOkFlag === '1') return;
    e.preventDefault();
    e.stopImmediatePropagation();

    withSwal((Swal) => {
      Swal.fire({
        title: form.dataset.swalConfirm || 'Hapus menu ini?',
        text: form.dataset.swalText || '',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: form.dataset.swalOk || 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#B91C1C',
        cancelButtonColor: '#6B7280',
        reverseButtons: true,
        background: '#FFFFFF',
        color: '#1E3322',
        customClass: { popup: 'fm-swal-confirm-popup' },
      }).then((res) => {
        if (res.isConfirmed) {
          form.dataset.swalOkFlag = '1';
          if (typeof form.requestSubmit === 'function') form.requestSubmit();
          else form.submit();
          setTimeout(() => delete form.dataset.swalOkFlag, 800);
        }
      });
    });
  }, true);

  // Search, Tab Filter, Urutkan & Paginasi
  const searchIn = document.getElementById('fmMnuSearch');
  const clearBtn = document.getElementById('fmMnuClear');
  const sortSel = document.getElementById('fmMnuSort');
  const perPageSel = document.getElementById('fmMnuPerPage');
  const resetBtn = document.getElementById('fmMnuReset');
  const emptyResetBtn = document.getElementById('fmMnuEmptyReset');
  const tabs = Array.from(app.querySelectorAll('#fmMnuTabs .fm-filter-tab'));
  const indEl = document.getElementById('fmMnuInd');
  const gridEl = document.getElementById('fmMnuGrid');
  const cards = Array.from(app.querySelectorAll('[data-mnu-card]'));
  const emptyBox = document.getElementById('fmMnuEmpty');
  const pagerNav = document.getElementById('fmMnuPager');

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

  if (!reduceMotion && window.matchMedia('(hover: hover)').matches && gridEl) {
    gridEl.addEventListener('pointermove', (e) => {
      const card = e.target.closest('.fm-mnu-card');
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

    const hasFilter = activeFilter !== 'all' || sortBy !== 'default' || q !== '';
    if (resetBtn) resetBtn.style.display = hasFilter ? 'inline-flex' : 'none';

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
      if (sortBy === 'nama-asc') {
        return (a.dataset.nama || '').localeCompare(b.dataset.nama || '', 'id');
      }
      return parseInt(a.dataset.order || '0', 10) - parseInt(b.dataset.order || '0', 10);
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

    let html = `<button type="button" class="fm-mnu-pg" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    nums.forEach((n) => {
      if (n === '...') {
        html += `<span class="fm-mnu-dots">…</span>`;
      } else {
        html += `<button type="button" class="fm-mnu-pg ${n === currentPage ? 'is-active' : ''}" data-p="${n}" ${n === currentPage ? 'aria-current="page"' : ''}>${n}</button>`;
      }
    });
    html += `<button type="button" class="fm-mnu-pg" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerNav.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> menu</div>
      <div class="fm-mnu-pages">${html}</div>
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

  function resetFilters() {
    if (searchIn) searchIn.value = '';
    if (sortSel) sortSel.value = 'default';
    activeFilter = 'all';
    currentPage = 1;
    render(true);
  }
  resetBtn?.addEventListener('click', resetFilters);
  emptyResetBtn?.addEventListener('click', resetFilters);

  render(false);
});
</script>
@endsection
