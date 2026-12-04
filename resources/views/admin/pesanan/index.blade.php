@extends('layouts.fitmeal')
@section('title', 'Kelola Pesanan')
@use('App\Support\Fmt')

@push('head')
<style>
  #pesananPage,
  #pesananPage *,
  #pesananPage *::before,
  #pesananPage *::after {
    box-sizing: border-box;
  }

  #pesananPage {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --gold: #F97B05;
    --gold-deep: #B85300;
    --yellow: #F7BD53;
    --yellow-ink: #07260D;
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

  #pesananPage a:focus-visible,
  #pesananPage button:focus-visible,
  #pesananPage input:focus-visible,
  #pesananPage select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  .fm-psn-direct-print { display: none; }

  @keyframes fmPsnRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  .fm-psn-in {
    animation: fmPsnRise .55s var(--ease) both;
    animation-delay: calc(var(--d, 0) * 65ms);
  }

  /* ---------- Header Actions & Tombol Cetak ---------- */
  .fm-psn-head-acts {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .fm-psn-print-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 0 16px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
    color: var(--g);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    white-space: nowrap;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease;
  }
  .fm-psn-print-btn:hover {
    background: #F4FAF5;
    border-color: var(--g);
    transform: translateY(-2px);
  }
  .fm-psn-print-btn:active { transform: translateY(0) scale(.97); }
  .fm-psn-print-btn svg { transition: transform .3s var(--spring); }
  .fm-psn-print-btn:hover svg { transform: rotate(-12deg) scale(1.1); }

  /* ---------- Kontrol Filter & Pencarian ---------- */
  .fm-psn-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 10px 12px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
  }

  .fm-psn-tabs {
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
  .fm-psn-tabs::-webkit-scrollbar { display: none; }

  .fm-psn-ind {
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

  .fm-psn-tab {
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
  .fm-psn-tab[data-filter="menunggu_pembayaran"],
  .fm-psn-tab[data-filter="belum_bayar"] { --dot: var(--yellow); }
  .fm-psn-tab[data-filter="menunggu_konfirmasi"] { --dot: #2F80B5; }
  .fm-psn-tab[data-filter="diproses"] { --dot: #7A5BC0; }
  .fm-psn-tab[data-filter="selesai"] { --dot: var(--g); }
  .fm-psn-tab[data-filter="dibatalkan"] { --dot: #C0392B; }

  .fm-psn-tab > span:first-child {
    display: inline-flex;
    align-items: center;
    gap: 7px;
  }
  .fm-psn-tab > span:first-child::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--dot);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .07);
    transition: transform .3s var(--spring);
  }
  .fm-psn-tab:hover { color: var(--g-ink); border-color: var(--line-strong); transform: translateY(-2px); }
  .fm-psn-tab:hover > span:first-child::before { transform: scale(1.25); }
  .fm-psn-tab:active { transform: scale(.97); }
  .fm-psn-tab.is-active {
    background: transparent;
    border-color: transparent;
    color: #FFFFFF;
    font-weight: 800;
  }
  .fm-psn-tab.is-active > span:first-child::before { box-shadow: 0 0 0 3px rgba(255, 255, 255, .18); }
  .fm-psn-tab[data-filter=""].is-active { --dot: var(--yellow); }

  .fm-psn-tab-cnt {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
    color: var(--g-ink);
    font-variant-numeric: tabular-nums;
    transition: color .25s ease;
  }
  .fm-psn-tab.is-active .fm-psn-tab-cnt { color: var(--yellow); }

  .fm-psn-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 100%;
    justify-content: flex-end;
  }

  .fm-psn-search-wrap {
    position: relative;
    order: -1;
    margin-right: auto;
    flex: 1 1 230px;
    max-width: 310px;
    min-width: 200px;
    display: flex;
    align-items: center;
  }
  .fm-psn-search-ic {
    position: absolute;
    left: 13px;
    color: var(--muted);
    pointer-events: none;
    display: inline-flex;
  }
  .fm-psn-search {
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
  .fm-psn-search::placeholder { color: #7D9181; font-weight: 500; }
  .fm-psn-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }
  .fm-psn-kbd {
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
  .fm-psn-search:focus ~ .fm-psn-kbd,
  .fm-psn-search:not(:placeholder-shown) ~ .fm-psn-kbd { display: none; }

  .fm-psn-clear {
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
  .fm-psn-clear:hover { background: var(--g); color: #FFFFFF; }

  .fm-psn-field {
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
  .fm-psn-field:hover { border-color: var(--line-strong); }
  .fm-psn-select,
  .fm-psn-period-in {
    border: 0;
    background: transparent;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 800;
    font-family: inherit;
    outline: none;
    cursor: pointer;
  }
  .fm-psn-select { max-width: 165px; }
  .fm-psn-period-in { max-width: 148px; }
  .fm-psn-period-box[hidden] { display: none !important; }

  .fm-psn-reset {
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
  .fm-psn-reset:hover { background: #F4FAF5; border-color: var(--g); transform: translateY(-2px); }

  /* ---------- Tabel Pesanan ---------- */
  .fm-pesanan-table th,
  .fm-pesanan-table td,
  .fm-pesanan-table th.r,
  .fm-pesanan-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  .fm-psn-menu-badge {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g-deep);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .fm-pesanan-status {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: wrap;
  }
  .fm-pesanan-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
  }

  /* Empty State */
  .fm-psn-empty {
    text-align: center;
    padding: 52px 20px;
    border-radius: 22px;
    border: 1.5px dashed rgba(19, 98, 34, .22);
    background: #F7FBF8;
    color: var(--muted);
  }
  .fm-psn-empty[hidden] { display: none !important; }
  .fm-psn-empty-ic {
    width: 50px;
    height: 50px;
    margin: 0 auto 12px;
    border-radius: 16px;
    background: #E8F4EA;
    color: var(--g);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .fm-psn-empty b { display: block; font-size: 15px; font-weight: 800; color: var(--g-ink); margin-bottom: 4px; }
  .fm-psn-empty span { display: block; font-size: 13px; font-weight: 600; margin-bottom: 14px; }
  .fm-psn-empty-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    padding: 0 18px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .22);
    background: #FFFFFF;
    color: var(--g);
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    transition: background-color .18s ease, border-color .18s ease, transform .2s var(--spring);
  }
  .fm-psn-empty-btn:hover { background: #F4FAF5; border-color: var(--g); transform: translateY(-2px); }

  /* Paginasi */
  .fm-psn-pager {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 20px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
  }
  .fm-psn-pager strong { color: var(--g-deep); font-weight: 800; font-variant-numeric: tabular-nums; }
  .fm-psn-pages { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .fm-psn-pg {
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
  .fm-psn-pg:hover:not(:disabled):not(.is-active) {
    border-color: var(--g);
    background: #F4FAF5;
    transform: translateY(-2px);
  }
  .fm-psn-pg:active:not(:disabled) { transform: scale(.94); }
  .fm-psn-pg.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    cursor: default;
  }
  .fm-psn-pg:disabled { opacity: .4; cursor: not-allowed; }
  .fm-psn-dots { padding: 0 4px; color: var(--muted); font-weight: 800; }

  /* ---------- Modal Cetak PDF ---------- */
  .swal2-popup.fm-swal-confirm-popup {
    border-radius: 24px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
  }
  .swal2-popup.fm-swal-confirm-popup .swal2-title { font-weight: 800; letter-spacing: -.02em; color: #072E10; }
  .swal2-popup.fm-swal-confirm-popup .swal2-styled { border-radius: 12px; font-weight: 800; }

  .fm-pm-form {
    text-align: left;
    display: grid;
    gap: 12px;
    margin-top: 6px;
  }
  .fm-pm-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
  }
  @media (max-width: 520px) {
    .fm-pm-grid { grid-template-columns: minmax(0, 1fr); }
  }
  .fm-pm-lbl {
    display: block;
    font-size: 12px;
    font-weight: 800;
    color: #1E3322;
    margin-bottom: 5px;
  }
  .fm-pm-ctrl {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 11px;
    border: 1.5px solid rgba(19, 98, 34, .22);
    background: #FFFFFF;
    color: #1E3322;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    outline: none;
  }
  .fm-pm-ctrl:focus {
    border-color: #136222;
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .12);
  }
  .fm-pm-preview {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 11px 14px;
    border-radius: 14px;
    background: #F1F8F2;
    border: 1px solid rgba(19, 98, 34, .2);
    font-size: 12.5px;
    font-weight: 700;
    color: #1E3322;
  }
  .fm-pm-preview b { color: #0B4A19; font-weight: 800; }
  .fm-pm-check {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    color: #526856;
    cursor: pointer;
    user-select: none;
  }
  .fm-pm-check input {
    width: 16px;
    height: 16px;
    accent-color: #136222;
    cursor: pointer;
  }

  @media (max-width: 768px) {
    .fm-psn-print-btn { min-height: 44px; }
    .fm-pesanan-table th,
    .fm-pesanan-table td,
    .fm-pesanan-table th.r,
    .fm-pesanan-table td.r {
      text-align: left !important;
    }
    .fm-pesanan-status,
    .fm-pesanan-acts {
      justify-content: flex-start !important;
    }
    .fm-psn-bar { justify-content: stretch; width: 100%; }
    .fm-psn-search-wrap {
      order: 0;
      margin-right: 0;
      max-width: none;
      flex: 1 1 100%;
    }
    .fm-psn-controls { padding: 10px; }
    .fm-psn-tabs { width: 100%; }
    .fm-psn-pager { justify-content: center; }
    .fm-psn-pg { min-width: 44px; height: 44px; }
  }

  @media (prefers-reduced-motion: reduce) {
    #pesananPage * {
      animation: none !important;
      transition: none !important;
    }
  }

  /* Cetak langsung (Ctrl+P): data lengkap saja */
  @media print {
    @page { size: A4 portrait; margin: 14mm; }
    html, body { background: #FFFFFF !important; margin: 0 !important; padding: 0 !important; }
    header, nav, aside, footer, .fp-sidebar, .fp-topbar, .fm-psn-screen { display: none !important; }
    #pesananPage { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
    .fm-psn-direct-print {
      display: block !important;
      font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
      color: #1E3322;
      font-size: 11px;
      line-height: 1.45;
    }
    .fm-psn-direct-print .ph { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; padding-bottom: 10px; border-bottom: 2.5px solid #136222; margin-bottom: 12px; }
    .fm-psn-direct-print .brand { font-size: 12px; font-weight: 800; color: #136222; margin-bottom: 2px; }
    .fm-psn-direct-print h1 { margin: 0; font-size: 22px; font-weight: 800; color: #072E10; }
    .fm-psn-direct-print .per { margin-top: 2px; font-size: 11.5px; font-weight: 700; color: #526856; }
    .fm-psn-direct-print .meta { font-size: 10px; color: #526856; text-align: right; white-space: nowrap; }
    .fm-psn-direct-print .sum { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 14px; }
    .fm-psn-direct-print .box { border: 1px solid rgba(19,98,34,.25); border-radius: 8px; padding: 8px 10px; background: #F1F8F2; }
    .fm-psn-direct-print .box span { display: block; font-size: 10px; font-weight: 700; color: #526856; margin-bottom: 2px; }
    .fm-psn-direct-print .box b { font-size: 13px; font-weight: 800; color: #0B4A19; }
    .fm-psn-direct-print table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
    .fm-psn-direct-print thead { display: table-header-group; }
    .fm-psn-direct-print th { background: #E6F2E8; color: #072E10; font-weight: 800; text-align: left; padding: 6px 8px; border-bottom: 1.5px solid #136222; }
    .fm-psn-direct-print td { padding: 5px 8px; border-bottom: 1px solid #DDE8DF; vertical-align: top; }
    .fm-psn-direct-print tr { break-inside: avoid; }
    .fm-psn-direct-print .r { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .fm-psn-direct-print .c { text-align: center; }
    .fm-psn-direct-print .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 800; color: #0B4A19; }
    .fm-psn-direct-print .sub-txt { display: block; font-size: 9.5px; color: #526856; font-weight: 600; }
    .fm-psn-direct-print .lunas-txt { display: block; font-size: 9.5px; color: #136222; font-weight: 800; }
    .fm-psn-direct-print td.empty { text-align: center; color: #526856; padding: 14px; }
    .fm-psn-direct-print tfoot td { font-weight: 800; border-top: 1.5px solid #136222; border-bottom: 0; background: #F1F8F2; }
    .fm-psn-direct-print .pf { margin-top: 16px; padding-top: 8px; border-top: 1px solid rgba(19,98,34,.25); font-size: 9.5px; color: #526856; text-align: center; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
  $pesananList = method_exists($pesanans, 'getCollection')
      ? $pesanans->getCollection()
      : collect($pesanans);
  $namaUsaha = config('fitmeal.nama') ?: 'FitMeal';
  $dicetakPada = now()->translatedFormat('d F Y, H:i');
@endphp

<div class="fp" id="pesananPage" data-usaha="{{ $namaUsaha }}" data-dicetak="{{ $dicetakPada }}">
    <div class="fm-psn-screen">
        <div class="fp-head fp-rise">
            <div><h1 class="fp-title">Pesanan</h1></div>
            <div class="fm-psn-head-acts">
                <span class="fp-tag gold">{{ $totalOrders }} pesanan</span>
                <button type="button" class="fm-psn-print-btn" id="fmPsnPrintBtn">
                    <x-fp-i name="printer" :size="16" /> Cetak PDF
                </button>
            </div>
        </div>

        <div id="adminPesananApp">
            {{-- Filter Status & Pencarian --}}
            <div class="fm-psn-controls fm-psn-in" style="--d:1">
                <nav class="fm-psn-tabs" id="fmPsnTabs" aria-label="Filter status pesanan">
                    <span class="fm-psn-ind" id="fmPsnInd" aria-hidden="true"></span>
                    @foreach($tab as $kode => $label)
                        @php
                            $cnt = $kode === '' ? $totalOrders : ($jumlah[$kode] ?? 0);
                        @endphp
                        <button
                            type="button"
                            class="fm-psn-tab {{ $kode === '' ? 'is-active' : '' }}"
                            data-filter="{{ $kode }}"
                            data-label="{{ $label }}"
                        >
                            <span>{{ $label }}</span>
                            <span class="fm-psn-tab-cnt" data-count="{{ $cnt }}">{{ $cnt }}</span>
                        </button>
                    @endforeach
                </nav>

                <div class="fm-psn-bar">
                    <div class="fm-psn-search-wrap">
                        <span class="fm-psn-search-ic" aria-hidden="true">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="fmPsnSearch"
                            class="fm-psn-search"
                            placeholder="Cari kode pesanan, pelanggan, atau jumlah menu..."
                            autocomplete="off"
                            aria-label="Cari pesanan"
                        >
                        <kbd class="fm-psn-kbd" aria-hidden="true">/</kbd>
                        <button type="button" id="fmPsnClear" class="fm-psn-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
                    </div>

                    <label class="fm-psn-field">
                        <span>Periode</span>
                        <select id="fmPsnPeriodType" class="fm-psn-select" aria-label="Pilih jenis periode">
                            <option value="all" selected>Semua Waktu</option>
                            <option value="day">Per Hari</option>
                            <option value="week">Per Minggu</option>
                            <option value="month">Per Bulan</option>
                            <option value="year">Per Tahun</option>
                        </select>
                    </label>

                    <label class="fm-psn-field fm-psn-period-box" id="fmPsnPeriodValBox" hidden>
                        <span id="fmPsnPeriodValLbl">Tanggal</span>
                        <input type="date" id="fmPsnPeriodDay" class="fm-psn-period-in" aria-label="Pilih tanggal" hidden>
                        <input type="week" id="fmPsnPeriodWeek" class="fm-psn-period-in" aria-label="Pilih minggu" hidden>
                        <input type="month" id="fmPsnPeriodMonth" class="fm-psn-period-in" aria-label="Pilih bulan" hidden>
                        <select id="fmPsnPeriodYear" class="fm-psn-select" aria-label="Pilih tahun" hidden></select>
                    </label>

                    <label class="fm-psn-field">
                        <span>Urutkan</span>
                        <select id="fmPsnSort" class="fm-psn-select" aria-label="Urutkan daftar pesanan">
                            <option value="default" selected>Terbaru</option>
                            <option value="total-desc">Total Tertinggi</option>
                            <option value="total-asc">Total Terendah</option>
                            <option value="mulai-asc">Mulai Terdekat</option>
                            <option value="kode-asc">Kode A–Z</option>
                        </select>
                    </label>

                    <label class="fm-psn-field">
                        <span>Tampil</span>
                        <select id="fmPsnPerPage" class="fm-psn-select" aria-label="Jumlah pesanan per halaman">
                            <option value="10" selected>10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </label>

                    <button type="button" id="fmPsnReset" class="fm-psn-reset">Reset</button>
                </div>
            </div>

            {{-- Tabel Pesanan --}}
            <div class="fp-tablewrap fp-rise" id="fmPsnTableWrap">
                <table class="fp-table fm-pesanan-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Menu / Item</th>
                            <th>Mulai</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="fmPsnTbody">
                        @foreach($pesananList as $idx => $p)
                            @php
                                $detailCol = $p->relationLoaded('detailPesanan') && $p->detailPesanan->isNotEmpty()
                                    ? $p->detailPesanan
                                    : ($p->details ?? collect());
                                $jmlBaris = $detailCol->count();
                                $jmlItem = $jmlBaris > 0 ? $jmlBaris : 1;
                                $labelItem = $jmlItem . ' menu';
                                $namaPelanggan = $p->user->name ?? 'Pelanggan';
                                $noWa = $p->user->no_wa ?? '';
                                $tglAcuan = $p->tanggal_mulai ?? $p->created_at;
                                $tanggalYmd = $tglAcuan ? $tglAcuan->format('Y-m-d') : '';
                                $mulaiLabel = $p->tanggal_mulai ? Fmt::tgl($p->tanggal_mulai, 'd M Y') : '-';
                                $totalLabel = Fmt::rp($p->total_harga);
                                $statusLabel = $p->status_label ?? '-';
                                $lunasKode = $p->sudahLunas() ? 'lunas' : 'belum';
                                $lunasLabel = $p->sudahLunas() ? 'Lunas' : 'Belum Lunas';
                                $wa = ($p->user && $p->user->no_wa)
                                    ? 'https://wa.me/' . Fmt::normalisasiWa($p->user->no_wa) . '?text=' . rawurlencode('Halo ' . $namaPelanggan . ', terkait pesanan ' . $p->kode_pesanan . ' di ' . $namaUsaha . '.')
                                    : null;

                                $searchBlob = strtolower(trim(
                                    ($p->kode_pesanan ?? '') . ' ' .
                                    $namaPelanggan . ' ' .
                                    $noWa . ' ' .
                                    $labelItem . ' ' .
                                    $jmlItem . ' ' .
                                    $statusLabel . ' ' .
                                    strtolower($lunasLabel)
                                ));
                            @endphp
                            <tr
                                data-psn-row
                                data-order="{{ $idx }}"
                                data-status="{{ $p->status_pesanan }}"
                                data-kode="{{ strtolower(trim($p->kode_pesanan ?? '')) }}"
                                data-kode-raw="{{ $p->kode_pesanan }}"
                                data-pelanggan="{{ $namaPelanggan }}"
                                data-wa="{{ $noWa }}"
                                data-menu="{{ $labelItem }}"
                                data-ymd="{{ $tanggalYmd }}"
                                data-mulai="{{ $p->tanggal_mulai ? $p->tanggal_mulai->timestamp : 9999999999 }}"
                                data-mulai-label="{{ $mulaiLabel }}"
                                data-total="{{ (float) ($p->total_harga ?? 0) }}"
                                data-total-label="{{ $totalLabel }}"
                                data-status-label="{{ $statusLabel }}"
                                data-lunas-kode="{{ $lunasKode }}"
                                data-lunas="{{ $lunasLabel }}"
                                data-search="{{ $searchBlob }}"
                            >
                                <td data-label="Kode"><b class="mono">{{ $p->kode_pesanan }}</b></td>
                                <td data-label="Pelanggan">{{ $namaPelanggan }}</td>
                                <td data-label="Menu / Item"><span class="fm-psn-menu-badge">{{ $labelItem }}</span></td>
                                <td data-label="Mulai" class="num">{{ $mulaiLabel }}</td>
                                <td data-label="Total" class="num b">{{ $totalLabel }}</td>
                                <td data-label="Status">
                                    <div class="fm-pesanan-status">
                                        @include('partials.fp-badge', ['s' => $p->status_pesanan, 'label' => $p->status_label])
                                        @if($p->sudahLunas())<span class="fp-b done">Lunas</span>@endif
                                    </div>
                                </td>
                                <td class="acts-td">
                                    <div class="fm-pesanan-acts">
                                        @if($wa)<x-fp-icon-btn type="wa" :href="$wa" :label="'Chat ' . $namaPelanggan . ' lewat WhatsApp'" :blank="true" />@endif
                                        @if($p->sudahLunas())<x-fp-icon-btn type="print" :href="route('struk.show', $p)" :label="'Cetak struk ' . $p->kode_pesanan" :blank="true" />@endif
                                        <x-fp-icon-btn type="view" :href="route('admin.pesanan.show', $p)" :label="'Detail ' . $p->kode_pesanan" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Empty State --}}
            <div class="fm-psn-empty" id="fmPsnEmpty" @if($pesananList->isNotEmpty()) hidden @endif>
                <div class="fm-psn-empty-ic">
                    <x-fp-i name="inbox" :size="26" />
                </div>
                <b>Pesanan tidak ditemukan</b>
                <span>Ubah kata kunci pencarian, periode, atau pilih tab status pesanan lainnya.</span>
                <button type="button" id="fmPsnEmptyReset" class="fm-psn-empty-btn">Tampilkan semua pesanan</button>
            </div>

            {{-- Paginasi --}}
            <nav class="fm-psn-pager" id="fmPsnPager" aria-label="Navigasi halaman pesanan"></nav>
        </div>
    </div>

    <div class="fm-psn-direct-print" id="fmPsnDirectPrint"></div>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $fmPsnFlash = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="fmPsnFlashJson">{!! $fmPsnFlash !!}</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const page = document.getElementById('pesananPage');
  const app = document.getElementById('adminPesananApp');
  if (!page || !app) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function withSwal(cb) {
    if (typeof window.Swal !== 'undefined') {
      cb(window.Swal);
      return;
    }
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
    s.onload = () => {
      if (typeof window.Swal !== 'undefined') cb(window.Swal);
    };
    document.head.appendChild(s);
  }

  // Flash Message Laravel -> SweetAlert2
  const flashEl = document.getElementById('fmPsnFlashJson');
  if (flashEl) {
    let flash = {};
    try { flash = JSON.parse(flashEl.textContent || '{}'); } catch (e) {}
    const msg = flash.error || flash.warning || flash.success;
    const icon = flash.error ? 'error' : (flash.warning ? 'warning' : 'success');
    if (msg) {
      withSwal((Swal) => {
        Swal.fire({
          icon,
          title: flash.error ? 'Gagal' : (flash.warning ? 'Perhatian' : 'Berhasil'),
          text: msg,
          confirmButtonColor: '#136222',
          background: '#FFFFFF',
          color: '#1E3322',
          customClass: { popup: 'fm-swal-confirm-popup' },
        });
      });
    }
  }

  const searchIn = document.getElementById('fmPsnSearch');
  const clearBtn = document.getElementById('fmPsnClear');
  const periodTypeSel = document.getElementById('fmPsnPeriodType');
  const periodValBox = document.getElementById('fmPsnPeriodValBox');
  const periodValLbl = document.getElementById('fmPsnPeriodValLbl');
  const periodDayIn = document.getElementById('fmPsnPeriodDay');
  const periodWeekIn = document.getElementById('fmPsnPeriodWeek');
  const periodMonthIn = document.getElementById('fmPsnPeriodMonth');
  const periodYearSel = document.getElementById('fmPsnPeriodYear');
  const sortSel = document.getElementById('fmPsnSort');
  const perPageSel = document.getElementById('fmPsnPerPage');
  const resetBtn = document.getElementById('fmPsnReset');
  const emptyResetBtn = document.getElementById('fmPsnEmptyReset');
  const tabs = Array.from(app.querySelectorAll('#fmPsnTabs .fm-psn-tab'));
  const indEl = document.getElementById('fmPsnInd');
  const tableWrap = document.getElementById('fmPsnTableWrap');
  const tbodyEl = document.getElementById('fmPsnTbody');
  const rows = Array.from(app.querySelectorAll('[data-psn-row]'));
  const emptyBox = document.getElementById('fmPsnEmpty');
  const pagerNav = document.getElementById('fmPsnPager');
  const directPrint = document.getElementById('fmPsnDirectPrint');
  const printBtn = document.getElementById('fmPsnPrintBtn');

  /* ---------- Helper Tanggal & Periode ---------- */
  const BULAN_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  const BULAN_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

  const localYmd = (d) => [
    d.getFullYear(),
    String(d.getMonth() + 1).padStart(2, '0'),
    String(d.getDate()).padStart(2, '0'),
  ].join('-');

  function formatTglId(ymd, shortMonth = false) {
    const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(ymd || '');
    if (!m) return ymd || '-';
    const idx = parseInt(m[2], 10) - 1;
    const bln = shortMonth ? BULAN_SHORT[idx] : BULAN_ID[idx];
    return `${m[3]} ${bln || m[2]} ${m[1]}`;
  }

  function dateToIsoWeek(d) {
    const dt = new Date(d.getFullYear(), d.getMonth(), d.getDate());
    const dayNum = dt.getDay() || 7;
    dt.setDate(dt.getDate() + 4 - dayNum);
    const yearStart = new Date(dt.getFullYear(), 0, 1);
    const weekNo = Math.ceil((((dt - yearStart) / 86400000) + 1) / 7);
    return `${dt.getFullYear()}-W${String(weekNo).padStart(2, '0')}`;
  }

  function isoWeekRange(weekStr) {
    const m = /^(\d{4})-W(\d{2})$/.exec(weekStr || '');
    if (!m) return null;
    const year = parseInt(m[1], 10);
    const week = parseInt(m[2], 10);
    const jan4 = new Date(year, 0, 4);
    const dow = jan4.getDay() || 7;
    const mon1 = new Date(year, 0, 4 - (dow - 1));
    const start = new Date(mon1.getFullYear(), mon1.getMonth(), mon1.getDate() + (week - 1) * 7);
    const end = new Date(start.getFullYear(), start.getMonth(), start.getDate() + 6);
    return {
      startYmd: localYmd(start),
      endYmd: localYmd(end),
      week,
      year,
    };
  }

  const now = new Date();
  const todayYmd = localYmd(now);
  const currentWeekStr = dateToIsoWeek(now);
  const currentMonthStr = todayYmd.slice(0, 7);
  const currentYearStr = String(now.getFullYear());

  const yearSet = new Set([currentYearStr]);
  rows.forEach((r) => {
    const y = (r.dataset.ymd || '').slice(0, 4);
    if (/^\d{4}$/.test(y)) yearSet.add(y);
  });
  const availableYears = Array.from(yearSet).sort((a, b) => b.localeCompare(a));

  if (periodDayIn) periodDayIn.value = todayYmd;
  if (periodWeekIn) periodWeekIn.value = currentWeekStr;
  if (periodMonthIn) periodMonthIn.value = currentMonthStr;
  if (periodYearSel) {
    periodYearSel.innerHTML = availableYears.map((y) => `<option value="${y}">${y}</option>`).join('');
    periodYearSel.value = currentYearStr;
  }

  let activeFilter = '';
  let activePayFilter = '';
  let currentPage = 1;
  let lastMatched = [...rows];

  function getPeriodState() {
    const type = periodTypeSel ? periodTypeSel.value : 'all';
    let val = '';
    if (type === 'day') val = periodDayIn?.value || todayYmd;
    else if (type === 'week') val = periodWeekIn?.value || currentWeekStr;
    else if (type === 'month') val = periodMonthIn?.value || currentMonthStr;
    else if (type === 'year') val = periodYearSel?.value || currentYearStr;
    return { type, val };
  }

  function matchPeriod(ymd, type, val) {
    if (type === 'all' || !val) return true;
    if (!ymd) return false;
    if (type === 'day') return ymd === val;
    if (type === 'month') return ymd.startsWith(val);
    if (type === 'year') return ymd.startsWith(val);
    if (type === 'week') {
      const rng = isoWeekRange(val);
      if (!rng) return true;
      return ymd >= rng.startYmd && ymd <= rng.endYmd;
    }
    return true;
  }

  function describePeriod(type, val) {
    if (type === 'day' && val) return `Per Hari (${formatTglId(val)})`;
    if (type === 'week' && val) {
      const rng = isoWeekRange(val);
      if (rng) {
        return `Per Minggu (Minggu ke-${rng.week}, ${formatTglId(rng.startYmd, true)} – ${formatTglId(rng.endYmd, true)})`;
      }
      return `Per Minggu (${val})`;
    }
    if (type === 'month' && val) {
      const [y, m] = val.split('-');
      const bln = BULAN_ID[parseInt(m, 10) - 1] || m;
      return `Per Bulan (${bln} ${y})`;
    }
    if (type === 'year' && val) return `Per Tahun (${val})`;
    return 'Semua Waktu';
  }

  function syncPeriodInputs() {
    if (!periodTypeSel || !periodValBox) return;
    const type = periodTypeSel.value;
    periodValBox.hidden = type === 'all';
    if (periodDayIn) periodDayIn.hidden = type !== 'day';
    if (periodWeekIn) periodWeekIn.hidden = type !== 'week';
    if (periodMonthIn) periodMonthIn.hidden = type !== 'month';
    if (periodYearSel) periodYearSel.hidden = type !== 'year';

    if (periodValLbl) {
      const map = { day: 'Tanggal', week: 'Minggu', month: 'Bulan', year: 'Tahun' };
      periodValLbl.textContent = map[type] || 'Periode';
    }
  }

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
    app.querySelectorAll('.fm-psn-tab-cnt[data-count]').forEach((el) => {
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

  const esc = (str) => String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');

  const formatRp = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val || 0));

  function filterRows({ statusFilter, payFilter, periodType, periodVal, q, sortBy }) {
    const matched = rows.filter((row) => {
      const okTab = !statusFilter || (row.dataset.status ?? '') === statusFilter;
      const okPay = !payFilter || (row.dataset.lunasKode ?? '') === payFilter;
      const okPeriod = matchPeriod(row.dataset.ymd || '', periodType, periodVal);
      const okSearch = !q || (row.dataset.search || '').includes(q);
      return okTab && okPay && okPeriod && okSearch;
    });

    matched.sort((a, b) => {
      if (sortBy === 'total-desc') {
        return parseFloat(b.dataset.total || '0') - parseFloat(a.dataset.total || '0');
      }
      if (sortBy === 'total-asc') {
        return parseFloat(a.dataset.total || '0') - parseFloat(b.dataset.total || '0');
      }
      if (sortBy === 'mulai-asc') {
        return parseInt(a.dataset.mulai || '9999999999', 10) - parseInt(b.dataset.mulai || '9999999999', 10);
      }
      if (sortBy === 'kode-asc') {
        return (a.dataset.kode || '').localeCompare(b.dataset.kode || '', 'id');
      }
      return parseInt(a.dataset.order || '0', 10) - parseInt(b.dataset.order || '0', 10);
    });

    return matched;
  }

  function getStatusTitle(statusCode) {
    const found = tabs.find((t) => (t.dataset.filter ?? '') === statusCode);
    return found ? (found.dataset.label || 'Semua') : 'Semua';
  }

  function buildPrintBody(list, metaOpts = {}) {
    const usaha = page.dataset.usaha || 'FitMeal';
    const dicetak = page.dataset.dicetak || '';
    const pState = getPeriodState();
    const periodLabel = metaOpts.periodLabel || describePeriod(pState.type, pState.val);
    const statusTitle = metaOpts.statusTitle || getStatusTitle(activeFilter);
    const payTitle = metaOpts.payTitle || (activePayFilter === 'lunas' ? 'Sudah Lunas' : (activePayFilter === 'belum' ? 'Belum Lunas' : ''));
    const qRaw = metaOpts.qRaw !== undefined ? metaOpts.qRaw : (searchIn ? searchIn.value : '').trim();

    let totalNominal = 0;
    let lunasCount = 0;
    list.forEach((r) => {
      totalNominal += parseFloat(r.dataset.total || '0');
      if (r.dataset.lunas === 'Lunas') lunasCount++;
    });

    const filterMeta = [
      'Periode: ' + periodLabel,
      'Status: ' + statusTitle,
    ];
    if (payTitle) filterMeta.push('Pembayaran: ' + payTitle);
    if (qRaw) filterMeta.push('Pencarian: "' + qRaw + '"');

    const rowsHtml = list.length
      ? list.map((r, i) => `
          <tr>
            <td class="c">${i + 1}</td>
            <td class="mono">${esc(r.dataset.kodeRaw)}</td>
            <td>
              <b>${esc(r.dataset.pelanggan)}</b>
              ${r.dataset.wa ? `<span class="sub-txt">${esc(r.dataset.wa)}</span>` : ''}
            </td>
            <td>${esc(r.dataset.menu)}</td>
            <td style="white-space:nowrap">${esc(r.dataset.mulaiLabel)}</td>
            <td>
              <b>${esc(r.dataset.statusLabel)}</b>
              <span class="${r.dataset.lunas === 'Lunas' ? 'lunas-txt' : 'sub-txt'}">${esc(r.dataset.lunas)}</span>
            </td>
            <td class="r"><b>${esc(r.dataset.totalLabel)}</b></td>
          </tr>
        `).join('')
      : `<tr><td colspan="7" class="empty">Tidak ada pesanan yang sesuai filter saat ini.</td></tr>`;

    const tfootHtml = list.length
      ? `<tfoot>
          <tr>
            <td colspan="6">Total Keseluruhan (${list.length} pesanan)</td>
            <td class="r">${esc(formatRp(totalNominal))}</td>
          </tr>
        </tfoot>`
      : '';

    return `
      <header class="ph">
        <div>
          <div class="brand">${esc(usaha)}</div>
          <h1>Laporan Daftar Pesanan</h1>
          <div class="per">${esc(filterMeta.join(' · '))}</div>
        </div>
        <div class="meta">Dicetak: ${esc(dicetak)}</div>
      </header>

      <section class="sum">
        <div class="box"><span>Jumlah pesanan</span><b>${list.length} pesanan</b></div>
        <div class="box"><span>Pesanan lunas</span><b>${lunasCount} pesanan</b></div>
        <div class="box"><span>Total nominal</span><b>${esc(formatRp(totalNominal))}</b></div>
      </section>

      <table>
        <thead>
          <tr>
            <th class="c" style="width:30px">No</th>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Menu / Item</th>
            <th>Mulai</th>
            <th>Status</th>
            <th class="r">Total</th>
          </tr>
        </thead>
        <tbody>${rowsHtml}</tbody>
        ${tfootHtml}
      </table>

      <footer class="pf">${esc(usaha)} &middot; Laporan Daftar Pesanan (${esc(periodLabel)}) &middot; ${esc(dicetak)}</footer>
    `;
  }

  function render() {
    syncPeriodInputs();

    const q = (searchIn ? searchIn.value : '').trim().toLowerCase();
    const sortBy = sortSel ? sortSel.value : 'default';
    const pState = getPeriodState();

    if (clearBtn) clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    tabs.forEach((t) => t.classList.toggle('is-active', (t.dataset.filter ?? '') === activeFilter));
    moveInd();

    const hasFilter = activeFilter !== '' || activePayFilter !== '' || pState.type !== 'all' || sortBy !== 'default' || q !== '';
    if (resetBtn) resetBtn.style.display = hasFilter ? 'inline-flex' : 'none';

    const matched = filterRows({
      statusFilter: activeFilter,
      payFilter: activePayFilter,
      periodType: pState.type,
      periodVal: pState.val,
      q,
      sortBy,
    });

    lastMatched = matched;
    if (directPrint) directPrint.innerHTML = buildPrintBody(matched);

    const perPage = Math.max(1, parseInt(perPageSel ? perPageSel.value : '10', 10) || 10);
    const total = matched.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    rows.forEach((r) => { r.style.display = 'none'; });
    matched.slice(start, end).forEach((r) => {
      tbodyEl.appendChild(r);
      r.style.display = '';
    });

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

    let html = `<button type="button" class="fm-psn-pg" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    nums.forEach((n) => {
      if (n === '...') {
        html += `<span class="fm-psn-dots">…</span>`;
      } else {
        html += `<button type="button" class="fm-psn-pg ${n === currentPage ? 'is-active' : ''}" data-p="${n}" ${n === currentPage ? 'aria-current="page"' : ''}>${n}</button>`;
      }
    });
    html += `<button type="button" class="fm-psn-pg" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerNav.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> pesanan</div>
      <div class="fm-psn-pages">${html}</div>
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

  /* ---------- Eksekusi Cetak PDF ---------- */
  const PRINT_CSS = `
    @page { size: A4; margin: 14mm; }
    :root { --g:#136222; --g-deep:#0B4A19; --g-ink:#072E10; --ink:#1E3322; --muted:#526856; --line:rgba(19,98,34,.25); }
    *, *::before, *::after { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    html, body { margin: 0; padding: 0; background: #fff; }
    body { font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif; color: var(--ink); font-size: 11px; line-height: 1.45; }
    .ph { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; padding-bottom: 10px; border-bottom: 2.5px solid var(--g); margin-bottom: 12px; }
    .brand { font-size: 12px; font-weight: 800; color: var(--g); margin-bottom: 2px; }
    h1 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -.02em; color: var(--g-ink); }
    .per { margin-top: 2px; font-size: 11.5px; font-weight: 700; color: var(--muted); }
    .meta { font-size: 10px; color: var(--muted); text-align: right; white-space: nowrap; }
    .sum { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 14px; }
    .box { border: 1px solid var(--line); border-radius: 8px; padding: 8px 10px; background: #F1F8F2; }
    .box span { display: block; font-size: 10px; font-weight: 700; color: var(--muted); margin-bottom: 2px; }
    .box b { font-size: 13px; font-weight: 800; color: var(--g-deep); }
    table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
    thead { display: table-header-group; }
    th { background: #E6F2E8; color: var(--g-ink); font-weight: 800; text-align: left; padding: 6px 8px; border-bottom: 1.5px solid var(--g); }
    td { padding: 5px 8px; border-bottom: 1px solid #DDE8DF; vertical-align: top; }
    tr { break-inside: avoid; }
    .r { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .c { text-align: center; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 800; color: var(--g-deep); }
    .sub-txt { display: block; font-size: 9.5px; color: var(--muted); font-weight: 600; }
    .lunas-txt { display: block; font-size: 9.5px; color: var(--g); font-weight: 800; }
    td.empty { text-align: center; color: var(--muted); padding: 14px; }
    tfoot td { font-weight: 800; border-top: 1.5px solid var(--g); border-bottom: 0; background: #F1F8F2; }
    .pf { margin-top: 16px; padding-top: 8px; border-top: 1px solid var(--line); font-size: 9.5px; color: var(--muted); text-align: center; }
  `;

  function executePrint(list, title, metaOpts) {
    const html = '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>' + esc(title) + '</title><style>' + PRINT_CSS + '</style></head><body>' +
      buildPrintBody(list, metaOpts) + '</body></html>';

    const frame = document.createElement('iframe');
    frame.setAttribute('aria-hidden', 'true');
    frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden';
    document.body.appendChild(frame);

    const oldTitle = document.title;
    const cleanup = () => {
      document.title = oldTitle;
      setTimeout(() => frame.remove(), 500);
    };

    const doc = frame.contentDocument;
    doc.open();
    doc.write(html);
    doc.close();

    setTimeout(() => {
      const w = frame.contentWindow;
      if (!w) { cleanup(); return; }
      document.title = title;
      w.addEventListener('afterprint', cleanup, { once: true });
      w.focus();
      w.print();
      setTimeout(cleanup, 120000);
    }, 300);
  }

  /* ---------- Dialog Pengaturan Cetak PDF ---------- */
  printBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopImmediatePropagation();

    const curPeriod = getPeriodState();
    const statusOptionsHtml = tabs.map((t) => {
      const code = t.dataset.filter ?? '';
      const lbl = t.dataset.label || 'Semua';
      return `<option value="${esc(code)}" ${code === activeFilter ? 'selected' : ''}>${esc(lbl)}</option>`;
    }).join('');

    const yearOptionsHtml = availableYears.map((y) => {
      const sel = (curPeriod.type === 'year' ? curPeriod.val : currentYearStr) === y ? 'selected' : '';
      return `<option value="${esc(y)}" ${sel}>${esc(y)}</option>`;
    }).join('');

    const initDay = curPeriod.type === 'day' ? curPeriod.val : (periodDayIn?.value || todayYmd);
    const initWeek = curPeriod.type === 'week' ? curPeriod.val : (periodWeekIn?.value || currentWeekStr);
    const initMonth = curPeriod.type === 'month' ? curPeriod.val : (periodMonthIn?.value || currentMonthStr);

    withSwal((Swal) => {
      let chosenResult = null;

      Swal.fire({
        title: 'Cetak Laporan Pesanan (PDF)',
        width: 500,
        showCancelButton: true,
        confirmButtonText: 'Cetak PDF',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#136222',
        cancelButtonColor: '#6E7F72',
        background: '#FFFFFF',
        color: '#1E3322',
        customClass: { popup: 'fm-swal-confirm-popup' },
        html: `
          <div class="fm-pm-form">
            <div class="fm-pm-grid">
              <div>
                <label class="fm-pm-lbl" for="swalPmType">Periode Laporan</label>
                <select id="swalPmType" class="fm-pm-ctrl">
                  <option value="all" ${curPeriod.type === 'all' ? 'selected' : ''}>Semua Waktu</option>
                  <option value="day" ${curPeriod.type === 'day' ? 'selected' : ''}>Per Hari</option>
                  <option value="week" ${curPeriod.type === 'week' ? 'selected' : ''}>Per Minggu</option>
                  <option value="month" ${curPeriod.type === 'month' ? 'selected' : ''}>Per Bulan</option>
                  <option value="year" ${curPeriod.type === 'year' ? 'selected' : ''}>Per Tahun</option>
                </select>
              </div>
              <div id="swalPmValWrap" ${curPeriod.type === 'all' ? 'hidden' : ''}>
                <label class="fm-pm-lbl" id="swalPmValLbl">Pilih Tanggal</label>
                <input type="date" id="swalPmDay" class="fm-pm-ctrl" value="${esc(initDay)}" ${curPeriod.type === 'day' ? '' : 'hidden'}>
                <input type="week" id="swalPmWeek" class="fm-pm-ctrl" value="${esc(initWeek)}" ${curPeriod.type === 'week' ? '' : 'hidden'}>
                <input type="month" id="swalPmMonth" class="fm-pm-ctrl" value="${esc(initMonth)}" ${curPeriod.type === 'month' ? '' : 'hidden'}>
                <select id="swalPmYear" class="fm-pm-ctrl" ${curPeriod.type === 'year' ? '' : 'hidden'}>${yearOptionsHtml}</select>
              </div>
            </div>

            <div class="fm-pm-grid">
              <div>
                <label class="fm-pm-lbl" for="swalPmStatus">Status Pesanan</label>
                <select id="swalPmStatus" class="fm-pm-ctrl">${statusOptionsHtml}</select>
              </div>
              <div>
                <label class="fm-pm-lbl" for="swalPmPay">Status Pembayaran</label>
                <select id="swalPmPay" class="fm-pm-ctrl">
                  <option value="" ${activePayFilter === '' ? 'selected' : ''}>Semua Pembayaran</option>
                  <option value="lunas" ${activePayFilter === 'lunas' ? 'selected' : ''}>Sudah Lunas</option>
                  <option value="belum" ${activePayFilter === 'belum' ? 'selected' : ''}>Belum Lunas</option>
                </select>
              </div>
            </div>

            <div class="fm-pm-preview" id="swalPmPreview"></div>

            <label class="fm-pm-check">
              <input type="checkbox" id="swalPmSync" checked>
              <span>Terapkan pilihan ini ke tampilan tabel halaman</span>
            </label>
          </div>
        `,
        didOpen: (popup) => {
          const typeEl = popup.querySelector('#swalPmType');
          const valWrap = popup.querySelector('#swalPmValWrap');
          const valLbl = popup.querySelector('#swalPmValLbl');
          const dayEl = popup.querySelector('#swalPmDay');
          const weekEl = popup.querySelector('#swalPmWeek');
          const monthEl = popup.querySelector('#swalPmMonth');
          const yearEl = popup.querySelector('#swalPmYear');
          const statusEl = popup.querySelector('#swalPmStatus');
          const payEl = popup.querySelector('#swalPmPay');
          const previewEl = popup.querySelector('#swalPmPreview');
          const confirmBtn = Swal.getConfirmButton();

          const readModalState = () => {
            const pType = typeEl.value;
            let pVal = '';
            if (pType === 'day') pVal = dayEl.value;
            else if (pType === 'week') pVal = weekEl.value;
            else if (pType === 'month') pVal = monthEl.value;
            else if (pType === 'year') pVal = yearEl.value;

            return {
              periodType: pType,
              periodVal: pVal,
              statusFilter: statusEl.value,
              payFilter: payEl.value,
            };
          };

          const updateModalUi = () => {
            const st = readModalState();
            valWrap.hidden = st.periodType === 'all';
            dayEl.hidden = st.periodType !== 'day';
            weekEl.hidden = st.periodType !== 'week';
            monthEl.hidden = st.periodType !== 'month';
            yearEl.hidden = st.periodType !== 'year';

            const lblMap = { day: 'Pilih Tanggal', week: 'Pilih Minggu', month: 'Pilih Bulan', year: 'Pilih Tahun' };
            valLbl.textContent = lblMap[st.periodType] || 'Periode';

            const matchedList = filterRows({
              statusFilter: st.statusFilter,
              payFilter: st.payFilter,
              periodType: st.periodType,
              periodVal: st.periodVal,
              q: (searchIn ? searchIn.value : '').trim().toLowerCase(),
              sortBy: sortSel ? sortSel.value : 'default',
            });

            let sumRp = 0;
            matchedList.forEach((r) => { sumRp += parseFloat(r.dataset.total || '0'); });

            previewEl.innerHTML = `
              <span>Ditemukan: <b>${matchedList.length} pesanan</b></span>
              <span>Total: <b>${esc(formatRp(sumRp))}</b></span>
            `;

            if (confirmBtn) confirmBtn.disabled = matchedList.length === 0;
          };

          [typeEl, dayEl, weekEl, monthEl, yearEl, statusEl, payEl].forEach((el) => {
            el?.addEventListener('change', updateModalUi);
            el?.addEventListener('input', updateModalUi);
          });

          updateModalUi();
        },
        preConfirm: () => {
          const popup = Swal.getPopup();
          const pType = popup.querySelector('#swalPmType').value;
          let pVal = '';
          if (pType === 'day') pVal = popup.querySelector('#swalPmDay').value;
          else if (pType === 'week') pVal = popup.querySelector('#swalPmWeek').value;
          else if (pType === 'month') pVal = popup.querySelector('#swalPmMonth').value;
          else if (pType === 'year') pVal = popup.querySelector('#swalPmYear').value;

          const stFilter = popup.querySelector('#swalPmStatus').value;
          const pyFilter = popup.querySelector('#swalPmPay').value;
          const syncPage = popup.querySelector('#swalPmSync').checked;

          const matchedList = filterRows({
            statusFilter: stFilter,
            payFilter: pyFilter,
            periodType: pType,
            periodVal: pVal,
            q: (searchIn ? searchIn.value : '').trim().toLowerCase(),
            sortBy: sortSel ? sortSel.value : 'default',
          });

          if (!matchedList.length) {
            Swal.showValidationMessage('Tidak ada pesanan pada filter tersebut untuk dicetak.');
            return false;
          }

          chosenResult = { pType, pVal, stFilter, pyFilter, syncPage, matchedList };
          return true;
        },
      }).then((res) => {
        if (!res.isConfirmed || !chosenResult) return;

        const { pType, pVal, stFilter, pyFilter, syncPage, matchedList } = chosenResult;

        if (syncPage) {
          activeFilter = stFilter;
          activePayFilter = pyFilter;
          if (periodTypeSel) periodTypeSel.value = pType;
          if (pType === 'day' && periodDayIn) periodDayIn.value = pVal;
          if (pType === 'week' && periodWeekIn) periodWeekIn.value = pVal;
          if (pType === 'month' && periodMonthIn) periodMonthIn.value = pVal;
          if (pType === 'year' && periodYearSel) periodYearSel.value = pVal;
          currentPage = 1;
          render();
        }

        const periodLabel = describePeriod(pType, pVal);
        const statusTitle = getStatusTitle(stFilter);
        const payTitle = pyFilter === 'lunas' ? 'Sudah Lunas' : (pyFilter === 'belum' ? 'Belum Lunas' : '');
        const docTitle = `Laporan Pesanan - ${statusTitle} - ${periodLabel}`;

        executePrint(matchedList, docTitle, {
          periodLabel,
          statusTitle,
          payTitle,
        });
      });
    });
  }, true);

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      activeFilter = tab.dataset.filter ?? '';
      currentPage = 1;
      render();
    });
  });

  periodTypeSel?.addEventListener('change', () => {
    currentPage = 1;
    render();
  });

  [periodDayIn, periodWeekIn, periodMonthIn, periodYearSel].forEach((el) => {
    el?.addEventListener('change', () => {
      currentPage = 1;
      render();
    });
  });

  searchIn?.addEventListener('input', () => {
    currentPage = 1;
    render();
  });

  clearBtn?.addEventListener('click', () => {
    if (searchIn) searchIn.value = '';
    currentPage = 1;
    searchIn?.focus();
    render();
  });

  sortSel?.addEventListener('change', () => {
    currentPage = 1;
    render();
  });

  perPageSel?.addEventListener('change', () => {
    currentPage = 1;
    render();
  });

  function resetFilters() {
    if (searchIn) searchIn.value = '';
    if (sortSel) sortSel.value = 'default';
    if (periodTypeSel) periodTypeSel.value = 'all';
    activeFilter = '';
    activePayFilter = '';
    currentPage = 1;
    render();
  }

  resetBtn?.addEventListener('click', resetFilters);
  emptyResetBtn?.addEventListener('click', resetFilters);

  render();
});
</script>
@endsection