@extends('layouts.fitmeal')
@section('title', 'Dashboard')
@use('App\Support\Fmt')

@push('head')
<style>
  .ad-wrap, .ad-wrap *, .ad-wrap *::before, .ad-wrap *::after {
    box-sizing: border-box;
  }

  .fp.ad-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --bg-page: #ECF6EE;
    --surface: #FFFFFF;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    min-width: 0;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  .ad-wrap a:focus-visible,
  .ad-wrap button:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }
  .ad-alert-ready a:focus-visible,
  .ad-alert-ready button:focus-visible {
    outline-color: var(--gold);
  }

  /* Sembunyikan ikon detail mata otomatis jika disuntikkan partials.fp */
  .ad-wrap [data-fp-detail],
  .ad-wrap .fp-iconbtn.is-detail,
  .ad-wrap .fp-detail-btn {
    display: none !important;
  }

  /* ---------- Reveal saat scroll ---------- */
  .ad-js .ad-reveal {
    opacity: 0;
    transform: translateY(18px);
    transition:
      opacity .55s var(--ease),
      transform .65s var(--ease);
    transition-delay: calc(var(--i, 0) * 60ms);
  }
  .ad-js .ad-reveal.is-in {
    opacity: 1;
    transform: none;
  }
  .ad-js .ad-reveal.is-done {
    transition:
      transform .28s var(--ease),
      box-shadow .28s var(--ease),
      border-color .2s ease,
      background-color .2s ease;
    transition-delay: 0s;
  }

  /* ---------- Header Right ---------- */
  .ad-head-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .ad-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 38px;
    padding: 0 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .72);
    border: 1px solid var(--line);
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
  }
  .ad-chip b {
    color: var(--g-deep);
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .ad-chip-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--sage);
  }

  .ad-stack {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
    width: 100%;
  }

  /* ---------- Tombol ---------- */
  .ad-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 0 16px;
    border-radius: 12px;
    font-size: 12.5px;
    font-weight: 800;
    border: 0;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    white-space: nowrap;
    overflow: hidden;
    transition:
      transform .2s var(--spring),
      background-color .18s ease,
      border-color .18s ease,
      box-shadow .2s ease;
  }
  .ad-btn:hover { transform: translateY(-2px); }
  .ad-btn:active { transform: translateY(0) scale(.97); }

  .ad-btn.g {
    background: var(--g);
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }
  .ad-btn.g:hover { background: var(--g-deep); }

  .ad-btn.line {
    background: #FFFFFF;
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .2);
  }
  .ad-btn.line:hover {
    background: #F4FAF5;
    border-color: var(--g);
  }
  .ad-btn.line svg {
    transition: transform .3s var(--spring);
  }
  .ad-btn.line:hover svg { transform: rotate(-12deg) scale(1.1); }

  .ad-btn.wa {
    background: #1FB85A;
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(0, 0, 0, .45);
  }
  .ad-btn.wa:hover { background: #17A04C; }

  .ad-btn.sm {
    min-height: 36px;
    padding: 0 13px;
    font-size: 12px;
  }

  /* ---------- Zona aksi (alert) ---------- */
  .ad-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr));
    gap: 14px;
    align-items: stretch;
  }

  .ad-alert-ready {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px 22px;
    border-radius: 24px;
    color: #FFFFFF;
    background:
      radial-gradient(90% 120% at 0% 0%, #1D7F30 0%, rgba(29, 127, 48, 0) 60%),
      #0B4A19;
    box-shadow: 0 18px 36px -18px rgba(11, 74, 25, .75);
  }

  .ad-alert-ready::after {
    content: "";
    position: absolute;
    right: -70px;
    top: -70px;
    width: 280px;
    height: 280px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.09'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    animation: adSpin 90s linear infinite;
  }

  @keyframes adSpin {
    to { transform: rotate(360deg); }
  }

  .ad-alert-ready-ic {
    width: 46px;
    height: 46px;
    border-radius: 15px;
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .16);
    color: var(--gold);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
  }
  .ad-alert-ready-ic svg {
    animation: adDrive .9s var(--ease) both .25s;
  }
  @keyframes adDrive {
    from { transform: translateX(-34px); opacity: 0; }
    to   { transform: translateX(0); opacity: 1; }
  }

  .ad-alert-ready-title {
    display: block;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: #FFFFFF;
    margin: 4px 0 12px;
  }

  .ad-ready-list {
    display: grid;
    gap: 8px;
  }

  .ad-ready-item {
    display: flex;
    align-items: stretch;
    justify-content: space-between;
    gap: 12px;
    border-radius: 14px;
    background: rgba(255, 255, 255, .08);
    border: 1px solid rgba(255, 255, 255, .13);
    border-left: 3px solid var(--gold);
    font-size: 13px;
    transition: background-color .2s ease, transform .25s var(--ease);
  }
  .ad-ready-item:hover {
    background: rgba(255, 255, 255, .14);
    transform: translateX(3px);
  }
  .ad-ready-info {
    min-width: 0;
    padding: 10px 0 10px 14px;
  }
  .ad-ready-info .ad-code {
    display: block;
    color: #FFFFFF;
  }
  .ad-ready-info span {
    display: block;
    margin-top: 2px;
    color: rgba(255, 255, 255, .78);
    font-weight: 600;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .ad-ready-act {
    display: flex;
    align-items: center;
    padding: 8px 10px 8px 14px;
    border-left: 1.5px dashed rgba(255, 255, 255, .24);
  }
  .ad-ready-act form { margin: 0; }

  .ad-more {
    display: inline-block;
    margin-top: 10px;
    font-size: 12.5px;
    font-weight: 800;
    color: var(--gold);
    text-decoration: none;
  }
  .ad-more:hover { text-decoration: underline; }

  .ad-confirm-card {
    position: relative;
    overflow: hidden;
    background: #FFFDF6;
    border: 1.5px solid rgba(247, 189, 83, .8);
    border-radius: 24px;
    padding: 20px 22px;
    box-shadow: 0 14px 30px -20px rgba(138, 90, 7, .55);
  }
  .ad-confirm-card::before {
    content: "";
    position: absolute;
    inset: 0 auto 0 0;
    width: 5px;
    background: var(--gold);
  }

  .ad-confirm-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--g-ink);
  }
  .ad-confirm-sub {
    margin: 4px 0 14px;
    font-size: 12.5px;
    color: var(--muted);
    font-weight: 600;
  }
  .ad-confirm-list {
    display: grid;
    gap: 8px;
  }
  .ad-confirm-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 10px 9px 14px;
    border-radius: 14px;
    background: #FFFFFF;
    border: 1px solid rgba(247, 189, 83, .5);
    transition: border-color .2s ease, transform .25s var(--ease);
  }
  .ad-confirm-item:hover {
    border-color: var(--gold);
    transform: translateX(3px);
  }
  .ad-confirm-item .ad-code { display: block; }
  .ad-confirm-item small {
    display: block;
    margin-top: 1px;
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
  }
  .ad-confirm-item form { margin: 0; }
  .ad-confirm-card .ad-more { color: var(--gold-deep); }

  /* ---------- Statistik (bento) ---------- */
  .ad-bento {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 14px;
  }
  .ad-bento > * { grid-column: span 4; }

  @media (max-width: 900px) {
    .ad-bento > * { grid-column: span 6; }
    .ad-bento > :last-child { grid-column: span 12; }
  }
  @media (max-width: 560px) {
    .ad-bento > *,
    .ad-bento > :last-child { grid-column: span 12; }
  }

  .ad-mini-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr));
    gap: 14px;
  }

  /* kartu dasar */
  .ad-s,
  .ad-card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
  }

  .ad-wrap:not(.ad-js) .ad-lift:hover,
  .ad-wrap.ad-js .ad-lift.is-done:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }

  /* efek sorot kursor */
  .ad-spot::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .18), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .ad-spot:hover::before { opacity: 1; }

  .ad-s {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    border-radius: 22px;
  }

  .ad-s-ic {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    background: #E8F4EA;
    color: var(--g);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform .4s var(--spring);
  }
  .ad-s:hover .ad-s-ic { transform: rotate(-8deg) scale(1.1); }

  .ad-s-body { min-width: 0; flex: 1; }

  .ad-s-l {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
    margin-bottom: 2px;
  }

  .ad-s-v {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
  }
  .ad-s-v .ad-of {
    font-size: .66em;
    font-weight: 700;
    color: var(--muted);
    margin-left: 1px;
  }

  .ad-s-sub {
    margin-top: 5px;
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
  }

  /* kartu perhatian (butuh tindakan) */
  .ad-s.attn {
    background: #FFFDF6;
    border-color: rgba(247, 189, 83, .7);
  }
  .ad-s.attn .ad-s-ic {
    background: rgba(247, 189, 83, .28);
    color: var(--gold-deep);
  }
  .ad-s.attn .ad-s-v { color: #5C3B03; }

  /* kartu besar: progres dapur */
  .ad-cook {
    padding: 20px 22px;
    gap: 18px;
  }
  .ad-ring-wrap {
    position: relative;
    width: 88px;
    height: 88px;
    flex-shrink: 0;
  }
  .ad-ring {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
  }
  .ad-ring circle {
    fill: none;
    stroke-width: 8;
  }
  .ad-ring-bg { stroke: #E3F0E5; }
  .ad-ring-fg {
    stroke: var(--g);
    stroke-linecap: round;
    stroke-dasharray: 214;
    stroke-dashoffset: calc(214 - 214 * var(--p, 0) / 100);
  }
  .ad-js .ad-ring-fg {
    stroke-dashoffset: 214;
    transition: stroke-dashoffset 1.3s var(--ease) .25s;
  }
  .ad-js .is-in .ad-ring-fg {
    stroke-dashoffset: calc(214 - 214 * var(--p, 0) / 100);
  }
  .ad-ring-pct {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    font-variant-numeric: tabular-nums;
  }
  .ad-ring-pct small {
    font-size: 10px;
    font-weight: 800;
    margin-left: 1px;
    color: var(--muted);
  }
  .ad-cook .ad-s-v { font-size: 30px; }

  /* kartu besar: pemasukan (gelap) */
  .ad-s.feat {
    color: #FFFFFF;
    border-color: transparent;
    padding: 20px 22px;
    background:
      radial-gradient(80% 100% at 100% 0%, rgba(94, 163, 97, .55), transparent 65%),
      #0B4A19;
    box-shadow: 0 20px 36px -20px rgba(11, 74, 25, .8);
  }
  .ad-s.feat::after {
    content: "";
    position: absolute;
    right: -50px;
    bottom: -60px;
    width: 220px;
    height: 220px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
  }
  .ad-s.feat .ad-s-ic {
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .16);
    color: var(--gold);
  }
  .ad-s.feat .ad-s-l { color: rgba(255, 255, 255, .78); }
  .ad-s.feat .ad-s-v { color: #FFFFFF; font-size: 28px; }
  .ad-s.feat .ad-s-sub { color: rgba(255, 255, 255, .7); }
  .ad-s.feat::before {
    background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, .14), transparent 65%);
  }

  /* kartu besar: arus kas */
  .ad-s.flow .ad-s-v { font-size: 28px; }
  .ad-tag {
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
  .ad-tag svg { width: 13px; height: 13px; }
  .ad-s.flow.neg {
    background: #FEF2F2;
    border-color: #FECACA;
  }
  .ad-s.flow.neg .ad-s-ic { background: #FEE2E2; color: #991B1B; }
  .ad-s.flow.neg .ad-s-v { color: #991B1B; }
  .ad-s.flow.neg .ad-tag { background: #FEE2E2; color: #991B1B; }

  /* ---------- Kartu umum ---------- */
  .ad-card {
    width: 100%;
    border-radius: 24px;
    padding: 20px 22px;
  }

  .ad-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 14px;
  }

  .ad-card-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--g-ink);
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .ad-card-title svg { color: var(--g); }

  .ad-count {
    padding: 2px 9px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .ad-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12.5px;
    font-weight: 800;
    color: var(--g);
    text-decoration: none;
  }
  .ad-link span {
    display: inline-block;
    transition: transform .25s var(--spring);
  }
  .ad-link:hover span { transform: translateX(4px); }

  /* ---------- Tabel ---------- */
  .ad-tablewrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 16px;
    border: 1px solid var(--line);
    background: #FFFFFF;
  }

  .ad-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
  }

  .ad-table thead th {
    background: #F1F8F2;
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
    padding: 12px 16px;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid var(--line);
  }
  .ad-table .num { text-align: right !important; }

  .ad-table tbody td {
    padding: 14px 16px;
    text-align: left;
    vertical-align: middle;
    border-bottom: 1px solid rgba(19, 98, 34, .08);
    transition: background-color .18s ease, box-shadow .18s ease;
  }
  .ad-table tbody tr:last-child td { border-bottom: 0; }
  .ad-table tbody tr { cursor: pointer; }
  .ad-table tbody tr:hover td { background: #F4FAF5; }
  .ad-table tbody tr:hover td:first-child { box-shadow: inset 3px 0 0 var(--g); }

  .ad-js .ad-table tbody tr {
    opacity: 0;
  }
  .ad-js .ad-card.is-in .ad-table tbody tr {
    animation: adRow .5s var(--ease) both;
    animation-delay: calc(var(--r, 0) * 55ms + 200ms);
  }
  @keyframes adRow {
    from { opacity: 0; transform: translateX(-12px); }
    to   { opacity: 1; transform: none; }
  }

  .ad-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--g-deep);
    text-decoration: none;
  }
  .ad-table .ad-code::after {
    content: "\2192";
    display: inline-block;
    margin-left: 6px;
    opacity: 0;
    transform: translateX(-6px);
    transition: opacity .2s ease, transform .25s var(--ease);
  }
  .ad-table tbody tr:hover .ad-code::after {
    opacity: 1;
    transform: none;
  }

  .ad-cust {
    font-weight: 700;
    color: var(--ink);
  }

  .ad-price {
    font-weight: 800;
    color: var(--g-deep);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  .ad-empty {
    text-align: center;
    padding: 32px 18px;
    border-radius: 16px;
    background: #F7FBF8;
    border: 1px dashed rgba(19, 98, 34, .22);
    color: var(--muted);
    font-size: 13px;
    font-weight: 600;
  }

  /* ---------- Paginasi ---------- */
  .ad-pager {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 14px;
  }
  .ad-pager[hidden] { display: none; }
  .ad-pager-info {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
    font-variant-numeric: tabular-nums;
  }
  .ad-pager-btns {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .ad-pg {
    min-width: 38px;
    height: 38px;
    padding: 0 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FFFFFF;
    color: var(--g);
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-variant-numeric: tabular-nums;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, color .18s ease;
  }
  .ad-pg:hover:not(:disabled):not(.is-cur) {
    background: #F4FAF5;
    border-color: var(--g);
    transform: translateY(-2px);
  }
  .ad-pg:active:not(:disabled) { transform: scale(.94); }
  .ad-pg.is-cur {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    cursor: default;
  }
  .ad-pg:disabled {
    opacity: .4;
    cursor: not-allowed;
  }
  .ad-table tbody tr.is-off { display: none !important; }

  /* ---------- Responsif ---------- */
  @media (max-width: 768px) {
    .ad-btn, .ad-btn.sm { min-height: 44px; }
    .ad-alert-ready { padding: 18px; border-radius: 22px; }
    .ad-ready-item { flex-wrap: wrap; }
    .ad-ready-act {
      width: 100%;
      border-left: 0;
      border-top: 1.5px dashed rgba(255, 255, 255, .24);
      padding: 8px 12px;
    }
    .ad-ready-act form, .ad-ready-act .ad-btn { width: 100%; }

    .ad-tablewrap {
      background: transparent;
      border: 0;
      border-radius: 0;
      overflow: visible;
    }
    .ad-table,
    .ad-table thead,
    .ad-table tbody,
    .ad-table th,
    .ad-table td,
    .ad-table tr {
      display: block;
      width: 100%;
    }
    .ad-table thead { display: none; }
    .ad-table tbody tr {
      background: #FFFFFF;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 10px 14px;
      margin-bottom: 10px;
      box-shadow: 0 8px 18px -14px rgba(19, 98, 34, .4);
    }
    .ad-table tbody td {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      text-align: right !important;
      padding: 8px 0;
      border-bottom: 1px dashed var(--line);
    }
    .ad-table tbody tr:hover td { background: transparent; box-shadow: none; }
    .ad-table tbody td:last-child { border-bottom: 0; }
    .ad-table tbody td::before {
      content: attr(data-label);
      font-size: 12px;
      font-weight: 800;
      color: var(--muted);
      flex-shrink: 0;
    }
    .ad-table .ad-code::after { display: none; }
    .ad-pager { justify-content: center; }
    .ad-pg { min-width: 44px; height: 44px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .ad-wrap *, .ad-wrap *::before, .ad-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
    .ad-js .ad-table tbody tr { opacity: 1; }
  }

  /* SweetAlert */
  .swal2-popup.ad-swal {
    border-radius: 24px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    padding: 1.6em 1.4em 1.4em;
  }
  .swal2-popup.ad-swal .swal2-title { font-weight: 800; letter-spacing: -.02em; }
  .swal2-popup.ad-swal .swal2-styled { border-radius: 12px; font-weight: 800; }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
    $selesaiMasak = max(0, $totalHariIni - $masakHariIni);
    $pctMasak = $totalHariIni > 0 ? (int) round($selesaiMasak / $totalHariIni * 100) : 0;
    $kasNegatif = $kasBulan < 0;
@endphp

<div class="fp ad-wrap" id="adminDashboardApp">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">Dashboard</h1></div>
        <div class="ad-head-right">
            <span class="ad-chip">
                <span class="ad-chip-dot"></span>
                {{ now()->translatedFormat('l, d F Y') }}
                <b id="adClock"></b>
            </span>
            <a href="{{ route('admin.produksi') }}" class="ad-btn line">
                <x-fp-i name="chef" :size="16" /> Lembar kerja dapur
            </a>
        </div>
    </div>

    <div class="ad-stack">
        @if($siapDiantar->isNotEmpty() || $perluKonfirmasi->isNotEmpty())
        <div class="ad-actions">
            @if($siapDiantar->isNotEmpty())
                <section class="ad-alert-ready ad-reveal" style="--i:1" role="alert">
                    <span class="ad-alert-ready-ic"><x-fp-i name="truck" :size="22" /></span>
                    <div style="flex:1;min-width:0">
                        <b class="ad-alert-ready-title">{{ $siapDiantar->count() }} pesanan Siap Diantar dari Dapur</b>
                        <div class="ad-ready-list">
                            @foreach($siapDiantar->take(6) as $j)
                                <div class="ad-ready-item">
                                    <div class="ad-ready-info">
                                        <b class="ad-code">{{ $j->pesanan->kode_pesanan }}</b>
                                        <span>{{ $j->pesanan->user->name }} · hari ke-{{ $j->hari_ke }}</span>
                                    </div>
                                    <div class="ad-ready-act">
                                        <form
                                            method="POST"
                                            action="{{ route('admin.jadwal.kabari', $j) }}"
                                            target="_blank"
                                            data-swal-confirm="Kabari {{ $j->pesanan->user->name }} lewat WhatsApp?"
                                            data-swal-text="Status berubah menjadi Sedang Diantar dan WhatsApp terbuka."
                                            data-swal-ok="Ya, buka WhatsApp"
                                        >
                                            @csrf
                                            <button type="submit" class="ad-btn wa sm">
                                                <x-fp-i name="whatsapp" :size="15" /> Kabari
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if($siapDiantar->count() > 6)
                            <a href="{{ route('admin.produksi') }}" class="ad-more">+{{ $siapDiantar->count() - 6 }} lainnya di lembar kerja dapur</a>
                        @endif
                    </div>
                </section>
            @endif

            @if($perluKonfirmasi->isNotEmpty())
                <section class="ad-confirm-card ad-reveal" style="--i:2" role="alert">
                    <h2 class="ad-confirm-title">{{ $perluKonfirmasi->count() }} pesanan baru perlu dikonfirmasi</h2>
                    <p class="ad-confirm-sub">Konfirmasi agar masuk antrean Dapur tepat waktu.</p>
                    <div class="ad-confirm-list">
                        @foreach($perluKonfirmasi->take(3) as $p)
                            <div class="ad-confirm-item">
                                <div style="min-width:0">
                                    <b class="ad-code">{{ $p->kode_pesanan }}</b>
                                    <small>{{ $p->user->name ?? '' }}</small>
                                </div>
                                <form
                                    method="POST"
                                    action="{{ route('admin.pesanan.konfirmasi', $p) }}"
                                    data-swal-confirm="Konfirmasi {{ $p->kode_pesanan }}?"
                                    data-swal-text="Pesanan akan diteruskan ke antrean produksi dapur."
                                    data-swal-ok="Ya, konfirmasi"
                                >
                                    @csrf
                                    <button type="submit" class="ad-btn g sm">
                                        <x-fp-i name="check" :size="15" /> Konfirmasi
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    @if($perluKonfirmasi->count() > 3)
                        <a href="{{ route('admin.pesanan.index') }}" class="ad-more">+{{ $perluKonfirmasi->count() - 3 }} pesanan lainnya</a>
                    @endif
                </section>
            @endif
        </div>
        @endif

        <section class="ad-bento" aria-label="Statistik utama">
            <div class="ad-s ad-cook ad-spot ad-lift ad-reveal" style="--i:1">
                <div class="ad-ring-wrap">
                    <svg class="ad-ring" viewBox="0 0 80 80" aria-hidden="true">
                        <circle class="ad-ring-bg" cx="40" cy="40" r="34"/>
                        <circle class="ad-ring-fg" cx="40" cy="40" r="34" style="--p:{{ $pctMasak }}"/>
                    </svg>
                    <div class="ad-ring-pct"><span class="ad-num" data-count="{{ $pctMasak }}">{{ $pctMasak }}</span><small>%</small></div>
                </div>
                <div class="ad-s-body">
                    <div class="ad-s-l">Dimasak hari ini</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ $selesaiMasak }}">{{ $selesaiMasak }}</span><span class="ad-of">/{{ $totalHariIni }}</span></div>
                    <div class="ad-s-sub">
                        @if($totalHariIni < 1)
                            Belum ada jadwal masak
                        @elseif($masakHariIni > 0)
                            Tersisa {{ $masakHariIni }} di dapur
                        @else
                            Semua sudah selesai
                        @endif
                    </div>
                </div>
            </div>

            <div class="ad-s feat ad-spot ad-lift ad-reveal" style="--i:2">
                <span class="ad-s-ic"><x-fp-i name="chart" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Pemasukan bulan ini</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ abs((float) $masukBulan) }}">{{ Fmt::rp($masukBulan) }}</span></div>
                    <div class="ad-s-sub">Dibayar hari ini: <b class="ad-num" data-count="{{ abs((float) $bayarHariIni) }}">{{ Fmt::rp($bayarHariIni) }}</b></div>
                </div>
            </div>

            <div class="ad-s flow {{ $kasNegatif ? 'neg' : '' }} ad-spot ad-lift ad-reveal" style="--i:3">
                <span class="ad-s-ic"><x-fp-i name="receipt" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Arus kas bersih</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ abs((float) $kasBulan) }}">{{ Fmt::rp($kasBulan) }}</span></div>
                    <span class="ad-tag">
                        @if($kasNegatif)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7l10 10M17 9v8H9"/></svg> Defisit bulan ini
                        @elseif($kasBulan > 0)
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg> Surplus bulan ini
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/></svg> Impas
                        @endif
                    </span>
                </div>
            </div>
        </section>

        <section class="ad-mini-grid" aria-label="Ringkasan operasional">
            <div class="ad-s {{ $perluKonfirmasi->count() > 0 ? 'attn' : '' }} ad-spot ad-lift ad-reveal" style="--i:1">
                <span class="ad-s-ic"><x-fp-i name="bell" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Perlu konfirmasi</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ $perluKonfirmasi->count() }}">{{ $perluKonfirmasi->count() }}</span></div>
                </div>
            </div>
            <div class="ad-s {{ $siapDiantar->count() > 0 ? 'attn' : '' }} ad-spot ad-lift ad-reveal" style="--i:2">
                <span class="ad-s-ic"><x-fp-i name="truck" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Siap diantar</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ $siapDiantar->count() }}">{{ $siapDiantar->count() }}</span></div>
                </div>
            </div>
            <div class="ad-s ad-spot ad-lift ad-reveal" style="--i:3">
                <span class="ad-s-ic"><x-fp-i name="package" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Pesanan berjalan</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ $pesananAktif }}">{{ $pesananAktif }}</span></div>
                </div>
            </div>
            <div class="ad-s ad-spot ad-lift ad-reveal" style="--i:4">
                <span class="ad-s-ic"><x-fp-i name="users" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Pelanggan</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ $pelanggan }}">{{ $pelanggan }}</span></div>
                </div>
            </div>
            <div class="ad-s ad-spot ad-lift ad-reveal" style="--i:5">
                <span class="ad-s-ic"><x-fp-i name="wallet" :size="20" /></span>
                <div class="ad-s-body">
                    <div class="ad-s-l">Dibayar hari ini</div>
                    <div class="ad-s-v"><span class="ad-num" data-count="{{ abs((float) $bayarHariIni) }}">{{ Fmt::rp($bayarHariIni) }}</span></div>
                </div>
            </div>
        </section>

        <section class="ad-card ad-reveal" style="--i:1">
            <div class="ad-card-head">
                <h2 class="ad-card-title"><x-fp-i name="chart" :size="20" /> Arus kas 6 bulan terakhir</h2>
            </div>
            @include('partials.fp-chart', ['id' => 'grafikDash', 'labels' => $labels, 'a' => $serieMasuk, 'b' => $serieKeluar, 'namaA' => 'Pemasukan', 'namaB' => 'Pengeluaran', 'tinggi' => 260])
        </section>

        <section class="ad-card ad-reveal" style="--i:1" aria-label="Pesanan terbaru">
            <div class="ad-card-head">
                <h2 class="ad-card-title">
                    <x-fp-i name="inbox" :size="20" /> Pesanan terbaru
                    @if($terbaru->isNotEmpty())<span class="ad-count">{{ $terbaru->count() }}</span>@endif
                </h2>
                <a href="{{ route('admin.pesanan.index') }}" class="ad-link">Lihat semua <span>&rarr;</span></a>
            </div>

            @if($terbaru->isNotEmpty())
                <div class="ad-tablewrap">
                    <table class="ad-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th class="num">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($terbaru as $p)
                                <tr data-no-detail data-href="{{ route('admin.pesanan.show', $p) }}" style="--r:{{ $loop->index }}">
                                    <td data-label="Kode">
                                        <a href="{{ route('admin.pesanan.show', $p) }}" class="ad-code">{{ $p->kode_pesanan }}</a>
                                    </td>
                                    <td data-label="Pelanggan"><span class="ad-cust">{{ $p->user->name }}</span></td>
                                    <td data-label="Status">
                                        @include('partials.fp-badge', ['s' => $p->status_pesanan, 'label' => $p->status_label])
                                    </td>
                                    <td data-label="Pembayaran">
                                        @if($p->sudahLunas())
                                            <span class="fp-b done">Lunas</span>
                                        @else
                                            <span class="fp-b">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td data-label="Total" class="num"><span class="ad-price">{{ Fmt::rp($p->total_harga) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <nav class="ad-pager" id="adPager" aria-label="Halaman pesanan" hidden></nav>
            @else
                <div class="ad-empty">Belum ada pesanan terbaru.</div>
            @endif
        </section>

    </div>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $adFlashJson = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="adFlashData">{!! $adFlashJson !!}</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('adminDashboardApp');
  if (!wrap) return;

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Sapaan & jam ---------- */
  const greetEl = document.getElementById('adGreet');
  const clockEl = document.getElementById('adClock');
  function tick() {
    const now = new Date();
    if (clockEl) {
      clockEl.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
    }
    if (greetEl) {
      const h = now.getHours();
      greetEl.textContent = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam';
    }
  }
  tick();
  setInterval(tick, 20000);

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
    const dur = 1100;
    const start = performance.now();
    el.textContent = pre + '0' + suf;
    function frame(now) {
      const t = Math.min(1, (now - start) / dur);
      el.textContent = pre + nf.format(Math.round(target * easeOut(t))) + suf;
      if (t < 1) requestAnimationFrame(frame);
      else el.textContent = orig;
    }
    requestAnimationFrame(frame);
  }

  const revealEls = wrap.querySelectorAll('.ad-reveal');

  if (!reduceMotion) {
    wrap.classList.add('ad-js');

    const show = (el) => {
      el.classList.add('is-in');
      el.querySelectorAll('[data-count]').forEach(countUp);
      setTimeout(() => el.classList.add('is-done'), 1200);
    };

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
          if (!en.isIntersecting) return;
          show(en.target);
          io.unobserve(en.target);
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
      revealEls.forEach((el) => io.observe(el));
    } else {
      revealEls.forEach(show);
    }

    if (window.matchMedia('(hover: hover)').matches) {
      wrap.querySelectorAll('.ad-spot').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
          const r = el.getBoundingClientRect();
          el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
          el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
      });
    }
  }

  /* ---------- SweetAlert ---------- */
  function ensureSwal(callback) {
    if (typeof window.Swal !== 'undefined') {
      callback(window.Swal);
      return;
    }
    const existing = document.getElementById('swal2CdnScript');
    if (existing) {
      existing.addEventListener('load', () => {
        if (typeof window.Swal !== 'undefined') callback(window.Swal);
      }, { once: true });
      return;
    }
    const script = document.createElement('script');
    script.id = 'swal2CdnScript';
    script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
    script.async = true;
    script.onload = () => {
      if (typeof window.Swal !== 'undefined') callback(window.Swal);
    };
    document.head.appendChild(script);
  }

  const flashEl = document.getElementById('adFlashData');
  if (flashEl) {
    let flash = {};
    try { flash = JSON.parse(flashEl.textContent || '{}'); } catch (e) {}
    const msg = flash.error || flash.warning || flash.success;
    const icon = flash.error ? 'error' : (flash.warning ? 'warning' : 'success');
    if (msg) {
      ensureSwal((Swal) => {
        Swal.fire({
          icon,
          title: flash.error ? 'Gagal' : (flash.warning ? 'Perhatian' : 'Berhasil'),
          text: msg,
          confirmButtonColor: '#136222',
          background: '#FFFFFF',
          color: '#1E3322',
          customClass: { popup: 'ad-swal' },
        });
      });
    }
  }

  wrap.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-swal-confirm]');
    if (!form || form.dataset.swalConfirmed === '1') return;

    e.preventDefault();
    e.stopImmediatePropagation();

    const title = form.dataset.swalConfirm || 'Lanjutkan aksi ini?';
    const text = form.dataset.swalText || '';
    const confirmText = form.dataset.swalOk || 'Ya, lanjutkan';

    ensureSwal((Swal) => {
      Swal.fire({
        title,
        text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#136222',
        cancelButtonColor: '#6b7280',
        reverseButtons: true,
        background: '#FFFFFF',
        color: '#1E3322',
        customClass: { popup: 'ad-swal' },
      }).then((result) => {
        if (result.isConfirmed) {
          form.dataset.swalConfirmed = '1';
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
          setTimeout(() => {
            delete form.dataset.swalConfirmed;
          }, 800);
        }
      });
    });
  }, true);

  /* ---------- Paginasi tabel (5 per halaman) ---------- */
  (function initPager() {
    const PER = 5;
    const table = wrap.querySelector('.ad-table');
    const pager = document.getElementById('adPager');
    if (!table || !pager) return;
    const rows = Array.from(table.querySelectorAll('tbody tr'));
    const pages = Math.ceil(rows.length / PER);
    if (pages <= 1) return;
    let cur = 1;

    function render(replay) {
      const from = (cur - 1) * PER;
      const to = Math.min(cur * PER, rows.length);
      rows.forEach((tr, i) => {
        const on = i >= from && i < to;
        tr.classList.toggle('is-off', !on);
        if (on) {
          tr.style.setProperty('--r', i - from);
          if (replay) {
            tr.style.animation = 'none';
            void tr.offsetWidth;
            tr.style.animation = '';
          }
        }
      });
      let btns = '<button type="button" class="ad-pg" data-pg="' + (cur - 1) + '" aria-label="Halaman sebelumnya"' + (cur === 1 ? ' disabled' : '') + '>&lsaquo;</button>';
      for (let n = 1; n <= pages; n++) {
        btns += '<button type="button" class="ad-pg' + (n === cur ? ' is-cur' : '') + '" data-pg="' + n + '"' + (n === cur ? ' aria-current="page"' : '') + ' aria-label="Halaman ' + n + '">' + n + '</button>';
      }
      btns += '<button type="button" class="ad-pg" data-pg="' + (cur + 1) + '" aria-label="Halaman berikutnya"' + (cur === pages ? ' disabled' : '') + '>&rsaquo;</button>';
      pager.innerHTML =
        '<span class="ad-pager-info">Menampilkan ' + (from + 1) + '&ndash;' + to + ' dari ' + rows.length + ' pesanan</span>' +
        '<div class="ad-pager-btns">' + btns + '</div>';
      pager.hidden = false;
    }

    pager.addEventListener('click', (e) => {
      const b = e.target.closest('[data-pg]');
      if (!b || b.disabled) return;
      const n = parseInt(b.dataset.pg, 10);
      if (n < 1 || n > pages || n === cur) return;
      cur = n;
      render(true);
      const focusSel = '[data-pg="' + cur + '"]';
      const next = pager.querySelector(focusSel);
      if (next && !next.disabled) next.focus({ preventScroll: true });
    });

    render(false);
  })();

  /* ---------- Bersihkan ikon mata & klik baris ---------- */
  function cleanEyeButtons() {
    wrap.querySelectorAll('[data-fp-detail], .fp-iconbtn.is-detail, .fp-detail-btn').forEach((el) => el.remove());
  }
  cleanEyeButtons();
  const observer = new MutationObserver(cleanEyeButtons);
  observer.observe(wrap, { childList: true, subtree: true });

  wrap.querySelectorAll('tr[data-href]').forEach((tr) => {
    tr.addEventListener('click', (e) => {
      if (e.target.closest('a, button, form')) return;
      const href = tr.dataset.href;
      if (href) window.location.href = href;
    });
  });
});
</script>
@endsection
