@extends('layouts.fitmeal')
@section('title', 'Antrean Masak Dapur')
@use('App\Support\Fmt')

@push('head')
<style>
  .adq-wrap, .adq-wrap *, .adq-wrap *::before, .adq-wrap *::after {
    box-sizing: border-box;
  }

  /* ============================================================
     Background transparan — samakan dengan Katalog & Keranjang.
     Cukup target wrapper langsung, TIDAK menyentuh body/main global.
     ============================================================ */
  :has(> .adq-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  .fp.adq-wrap {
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
    --red: #991B1B;
    --line: rgba(19, 98, 34, .13);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    min-width: 0;
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
    padding: 18px 16px 64px !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  .adq-wrap a:focus-visible,
  .adq-wrap button:focus-visible,
  .adq-wrap input:focus-visible,
  .adq-wrap select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }
  .adq-s.feat a:focus-visible,
  .adq-s.feat button:focus-visible {
    outline-color: var(--gold);
  }

  /* Hilangkan ikon mata bawaan partials.fp dan tombol tab baru */
  .adq-wrap [data-fp-detail],
  .adq-wrap .fp-iconbtn.is-detail,
  .adq-wrap .fp-detail-btn,
  .adq-day > button:not(.adq-btn),
  .adq-day > [role="button"]:not(.adq-btn),
  #fpLabelModal [data-open] {
    display: none !important;
  }

  /* ---------- Reveal saat scroll ---------- */
  .adq-js .adq-reveal {
    opacity: 0;
    transform: translateY(18px);
    transition:
      opacity .55s var(--ease),
      transform .65s var(--ease);
    transition-delay: calc(var(--i, 0) * 60ms);
  }
  .adq-js .adq-reveal.is-in {
    opacity: 1;
    transform: none;
  }
  .adq-js .adq-reveal.is-done {
    transition:
      transform .28s var(--ease),
      box-shadow .28s var(--ease),
      border-color .2s ease,
      background-color .2s ease;
    transition-delay: 0s;
  }

  .adq-stack {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
    width: 100%;
  }

  /* ---------- Header Right ---------- */
  .adq-head-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .adq-chip {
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
  .adq-chip b {
    color: var(--g-deep);
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }
  .adq-chip-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--sage);
  }

  /* ---------- Navigasi Tanggal ---------- */
  .adq-dates {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    width: 100%;
  }

  .adq-date {
    display: inline-flex;
    align-items: center;
    min-height: 38px;
    padding: 0 15px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: rgba(255, 255, 255, .82);
    color: var(--ink);
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, color .18s ease;
  }

  .adq-date:hover {
    transform: translateY(-2px);
    border-color: var(--g);
    background: #F4FAF5;
    color: var(--g);
  }

  .adq-date.on {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    font-weight: 800;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }

  /* ---------- Tombol ---------- */
  .adq-btn {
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
  .adq-btn:hover { transform: translateY(-2px); }
  .adq-btn:active { transform: translateY(0) scale(.97); }

  .adq-btn.g {
    background: var(--g);
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }
  .adq-btn.g:hover { background: var(--g-deep); }

  .adq-btn.line {
    background: var(--surface);
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .2);
  }
  .adq-btn.line:hover {
    background: #F4FAF5;
    border-color: var(--g);
  }
  .adq-btn.line svg {
    transition: transform .3s var(--spring);
  }
  .adq-btn.line:hover svg { transform: rotate(-12deg) scale(1.1); }
  .adq-btn.line.full { width: 100%; }

  .adq-btn.wa {
    background: #1FB85A;
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(0, 0, 0, .35);
  }
  .adq-btn.wa:hover { background: #17A04C; }

  .adq-btn.sm {
    min-height: 36px;
    padding: 0 13px;
    font-size: 12px;
    width: auto;
  }

  /* ---------- Grid Statistik & Rekap ---------- */
  .adq-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
    gap: 14px;
    width: 100%;
  }

  .adq-rekap-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
  }

  @media (max-width: 768px) {
    .adq-rekap-grid {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  .adq-s,
  .adq-card,
  .adq-item {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--line);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
  }

  .adq-wrap:not(.adq-js) .adq-lift:hover,
  .adq-wrap.adq-js .adq-lift.is-done:hover {
    transform: translateY(-4px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 22px 36px -20px rgba(19, 98, 34, .45);
  }

  .adq-spot::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: 0;
    background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .18), transparent 65%);
    transition: opacity .3s ease;
    pointer-events: none;
  }
  .adq-spot:hover::before { opacity: 1; }

  .adq-s {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 22px;
    border-radius: 22px;
  }

  .adq-s-ic {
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
  .adq-s:hover .adq-s-ic { transform: rotate(-8deg) scale(1.1); }

  .adq-s-body { min-width: 0; flex: 1; }

  .adq-s-l {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
    margin-bottom: 2px;
  }

  .adq-s-v {
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: var(--g-deep);
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
  }
  .adq-s-v .adq-of {
    font-size: .6em;
    font-weight: 700;
    color: var(--muted);
    margin-left: 1px;
  }

  .adq-s-sub {
    margin-top: 5px;
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
  }

  .adq-s.attn {
    background: #FFFDF6;
    border-color: rgba(247, 189, 83, .7);
  }
  .adq-s.attn .adq-s-ic {
    background: rgba(247, 189, 83, .28);
    color: var(--gold-deep);
  }
  .adq-s.attn .adq-s-v { color: #5C3B03; }

  .adq-s.feat {
    color: #FFFFFF;
    border-color: transparent;
    background:
      radial-gradient(80% 100% at 100% 0%, rgba(94, 163, 97, .55), transparent 65%),
      var(--g-deep);
    box-shadow: 0 20px 36px -20px rgba(11, 74, 25, .8);
  }
  .adq-s.feat::after {
    content: "";
    position: absolute;
    right: -50px;
    bottom: -60px;
    width: 220px;
    height: 220px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
  }
  .adq-s.feat .adq-s-ic {
    background: rgba(255, 255, 255, .12);
    border: 1px solid rgba(255, 255, 255, .16);
    color: var(--gold);
  }
  .adq-s.feat .adq-s-l { color: rgba(255, 255, 255, .78); }
  .adq-s.feat .adq-s-v { color: #FFFFFF; }
  .adq-s.feat .adq-s-sub { color: rgba(255, 255, 255, .7); }
  .adq-s.feat::before {
    background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, .14), transparent 65%);
  }

  /* kartu progres (cincin) */
  .adq-ringcard { gap: 18px; }
  .adq-ring-wrap {
    position: relative;
    width: 88px;
    height: 88px;
    flex-shrink: 0;
  }
  .adq-ring {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
  }
  .adq-ring circle {
    fill: none;
    stroke-width: 8;
  }
  .adq-ring-bg { stroke: #E3F0E5; }
  .adq-ring-fg {
    stroke: var(--g);
    stroke-linecap: round;
    stroke-dasharray: 214;
    stroke-dashoffset: calc(214 - 214 * var(--p, 0) / 100);
  }
  .adq-js .adq-ring-fg {
    stroke-dashoffset: 214;
    transition: stroke-dashoffset 1.3s var(--ease) .25s;
  }
  .adq-js .is-in .adq-ring-fg {
    stroke-dashoffset: calc(214 - 214 * var(--p, 0) / 100);
  }
  .adq-ring-pct {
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
  .adq-ring-pct small {
    font-size: 10px;
    font-weight: 800;
    margin-left: 1px;
    color: var(--muted);
  }

  /* ---------- Kartu umum ---------- */
  .adq-card {
    width: 100%;
    border-radius: 24px;
    padding: 20px 22px;
  }

  .adq-card-title {
    margin: 0 0 14px;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--g-ink);
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .adq-card-title svg { color: var(--g); }

  .adq-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .adq-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: var(--surface);
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    cursor: pointer;
    font-family: inherit;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, color .18s ease;
  }

  .adq-pill:hover {
    transform: translateY(-2px);
    border-color: var(--g);
    background: #F4FAF5;
  }

  .adq-pill.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  .adq-pill b {
    padding: 2px 7px;
    border-radius: 999px;
    background: #FFFDF6;
    border: 1px solid rgba(247, 189, 83, .7);
    color: var(--gold-deep);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .adq-pill.is-active b {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--g-ink);
  }

  .adq-pill-static {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 34px;
    padding: 0 13px;
    border-radius: 999px;
    background: #F1F8F2;
    border: 1px solid var(--line);
    font-size: 12.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    color: var(--ink);
  }

  /* ---------- Pencarian & Filter ---------- */
  .adq-filter-panel {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 18px 20px;
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
  }

  .adq-search-box {
    position: relative;
    width: 100%;
    margin-bottom: 12px;
  }

  .adq-search {
    width: 100%;
    height: 42px;
    padding: 0 42px 0 16px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: var(--surface);
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink);
    outline: none;
    font-family: inherit;
    transition: border-color .18s ease, box-shadow .18s ease;
  }

  .adq-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .12);
  }

  .adq-clear {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 0;
    background: #E8F4EA;
    color: var(--g);
    font-weight: 800;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
  }

  .adq-filter-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
  }

  .adq-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .adq-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: var(--surface);
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    cursor: pointer;
    font-family: inherit;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, color .18s ease;
  }

  .adq-tab:hover {
    transform: translateY(-1px);
    border-color: var(--g);
    background: #F4FAF5;
  }

  .adq-tab.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  .adq-select {
    min-width: 220px;
    min-height: 38px;
    padding: 6px 14px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: var(--surface);
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 700;
    font-family: inherit;
    outline: none;
  }

  .adq-select:focus {
    border-color: var(--g);
  }

  /* ---------- Daftar Item Antrean ---------- */
  .adq-list {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
    width: 100%;
  }

  .adq-item {
    width: 100%;
    border-radius: 24px;
    padding: 20px 22px;
  }

  .adq-item.cooking {
    background: #FFFDF6;
    border: 1.5px solid rgba(247, 189, 83, .8);
    border-left: 5px solid var(--gold);
  }

  .adq-item-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
  }

  .adq-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--g-deep);
  }

  .adq-customer {
    margin-left: 4px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    font-weight: 700;
    color: var(--muted);
  }

  .adq-batch-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 999px;
    background: #FFFDF6;
    border: 1px solid rgba(247, 189, 83, .75);
    color: var(--gold-deep);
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    margin-left: 6px;
  }

  .adq-multi-tag {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g-deep);
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    margin-left: 6px;
  }

  .adq-extra-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, .65);
    color: #8A5200;
    font-size: 11px;
    font-weight: 800;
  }

  /* Daftar multi-item dalam satu pesanan */
  .adq-detail-stack {
    display: grid;
    gap: 10px;
    margin-top: 12px;
  }

  .adq-detail-box {
    padding: 12px 14px;
    border-radius: 16px;
    background: #F7FBF8;
    border: 1px solid rgba(19, 98, 34, .11);
  }
  .adq-detail-box.is-extra {
    background: #FFFCF5;
    border-color: rgba(247, 189, 83, .45);
  }
  .adq-item.cooking .adq-detail-box {
    background: rgba(255, 255, 255, .82);
    border-color: rgba(247, 189, 83, .45);
  }

  .adq-pkg {
    font-size: 15.5px;
    font-weight: 800;
    color: var(--g-ink);
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .adq-porsi-pill {
    font-size: 12px;
    font-weight: 800;
    color: var(--g-deep);
    background: #E8F4EA;
    padding: 2px 9px;
    border-radius: 999px;
    font-variant-numeric: tabular-nums;
  }

  /* Badge jenis item */
  .adq-kind {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    background: #EDF6EE;
    color: var(--g);
    font-size: 11.5px;
    font-weight: 800;
    flex: none;
  }
  .adq-kind.k-makanan { background: #FFF8E7; color: #8A5200; }
  .adq-kind.k-minuman { background: #EEF5FB; color: #1E4E79; }

  .adq-sub {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--muted);
    font-variant-numeric: tabular-nums;
    margin-top: 4px;
  }

  .adq-mod-wrap {
    margin-top: 8px;
  }

  .adq-mod-label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--muted);
    margin-bottom: 5px;
  }

  .adq-mods {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
  }

  .adq-mod {
    padding: 4px 11px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g);
    font-size: 12px;
    font-weight: 700;
  }

  .adq-note {
    margin-top: 12px;
    padding: 10px 14px;
    border-radius: 14px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: var(--red);
    font-size: 12.5px;
    font-weight: 600;
  }

  .adq-acts {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px dashed var(--line);
  }

  .adq-acts form.grow {
    flex: 1 1 160px;
    margin: 0;
  }

  /* ---------- Baris Selesai ---------- */
  .adq-day {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    width: 100%;
    padding: 14px 12px;
    border-radius: 14px;
    border-bottom: 1px solid rgba(19, 98, 34, .08);
    transition: background-color .18s ease;
  }
  .adq-day:hover { background: #F4FAF5; }
  .adq-day:last-child { border-bottom: 0; }

  .adq-day-items {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    margin-top: 5px;
  }

  .adq-day-acts {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  /* ---------- Kosong & Paginasi ---------- */
  .adq-empty {
    width: 100%;
    text-align: center;
    padding: 32px 18px;
    border-radius: 16px;
    background: #F7FBF8;
    border: 1px dashed rgba(19, 98, 34, .22);
    color: var(--muted);
    font-size: 13px;
    font-weight: 600;
  }
  .adq-empty[hidden] { display: none !important; }
  .adq-empty > svg {
    color: var(--sage);
    animation: adqFloat 4s ease-in-out infinite;
  }
  .adq-empty-title { font-weight: 800; color: var(--g-ink); margin-top: 8px; }
  .adq-empty-sub { margin-top: 4px; }

  @keyframes adqFloat {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-5px); }
  }

  .adq-pager {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 14px;
    font-size: 12.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    color: var(--muted);
  }
  .adq-pg-btns {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .adq-pg-btn {
    min-width: 38px;
    height: 38px;
    padding: 0 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: var(--surface);
    color: var(--g);
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-variant-numeric: tabular-nums;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, color .18s ease;
  }
  .adq-pg-btn:hover:not(:disabled):not(.is-active) {
    background: #F4FAF5;
    border-color: var(--g);
    transform: translateY(-2px);
  }
  .adq-pg-btn:active:not(:disabled) { transform: scale(.94); }
  .adq-pg-btn.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }
  .adq-pg-btn:disabled {
    opacity: .4;
    cursor: not-allowed;
  }

  @media (max-width: 768px) {
    .adq-btn, .adq-btn.sm, .adq-pg-btn, .adq-date, .adq-pill, .adq-tab, .adq-select {
      min-height: 44px;
    }
    .adq-pg-btn { min-width: 44px; height: 44px; }
    .adq-select { width: 100%; }
    .adq-pager { justify-content: center; }
  }

  @keyframes adqRow {
    from { opacity: 0; transform: translateX(-12px); }
    to   { opacity: 1; transform: none; }
  }

  @media (prefers-reduced-motion: reduce) {
    .adq-wrap *, .adq-wrap *::before, .adq-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
    .adq-js .adq-reveal { opacity: 1; transform: none; }
  }

  /* SweetAlert */
  .swal2-popup.ad-swal {
    border-radius: 24px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    padding: 1.6em 1.4em 1.4em;
  }
  .swal2-popup.ad-swal .swal2-title { font-weight: 800; letter-spacing: -.02em; }
  .swal2-popup.ad-swal .swal2-styled { border-radius: 12px; font-weight: 800; }

  /* ---------- Cetak ---------- */
  @media print {
    .adq-js .adq-reveal { opacity: 1 !important; transform: none !important; }
    .adq-wrap *, .adq-wrap *::before, .adq-wrap *::after {
      animation: none !important;
      transition: none !important;
      box-shadow: none !important;
    }
    .adq-s.feat { background: #FFFFFF !important; color: #000000 !important; border: 1px solid #999999 !important; }
    .adq-s.feat .adq-s-l, .adq-s.feat .adq-s-v, .adq-s.feat .adq-s-sub { color: #000000 !important; }
    .adq-s.feat::after { display: none !important; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
  // Ambil hari ke berapa jadwal ini berjalan
  $ambilHariKe = function ($jadwal, $p) {
      $hk = (int) ($jadwal->hari_ke ?? 0);
      if ($hk > 0) return $hk;

      $mulai = $p->tanggal_mulai ?? null;
      $tglJadwal = $jadwal->tanggal ?? null;
      if ($mulai && $tglJadwal) {
          try {
              $diff = \Carbon\Carbon::parse($mulai)->startOfDay()->diffInDays(\Carbon\Carbon::parse($tglJadwal)->startOfDay(), false);
              return max(1, (int) $diff + 1);
          } catch (\Throwable $e) {
              return 1;
          }
      }

      return 1;
  };

  // Cek apakah SATU BARIS detail_pesanan ini adalah PAKET HARIAN:
  // Hanya bernilai true bila baris ini punya paket_diet_id atau qty > 1 (jumlah hari paket).
  // Item satuan / porsian 1 kali (paket_diet_id kosong & qty <= 1) bernilai false!
  $adalahBarisPaketHarian = function ($d, $p) {
      $qtyBaris = max(1, (int) ($d->qty ?? 1));
      return !empty($d->paket_diet_id) || $qtyBaris > 1;
  };

  // Normalisasi 1 baris detail_pesanan
  $normalisasiDetail = function ($d, $jadwal, $p) use ($adalahBarisPaketHarian) {
      $isPaketHarian = $adalahBarisPaketHarian($d, $p);
      $durasiPesanan = max(1, (int) ($p->durasi_hari ?? 1));
      $qtyBaris = max(1, (int) ($d->qty ?? 1));

      if ($isPaketHarian) {
          // Paket harian: qty menyimpan jumlah hari (mis. 7), dimasak 1 porsi per hari pada tiap jadwal harinya
          $porsiPerHari = 1;
          $durasiHari = max($qtyBaris, $durasiPesanan);
          $modeFinal = 'harian';
      } else {
          // Item porsian / satuan: qty menyimpan jumlah porsi (mis. 1), hanya dimasak pada hari berlakunya
          $porsiPerHari = $qtyBaris;
          $durasiHari = 1;
          $modeFinal = 'porsian';
      }

      $nama = $d->nama_item
          ?? ($d->paketDiet->nama ?? ($p->paketDiet->nama ?? 'Item Pesanan'));

      $isiMenuText = $d->isi_menu ?? ($d->paketDiet->isi_menu ?? ($p->paketDiet->isi_menu ?? null));

      return (object) [
          'raw'           => $d,
          'paket_diet_id' => $d->paket_diet_id ?? null,
          'nama_item'     => $nama,
          'isi_menu'      => $isiMenuText,
          'mode'          => $modeFinal,
          'hari'          => $durasiHari,
          'qty'           => $qtyBaris,
          'porsi'         => $porsiPerHari,
          'is_extra'      => !$isPaketHarian,
          'kustomisasi'   => collect($d->kustomisasi ?? $d->opsi_kustomisasi ?? $d->kustomisasis ?? []),
          'paket_diet'    => $d->paketDiet ?? ($p->paketDiet ?? null),
      ];
  };

  // Cek apakah item berlaku pada hari_ke tertentu:
  // - Paket harian ($det->mode === 'harian'): berlaku di hari 1..$det->hari
  // - Item porsian / satuan ($det->mode === 'porsian'): hanya berlaku di Hari ke-1
  $itemBerlakuDiHari = function ($det, $hariKe) {
      if ($det->mode === 'harian') {
          return (int) $hariKe >= 1 && (int) $hariKe <= max(1, (int) $det->hari);
      }
      return (int) $hariKe === 1;
  };

  // Ambil SEMUA detail item dari relasi detailPesanan / details pesanan yang berlaku di hari tersebut
  $ambilDetails = function ($jadwal) use ($normalisasiDetail, $ambilHariKe, $itemBerlakuDiHari) {
      $p = $jadwal->pesanan;
      $hariKe = $ambilHariKe($jadwal, $p);
      $items = collect();

      $pushCollection = function ($col) use (&$items, $normalisasiDetail, $jadwal, $p) {
          foreach (collect($col) as $d) {
              $items->push($normalisasiDetail($d, $jadwal, $p));
          }
      };

      if ($p) {
          if ($p->relationLoaded('detailPesanan') && $p->detailPesanan->isNotEmpty()) {
              $pushCollection($p->detailPesanan);
          } elseif ($p->relationLoaded('details') && $p->details->isNotEmpty()) {
              $pushCollection($p->details);
          } elseif (method_exists($p, 'detailPesanan')) {
              $loaded = $p->detailPesanan()->get();
              if ($loaded->isNotEmpty()) {
                  $pushCollection($loaded);
              }
          } elseif (method_exists($p, 'details')) {
              $loaded = $p->details()->get();
              if ($loaded->isNotEmpty()) {
                  $pushCollection($loaded);
              }
          }

          if ($items->isEmpty() && class_exists(\Illuminate\Support\Facades\Schema::class) && \Illuminate\Support\Facades\Schema::hasTable('detail_pesanan')) {
              try {
                  $rows = \Illuminate\Support\Facades\DB::table('detail_pesanan')
                      ->where('pesanan_id', $p->id)
                      ->get();
                  if ($rows->isNotEmpty()) {
                      $pushCollection($rows);
                  }
              } catch (\Throwable $e) {
                  // abaikan jika error query
              }
          }
      }

      if ($items->isEmpty()) {
          $fallback = (object) [
              'paket_diet_id' => $p->paket_diet_id ?? null,
              'nama_item'     => $p->paketDiet->nama ?? ($p->nama_item ?? 'Paket Diet'),
              'isi_menu'      => $p->paketDiet->isi_menu ?? null,
              'qty'           => $p->durasi_hari ?? 1,
              'kustomisasi'   => collect(),
              'paketDiet'     => $p->paketDiet ?? null,
          ];
          $items->push($normalisasiDetail($fallback, $jadwal, $p));
      }

      return $items->filter(fn ($det) => $itemBerlakuDiHari($det, $hariKe))->values();
  };

  // Hitung durasi hari efektif pesanan: bila hanya porsian/1 kali tanpa paket harian, hasilnya 1
  $durasiHariEfektif = function ($jadwal, $p) use ($adalahBarisPaketHarian) {
      $all = collect();
      if ($p && $p->relationLoaded('detailPesanan') && $p->detailPesanan->isNotEmpty()) {
          $all = $p->detailPesanan;
      } elseif ($p && $p->relationLoaded('details') && $p->details->isNotEmpty()) {
          $all = $p->details;
      } elseif ($p && method_exists($p, 'detailPesanan')) {
          $all = $p->detailPesanan;
      } elseif ($p && method_exists($p, 'details')) {
          $all = $p->details;
      }

      $adaPaketHarian = collect($all)->contains(fn ($d) => $adalahBarisPaketHarian($d, $p));

      if (!$adaPaketHarian) {
          return 1;
      }

      return max(1, (int) ($p->durasi_hari ?? 1));
  };

  // Helper: tentukan jenis item (paket / makanan / minuman)
  $jenisItem = function ($det) {
      $namaLower = strtolower(trim((string) ($det->nama_item ?? '')));
      if (!empty($det->paket_diet_id) || $det->mode === 'harian') {
          return 'paket';
      }
      if (preg_match('/\b(wedang|jus|juice|es |teh|kopi|milk|smoothie|infused|air)\b/', $namaLower)) {
          return 'minuman';
      }
      return 'makanan';
  };

  // Helper: label jenis untuk tampilan
  $labelJenis = fn ($jenis) => $jenis === 'paket' ? 'Paket' : ($jenis === 'minuman' ? 'Minuman' : 'Makanan');

  // Helper: signature batch produksi (item + opsi kustomisasi + catatan sama)
  $sigItem = function ($det, $pesanan) {
      $ops = ($det && $det->kustomisasi)
          ? collect($det->kustomisasi)->map(fn ($k) => ($k->kelompok ?? '') . ':' . ($k->nama ?? ''))->sort()->implode(',')
          : '';
      $cat = trim((string) ($pesanan->catatan ?? ''));
      return strtolower(trim(($det->nama_item ?? '-') . '|' . $ops . '|' . $cat));
  };

  // Hitung total porsi per batch di antrean aktif
  $batchPorsiCounts = [];
  $belumPorsi = 0;
  $selesaiPorsi = 0;

  foreach ($antrean as $itemJ) {
      foreach ($ambilDetails($itemJ) as $det) {
          $belumPorsi += $det->porsi;
          $sigKey = $sigItem($det, $itemJ->pesanan);
          $batchPorsiCounts[$sigKey] = ($batchPorsiCounts[$sigKey] ?? 0) + $det->porsi;
      }
  }

  foreach ($siap as $itemS) {
      foreach ($ambilDetails($itemS) as $det) {
          $selesaiPorsi += $det->porsi;
      }
  }

  // Rekap untuk cetak (mendukung multi-item per pesanan & jumlah porsi pada hari aktif)
  $rekapCetakItem = [];
  $rekapCetakOpsi = [];
  $rekapCetakBatch = [];
  $rekapOpsi = [];

  foreach (['belum' => $antrean, 'selesai' => $siap] as $tahap => $koleksi) {
      foreach ($koleksi as $rowJ) {
          $rowP = $rowJ->pesanan;
          $catatanStr = trim((string) ($rowP->catatan ?? ''));

          foreach ($ambilDetails($rowJ) as $rowD) {
              $namaItem = $rowD->nama_item ?? '-';
              $jenis = $jenisItem($rowD);
              $porsi = max(1, (int) ($rowD->porsi ?? 1));
              $menuList = !empty($rowD->isi_menu) ? $rowD->isi_menu : '-';

              $keyItem = strtolower($jenis . '|' . $namaItem);
              if (!isset($rekapCetakItem[$keyItem])) {
                  $rekapCetakItem[$keyItem] = [
                      'nama'    => $namaItem,
                      'jenis'   => $labelJenis($jenis),
                      'menus'   => $menuList,
                      'belum'   => 0,
                      'selesai' => 0,
                      'total'   => 0,
                  ];
              }
              $rekapCetakItem[$keyItem][$tahap] += $porsi;
              $rekapCetakItem[$keyItem]['total'] += $porsi;

              $opsiStrings = [];
              if (!empty($rowD->kustomisasi) && collect($rowD->kustomisasi)->isNotEmpty()) {
                  foreach ($rowD->kustomisasi as $k) {
                      $opsiLabel = trim(($k->kelompok ?? '') . ': ' . ($k->nama ?? ''));
                      if ($opsiLabel === ':') continue;
                      $opsiStrings[] = $opsiLabel;

                      if (!isset($rekapCetakOpsi[$opsiLabel])) {
                          $rekapCetakOpsi[$opsiLabel] = [
                              'nama'    => $opsiLabel,
                              'belum'   => 0,
                              'selesai' => 0,
                              'total'   => 0,
                          ];
                      }
                      $rekapCetakOpsi[$opsiLabel][$tahap] += $porsi;
                      $rekapCetakOpsi[$opsiLabel]['total'] += $porsi;

                      if ($tahap === 'belum') {
                          $rekapOpsi[$opsiLabel] = ($rekapOpsi[$opsiLabel] ?? 0) + $porsi;
                      }
                  }
              }

              sort($opsiStrings);
              $opsiJoined = !empty($opsiStrings) ? implode(', ', $opsiStrings) : 'Standar (tanpa kustomisasi)';
              $bKey = strtolower($jenis . '|' . $namaItem . '||' . $opsiJoined . '||' . $catatanStr);

              if (!isset($rekapCetakBatch[$bKey])) {
                  $rekapCetakBatch[$bKey] = [
                      'jenis'   => $labelJenis($jenis),
                      'item'    => $namaItem,
                      'opsi'    => $opsiJoined,
                      'catatan' => $catatanStr !== '' ? $catatanStr : '-',
                      'belum'   => 0,
                      'selesai' => 0,
                      'total'   => 0,
                  ];
              }
              $rekapCetakBatch[$bKey][$tahap] += $porsi;
              $rekapCetakBatch[$bKey]['total'] += $porsi;
          }
      }
  }

  arsort($rekapOpsi);

  // Rekap ringkas di layar: per nama item (total porsi pada antrean aktif)
  $rekapItem = [];
  foreach ($antrean as $rowJ) {
      foreach ($ambilDetails($rowJ) as $rowD) {
          $nama = trim((string) ($rowD->nama_item ?? '-'));
          $rekapItem[$nama] = ($rekapItem[$nama] ?? 0) + max(1, (int) ($rowD->porsi ?? 1));
      }
  }
  arsort($rekapItem);

  $printRekapPayload = [
      'brand'         => strtoupper(config('fitmeal.nama', 'FitMeal Daily')),
      'tanggal'       => Fmt::tgl($tanggal, 'l, d F Y'),
      'dicetak'       => now()->format('d/m/Y H:i') . ' WIB',
      'belum_count'   => $belumPorsi,
      'selesai_count' => $selesaiPorsi,
      'total_count'   => $belumPorsi + $selesaiPorsi,
      'item'          => array_values($rekapCetakItem),
      'opsi'          => array_values($rekapCetakOpsi),
      'batch'         => array_values($rekapCetakBatch),
  ];

  $totalPorsi = $belumPorsi + $selesaiPorsi;
  $pctSelesai = $totalPorsi > 0 ? (int) round($selesaiPorsi / $totalPorsi * 100) : 0;
@endphp

<div class="fp adq-wrap" id="dapurAntreanApp" data-per-page="6">
  <div class="fp-head fp-rise fp-noprint">
    <div><h1 class="fp-title">Antrean Masak</h1></div>
    <div class="adq-head-right">
      <span class="adq-chip">
        <span class="adq-chip-dot"></span>
        {{ Fmt::tgl($tanggal, 'l, d F Y') }}
        <b id="adqClock"></b>
      </span>
      <button type="button" class="adq-btn line" id="btnPrintRekapProduksi">
        <x-fp-i name="printer" :size="16" /> Cetak rekap produksi
      </button>
    </div>
  </div>

  <div class="adq-stack">
    <nav class="adq-dates fp-noprint adq-reveal" style="--i:1" aria-label="Tanggal masak">
      @foreach($hari as $h)
        @php $isSame = $tanggal->isSameDay($h['tanggal']) ? 'on' : ''; @endphp
        <a href="{{ route('dapur.dashboard', ['tanggal' => $h['tanggal']->toDateString()]) }}" class="adq-date {{ $isSame }}">
          {{ $h['label'] }}, {{ Fmt::tgl($h['tanggal'], 'd M') }}
        </a>
      @endforeach
    </nav>

    <section class="adq-stats" aria-label="Ringkasan antrean">
      <div class="adq-s adq-ringcard adq-spot adq-lift adq-reveal" style="--i:1">
        <div class="adq-ring-wrap">
          <svg class="adq-ring" viewBox="0 0 80 80" aria-hidden="true">
            <circle class="adq-ring-bg" cx="40" cy="40" r="34"/>
            <circle class="adq-ring-fg" cx="40" cy="40" r="34" style="--p:{{ $pctSelesai }}"/>
          </svg>
          <div class="adq-ring-pct"><span data-count="{{ $pctSelesai }}">{{ $pctSelesai }}</span><small>%</small></div>
        </div>
        <div class="adq-s-body">
          <div class="adq-s-l">Progres masak</div>
          <div class="adq-s-v"><span data-count="{{ $selesaiPorsi }}">{{ $selesaiPorsi }}</span><span class="adq-of">/{{ $totalPorsi }}</span></div>
          <div class="adq-s-sub">
            @if($totalPorsi < 1)
              Belum ada jadwal masak
            @elseif($belumPorsi > 0)
              Tersisa {{ $belumPorsi }} porsi ({{ $antrean->count() }} pesanan)
            @else
              Semua sudah selesai
            @endif
          </div>
        </div>
      </div>

      <div class="adq-s {{ $belumPorsi > 0 ? 'attn' : '' }} adq-spot adq-lift adq-reveal" style="--i:2">
        <span class="adq-s-ic"><x-fp-i name="flame" :size="20" /></span>
        <div class="adq-s-body">
          <div class="adq-s-l">Perlu dimasak</div>
          <div class="adq-s-v"><span data-count="{{ $belumPorsi }}">{{ $belumPorsi }}</span></div>
          <div class="adq-s-sub">{{ $antrean->count() }} pesanan aktif</div>
        </div>
      </div>

      <div class="adq-s feat adq-spot adq-lift adq-reveal" style="--i:3">
        <span class="adq-s-ic"><x-fp-i name="check" :size="20" /></span>
        <div class="adq-s-body">
          <div class="adq-s-l">Selesai, tunggu kabar admin</div>
          <div class="adq-s-v"><span data-count="{{ $selesaiPorsi }}">{{ $selesaiPorsi }}</span></div>
          <div class="adq-s-sub">{{ $siap->count() }} pesanan siap</div>
        </div>
      </div>
    </section>

    @if($antrean->isNotEmpty())
      <div class="adq-rekap-grid">
        <section class="adq-card adq-spot adq-lift adq-reveal" style="--i:1">
          <h2 class="adq-card-title"><x-fp-i name="package" :size="20" /> Rekap per item</h2>
          <div class="adq-pills" id="rekapPaketPills">
            <button type="button" class="adq-pill is-active" data-paket="">
              Semua item <b>{{ $belumPorsi }} porsi</b>
            </button>
            @foreach($rekapItem as $nama => $jml)
              <button type="button" class="adq-pill" data-paket="{{ strtolower(trim($nama)) }}">
                {{ $nama }} <b>{{ $jml }}</b>
              </button>
            @endforeach
          </div>
        </section>

        <section class="adq-card adq-spot adq-lift adq-reveal" style="--i:2">
          <h2 class="adq-card-title"><x-fp-i name="utensils" :size="20" /> Rekap kustomisasi</h2>
          <div class="adq-pills">
            @forelse($rekapOpsi as $nama => $jml)
              <span class="adq-pill-static">{{ $nama }} <b>{{ $jml }}×</b></span>
            @empty
              <span class="adq-sub">Tidak ada kustomisasi</span>
            @endforelse
          </div>
        </section>
      </div>
    @endif

    <div class="adq-filter-panel fp-noprint adq-reveal" style="--i:1">
      <div class="adq-search-box">
        <input type="text" id="dapurSearch" class="adq-search" placeholder="Cari kode pesanan, pelanggan, item, atau kustomisasi..." autocomplete="off">
        <button type="button" id="dapurSearchClear" class="adq-clear" aria-label="Hapus pencarian">✕</button>
      </div>

      <div class="adq-filter-line">
        <div class="adq-tabs" role="tablist" aria-label="Filter status masak">
          <button type="button" class="adq-tab is-active" data-st="">
            Semua <span>({{ $antrean->count() }})</span>
          </button>
          <button type="button" class="adq-tab" data-st="menunggu">
            Menunggu <span>({{ $antrean->where('status', 'menunggu')->count() }})</span>
          </button>
          <button type="button" class="adq-tab" data-st="dimasak">
            Sedang dimasak <span>({{ $antrean->where('status', 'dimasak')->count() }})</span>
          </button>
        </div>

        <select id="dapurPaketSelect" class="adq-select" aria-label="Filter per item">
          <option value="">Semua item</option>
          @foreach($rekapItem as $nama => $jml)
            <option value="{{ strtolower(trim($nama)) }}">{{ $nama }} ({{ $jml }} porsi)</option>
          @endforeach
        </select>
      </div>
    </div>

    <section aria-label="Daftar antrean masak">
      <div class="adq-list" id="dapurAntreanList">
        @foreach($antrean as $j)
          @php
            $p = $j->pesanan;
            $hariKe = $ambilHariKe($j, $p);
            $durasiEfektif = $durasiHariEfektif($j, $p);
            $details = $ambilDetails($j);
            $itemNames = $details->map(fn ($d) => strtolower(trim((string) ($d->nama_item ?? ''))))->filter()->unique()->values();
            $batchSigs = $details->map(fn ($d) => $sigItem($d, $p))->filter()->unique()->values();
            $totalPorsiPesanan = $details->sum('porsi');

            $searchParts = [
                $p->kode_pesanan ?? '',
                $p->user->name ?? '',
                $p->catatan ?? '',
            ];
            foreach ($details as $d) {
                $searchParts[] = $d->nama_item ?? '';
                $searchParts[] = $labelJenis($jenisItem($d));
                if (!empty($d->kustomisasi)) {
                    foreach ($d->kustomisasi as $k) {
                        $searchParts[] = ($k->kelompok ?? '') . ' ' . ($k->nama ?? '');
                    }
                }
            }
            $searchText = strtolower(implode(' ', $searchParts));
          @endphp
          <article
            class="adq-item adq-spot adq-lift {{ $j->status === 'dimasak' ? 'cooking' : '' }}"
            data-q-item
            data-st="{{ $j->status }}"
            data-pakets="{{ $itemNames->implode('||') }}"
            data-batches="{{ $batchSigs->implode('||') }}"
            data-search="{{ $searchText }}"
          >
            <div class="adq-item-top">
              <div>
                <div class="adq-code">
                  {{ $p->kode_pesanan }}
                  <span class="adq-customer">&middot; {{ \Illuminate\Support\Str::before($p->user->name ?? 'Pelanggan', ' ') }}</span>
                  <span class="adq-multi-tag">Hari ke-{{ $hariKe }} / {{ $durasiEfektif }}</span>
                  @if($details->count() > 1)
                    <span class="adq-multi-tag">{{ $details->count() }} item · {{ $totalPorsiPesanan }} porsi</span>
                  @endif
                </div>
                <div class="adq-sub">
                  Total dimasak hari ini: <strong>{{ $totalPorsiPesanan }} porsi</strong>
                </div>
              </div>
              @include('partials.fp-badge', ['s' => $j->status, 'label' => $j->status_label])
            </div>

            <div class="adq-detail-stack">
              @foreach($details as $d)
                @php
                  $jenis = $jenisItem($d);
                  $labelJ = $labelJenis($jenis);
                  $sigKey = $sigItem($d, $p);
                  $samaPorsi = $batchPorsiCounts[$sigKey] ?? $d->porsi;
                @endphp
                <div class="adq-detail-box {{ !empty($d->is_extra) ? 'is-extra' : '' }}">
                  <div class="adq-pkg">
                    <span class="adq-kind k-{{ $jenis }}">{{ $labelJ }}</span>
                    <span>{{ $d->nama_item }}</span>
                    <span class="adq-porsi-pill">{{ $d->porsi }} porsi</span>
                    @if(!empty($d->is_extra))
                      <span class="adq-extra-tag">Porsian (1 kali)</span>
                    @endif
                    @if($samaPorsi > $d->porsi)
                      <span class="adq-batch-tag" title="Total {{ $samaPorsi }} porsi identik di antrean hari ini">
                        Batch sama: {{ $samaPorsi }} porsi
                      </span>
                    @endif
                  </div>

                  <div class="adq-sub">
                    @if($d->mode === 'harian')
                      Paket harian · hari ke-{{ $hariKe }} dari {{ $d->hari }} hari
                    @else
                      Porsian (1 kali saja) · {{ $d->porsi }} porsi
                    @endif
                  </div>

                  @if(!empty($d->isi_menu))
                    <div class="adq-sub">Menu: {{ $d->isi_menu }}</div>
                  @endif

                  @if(!empty($d->kustomisasi) && collect($d->kustomisasi)->isNotEmpty())
                    <div class="adq-mod-wrap">
                      <div class="adq-mod-label">Kustomisasi item</div>
                      <div class="adq-mods">
                        @foreach($d->kustomisasi as $k)
                          <span class="adq-mod">{{ $k->kelompok }}: {{ $k->nama }}</span>
                        @endforeach
                      </div>
                    </div>
                  @endif
                </div>
              @endforeach
            </div>

            @if($p->catatan)
              <div class="adq-note"><b>Catatan diet:</b> {{ $p->catatan }}</div>
            @endif

            <div class="adq-acts fp-noprint">
              @if($j->status === 'menunggu')
                <form method="POST" action="{{ route('dapur.mulai', $j) }}" class="grow">
                  @csrf
                  <button type="submit" class="adq-btn line full"><x-fp-i name="flame" :size="16" /> Mulai masak</button>
                </form>
              @endif
              <button type="button" class="adq-btn line" data-label-url="{{ route('dapur.label', $j) }}" title="Pratinjau dan cetak label 80mm" aria-label="Label kotak {{ $p->kode_pesanan }}">
                <x-fp-i name="printer" :size="16" /> Label
              </button>
              <form method="POST" action="{{ route('dapur.siap', $j) }}" class="grow" data-confirm="Pesanan {{ $p->kode_pesanan }} ({{ $totalPorsiPesanan }} porsi) sudah selesai dimasak dan dikemas?" data-confirm-text="Data masuk ke admin untuk dikabari ke pelanggan." data-confirm-ok="Ya, selesai">
                @csrf
                <button type="submit" class="adq-btn g"><x-fp-i name="check" :size="16" /> Selesai dimasak</button>
              </form>
            </div>
          </article>
        @endforeach
      </div>

      <div class="adq-empty" id="dapurAntreanEmpty" @if($antrean->isNotEmpty()) hidden @endif>
        <x-fp-i name="chef" :size="32" />
        <div class="adq-empty-title">Antrean kosong</div>
        <div class="adq-sub adq-empty-sub">Tidak ada pesanan yang perlu dimasak pada tanggal atau filter ini.</div>
        <button type="button" class="adq-btn line sm" id="dapurResetAll" style="margin-top:12px" @if($antrean->isEmpty()) hidden @endif>Reset pencarian &amp; filter</button>
      </div>

      <nav class="adq-pager fp-noprint" id="dapurAntreanPager" aria-label="Navigasi halaman"></nav>
    </section>

    @if($siap->isNotEmpty())
      <section class="adq-card fp-noprint adq-reveal" style="--i:1" data-fp-scope data-per-page="5">
        <h2 class="adq-card-title"><x-fp-i name="truck" :size="20" /> Selesai, menunggu kabar admin</h2>
        <div data-fp-items>
          @foreach($siap as $j)
            @php
              $detailsSiap = $ambilDetails($j);
              $totalPorsiSiap = $detailsSiap->sum('porsi');
            @endphp
            <div class="adq-day" data-fp-item>
              <div>
                <span class="adq-code">{{ $j->pesanan->kode_pesanan }}</span>
                <span class="adq-sub">
                  &middot; {{ $totalPorsiSiap }} porsi
                  @if($j->siap_pada)
                    &middot; selesai {{ $j->siap_pada->diffForHumans() }}
                  @endif
                </span>
                <div class="adq-day-items">
                  @foreach($detailsSiap as $dp)
                    @php $jSiap = $jenisItem($dp); @endphp
                    <span class="adq-sub" style="margin-top:0">
                      <span class="adq-kind k-{{ $jSiap }}">{{ $labelJenis($jSiap) }}</span>
                      <strong>{{ $dp->nama_item }}</strong> ({{ $dp->porsi }} porsi{{ $dp->mode === 'harian' ? ', harian' : ', porsian' }})@if(!$loop->last),@endif
                    </span>
                  @endforeach
                </div>
              </div>
              <div class="adq-day-acts">
                <button type="button" class="adq-btn line sm" data-label-url="{{ route('dapur.label', $j) }}" title="Cetak ulang label" aria-label="Cetak ulang label {{ $j->pesanan->kode_pesanan }}">
                  <x-fp-i name="printer" :size="15" /> Label
                </button>
                <a href="{{ $j->waAdminLink() }}" target="_blank" rel="noopener" class="adq-btn wa sm">
                  <x-fp-i name="whatsapp" :size="15" /> Ingatkan admin
                </a>
              </div>
            </div>
          @endforeach
        </div>
        <nav data-fp-pager aria-label="Navigasi halaman selesai"></nav>
      </section>
    @endif
  </div>

  <div class="fp-modal" id="fpLabelModal" role="dialog" aria-modal="true" aria-label="Pratinjau label 80mm">
    <div class="fp-modal-box">
      <iframe title="Pratinjau label" src="about:blank"></iframe>
      <div class="fp-modal-bar">
        <button type="button" class="adq-btn line sm" data-close>Tutup</button>
        <div class="adq-day-acts">
          <a href="#" data-open hidden aria-hidden="true"></a>
          <button type="button" class="adq-btn g sm" data-print><x-fp-i name="printer" :size="15" /> Cetak 80mm</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="application/json" id="dkPrintRekapData">@json($printRekapPayload)</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('dapurAntreanApp');
  if (!wrap) return;

  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function removeInjectedEyeButtons() {
    wrap.querySelectorAll('[data-fp-detail], .fp-iconbtn.is-detail, .fp-detail-btn').forEach((el) => el.remove());
  }
  removeInjectedEyeButtons();
  const eyeObserver = new MutationObserver(removeInjectedEyeButtons);
  eyeObserver.observe(wrap, { childList: true, subtree: true });

  wrap.addEventListener('click', (e) => {
    if (e.target.closest('.adq-day') && !e.target.closest('a, button')) {
      e.stopPropagation();
    }
  }, true);

  /* ---------- Jam ---------- */
  const clockEl = document.getElementById('adqClock');
  function tick() {
    if (!clockEl) return;
    clockEl.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
  }
  tick();
  setInterval(tick, 20000);

  /* ---------- Hitung naik angka statistik ---------- */
  const nf = new Intl.NumberFormat('id-ID');
  const easeOut = (t) => 1 - Math.pow(1 - t, 3);
  function countUp(el) {
    const orig = el.textContent.trim();
    const target = parseFloat(el.dataset.count);
    if (!isFinite(target) || target === 0 || reduceMotion) return;
    const t0 = performance.now();
    el.textContent = '0';
    (function frame(now) {
      const t = Math.min(1, (now - t0) / 1100);
      el.textContent = nf.format(Math.round(target * easeOut(t)));
      if (t < 1) requestAnimationFrame(frame);
      else el.textContent = orig;
    })(t0);
  }

  /* ---------- Reveal & sorot kursor ---------- */
  if (!reduceMotion) {
    wrap.classList.add('adq-js');
    const show = (el) => {
      el.classList.add('is-in');
      el.querySelectorAll('[data-count]').forEach(countUp);
      setTimeout(() => el.classList.add('is-done'), 1200);
    };
    const els = wrap.querySelectorAll('.adq-reveal');
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
          if (!en.isIntersecting) return;
          show(en.target);
          io.unobserve(en.target);
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
      els.forEach((el) => io.observe(el));
    } else {
      els.forEach(show);
    }

    if (window.matchMedia('(hover: hover)').matches) {
      wrap.querySelectorAll('.adq-spot').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
          const r = el.getBoundingClientRect();
          el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
          el.style.setProperty('--my', (e.clientY - r.top) + 'px');
        });
      });
    }
  }

  /* ---------- Cetak rekap produksi ---------- */
  const printBtn = document.getElementById('btnPrintRekapProduksi');
  const payloadEl = document.getElementById('dkPrintRekapData');

  function escHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function printRekapProduksiOnly() {
    if (!payloadEl) return;
    let data;
    try {
      data = JSON.parse(payloadEl.textContent || '{}');
    } catch (e) {
      return;
    }

    const paketRows = (data.item && data.item.length)
      ? data.item.map((r, i) => `
          <tr>
            <td class="c">${i + 1}</td>
            <td><strong>${escHtml(r.nama)}</strong></td>
            <td class="c">${escHtml(r.jenis)}</td>
            <td>${escHtml(r.menus)}</td>
            <td class="c">${r.belum}</td>
            <td class="c">${r.selesai}</td>
            <td class="c"><strong>${r.total} porsi</strong></td>
          </tr>
        `).join('')
      : `<tr><td colspan="7" class="c muted">Tidak ada item pada tanggal ini.</td></tr>`;

    const opsiRows = (data.opsi && data.opsi.length)
      ? data.opsi.map((r, i) => `
          <tr>
            <td class="c">${i + 1}</td>
            <td><strong>${escHtml(r.nama)}</strong></td>
            <td class="c">${r.belum}</td>
            <td class="c">${r.selesai}</td>
            <td class="c"><strong>${r.total}×</strong></td>
          </tr>
        `).join('')
      : `<tr><td colspan="5" class="c muted">Tidak ada kustomisasi khusus pada tanggal ini.</td></tr>`;

    const batchRows = (data.batch && data.batch.length)
      ? data.batch.map((r, i) => `
          <tr>
            <td class="c">${i + 1}</td>
            <td><strong>${escHtml(r.item)}</strong> <small>(${escHtml(r.jenis)})</small></td>
            <td>${escHtml(r.opsi)}</td>
            <td>${escHtml(r.catatan)}</td>
            <td class="c"><strong>${r.total} porsi</strong></td>
          </tr>
        `).join('')
      : `<tr><td colspan="5" class="c muted">Tidak ada rincian batch produksi.</td></tr>`;

    const htmlDoc = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Rekap Produksi Dapur - ${escHtml(data.tanggal)}</title>
<style>
  @page { size: A4 portrait; margin: 14mm; }
  * { box-sizing: border-box; }
  body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    color: #111827;
    font-size: 11.5px;
    line-height: 1.45;
  }
  .kop {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 2px solid #136222;
    padding-bottom: 10px;
    margin-bottom: 14px;
  }
  .brand { font-size: 16px; font-weight: 800; color: #136222; letter-spacing: .03em; }
  .doc-title { font-size: 13px; font-weight: 700; margin-top: 2px; }
  .meta { text-align: right; font-size: 11px; color: #374151; }
  .summary {
    display: table;
    width: 100%;
    table-layout: fixed;
    border: 1px solid #9ca3af;
    margin-bottom: 16px;
  }
  .sum-cell {
    display: table-cell;
    padding: 8px 12px;
    border-right: 1px solid #9ca3af;
    text-align: center;
  }
  .sum-cell:last-child { border-right: 0; }
  .sum-lbl { font-size: 10px; text-transform: uppercase; color: #4b5563; font-weight: 700; }
  .sum-val { font-size: 16px; font-weight: 800; margin-top: 2px; color: #000; }
  h2 {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: #136222;
    margin: 14px 0 6px;
  }
  table.tbl {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
  }
  table.tbl th, table.tbl td {
    border: 1px solid #9ca3af;
    padding: 6px 8px;
    vertical-align: top;
    text-align: left;
  }
  table.tbl th {
    background: #f3f4f6;
    font-weight: 700;
    font-size: 11px;
  }
  .c { text-align: center !important; }
  .muted { color: #6b7280; font-style: italic; }
  .ttd {
    display: table;
    width: 100%;
    table-layout: fixed;
    margin-top: 26px;
  }
  .ttd-box {
    display: table-cell;
    text-align: center;
    padding: 0 20px;
  }
  .ttd-line {
    margin-top: 48px;
    border-top: 1px solid #374151;
    padding-top: 4px;
    font-size: 11px;
  }
</style>
</head>
<body>
  <div class="kop">
    <div>
      <div class="brand">${escHtml(data.brand)}</div>
      <div class="doc-title">LEMBAR REKAP PRODUKSI DAPUR</div>
    </div>
    <div class="meta">
      <div><strong>Tanggal Produksi:</strong> ${escHtml(data.tanggal)}</div>
      <div><strong>Dicetak:</strong> ${escHtml(data.dicetak)}</div>
    </div>
  </div>

  <div class="summary">
    <div class="sum-cell">
      <div class="sum-lbl">Perlu Dimasak</div>
      <div class="sum-val">${data.belum_count} Porsi</div>
    </div>
    <div class="sum-cell">
      <div class="sum-lbl">Sudah Selesai</div>
      <div class="sum-val">${data.selesai_count} Porsi</div>
    </div>
    <div class="sum-cell">
      <div class="sum-lbl">Total Produksi Hari Ini</div>
      <div class="sum-val">${data.total_count} Porsi</div>
    </div>
  </div>

  <h2>1. Rekap Jumlah per Item</h2>
  <table class="tbl">
    <thead>
      <tr>
        <th class="c" style="width:36px">No</th>
        <th style="width:22%">Nama Item</th>
        <th class="c" style="width:70px">Jenis</th>
        <th>Komposisi / Resep</th>
        <th class="c" style="width:82px">Belum Masak</th>
        <th class="c" style="width:74px">Selesai</th>
        <th class="c" style="width:86px">Total</th>
      </tr>
    </thead>
    <tbody>
      ${paketRows}
      <tr>
        <td colspan="4" style="text-align:right"><strong>TOTAL KESELURUHAN</strong></td>
        <td class="c"><strong>${data.belum_count}</strong></td>
        <td class="c"><strong>${data.selesai_count}</strong></td>
        <td class="c"><strong>${data.total_count} porsi</strong></td>
      </tr>
    </tbody>
  </table>

  <h2>2. Rekap Kustomisasi &amp; Opsi Diet</h2>
  <table class="tbl">
    <thead>
      <tr>
        <th class="c" style="width:36px">No</th>
        <th>Kelompok &amp; Opsi Kustomisasi</th>
        <th class="c" style="width:82px">Belum Masak</th>
        <th class="c" style="width:74px">Selesai</th>
        <th class="c" style="width:86px">Total</th>
      </tr>
    </thead>
    <tbody>
      ${opsiRows}
    </tbody>
  </table>

  <h2>3. Rincian Batch Masak &amp; Catatan Diet</h2>
  <table class="tbl">
    <thead>
      <tr>
        <th class="c" style="width:36px">No</th>
        <th style="width:22%">Item</th>
        <th style="width:34%">Kustomisasi</th>
        <th>Catatan Diet / Alergi</th>
        <th class="c" style="width:86px">Jumlah</th>
      </tr>
    </thead>
    <tbody>
      ${batchRows}
    </tbody>
  </table>

  <div class="ttd">
    <div class="ttd-box">
      <div>Disiapkan oleh,</div>
      <div class="ttd-line">Tim Produksi Dapur</div>
    </div>
    <div class="ttd-box">
      <div>Diperiksa oleh,</div>
      <div class="ttd-line">Admin / Quality Control</div>
    </div>
  </div>
</body>
</html>`;

    const oldFrame = document.getElementById('dkPrintRekapFrame');
    if (oldFrame) oldFrame.remove();

    const iframe = document.createElement('iframe');
    iframe.id = 'dkPrintRekapFrame';
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    document.body.appendChild(iframe);

    const frameDoc = iframe.contentWindow.document;
    frameDoc.open();
    frameDoc.write(htmlDoc);
    frameDoc.close();

    setTimeout(() => {
      iframe.contentWindow.focus();
      iframe.contentWindow.print();
    }, 200);
  }

  if (printBtn) {
    printBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopImmediatePropagation();
      printRekapProduksiOnly();
    });
  }

  /* ---------- Filter, pencarian, dan paginasi ---------- */
  const perPage = parseInt(wrap.dataset.perPage || '6', 10);
  const searchInput = document.getElementById('dapurSearch');
  const clearBtn = document.getElementById('dapurSearchClear');
  const resetAllBtn = document.getElementById('dapurResetAll');
  const paketSelect = document.getElementById('dapurPaketSelect');
  const paketPills = Array.from(wrap.querySelectorAll('#rekapPaketPills .adq-pill'));
  const statusBtns = Array.from(wrap.querySelectorAll('.adq-tab'));
  const items = Array.from(wrap.querySelectorAll('[data-q-item]'));
  const listEl = document.getElementById('dapurAntreanList');
  const emptyEl = document.getElementById('dapurAntreanEmpty');
  const pagerEl = document.getElementById('dapurAntreanPager');

  let activeStatus = '';
  let activePaket = '';
  let currentPage = 1;

  function syncPaketUI(val) {
    activePaket = val || '';
    if (paketSelect) paketSelect.value = activePaket;
    paketPills.forEach((pill) => {
      pill.classList.toggle('is-active', (pill.dataset.paket || '') === activePaket);
    });
  }

  function hasPaket(it, target) {
    if (!target) return true;
    const raw = (it.dataset.pakets || '').split('||').filter(Boolean);
    return raw.includes(target);
  }

  function render() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (clearBtn) clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    const filtered = items.filter((it) => {
      const okSt = activeStatus === '' || it.dataset.st === activeStatus;
      const okPkg = hasPaket(it, activePaket);
      const okQ = q === '' || (it.dataset.search || '').includes(q);
      return okSt && okPkg && okQ;
    });

    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    items.forEach((it) => (it.style.display = 'none'));
    filtered.slice(start, end).forEach((it, idx) => {
      it.style.display = 'block';
      if (reduceMotion) return;
      it.style.animation = 'none';
      void it.offsetWidth;
      it.style.animation = `adqRow 0.5s var(--ease) ${Math.min(idx, 6) * 55}ms backwards`;
    });

    listEl.style.display = total > 0 ? 'grid' : 'none';
    emptyEl.hidden = total > 0;
    if (resetAllBtn) resetAllBtn.hidden = !(items.length > 0 && total === 0);

    if (total === 0) {
      pagerEl.style.display = 'none';
      pagerEl.innerHTML = '';
      return;
    }

    pagerEl.style.display = 'flex';
    const fromN = start + 1;
    const toN = Math.min(end, total);

    let btns = `<button type="button" class="adq-pg-btn" data-p="${currentPage - 1}" aria-label="Halaman sebelumnya" ${currentPage === 1 ? 'disabled' : ''}>&lsaquo;</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="adq-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}" ${p === currentPage ? 'aria-current="page"' : ''} aria-label="Halaman ${p}">${p}</button>`;
    }
    btns += `<button type="button" class="adq-pg-btn" data-p="${currentPage + 1}" aria-label="Halaman berikutnya" ${currentPage === totalPages ? 'disabled' : ''}>&rsaquo;</button>`;

    pagerEl.innerHTML = `
      <div>Menampilkan <strong>${fromN}&ndash;${toN}</strong> dari <strong>${total}</strong> pesanan</div>
      <div class="adq-pg-btns">${btns}</div>
    `;

    pagerEl.querySelectorAll('[data-p]').forEach((b) => {
      b.addEventListener('click', () => {
        const target = parseInt(b.dataset.p, 10);
        if (target >= 1 && target <= totalPages && target !== currentPage) {
          currentPage = target;
          render();
        }
      });
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      currentPage = 1;
      render();
    });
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
      activeStatus = '';
      statusBtns.forEach((b) => b.classList.toggle('is-active', (b.dataset.st || '') === ''));
      syncPaketUI('');
      currentPage = 1;
      render();
      if (searchInput) searchInput.focus();
    });
  }
  if (paketSelect) {
    paketSelect.addEventListener('change', () => {
      syncPaketUI(paketSelect.value);
      currentPage = 1;
      render();
    });
  }
  paketPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      syncPaketUI(pill.dataset.paket || '');
      currentPage = 1;
      render();
    });
  });
  statusBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      statusBtns.forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      activeStatus = btn.dataset.st || '';
      currentPage = 1;
      render();
    });
  });

  render();
});
</script>
@endsection