@extends('layouts.fitmeal')
@section('title', 'Laporan Keuangan')
@use('App\Support\Fmt')

@push('head')
<style>
  .lp-wrap, .lp-wrap *, .lp-wrap *::before, .lp-wrap *::after {
    box-sizing: border-box;
  }

  /* Token sama dengan halaman admin lain (lihat DESAIN.md) */
  .fp.lp-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --g-tint: #F1F8F2;
    --surface: #FFFFFF;
    --ink: #1E3322;
    --muted: #526856;
    --red: #B91C1C;
    --line: rgba(19, 98, 34, .13);
    --line-strong: rgba(19, 98, 34, .26);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    min-width: 0;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  .lp-wrap a:focus-visible,
  .lp-wrap button:focus-visible,
  .lp-wrap input:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  /* Dokumen cetak langsung disembunyikan di layar */
  .lp-direct-print {
    display: none;
  }

  /* ---------- Reveal ---------- */
  .lp-js .lp-reveal {
    opacity: 0;
    transform: translateY(18px);
    transition: opacity .55s var(--ease), transform .65s var(--ease);
    transition-delay: calc(var(--i, 0) * 60ms);
  }
  .lp-js .lp-reveal.is-in { opacity: 1; transform: none; }
  .lp-js .lp-reveal.is-done {
    transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .2s ease;
    transition-delay: 0s;
  }

  .lp-stack {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
    width: 100%;
  }

  /* ---------- Header Right ---------- */
  .lp-head-right { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .lp-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .72);
    border: 1px solid rgba(247, 189, 83, .75);
    font-size: 12.5px;
    font-weight: 800;
    color: #5C3B03;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
  }
  .lp-chip svg { color: var(--gold-deep); }

  .lp-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 40px;
    padding: 0 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 800;
    border: 0;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    white-space: nowrap;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease;
  }
  .lp-btn:hover { transform: translateY(-2px); }
  .lp-btn:active { transform: translateY(0) scale(.97); }
  .lp-btn.g {
    background: var(--g);
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }
  .lp-btn.g:hover { background: var(--g-deep); }
  .lp-btn.line {
    background: #FFFFFF;
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .2);
  }
  .lp-btn.line:hover { background: #F4FAF5; border-color: var(--g); }
  .lp-btn.line svg { transition: transform .3s var(--spring); }
  .lp-btn.line:hover svg { transform: rotate(-12deg) scale(1.1); }
  .lp-btn.sm { min-height: 36px; padding: 0 14px; font-size: 12px; }

  /* ---------- Periode & tanggal ---------- */
  .lp-controls {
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
  }

  .lp-tabs {
    position: relative;
    display: flex;
    align-items: center;
    gap: 2px;
    padding: 4px;
    border-radius: 15px;
    background: #E6F2E8;
    overflow-x: auto;
    scrollbar-width: none;
    max-width: 100%;
  }
  .lp-tabs::-webkit-scrollbar { display: none; }
  .lp-ind {
    position: absolute;
    top: 4px;
    bottom: 4px;
    left: 0;
    width: 0;
    border-radius: 11px;
    background: #FFFFFF;
    box-shadow: 0 2px 8px -2px rgba(7, 46, 16, .22);
    pointer-events: none;
  }
  .lp-ind.is-anim { transition: transform .4s var(--ease), width .4s var(--ease); }
  .lp-tab {
    position: relative;
    z-index: 1;
    padding: 8px 15px;
    border-radius: 11px;
    color: var(--muted);
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    text-decoration: none;
    transition: color .2s ease;
  }
  .lp-tab:hover { color: var(--g-ink); }
  .lp-tab.on { color: var(--g); font-weight: 800; }

  .lp-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin: 0;
  }
  .lp-wrap .lp-in {
    width: auto !important;
    min-height: 40px;
    padding: 0 12px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
    color: var(--ink);
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    transition: border-color .18s ease, box-shadow .2s ease;
  }
  .lp-wrap .lp-in.year { width: 120px !important; }
  .lp-wrap .lp-in:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
    outline: none;
  }
  .lp-hint { font-size: 12px; font-weight: 600; color: var(--muted); }

  /* ---------- Statistik ---------- */
  .lp-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 980px) { .lp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 520px) { .lp-stats { grid-template-columns: minmax(0, 1fr); } }

  .lp-s, .lp-card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
  }

  .lp-wrap:not(.lp-js) .lp-lift:hover,
  .lp-wrap.lp-js .lp-lift.is-done:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }

  .lp-spot::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .18), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .lp-spot:hover::before { opacity: 1; }

  .lp-s {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 20px;
    border-radius: 22px;
  }
  .lp-s-ic {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: #E8F4EA;
    color: var(--g);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform .4s var(--spring);
  }
  .lp-s:hover .lp-s-ic { transform: rotate(-8deg) scale(1.1); }
  .lp-s-body { min-width: 0; flex: 1; }
  .lp-s-l { font-size: 12.5px; font-weight: 700; color: var(--muted); margin-bottom: 3px; }
  .lp-s-v {
    font-size: clamp(19px, 2vw, 23px);
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
  }

  .lp-s.feat {
    color: #FFFFFF;
    border-color: transparent;
    background:
      radial-gradient(80% 100% at 100% 0%, rgba(94, 163, 97, .55), transparent 65%),
      #0B4A19;
    box-shadow: 0 20px 36px -20px rgba(11, 74, 25, .8);
  }
  .lp-s.feat::after {
    content: "";
    position: absolute;
    right: -50px;
    bottom: -60px;
    width: 200px;
    height: 200px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
  }
  .lp-s.feat .lp-s-ic { background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .16); color: var(--gold); }
  .lp-s.feat .lp-s-l { color: rgba(255, 255, 255, .78); }
  .lp-s.feat .lp-s-v { color: #FFFFFF; }
  .lp-s.feat::before { background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, .14), transparent 65%); }

  .lp-s.out .lp-s-ic { background: #FEE2E2; color: #991B1B; }
  .lp-s.out .lp-s-v { color: #991B1B; }

  .lp-s.gold { background: #FFFDF6; border-color: rgba(247, 189, 83, .7); }
  .lp-s.gold .lp-s-ic { background: rgba(247, 189, 83, .28); color: var(--gold-deep); }
  .lp-s.gold .lp-s-v { color: #5C3B03; }

  .lp-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 6px;
    padding: 3px 9px 3px 7px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g);
    font-size: 11.5px;
    font-weight: 800;
  }
  .lp-tag svg { width: 13px; height: 13px; }
  .lp-s.neg { background: #FEF2F2; border-color: #FECACA; }
  .lp-s.neg .lp-s-ic { background: #FEE2E2; color: #991B1B; }
  .lp-s.neg .lp-s-v { color: #991B1B; }
  .lp-s.neg .lp-tag { background: #FEE2E2; color: #991B1B; }

  /* ---------- Margin ---------- */
  .lp-note {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    padding: 16px 22px;
    border-radius: 22px;
    background: #FFFDF6;
    border: 1.5px solid rgba(247, 189, 83, .75);
    border-left: 5px solid var(--gold);
  }
  .lp-note-t { font-size: 13px; font-weight: 600; color: #5C3B03; line-height: 1.5; flex: 1 1 280px; }
  .lp-note-t b { font-size: 16px; font-weight: 800; font-variant-numeric: tabular-nums; }
  .lp-note-t small { display: block; margin-top: 2px; font-size: 12px; font-weight: 600; color: var(--gold-deep); }
  .lp-note-bar {
    flex: 1 1 200px;
    max-width: 320px;
    height: 10px;
    border-radius: 999px;
    background: rgba(247, 189, 83, .3);
    overflow: hidden;
  }
  .lp-note-bar i {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: var(--g);
    transform-origin: left center;
    transform: scaleX(var(--w, 0));
  }
  .lp-note.neg .lp-note-bar i { background: var(--red); }
  .lp-js .lp-note-bar i { transform: scaleX(0); transition: transform 1.1s var(--ease) .3s; }
  .lp-js .is-in .lp-note-bar i { transform: scaleX(var(--w, 0)); }

  /* ---------- Kartu ---------- */
  .lp-card { width: 100%; border-radius: 24px; padding: 20px 22px; }
  .lp-card-title {
    margin: 0 0 14px;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--g-ink);
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .lp-card-title svg { color: var(--g); }
  .lp-count {
    padding: 2px 9px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .lp-count.out { background: #FEE2E2; color: #991B1B; }

  .lp-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    align-items: start;
  }
  @media (max-width: 860px) { .lp-grid { grid-template-columns: minmax(0, 1fr); } }

  /* ---------- Baris transaksi ---------- */
  .lp-list { margin-top: 6px; }
  .lp-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 8px;
    border-bottom: 1px solid rgba(19, 98, 34, .08);
    border-radius: 12px;
    transition: background-color .18s ease, transform .25s var(--ease);
    animation: lpRow .45s var(--ease) backwards;
    animation-delay: calc(var(--r, 0) * 45ms);
  }
  .lp-wrap [data-fp-item][hidden] { display: none !important; }
  .lp-row:hover { background: #F4FAF5; transform: translateX(3px); }
  @keyframes lpRow {
    from { opacity: 0; transform: translateX(-12px); }
    to   { opacity: 1; transform: none; }
  }
  .lp-ic {
    width: 36px;
    height: 36px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #E8F4EA;
    color: var(--g);
  }
  .lp-ic.out { background: #FEE2E2; color: #991B1B; }
  .lp-main { flex: 1; min-width: 0; }
  .lp-t { font-size: 13.5px; font-weight: 800; color: var(--ink); overflow-wrap: anywhere; }
  .lp-s2 { display: block; margin-top: 2px; font-size: 12px; font-weight: 600; color: var(--muted); }
  .lp-amt {
    flex-shrink: 0;
    white-space: nowrap;
    font-size: 13.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    color: var(--g);
  }
  .lp-amt.out { color: var(--red); }

  .lp-wrap .fp-empty {
    border-radius: 20px;
    background: #F7FBF8;
    border: 1.5px dashed rgba(19, 98, 34, .22);
    padding: 32px 16px;
    color: var(--muted);
  }
  .lp-wrap .fp-empty b { color: var(--g-ink); font-weight: 800; }
  .lp-wrap [data-fp-pager] { margin-top: 14px; }

  /* ---------- Rekap kategori ---------- */
  .lp-rekap {
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1.5px dashed var(--line);
  }
  .lp-rekap-t { margin: 0 0 12px; font-size: 14px; font-weight: 800; color: var(--g-ink); }
  .lp-rekap-list { display: grid; gap: 13px; }
  .lp-rekap-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 6px;
  }
  .lp-rekap-n { font-size: 13px; font-weight: 700; color: var(--ink); overflow-wrap: anywhere; }
  .lp-rekap-v { flex-shrink: 0; font-size: 13px; font-weight: 800; color: var(--ink); font-variant-numeric: tabular-nums; }
  .lp-rekap-v small { font-size: 11.5px; font-weight: 700; color: var(--muted); margin-left: 6px; }
  .lp-bar { height: 8px; border-radius: 999px; background: rgba(247, 189, 83, .25); overflow: hidden; }
  .lp-bar i {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: var(--gold);
    transform-origin: left center;
    transform: scaleX(var(--w, 0));
  }
  .lp-js .lp-bar i { transform: scaleX(0); transition: transform 1.1s var(--ease) calc(.25s + var(--k, 0) * 70ms); }
  .lp-js .is-in .lp-bar i { transform: scaleX(var(--w, 0)); }

  @media (max-width: 768px) {
    .lp-btn, .lp-btn.sm, .lp-wrap .lp-in { min-height: 44px; }
    .lp-form { width: 100%; }
    .lp-controls { padding: 10px; }
    .lp-tabs { width: 100%; }
  }

  @media (prefers-reduced-motion: reduce) {
    .lp-wrap *, .lp-wrap *::before, .lp-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  /* Bila pengguna menekan Ctrl+P langsung di browser, sembunyikan tampilan UI dan cetak dokumen resmi */
  @media print {
    @page { size: A4 portrait; margin: 14mm 12mm; }
    html, body { background: #FFFFFF !important; margin: 0 !important; padding: 0 !important; }
    header, nav, aside, footer, .fp-sidebar, .fp-topbar, .lp-screen-view { display: none !important; }
    .fp.lp-wrap { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
    .lp-direct-print {
      display: block !important;
      font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
      color: #1E3322;
      font-size: 11px;
      line-height: 1.45;
    }
    .lp-direct-print .ph { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; padding-bottom: 10px; border-bottom: 2.5px solid #136222; margin-bottom: 14px; }
    .lp-direct-print .brand { font-size: 12px; font-weight: 800; color: #136222; margin-bottom: 2px; }
    .lp-direct-print h1 { margin: 0; font-size: 22px; font-weight: 800; color: #072E10; }
    .lp-direct-print .per { margin-top: 3px; font-size: 11.5px; font-weight: 700; color: #526856; }
    .lp-direct-print .meta { font-size: 10px; color: #526856; text-align: right; line-height: 1.5; }
    .lp-direct-print h2 { margin: 16px 0 6px; font-size: 12.5px; font-weight: 800; color: #072E10; break-after: avoid; }
    .lp-direct-print table { width: 100%; border-collapse: collapse; font-size: 10.5px; margin-bottom: 6px; }
    .lp-direct-print thead { display: table-header-group; }
    .lp-direct-print th { background: #E6F2E8; color: #072E10; font-weight: 800; text-align: left; padding: 6px 8px; border-top: 1px solid #136222; border-bottom: 1.5px solid #136222; }
    .lp-direct-print td { padding: 5px 8px; border-bottom: 1px solid #DDE8DF; vertical-align: top; }
    .lp-direct-print tr { break-inside: avoid; }
    .lp-direct-print .r { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .lp-direct-print .c { text-align: center; }
    .lp-direct-print .neg { color: #B91C1C; font-weight: 800; }
    .lp-direct-print .pos { color: #136222; font-weight: 800; }
    .lp-direct-print td.empty { text-align: center; color: #526856; padding: 12px; }
    .lp-direct-print tfoot td { font-weight: 800; border-top: 1.5px solid #136222; border-bottom: 1.5px solid #136222; background: #F1F8F2; }
    .lp-direct-print .sign-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-top: 26px; break-inside: avoid; }
    .lp-direct-print .sign-box { text-align: center; font-size: 10.5px; color: #1E3322; }
    .lp-direct-print .sign-space { height: 54px; }
    .lp-direct-print .sign-name { font-weight: 800; text-decoration: underline; }
    .lp-direct-print .pf { margin-top: 18px; padding-top: 8px; border-top: 1px solid #C5D8C8; font-size: 9.5px; color: #526856; text-align: center; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
    $toFloat = static function ($val): float {
        if (is_object($val)) {
            $val = $val->nominal_diskon ?? $val->nominal ?? $val->nilai ?? 0;
        }
        return is_numeric($val) ? (float) $val : 0.0;
    };

    $kasNegatif = $kas < 0;
    $sumKat = (float) collect($perKategori)->sum();
    $maxKat = max(1, (float) (collect($perKategori)->max() ?? 1));
    $namaUsaha = config('fitmeal.nama') ?: 'FitMeal Daily';
    $periodeList = ['harian' => 'Per Hari', 'mingguan' => 'Per Minggu', 'bulanan' => 'Per Bulan', 'tahunan' => 'Per Tahun'];
    $showMargin = ($periode === 'bulanan' || $periode === 'tahunan') && $margin !== null;

    $labelCols = collect($labels ?? [])->values();
    $masukCols = collect($serieMasuk ?? [])->values();
    $keluarCols = collect($serieKeluar ?? [])->values();
    $keluarCountByKat = $keluar->groupBy(fn ($item) => $item->kategori->nama ?? '-')->map->count();
    $pencetak = auth()->user()->name ?? 'Admin';
    $nomorDokumen = 'LAP-' . strtoupper($periode) . '-' . now()->format('Ymd');
@endphp

<div class="fp lp-wrap" id="laporanApp" data-periode="{{ $periode }}">
    {{-- TAMPILAN LAYAR (INTERAKTIF) --}}
    <div class="lp-screen-view">
        <div class="fp-head fp-rise">
            <div><h1 class="fp-title">Laporan Keuangan</h1></div>
            <div class="lp-head-right">
                <span class="lp-chip"><x-fp-i name="calendar" :size="14" /> {{ $judul }}</span>
                <button type="button" class="lp-btn g" id="lpPrintBtn">
                    <x-fp-i name="printer" :size="16" /> Cetak / Simpan PDF
                </button>
            </div>
        </div>

        <div class="lp-controls lp-reveal" style="--i:1">
            <nav class="lp-tabs" id="lpTabs" aria-label="Periode">
                <span class="lp-ind" id="lpInd" aria-hidden="true"></span>
                @foreach($periodeList as $k => $label)
                    <a href="{{ route('admin.laporan', ['periode' => $k]) }}" class="lp-tab {{ $periode === $k ? 'on' : '' }}" data-k="{{ $k }}" @if($periode === $k) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            <form method="GET" class="lp-form">
                <input type="hidden" name="periode" value="{{ $periode }}">
                @if($periode === 'harian' || $periode === 'mingguan')
                    <input type="date" name="tanggal" value="{{ $tanggal }}" class="lp-in" aria-label="Tanggal">
                @elseif($periode === 'bulanan')
                    <input type="month" name="bulan" value="{{ $bulan }}" class="lp-in" aria-label="Bulan">
                @else
                    <input type="number" name="tahun" value="{{ $tahun }}" min="2000" max="2100" class="lp-in year" aria-label="Tahun">
                @endif
                <button type="submit" class="lp-btn line">Tampilkan</button>
            </form>
        </div>
        @if($periode === 'mingguan')
            <p class="lp-hint" style="margin:-8px 4px 16px">Pilih tanggal mana pun di minggu target (Senin sampai Minggu).</p>
        @endif

        <div class="lp-stack">
            <section class="lp-stats" aria-label="Ringkasan keuangan">
                <div class="lp-s feat lp-spot lp-lift lp-reveal" style="--i:1">
                    <span class="lp-s-ic"><x-fp-i name="wallet" :size="22" /></span>
                    <div class="lp-s-body">
                        <div class="lp-s-l">Pemasukan diterima</div>
                        <div class="lp-s-v"><span data-count="{{ abs($toFloat($totalMasuk)) }}">{{ Fmt::rp($totalMasuk) }}</span></div>
                    </div>
                </div>
                <div class="lp-s out lp-spot lp-lift lp-reveal" style="--i:2">
                    <span class="lp-s-ic"><x-fp-i name="receipt" :size="22" /></span>
                    <div class="lp-s-body">
                        <div class="lp-s-l">Pengeluaran</div>
                        <div class="lp-s-v"><span data-count="{{ abs($toFloat($totalKeluar)) }}">{{ Fmt::rp($totalKeluar) }}</span></div>
                    </div>
                </div>
                <div class="lp-s {{ $kasNegatif ? 'neg' : '' }} lp-spot lp-lift lp-reveal" style="--i:3">
                    <span class="lp-s-ic"><x-fp-i name="chart" :size="22" /></span>
                    <div class="lp-s-body">
                        <div class="lp-s-l">Arus kas bersih</div>
                        <div class="lp-s-v"><span data-count="{{ abs($toFloat($kas)) }}">{{ Fmt::rp($kas) }}</span></div>
                        <span class="lp-tag">
                            @if($kasNegatif)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7l10 10M17 9v8H9"/></svg> Defisit
                            @elseif($kas > 0)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg> Surplus
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/></svg> Impas
                            @endif
                        </span>
                    </div>
                </div>
                <div class="lp-s gold lp-spot lp-lift lp-reveal" style="--i:4">
                    <span class="lp-s-ic"><x-fp-i name="tag" :size="22" /></span>
                    <div class="lp-s-body">
                        <div class="lp-s-l">Total diskon</div>
                        <div class="lp-s-v"><span data-count="{{ abs($toFloat($totalDiskon)) }}">{{ Fmt::rp($totalDiskon) }}</span></div>
                    </div>
                </div>
            </section>

            @if($showMargin)
                @php $mg = max(0, min(100, $toFloat($margin))); @endphp
                <div class="lp-note {{ $margin < 0 ? 'neg' : '' }} lp-reveal" style="--i:1">
                    <div class="lp-note-t">
                        Margin bersih periode ini: <b>{{ number_format($toFloat($margin), 1, ',', '.') }}%</b>
                        <small>Arus kas bersih dibagi pemasukan lunas.</small>
                    </div>
                    <div class="lp-note-bar" role="img" aria-label="Margin bersih {{ number_format($toFloat($margin), 1, ',', '.') }} persen"><i style="--w:{{ round($mg / 100, 3) }}"></i></div>
                </div>
            @endif

            <section class="lp-card lp-reveal" style="--i:1" id="lpChartCard">
                <h2 class="lp-card-title"><x-fp-i name="chart" :size="20" /> Perbandingan arus kas</h2>
                @include('partials.fp-chart', ['id' => 'grafik', 'labels' => $labels, 'a' => $serieMasuk, 'b' => $serieKeluar, 'namaA' => 'Pemasukan', 'namaB' => 'Pengeluaran'])
            </section>

            <div class="lp-grid">
                <section data-fp-scope data-per-page="8" class="lp-card lp-reveal" style="--i:1">
                    <h2 class="lp-card-title">
                        <x-fp-i name="wallet" :size="20" /> Pemasukan
                        <span class="lp-count">{{ $masuk->count() }}</span>
                    </h2>
                    @include('partials.fp-toolbar', ['placeholder' => 'Cari pemasukan...'])
                    <div class="lp-list" data-fp-items>
                        @foreach($masuk as $p)
                            <div class="lp-row" data-fp-item data-no-detail style="--r:{{ $loop->index % 8 }}">
                                <span class="lp-ic" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 7L7 17M7 9v8h8"/></svg>
                                </span>
                                <div class="lp-main">
                                    <div class="lp-t">{{ $p->pesanan->kode_pesanan ?? '-' }} · {{ $p->pesanan->user->name ?? '-' }}</div>
                                    <span class="lp-s2">{{ $p->paid_at?->format('d/m/Y H:i') }} · {{ $p->metode_label }}</span>
                                </div>
                                <div class="lp-amt">{{ Fmt::rp($p->nominal) }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="fp-empty" data-fp-empty @if($masuk->isNotEmpty()) hidden @endif>
                        <b>Tidak ada pemasukan</b>
                        <span>pada periode atau pencarian ini.</span>
                        <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
                    </div>
                    <nav data-fp-pager aria-label="Navigasi halaman"></nav>
                </section>

                <section data-fp-scope data-per-page="8" class="lp-card lp-reveal" style="--i:2">
                    <h2 class="lp-card-title">
                        <x-fp-i name="receipt" :size="20" /> Pengeluaran
                        <span class="lp-count out">{{ $keluar->count() }}</span>
                    </h2>
                    @include('partials.fp-toolbar', ['placeholder' => 'Cari pengeluaran...'])
                    <div class="lp-list" data-fp-items>
                        @foreach($keluar as $k)
                            <div class="lp-row" data-fp-item data-no-detail style="--r:{{ $loop->index % 8 }}">
                                <span class="lp-ic out" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M9 7h8v8"/></svg>
                                </span>
                                <div class="lp-main">
                                    <div class="lp-t">{{ $k->nama_biaya }}</div>
                                    <span class="lp-s2">{{ Fmt::tgl($k->tanggal, 'd/m/Y') }} · {{ $k->kategori->nama ?? '-' }}</span>
                                </div>
                                <div class="lp-amt out">{{ Fmt::rp($k->nominal) }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="fp-empty" data-fp-empty @if($keluar->isNotEmpty()) hidden @endif>
                        <b>Tidak ada pengeluaran</b>
                        <span>pada periode atau pencarian ini.</span>
                        <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
                    </div>
                    <nav data-fp-pager aria-label="Navigasi halaman"></nav>

                    @if($perKategori->isNotEmpty())
                        <div class="lp-rekap">
                            <h3 class="lp-rekap-t">Rekap per kategori biaya</h3>
                            <div class="lp-rekap-list">
                                @foreach($perKategori as $nama => $jml)
                                    <div>
                                        <div class="lp-rekap-top">
                                            <span class="lp-rekap-n">{{ $nama }}</span>
                                            <span class="lp-rekap-v">{{ Fmt::rp($jml) }}@if($sumKat > 0)<small>{{ number_format($jml / $sumKat * 100, 0) }}%</small>@endif</span>
                                        </div>
                                        <div class="lp-bar"><i style="--w:{{ round($jml / $maxKat, 3) }};--k:{{ $loop->index }}"></i></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>

    {{-- DOKUMEN CETAK RESMI BERBASIS DATA (DIPAKAI TOMBOL PDF MAUPUN CTRL+P) --}}
    <div class="lp-direct-print" id="lpDirectPrint"></div>
</div>

<template id="lpPrintTpl">
    <header class="ph">
        <div>
            <div class="brand">{{ $namaUsaha }}</div>
            <h1>Laporan Keuangan</h1>
            <div class="per">Kategori Periode: {{ $periodeList[$periode] ?? ucfirst($periode) }} &middot; {{ $judul }}</div>
        </div>
        <div class="meta">
            <div>No. Dokumen: <b>{{ $nomorDokumen }}</b></div>
            <div>Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            <div>Oleh: {{ $pencetak }}</div>
        </div>
    </header>

    <h2>I. Ikhtisar Arus Kas &amp; Kinerja Keuangan</h2>
    <table>
        <thead>
            <tr>
                <th>Komponen Keuangan</th>
                <th class="r">Jumlah Transaksi</th>
                <th class="r">Total Nominal</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>Pemasukan Diterima (Lunas)</b></td>
                <td class="r">{{ $masuk->count() }} transaksi</td>
                <td class="r pos">{{ Fmt::rp($totalMasuk) }}</td>
                <td>Pembayaran pesanan masuk pada periode ini</td>
            </tr>
            <tr>
                <td>Total Potongan / Diskon Promo</td>
                <td class="r">-</td>
                <td class="r">{{ Fmt::rp($totalDiskon) }}</td>
                <td>Akumulasi diskon promo yang digunakan pelanggan</td>
            </tr>
            <tr>
                <td><b>Pengeluaran Operasional</b></td>
                <td class="r">{{ $keluar->count() }} catatan</td>
                <td class="r neg">{{ Fmt::rp($totalKeluar) }}</td>
                <td>Seluruh biaya bahan, dapur, dan operasional</td>
            </tr>
            @if($showMargin)
                <tr>
                    <td>Margin Bersih Periode Ini</td>
                    <td class="r">-</td>
                    <td class="r {{ $margin < 0 ? 'neg' : 'pos' }}">{{ number_format($toFloat($margin), 1, ',', '.') }}%</td>
                    <td>Arus kas bersih dibagi pemasukan diterima</td>
                </tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Arus Kas Bersih ({{ $kasNegatif ? 'Defisit' : ($kas > 0 ? 'Surplus' : 'Impas') }})</td>
                <td class="r {{ $kasNegatif ? 'neg' : 'pos' }}">{{ Fmt::rp($kas) }}</td>
                <td>Selisih pemasukan diterima dikurangi pengeluaran</td>
            </tr>
        </tfoot>
    </table>

    @if($labelCols->isNotEmpty())
        <h2>II. Rekapitulasi Arus Kas per Sub-Periode</h2>
        <table>
            <thead>
                <tr>
                    <th class="c" style="width:36px">No</th>
                    <th>Sub-Periode</th>
                    <th class="r">Pemasukan</th>
                    <th class="r">Pengeluaran</th>
                    <th class="r">Selisih Bersih</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $sumSubMasuk = 0;
                    $sumSubKeluar = 0;
                @endphp
                @foreach($labelCols as $idx => $lbl)
                    @php
                        $vMasuk = $toFloat($masukCols[$idx] ?? 0);
                        $vKeluar = $toFloat($keluarCols[$idx] ?? 0);
                        $vNet = $vMasuk - $vKeluar;
                        $sumSubMasuk += $vMasuk;
                        $sumSubKeluar += $vKeluar;
                    @endphp
                    <tr>
                        <td class="c">{{ $idx + 1 }}</td>
                        <td>{{ $lbl }}</td>
                        <td class="r">{{ Fmt::rp($vMasuk) }}</td>
                        <td class="r">{{ Fmt::rp($vKeluar) }}</td>
                        <td class="r {{ $vNet < 0 ? 'neg' : ($vNet > 0 ? 'pos' : '') }}">{{ Fmt::rp($vNet) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                @php $sumSubNet = $sumSubMasuk - $sumSubKeluar; @endphp
                <tr>
                    <td colspan="2">Total Rekap Sub-Periode</td>
                    <td class="r">{{ Fmt::rp($sumSubMasuk) }}</td>
                    <td class="r">{{ Fmt::rp($sumSubKeluar) }}</td>
                    <td class="r {{ $sumSubNet < 0 ? 'neg' : 'pos' }}">{{ Fmt::rp($sumSubNet) }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <h2>III. Rincian Transaksi Pemasukan ({{ $masuk->count() }} Transaksi)</h2>
    <table>
        <thead>
            <tr>
                <th class="c" style="width:36px">No</th>
                <th>Waktu Bayar</th>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Metode Pembayaran</th>
                <th class="r">Diskon</th>
                <th class="r">Nominal Diterima</th>
            </tr>
        </thead>
        <tbody>
            @forelse($masuk as $p)
                @php
                    $rawDisc = $p->pesanan->nominal_diskon ?? $p->pesanan->diskon ?? 0;
                    $discPesanan = $toFloat($rawDisc);
                @endphp
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ $p->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td><b>{{ $p->pesanan->kode_pesanan ?? '-' }}</b></td>
                    <td>{{ $p->pesanan->user->name ?? '-' }}</td>
                    <td>{{ $p->metode_label }}</td>
                    <td class="r">{{ $discPesanan > 0 ? Fmt::rp($discPesanan) : '-' }}</td>
                    <td class="r pos">{{ Fmt::rp($p->nominal) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Tidak ada transaksi pemasukan pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">Total Pemasukan Diterima ({{ $masuk->count() }} transaksi)</td>
                <td class="r">{{ Fmt::rp($totalDiskon) }}</td>
                <td class="r pos">{{ Fmt::rp($totalMasuk) }}</td>
            </tr>
        </tfoot>
    </table>

    <h2>IV. Rincian Transaksi Pengeluaran ({{ $keluar->count() }} Catatan)</h2>
    <table>
        <thead>
            <tr>
                <th class="c" style="width:36px">No</th>
                <th>Tanggal</th>
                <th>Nama / Keterangan Biaya</th>
                <th>Kategori Biaya</th>
                <th class="r">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($keluar as $k)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>{{ Fmt::tgl($k->tanggal, 'd/m/Y') }}</td>
                    <td>{{ $k->nama_biaya }}</td>
                    <td>{{ $k->kategori->nama ?? '-' }}</td>
                    <td class="r neg">{{ Fmt::rp($k->nominal) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Tidak ada catatan pengeluaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total Pengeluaran Operasional ({{ $keluar->count() }} catatan)</td>
                <td class="r neg">{{ Fmt::rp($totalKeluar) }}</td>
            </tr>
        </tfoot>
    </table>

    @if($perKategori->isNotEmpty())
        <h2>V. Rekapitulasi Pengeluaran per Kategori Biaya</h2>
        <table>
            <thead>
                <tr>
                    <th class="c" style="width:36px">No</th>
                    <th>Kategori Biaya</th>
                    <th class="r">Jumlah Catatan</th>
                    <th class="r">Porsi (%)</th>
                    <th class="r">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perKategori as $nama => $jml)
                    <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td>{{ $nama }}</td>
                        <td class="r">{{ $keluarCountByKat[$nama] ?? 0 }}</td>
                        <td class="r">{{ $sumKat > 0 ? number_format($jml / $sumKat * 100, 1, ',', '.') . '%' : '0%' }}</td>
                        <td class="r">{{ Fmt::rp($jml) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">Total Keseluruhan Kategori</td>
                    <td class="r">{{ $keluar->count() }}</td>
                    <td class="r">100,0%</td>
                    <td class="r">{{ Fmt::rp($sumKat) }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <div class="sign-grid">
        <div class="sign-box">
            <div>Dibuat oleh,</div>
            <div>Admin Keuangan {{ $namaUsaha }}</div>
            <div class="sign-space"></div>
            <div class="sign-name">{{ $pencetak }}</div>
        </div>
        <div class="sign-box">
            <div>Mengetahui / Menyetujui,</div>
            <div>Pimpinan {{ $namaUsaha }}</div>
            <div class="sign-space"></div>
            <div class="sign-name">( ........................................ )</div>
        </div>
    </div>

    <footer class="pf">{{ $namaUsaha }} &middot; Dokumen Laporan Keuangan Resmi ({{ $nomorDokumen }}) &middot; Periode: {{ $judul }}</footer>
</template>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('laporanApp');
  if (!wrap) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Indikator tab periode (geser dari tab sebelumnya) ---------- */
  const tabs = Array.from(wrap.querySelectorAll('#lpTabs .lp-tab'));
  const ind = document.getElementById('lpInd');
  const keys = tabs.map((t) => t.dataset.k);
  const cur = tabs.find((t) => t.classList.contains('on'));
  function place(tab) {
    if (!ind || !tab) return;
    ind.style.width = tab.offsetWidth + 'px';
    ind.style.transform = 'translateX(' + tab.offsetLeft + 'px)';
  }
  if (cur && ind) {
    let prevKey = null;
    try { prevKey = sessionStorage.getItem('lpPeriode'); } catch (e) {}
    const prev = tabs[keys.indexOf(prevKey)];
    if (prev && prev !== cur && !reduceMotion) {
      place(prev);
      void ind.offsetWidth;
      requestAnimationFrame(() => {
        ind.classList.add('is-anim');
        place(cur);
      });
    } else {
      place(cur);
      requestAnimationFrame(() => ind.classList.add('is-anim'));
    }
    try { sessionStorage.setItem('lpPeriode', cur.dataset.k); } catch (e) {}
    window.addEventListener('resize', () => place(tabs.find((t) => t.classList.contains('on'))));
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => place(cur));
  }
  tabs.forEach((t) => t.addEventListener('click', () => {
    try { sessionStorage.setItem('lpPeriode', cur ? cur.dataset.k : t.dataset.k); } catch (e) {}
  }));

  /* ---------- Animasi masuk, hitung naik, sorot kursor ---------- */
  const nf = new Intl.NumberFormat('id-ID');
  const easeOut = (t) => 1 - Math.pow(1 - t, 3);

  function countUp(el) {
    const orig = el.textContent.trim();
    const m = orig.match(/\d[\d.,]*/);
    const target = parseFloat(el.dataset.count);
    if (!m || !isFinite(target) || target === 0) return;
    const pre = orig.slice(0, m.index);
    const suf = orig.slice(m.index + m[0].length);
    const t0 = performance.now();
    el.textContent = pre + '0' + suf;
    (function frame(now) {
      const t = Math.min(1, (now - t0) / 1100);
      el.textContent = pre + nf.format(Math.round(target * easeOut(t))) + suf;
      if (t < 1) requestAnimationFrame(frame);
      else el.textContent = orig;
    })(t0);
  }

  if (!reduceMotion) {
    wrap.classList.add('lp-js');
    const show = (el) => {
      el.classList.add('is-in');
      el.querySelectorAll('[data-count]').forEach(countUp);
      setTimeout(() => el.classList.add('is-done'), 1200);
    };
    const els = wrap.querySelectorAll('.lp-reveal');
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
          if (!en.isIntersecting) return;
          show(en.target);
          io.unobserve(en.target);
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
      els.forEach((el) => io.observe(el));
    } else {
      els.forEach(show);
    }

    if (window.matchMedia('(hover: hover)').matches) {
      wrap.querySelectorAll('.lp-spot').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
          const r = el.getBoundingClientRect();
          el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
          el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
      });
    }
  }

  /* ---------- Isi kontainer cadangan Ctrl+P dari template dokumen resmi ---------- */
  const tpl = document.getElementById('lpPrintTpl');
  const directPrint = document.getElementById('lpDirectPrint');
  if (tpl && directPrint) {
    directPrint.innerHTML = tpl.innerHTML;
  }

  /* ---------- Cetak / Simpan PDF (Dokumen Resmi Berbasis Data Penuh) ---------- */
  const PRINT_CSS = `
    @page { size: A4 portrait; margin: 14mm 12mm; }
    :root { --g:#136222; --g-deep:#0B4A19; --g-ink:#072E10; --gold:#F7BD53; --ink:#1E3322; --muted:#526856; --red:#B91C1C; --line:rgba(19,98,34,.25); }
    * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    html, body { margin: 0; padding: 0; background: #FFFFFF; }
    body { font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif; color: var(--ink); font-size: 11px; line-height: 1.45; }
    .ph { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; padding-bottom: 10px; border-bottom: 2.5px solid var(--g); margin-bottom: 14px; }
    .brand { font-size: 12px; font-weight: 800; color: var(--g); margin-bottom: 2px; }
    h1 { margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -.02em; color: var(--g-ink); }
    .per { margin-top: 3px; font-size: 11.5px; font-weight: 700; color: var(--muted); }
    .meta { font-size: 10px; color: var(--muted); text-align: right; line-height: 1.5; white-space: nowrap; }
    h2 { margin: 16px 0 6px; font-size: 12.5px; font-weight: 800; color: var(--g-ink); break-after: avoid; }
    table { width: 100%; border-collapse: collapse; font-size: 10.5px; margin-bottom: 6px; }
    thead { display: table-header-group; }
    th { background: #E6F2E8; color: var(--g-ink); font-weight: 800; text-align: left; padding: 6px 8px; border-top: 1px solid #136222; border-bottom: 1.5px solid #136222; }
    td { padding: 5px 8px; border-bottom: 1px solid #DDE8DF; vertical-align: top; }
    tr { break-inside: avoid; }
    .r { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .c { text-align: center; }
    .neg { color: var(--red); font-weight: 800; }
    .pos { color: var(--g); font-weight: 800; }
    td.empty { text-align: center; color: var(--muted); padding: 12px; }
    tfoot td { font-weight: 800; border-top: 1.5px solid #136222; border-bottom: 1.5px solid #136222; background: #F1F8F2; }
    .sign-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-top: 26px; break-inside: avoid; }
    .sign-box { text-align: center; font-size: 10.5px; color: var(--ink); }
    .sign-space { height: 54px; }
    .sign-name { font-weight: 800; text-decoration: underline; }
    .pf { margin-top: 18px; padding-top: 8px; border-top: 1px solid var(--line); font-size: 9.5px; color: var(--muted); text-align: center; }
  `;

  const printBtn = document.getElementById('lpPrintBtn');
  printBtn?.addEventListener('click', () => {
    if (!tpl) return;

    const title = 'Laporan-Keuangan-' + (wrap.dataset.periode || 'periode') + '-' + document.title.split('|')[0].trim();
    const html = '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>' +
      title.replace(/</g, '') +
      '</title><style>' + PRINT_CSS + '</style></head><body>' +
      tpl.innerHTML +
      '</body></html>';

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
  });
});
</script>
@endsection
