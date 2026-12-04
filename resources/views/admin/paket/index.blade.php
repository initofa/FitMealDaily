@extends('layouts.fitmeal')
@section('title', 'Paket Katering')
@use('App\Support\Fmt')

@push('head')
<style>
  /* Sembunyikan search & dropdown Tampil bawaan dari x-admin.index-page (sudah ada di bar bawah) */
  #paketPage .fp-toolbar,
  #paketPage .fp-searchbar,
  #paketPage .fp-filterbar,
  #paketPage .fp-controls,
  #paketPage .fp-search,
  #paketPage .fp-perpage,
  #paketPage [data-fp-toolbar] {
    display: none !important;
  }

  .fm-pkt,
  .fm-pkt *,
  .fm-pkt *::before,
  .fm-pkt *::after {
    box-sizing: border-box;
  }

  .fm-pkt {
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

  .fm-pkt a:focus-visible,
  .fm-pkt button:focus-visible,
  .fm-pkt input:focus-visible,
  .fm-pkt select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  @keyframes fmPktRise {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
  }
  .fm-pkt-in {
    animation: fmPktRise .6s var(--ease) both;
    animation-delay: calc(var(--d, 0) * 70ms);
  }

  @media (prefers-reduced-motion: reduce) {
    .fm-pkt *, .fm-pkt *::before, .fm-pkt *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  .fm-pkt-btn {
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
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, color .18s ease;
  }
  .fm-pkt-btn:hover { transform: translateY(-2px); }
  .fm-pkt-btn:active { transform: translateY(0) scale(.97); }
  .fm-pkt-btn.is-outline {
    background: #FFFFFF;
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .2);
  }
  .fm-pkt-btn.is-outline:hover { background: #F4FAF5; border-color: var(--g); }

  /* ---------- Filter & Pencarian ---------- */
  .fm-pkt-controls {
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

  .fm-pkt-tabs {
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
  .fm-pkt-tabs::-webkit-scrollbar { display: none; }

  /* Latar hijau yang bergeser ke filter aktif */
  .fm-pkt-ind {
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

  .fm-pkt-tab {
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
  .fm-pkt-tab:nth-of-type(5n+2) { --dot: var(--yellow); }
  .fm-pkt-tab:nth-of-type(5n+3) { --dot: #2F80B5; }
  .fm-pkt-tab:nth-of-type(5n+4) { --dot: #7A5BC0; }
  .fm-pkt-tab:nth-of-type(5n+5) { --dot: #C0392B; }
  .fm-pkt-tab:nth-of-type(5n+6) { --dot: var(--g); }

  .fm-pkt-tab > span:first-child {
    display: inline-flex;
    align-items: center;
    gap: 7px;
  }
  .fm-pkt-tab > span:first-child::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--dot);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .07);
    transition: transform .3s var(--spring);
  }
  .fm-pkt-tab:hover { color: var(--g-ink); border-color: var(--line-strong); transform: translateY(-2px); }
  .fm-pkt-tab:hover > span:first-child::before { transform: scale(1.25); }
  .fm-pkt-tab:active { transform: scale(.97); }
  .fm-pkt-tab.is-active {
    background: transparent;
    border-color: transparent;
    color: #FFFFFF;
    font-weight: 800;
  }
  .fm-pkt-tab.is-active > span:first-child::before { box-shadow: 0 0 0 3px rgba(255, 255, 255, .18); }
  .fm-pkt-tab[data-filter="all"].is-active { --dot: var(--yellow); }

  .fm-pkt-tab-cnt {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
    color: var(--g-ink);
    font-variant-numeric: tabular-nums;
    transition: color .25s ease;
  }
  .fm-pkt-tab.is-active .fm-pkt-tab-cnt { color: var(--yellow); }

  .fm-pkt-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 100%;
    justify-content: flex-end;
  }

  .fm-pkt-search-wrap {
    position: relative;
    margin-right: auto;
    flex: 1 1 230px;
    max-width: 320px;
    min-width: 0;
    display: flex;
    align-items: center;
  }
  .fm-pkt-search-ic {
    position: absolute;
    left: 13px;
    color: var(--muted);
    pointer-events: none;
    display: inline-flex;
  }
  .fm-pkt-search {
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
  .fm-pkt-search::placeholder { color: #7D9181; font-weight: 500; }
  .fm-pkt-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }
  .fm-pkt-kbd {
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
  .fm-pkt-search:focus ~ .fm-pkt-kbd,
  .fm-pkt-search:not(:placeholder-shown) ~ .fm-pkt-kbd { display: none; }

  .fm-pkt-clear {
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
  .fm-pkt-clear:hover { background: var(--g); color: #FFFFFF; }

  .fm-pkt-field {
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
  .fm-pkt-field:hover { border-color: var(--line-strong); }
  .fm-pkt-select {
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

  .fm-pkt-reset {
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
  .fm-pkt-reset:hover { background: #F4FAF5; border-color: var(--g); transform: translateY(-2px); }

  /* ---------- Grid Kartu ---------- */
  .fm-pkt-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
  }
  @media (max-width: 1020px) {
    .fm-pkt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  }
  @media (max-width: 620px) {
    .fm-pkt-grid { grid-template-columns: minmax(0, 1fr); }
  }

  .fm-pkt-card {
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
    animation: fmPktCard .55s var(--ease) backwards;
    animation-delay: calc(var(--r, 0) * 55ms);
  }
  @keyframes fmPktCard {
    from { opacity: 0; transform: translateY(18px) scale(.985); }
    to   { opacity: 1; transform: none; }
  }
  .fm-pkt-card::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .18), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .fm-pkt-card:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }
  .fm-pkt-card:hover::before { opacity: 1; }

  .fm-pkt-media {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    background: var(--g-tint);
    overflow: hidden;
    cursor: pointer;
  }
  .fm-pkt-card-img {
    width: 100%;
    height: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    display: block;
    transition: transform .6s var(--ease);
  }
  .fm-pkt-card:hover .fm-pkt-card-img { transform: scale(1.06); }

  .fm-pkt-fallback {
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

  .fm-pkt-overlay-pills {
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
  .fm-pkt-pill {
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
  .fm-pkt-pill.is-kcal::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--gold);
  }
  .fm-pkt-pill.is-durasi { margin-left: auto; color: var(--g); }

  .fm-pkt-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 9px;
    padding: 16px 20px 14px;
  }
  .fm-pkt-meta-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 700;
  }
  .fm-pkt-kat {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 800;
    background: #E8F4EA;
    color: var(--g);
  }
  .fm-pkt-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--g);
    margin-left: auto;
    font-weight: 800;
  }
  .fm-pkt-status::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--g);
  }
  .fm-pkt-status.is-hidden { color: var(--gold-deep); }
  .fm-pkt-status.is-hidden::before { background: var(--gold); }

  .fm-pkt-name {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -.015em;
    color: var(--g-ink);
    line-height: 1.3;
    cursor: pointer;
    transition: color .15s ease;
  }
  .fm-pkt-name:hover { color: var(--g); }

  .fm-pkt-desc {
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

  .fm-pkt-menu-preview {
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
  .fm-pkt-menu-preview strong { color: var(--g-deep); font-weight: 800; flex-shrink: 0; }
  .fm-pkt-menu-preview span { overflow: hidden; text-overflow: ellipsis; }

  .fm-pkt-foot-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 20px 15px;
    border-top: 1.5px dashed var(--line);
  }
  .fm-pkt-price {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
  }
  .fm-pkt-price small { font-size: 12px; font-weight: 700; letter-spacing: 0; color: var(--muted); }

  .fm-pkt-acts { display: inline-flex; align-items: center; gap: 6px; }
  .fm-pkt-acts form { margin: 0; display: inline-flex; }

  .fm-pkt-detail-btn {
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
  .fm-pkt-detail-btn:hover { background: var(--g-deep); transform: translateY(-2px); }
  .fm-pkt-detail-btn:active { transform: scale(.96); }

  .fm-pkt-act {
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
  .fm-pkt-act:hover {
    border-color: var(--g);
    background: #F4FAF5;
    color: var(--g);
    transform: translateY(-2px);
  }
  .fm-pkt-act:active { transform: scale(.93); }
  .fm-pkt-act.is-danger:hover {
    border-color: #DC2626;
    background: #FEF2F2;
    color: #B91C1C;
  }

  /* Empty state */
  .fm-pkt-empty {
    text-align: center;
    padding: 56px 20px;
    border-radius: 24px;
    border: 1.5px dashed rgba(19, 98, 34, .22);
    background: #F7FBF8;
    color: var(--muted);
  }
  .fm-pkt-empty[hidden] { display: none !important; }
  .fm-pkt-empty-ic {
    width: 52px;
    height: 52px;
    margin: 0 auto 12px;
    border-radius: 16px;
    background: #E8F4EA;
    color: var(--g);
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fmPktFloat 3.2s ease-in-out infinite;
  }
  @keyframes fmPktFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
  }
  .fm-pkt-empty b { display: block; font-size: 15px; font-weight: 800; color: var(--g-ink); margin-bottom: 4px; }
  .fm-pkt-empty span { display: block; font-size: 13px; font-weight: 600; margin-bottom: 14px; }

  /* Paginasi */
  .fm-pkt-pager {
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
  .fm-pkt-pager strong { color: var(--g-deep); font-weight: 800; font-variant-numeric: tabular-nums; }
  .fm-pkt-pages { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .fm-pkt-pg {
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
  .fm-pkt-pg:hover:not(:disabled):not(.is-active) {
    border-color: var(--g);
    background: #F4FAF5;
    transform: translateY(-2px);
  }
  .fm-pkt-pg:active:not(:disabled) { transform: scale(.94); }
  .fm-pkt-pg.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    cursor: default;
  }
  .fm-pkt-pg:disabled { opacity: .4; cursor: not-allowed; }
  .fm-pkt-dots { padding: 0 4px; color: var(--muted); font-weight: 800; }

  /* ---------- Modal Detail Paket (SweetAlert2) ---------- */
  .fm-swal-pkt-popup {
    border-radius: 26px !important;
    padding: 26px !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif !important;
    color: #1E3322 !important;
    border: 1px solid rgba(19, 98, 34, .15) !important;
    box-shadow: 0 30px 60px -24px rgba(7, 46, 16, .45) !important;
  }
  .fm-swal-pkt-html { margin: 0 !important; padding: 0 !important; text-align: left !important; }

  .fm-swal-pkt-top { display: flex; gap: 20px; align-items: flex-start; }

  .fm-swal-pkt-thumb {
    width: 180px;
    height: 180px;
    aspect-ratio: 1 / 1;
    border-radius: 20px;
    overflow: hidden;
    flex-shrink: 0;
    background: #F1F8F2;
    border: 1px solid rgba(19, 98, 34, .14);
  }
  .fm-swal-pkt-thumb img {
    width: 100%;
    height: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    display: block;
  }
  .fm-swal-pkt-thumb-empty {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: #5EA361;
    font-size: 11.5px;
    font-weight: 700;
    text-align: center;
    padding: 12px;
  }

  .fm-swal-pkt-info { flex: 1; min-width: 0; }
  .fm-swal-pkt-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; margin-bottom: 8px; }
  .fm-swal-pkt-badge { font-size: 11.5px; font-weight: 800; padding: 3px 10px; border-radius: 999px; }
  .fm-swal-pkt-badge.is-kat { background: #E8F4EA; color: #136222; }
  .fm-swal-pkt-badge.is-show { background: #E8F4EA; color: #136222; }
  .fm-swal-pkt-badge.is-hide { background: rgba(249, 123, 5, .24); color: #B85300; }

  .fm-swal-pkt-title {
    margin: 0 0 6px;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: #072E10;
    line-height: 1.2;
  }
  .fm-swal-pkt-price {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: #136222;
    font-variant-numeric: tabular-nums;
    margin-bottom: 12px;
  }
  .fm-swal-pkt-price small { font-size: 12.5px; font-weight: 700; letter-spacing: 0; color: #526856; }

  .fm-swal-pkt-facts { display: flex; flex-wrap: wrap; gap: 8px; }
  .fm-swal-pkt-fact {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: #FFFDF6;
    border: 1px solid rgba(249, 123, 5, .6);
    font-size: 12.5px;
    font-weight: 800;
    color: #5C3B03;
    font-variant-numeric: tabular-nums;
  }
  .fm-swal-pkt-fact span { color: #B85300; font-weight: 700; }

  .fm-swal-pkt-desc { margin-top: 14px; font-size: 13px; font-weight: 500; color: #2C3E30; line-height: 1.6; }

  .fm-swal-pkt-box {
    margin-top: 18px;
    background: #F7FBF8;
    border: 1px solid rgba(19, 98, 34, .11);
    border-radius: 16px;
    padding: 14px 16px;
  }
  .fm-swal-pkt-box-lbl {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: #072E10;
    margin-bottom: 10px;
  }
  .fm-swal-pkt-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
  }
  .fm-swal-pkt-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .18);
    color: #1E3322;
    font-size: 12.5px;
    font-weight: 700;
  }
  .fm-swal-pkt-tag small {
    font-size: 11px;
    font-weight: 800;
    color: #136222;
  }
  .fm-swal-pkt-empty-txt { font-size: 12.5px; color: #7D9181; font-style: italic; }

  .fm-swal-pkt-actions {
    width: 100% !important;
    margin: 20px 0 0 !important;
    padding-top: 16px !important;
    border-top: 1.5px dashed rgba(19, 98, 34, .18) !important;
    justify-content: flex-end !important;
    gap: 8px !important;
  }
  .fm-swal-pkt-edit {
    background: #136222 !important;
    color: #FFFFFF !important;
    border-radius: 12px !important;
    width: 42px !important;
    height: 42px !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin: 0 !important;
  }
  .fm-swal-pkt-edit svg { display: block; }
  .fm-swal-pkt-close {
    background: #FFFFFF !important;
    color: #136222 !important;
    border: 1.5px solid rgba(19, 98, 34, .22) !important;
    border-radius: 12px !important;
    font-size: 13px !important;
    font-weight: 800 !important;
    height: 42px !important;
    padding: 0 18px !important;
    margin: 0 !important;
  }
  .swal2-popup.fm-swal-confirm-popup {
    border-radius: 24px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
  }
  .swal2-popup.fm-swal-confirm-popup .swal2-title { font-weight: 800; letter-spacing: -.02em; }
  .swal2-popup.fm-swal-confirm-popup .swal2-styled { border-radius: 12px; font-weight: 800; }

  @media (max-width: 620px) {
    .fm-pkt-btn { min-height: 44px; }
    .fm-pkt-bar { justify-content: stretch; width: 100%; }
    .fm-pkt-search-wrap { max-width: none; }
    .fm-pkt-controls { padding: 10px; }
    .fm-pkt-tabs { width: 100%; }
    .fm-pkt-act, .fm-pkt-detail-btn { height: 44px; }
    .fm-pkt-act { width: 44px; }
    .fm-pkt-pager { justify-content: center; }
    .fm-pkt-pg { min-width: 44px; height: 44px; }
    .fm-swal-pkt-popup { padding: 18px !important; }
    .fm-swal-pkt-top { flex-direction: column; align-items: center; text-align: center; }
    .fm-swal-pkt-thumb { width: 200px; height: 200px; }
    .fm-swal-pkt-pills, .fm-swal-pkt-facts { justify-content: center; }
  }
</style>
@endpush

@section('content')
@php
  $paketList = method_exists($items, 'getCollection')
      ? $items->getCollection()
      : collect($items);

  $totalAll = $paketList->count();

  $kategoriTabs = isset($kategoris)
      ? collect($kategoris)
      : $paketList->map(fn ($p) => $p->kategori)->filter()->unique('id')->values();
@endphp

<div id="paketPage">
  <x-admin.index-page title="Paket Katering" :count="$totalAll" :create="route('admin.paket.create')">
    <div class="fm-pkt" id="adminPaketApp">
      {{-- Filter & Pencarian --}}
      <div class="fm-pkt-controls fm-pkt-in" style="--d:1">
        <nav class="fm-pkt-tabs" id="fmPktTabs" aria-label="Filter kategori paket">
          <span class="fm-pkt-ind" id="fmPktInd" aria-hidden="true"></span>
          <button type="button" class="fm-pkt-tab is-active" data-filter="all">
            <span>Semua</span>
            <span class="fm-pkt-tab-cnt" data-count="{{ $totalAll }}">{{ $totalAll }}</span>
          </button>
          @foreach($kategoriTabs as $kat)
            @php
              $katCount = $paketList->where('kategori_id', $kat->id)->count();
            @endphp
            <button type="button" class="fm-pkt-tab" data-filter="kat-{{ $kat->id }}">
              <span>{{ $kat->nama }}</span>
              <span class="fm-pkt-tab-cnt" data-count="{{ $katCount }}">{{ $katCount }}</span>
            </button>
          @endforeach
        </nav>

        <div class="fm-pkt-bar">
          <div class="fm-pkt-search-wrap">
            <span class="fm-pkt-search-ic" aria-hidden="true">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
              </svg>
            </span>
            <input
              type="text"
              id="fmPktSearch"
              class="fm-pkt-search"
              placeholder="Cari nama paket, kategori, atau menu..."
              autocomplete="off"
              aria-label="Cari paket"
            >
            <kbd class="fm-pkt-kbd" aria-hidden="true">/</kbd>
            <button type="button" id="fmPktClear" class="fm-pkt-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
          </div>

          <label class="fm-pkt-field">
            <span>Urutkan</span>
            <select id="fmPktSort" class="fm-pkt-select" aria-label="Urutkan daftar paket">
              <option value="default" selected>Terbaru</option>
              <option value="harga-asc">Harga Terendah</option>
              <option value="harga-desc">Harga Tertinggi</option>
              <option value="kalori-asc">Kalori Terendah</option>
              <option value="kalori-desc">Kalori Tertinggi</option>
              <option value="nama-asc">Nama A–Z</option>
            </select>
          </label>

          <label class="fm-pkt-field">
            <span>Tampil</span>
            <select id="fmPktPerPage" class="fm-pkt-select" aria-label="Jumlah paket per halaman">
              <option value="6">6</option>
              <option value="9" selected>9</option>
              <option value="12">12</option>
              <option value="24">24</option>
            </select>
          </label>

          <button type="button" id="fmPktReset" class="fm-pkt-reset">Reset</button>
        </div>
      </div>

      {{-- Grid Kartu Paket (1:1) --}}
      <section class="fm-pkt-grid" id="fmPktGrid" aria-label="Daftar Paket Katering">
        @foreach($paketList as $idx => $item)
          @php
            $katFilter = $item->kategori_id ? 'kat-' . $item->kategori_id : 'none';
            $katNama = $item->kategori->nama ?? 'Paket Diet';
            $isAktif = (bool) ($item->aktif ?? true);
            $hasKalori = ! is_null($item->kalori);
            $hasDurasi = ! is_null($item->durasi_default);
            $menus = collect($item->menus ?? []);

            $menuPreview = $menus->isNotEmpty()
                ? $menus->pluck('nama')->join(', ')
                : null;

            $searchBlob = strtolower(trim(
                $katNama . ' ' .
                ($item->nama ?? '') . ' ' .
                ($item->deskripsi ?? '') . ' ' .
                ($isAktif ? 'tampil di katalog aktif' : 'disembunyikan nonaktif') . ' ' .
                ($menuPreview ?? '')
            ));

            $detailPayload = json_encode([
                'nama' => $item->nama,
                'kategori' => $katNama,
                'aktif' => $isAktif,
                'statusLabel' => $isAktif ? 'Tampil di katalog' : 'Disembunyikan',
                'foto' => $item->gambar_url,
                'harga' => Fmt::rp($item->harga_per_hari),
                'kalori' => $hasKalori ? ($item->kalori . ' kkal / hari') : null,
                'durasi' => $hasDurasi ? ($item->durasi_default . ' hari') : null,
                'deskripsi' => $item->deskripsi ?: '',
                'menus' => $menus->map(fn ($m) => [
                    'nama' => $m->nama,
                    'jenis' => ($m->jenis ?? 'makanan') === 'minuman' ? 'Minuman' : 'Makanan',
                    'kalori' => $m->kalori ? ($m->kalori . ' kkal') : null,
                ])->values()->all(),
                'editUrl' => route('admin.paket.edit', $item),
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
          @endphp

          <article
            class="fm-pkt-card"
            data-pkt-card
            data-order="{{ $idx }}"
            data-kat="{{ $katFilter }}"
            data-kalori="{{ $hasKalori ? (int) $item->kalori : 999999 }}"
            data-harga="{{ (float) ($item->harga_per_hari ?? 0) }}"
            data-nama="{{ strtolower(trim($item->nama)) }}"
            data-search="{{ $searchBlob }}"
            style="--r:{{ $idx % 12 }}"
          >
            {{-- Foto Persegi 1:1 --}}
            <div class="fm-pkt-media" data-open-detail>
              @if(!empty($item->gambar_url))
                <img
                  src="{{ $item->gambar_url }}"
                  alt="{{ $item->nama }}"
                  class="fm-pkt-card-img"
                  loading="lazy"
                  onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                >
                <div class="fm-pkt-fallback" style="display:none">
                  <x-fp-i name="utensils" :size="30" />
                  <span>Foto belum tersedia</span>
                </div>
              @else
                <div class="fm-pkt-fallback">
                  <x-fp-i name="utensils" :size="30" />
                  <span>Belum ada foto</span>
                </div>
              @endif

              @if($hasKalori || $hasDurasi)
                <div class="fm-pkt-overlay-pills">
                  @if($hasKalori)
                    <span class="fm-pkt-pill is-kcal">{{ $item->kalori }} kkal</span>
                  @endif
                  @if($hasDurasi)
                    <span class="fm-pkt-pill is-durasi">{{ $item->durasi_default }} hari</span>
                  @endif
                </div>
              @endif
            </div>

            {{-- Informasi Paket --}}
            <div class="fm-pkt-body">
              <div class="fm-pkt-meta-line">
                <span class="fm-pkt-kat">{{ $katNama }}</span>
                <span class="fm-pkt-status {{ $isAktif ? '' : 'is-hidden' }}">
                  {{ $isAktif ? 'Tampil di katalog' : 'Disembunyikan' }}
                </span>
              </div>

              <h2 class="fm-pkt-name" data-open-detail>{{ $item->nama }}</h2>

              @if($item->deskripsi)
                <p class="fm-pkt-desc">{{ $item->deskripsi }}</p>
              @endif

              <div class="fm-pkt-menu-preview" title="{{ $menuPreview ?: 'Belum ada menu dipilih' }}">
                <strong>Menu ({{ $menus->count() }}):</strong>
                <span>{{ $menuPreview ?: 'Belum ada menu dipilih' }}</span>
              </div>
            </div>

            {{-- Harga & Aksi --}}
            <div class="fm-pkt-foot-bar">
              <div class="fm-pkt-price">{{ Fmt::rp($item->harga_per_hari) }} <small>/hari</small></div>

              <div class="fm-pkt-acts">
                <button
                  type="button"
                  class="fm-pkt-detail-btn"
                  data-pkt-detail="{{ $detailPayload }}"
                >
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                  <span>Detail</span>
                </button>

                <a
                  href="{{ route('admin.paket.edit', $item) }}"
                  class="fm-pkt-act"
                  title="Ubah paket"
                  aria-label="Ubah {{ $item->nama }}"
                >
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                  </svg>
                </a>

                <form
                  method="POST"
                  action="{{ route('admin.paket.destroy', $item) }}"
                  data-swal-confirm="Hapus paket {{ $item->nama }}?"
                  data-swal-text="Data paket katering yang dihapus tidak dapat dikembalikan."
                  data-swal-ok="Ya, hapus"
                >
                  @csrf
                  @method('DELETE')
                  <button
                    type="submit"
                    class="fm-pkt-act is-danger"
                    title="Hapus paket"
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
      <div class="fm-pkt-empty" id="fmPktEmpty" @if($paketList->isNotEmpty()) hidden @endif>
        <div class="fm-pkt-empty-ic">
          <x-fp-i name="utensils" :size="24" />
        </div>
        <b>Tidak ada paket ditemukan</b>
        <span>Tambahkan paket katering diet baru, atau atur ulang pencarian dan filter yang aktif.</span>
        <button type="button" id="fmPktEmptyReset" class="fm-pkt-btn is-outline">Tampilkan semua paket</button>
      </div>

      {{-- Paginasi --}}
      <nav class="fm-pkt-pager" id="fmPktPager" aria-label="Navigasi halaman paket"></nav>
    </div>
  </x-admin.index-page>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $fmPktFlash = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="fmPktFlashJson">{!! $fmPktFlash !!}</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Sembunyikan bar search & dropdown Tampil bawaan dari x-admin.index-page (di luar #adminPaketApp)
  const paketPage = document.getElementById('paketPage');
  const app = document.getElementById('adminPaketApp');
  if (paketPage && app) {
    paketPage.querySelectorAll('input, select').forEach((el) => {
      if (!app.contains(el)) {
        const bar = el.closest('div')?.parentElement;
        if (bar && !bar.contains(app) && !bar.querySelector('h1, h2')) {
          bar.style.display = 'none';
        }
      }
    });
  }

  if (!app) return;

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
  const flashEl = document.getElementById('fmPktFlashJson');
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

  // Konfirmasi Hapus Paket via SweetAlert2
  app.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-swal-confirm]');
    if (!form || form.dataset.swalOkFlag === '1') return;

    e.preventDefault();
    e.stopImmediatePropagation();

    withSwal((Swal) => {
      Swal.fire({
        title: form.dataset.swalConfirm || 'Hapus paket ini?',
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
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
          setTimeout(() => delete form.dataset.swalOkFlag, 800);
        }
      });
    });
  }, true);

  function escHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  const EDIT_ICON = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>';

  // Modal Detail Paket Katering
  function openPaketModal(detailBtn) {
    if (!detailBtn) return;
    let d = {};
    try { d = JSON.parse(detailBtn.dataset.pktDetail || '{}'); } catch (err) {}

    const thumbHtml = d.foto
      ? `<img src="${escHtml(d.foto)}" alt="${escHtml(d.nama)}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
         <div class="fm-swal-pkt-thumb-empty" style="display:none">
           <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path></svg>
           <span>Foto tidak tersedia</span>
         </div>`
      : `<div class="fm-swal-pkt-thumb-empty">
           <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path></svg>
           <span>Belum ada foto</span>
         </div>`;

    const descHtml = d.deskripsi
      ? `<div class="fm-swal-pkt-desc">${escHtml(d.deskripsi)}</div>`
      : '';

    const menus = Array.isArray(d.menus) ? d.menus : [];
    const menusHtml = menus.length > 0
      ? `<div class="fm-swal-pkt-tags">${menus.map((m) => `
          <span class="fm-swal-pkt-tag">
            ${escHtml(m.nama)}
            ${m.kalori ? `<small>· ${escHtml(m.kalori)}</small>` : ''}
          </span>
        `).join('')}</div>`
      : `<span class="fm-swal-pkt-empty-txt">Belum ada menu dipilih</span>`;

    const html = `
      <div class="fm-swal-pkt-top">
        <div class="fm-swal-pkt-thumb">${thumbHtml}</div>
        <div class="fm-swal-pkt-info">
          <div class="fm-swal-pkt-pills">
            <span class="fm-swal-pkt-badge is-kat">${escHtml(d.kategori || 'Paket Diet')}</span>
            <span class="fm-swal-pkt-badge ${d.aktif ? 'is-show' : 'is-hide'}">
              ${escHtml(d.statusLabel || 'Tampil di katalog')}
            </span>
          </div>
          <h3 class="fm-swal-pkt-title">${escHtml(d.nama || 'Rincian Paket')}</h3>
          <div class="fm-swal-pkt-price">${escHtml(d.harga)} <small>/ hari</small></div>
          <div class="fm-swal-pkt-facts">
            ${d.kalori ? `<div class="fm-swal-pkt-fact"><span>Energi:</span> ${escHtml(d.kalori)}</div>` : ''}
            ${d.durasi ? `<div class="fm-swal-pkt-fact"><span>Durasi default:</span> ${escHtml(d.durasi)}</div>` : ''}
          </div>
          ${descHtml}
        </div>
      </div>

      <div class="fm-swal-pkt-box">
        <span class="fm-swal-pkt-box-lbl">Menu dalam Paket (${menus.length})</span>
        ${menusHtml}
      </div>
    `;

    withSwal((Swal) => {
      Swal.fire({
        html,
        width: 660,
        showCloseButton: true,
        showCancelButton: Boolean(d.editUrl),
        confirmButtonText: d.editUrl ? EDIT_ICON : 'Tutup',
        confirmButtonAriaLabel: d.editUrl ? 'Ubah paket' : 'Tutup',
        cancelButtonText: 'Tutup',
        reverseButtons: true,
        background: '#FFFFFF',
        customClass: {
          popup: 'fm-swal-pkt-popup',
          htmlContainer: 'fm-swal-pkt-html',
          actions: 'fm-swal-pkt-actions',
          confirmButton: 'fm-swal-pkt-edit',
          cancelButton: 'fm-swal-pkt-close',
        },
        didOpen: (popup) => {
          const confirmBtn = popup.querySelector('.swal2-confirm');
          if (confirmBtn && d.editUrl) {
            confirmBtn.setAttribute('title', 'Ubah paket');
          }
        },
      }).then((res) => {
        if (res.isConfirmed && d.editUrl) {
          window.location.href = d.editUrl;
        }
      });
    });
  }

  app.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-pkt-detail]');
    if (btn) {
      e.preventDefault();
      e.stopPropagation();
      openPaketModal(btn);
      return;
    }

    const trigger = e.target.closest('[data-open-detail]');
    if (trigger) {
      const card = trigger.closest('[data-pkt-card]');
      const cardBtn = card?.querySelector('button[data-pkt-detail]');
      if (cardBtn) {
        e.preventDefault();
        openPaketModal(cardBtn);
      }
    }
  });

  // Search, Tab Filter, Urutkan & Paginasi
  const searchIn = document.getElementById('fmPktSearch');
  const clearBtn = document.getElementById('fmPktClear');
  const sortSel = document.getElementById('fmPktSort');
  const perPageSel = document.getElementById('fmPktPerPage');
  const resetBtn = document.getElementById('fmPktReset');
  const emptyResetBtn = document.getElementById('fmPktEmptyReset');
  const tabs = Array.from(app.querySelectorAll('#fmPktTabs .fm-pkt-tab'));
  const indEl = document.getElementById('fmPktInd');
  const gridEl = document.getElementById('fmPktGrid');
  const cards = Array.from(app.querySelectorAll('[data-pkt-card]'));
  const emptyBox = document.getElementById('fmPktEmpty');
  const pagerNav = document.getElementById('fmPktPager');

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
    app.querySelectorAll('.fm-pkt-tab-cnt[data-count]').forEach((el) => {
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
      const card = e.target.closest('.fm-pkt-card');
      if (!card) return;
      const r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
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
      if (sortBy === 'harga-asc') {
        return parseFloat(a.dataset.harga || '0') - parseFloat(b.dataset.harga || '0');
      }
      if (sortBy === 'harga-desc') {
        return parseFloat(b.dataset.harga || '0') - parseFloat(a.dataset.harga || '0');
      }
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

    let html = `<button type="button" class="fm-pkt-pg" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    nums.forEach((n) => {
      if (n === '...') {
        html += `<span class="fm-pkt-dots">…</span>`;
      } else {
        html += `<button type="button" class="fm-pkt-pg ${n === currentPage ? 'is-active' : ''}" data-p="${n}" ${n === currentPage ? 'aria-current="page"' : ''}>${n}</button>`;
      }
    });
    html += `<button type="button" class="fm-pkt-pg" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerNav.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> paket</div>
      <div class="fm-pkt-pages">${html}</div>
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

  searchIn?.addEventListener('input', () => {
    currentPage = 1;
    render(true);
  });

  clearBtn?.addEventListener('click', () => {
    if (searchIn) searchIn.value = '';
    currentPage = 1;
    searchIn?.focus();
    render(true);
  });

  sortSel?.addEventListener('change', () => {
    currentPage = 1;
    render(true);
  });

  perPageSel?.addEventListener('change', () => {
    currentPage = 1;
    render(true);
  });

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
