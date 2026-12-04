@extends('layouts.fitmeal')
@section('title', 'Checkout - ' . $paket->nama)
@section('nofooter', '1')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
  /* ============================================================
     Background transparan — samakan dengan Katalog, Keranjang,
     Detail Paket & Antrean Dapur. Cukup target wrapper langsung.
     ============================================================ */
  :has(> .fp.co-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  .fp.co-wrap, .fp.co-wrap *, .fp.co-wrap *::before, .fp.co-wrap *::after { box-sizing: border-box; }
  .fp.co-wrap {
    --g: #136222; --g-mid: #166F27; --g-deep: #0B4A19; --g-ink: #07260D;
    --sage: #5EA361; --gold: #F7BD53; --gold-deep: #8A5A07;
    --surface: #FFFFFF; --tint: #EDF6EE; --head: #F1F8F2; --warm: #FBF7EC; --warm-soft: #FFF8E7;
    --ink: #1E3322; --muted: #526856; --line: rgba(19, 98, 34, .12);
    --shadow: 0 1px 2px rgba(19, 98, 34, .05), 0 14px 28px -20px rgba(19, 98, 34, .35);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    position: relative; z-index: 1; width: 100%; max-width: 820px; margin: 0 auto; padding: 20px 16px 68px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif; color: var(--ink);
    font-variant-numeric: tabular-nums;
    background: transparent !important;
  }
  .co-wrap [hidden] { display: none !important; }
  .co-wrap button, .co-wrap input, .co-wrap textarea { font-family: inherit; }
  .co-wrap :focus-visible { outline: 2px solid var(--g); outline-offset: 2px; }

  @keyframes coUp    { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
  @keyframes coPop   { from { opacity: 0; transform: scale(.88); } to { opacity: 1; transform: scale(1); } }
  @keyframes coSlide { 50% { background-position: 100% 0; } }
  @keyframes coShine { 55%, 100% { transform: translateX(100%); } }
  @keyframes coSpin  { to { transform: rotate(360deg); } }

  .co-rise { animation: coUp .55s var(--ease) backwards; animation-delay: calc(var(--i, 0) * 60ms); }

  /* ---------- Top Bar ---------- */
  .co-topbar {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .co-back {
    display: inline-flex; align-items: center; gap: 7px; padding: 9px 17px; border-radius: 999px;
    background: var(--surface); border: 1.5px solid rgba(19, 98, 34, .16); color: var(--g);
    text-decoration: none; font-size: 13px; font-weight: 700; cursor: pointer;
    box-shadow: 0 6px 16px rgba(19, 98, 34, .06);
    transition: background .2s, color .2s, border-color .2s, transform .22s var(--spring);
  }
  .co-back:hover { background: var(--g); border-color: var(--g); color: #fff; transform: translateX(-3px); }

  .co-chip {
    display: inline-flex; align-items: center; gap: 7px; min-height: 36px; padding: 0 14px;
    border-radius: 999px; border: 1px solid var(--line); background: rgba(255, 255, 255, .82);
    color: var(--muted); font-size: 12.5px; font-weight: 700;
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
  }
  .co-chip svg { color: var(--g); }

  /* ---------- Stepper 2 Halaman ---------- */
  .co-stepper { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px; }
  .co-step-tab {
    display: flex; align-items: center; justify-content: center; gap: 9px; min-height: 46px; padding: 10px 16px;
    border-radius: 16px; border: 1.5px solid rgba(19, 98, 34, .14); background: rgba(255, 255, 255, .9);
    color: var(--muted); font-size: 13.5px; font-weight: 800; cursor: pointer;
    transition: transform .22s var(--spring), background .2s, color .2s, border-color .2s, box-shadow .2s;
  }
  .co-step-tab:hover { transform: translateY(-2px); border-color: rgba(19, 98, 34, .32); color: var(--g); }
  .co-step-tab:active { transform: scale(.97); }
  .co-step-num {
    width: 23px; height: 23px; border-radius: 50%; background: var(--tint);
    color: var(--g); font-size: 12px; font-weight: 800;
    display: inline-flex; align-items: center; justify-content: center;
  }
  .co-step-tab.is-active {
    background: linear-gradient(135deg, #1B8230, #0D4A19);
    border-color: transparent; color: #fff;
    box-shadow: 0 10px 22px -10px rgba(19, 98, 34, .65);
  }
  .co-step-tab.is-active .co-step-num { background: var(--gold); color: var(--g-ink); }
  .co-step-pane[hidden] { display: none !important; }

  /* ---------- Hero Paket (selaras .ad-alert-ready & .fm-det) ---------- */
  .co-hero {
    position: relative; isolation: isolate; overflow: hidden; border-radius: 26px;
    padding: 22px 24px; margin-bottom: 18px; color: #fff;
    background:
      radial-gradient(90% 120% at 0% 0%, #1D7F30 0%, rgba(29, 127, 48, 0) 62%),
      #0B4A19;
    box-shadow: 0 18px 36px -18px rgba(11, 74, 25, .75);
    display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;
  }
  .co-hero::after {
    content: ""; position: absolute; right: -65px; top: -65px; width: 260px; height: 260px; z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.09'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    animation: coSpin 90s linear infinite; pointer-events: none;
  }
  .co-hero-main { display: flex; align-items: center; gap: 15px; min-width: 0; flex: 1; }
  .co-hero-thumb {
    position: relative; width: 64px; height: 64px; border-radius: 18px; overflow: hidden; flex: none;
    background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .2);
    color: var(--gold); display: grid; place-items: center;
  }
  .co-hero-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .co-hero-kicker {
    display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700;
    color: rgba(255, 255, 255, .78); margin-bottom: 4px;
  }
  .co-hero h1 { margin: 0 0 5px; font-size: clamp(20px, 3vw, 26px); font-weight: 800; letter-spacing: -.02em; color: #fff; }
  .co-hero-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: rgba(255, 255, 255, .86); }
  .co-hero-meta b { color: var(--gold); font-weight: 800; }
  .co-hero-badge {
    position: relative; z-index: 1; padding: 7px 15px; border-radius: 999px;
    background: var(--gold); color: var(--g-ink); font-size: 12px; font-weight: 800;
    box-shadow: 0 8px 18px rgba(0, 0, 0, .22); white-space: nowrap;
  }

  .co-err {
    background: #FEF2F2; color: #991B1B; padding: 14px 18px; border-radius: 18px;
    margin-bottom: 18px; border: 1px solid #FECACA; font-size: 13.5px;
  }
  .co-err div + div { margin-top: 4px; }

  /* ---------- Kartu (selaras .ad-card & .fm-det-panel) ---------- */
  .co-card {
    position: relative; isolation: isolate; overflow: hidden;
    background: var(--surface); border: 1px solid rgba(19, 98, 34, .1); border-radius: 26px;
    box-shadow: var(--shadow); margin-bottom: 16px;
  }
  .co-spot::before {
    content: ""; position: absolute; inset: 0; z-index: -1; opacity: 0;
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .15), transparent 65%);
    transition: opacity .3s ease; pointer-events: none;
  }
  .co-spot:hover::before { opacity: 1; }

  .co-body { padding: 22px 24px; }
  @media (max-width: 600px) {
    .co-body { padding: 18px; }
    .co-hero { padding: 18px; border-radius: 22px; }
    .co-card { border-radius: 22px; }
  }

  .co-sec-title {
    display: flex; align-items: center; gap: 11px; font-size: 16px; font-weight: 800;
    letter-spacing: -.01em; color: var(--g-ink); margin: 0 0 18px; padding-bottom: 14px;
    border-bottom: 1px dashed rgba(19, 98, 34, .16);
  }
  .co-sec-title i {
    display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px;
    flex: none; border-radius: 50%; background: linear-gradient(135deg, #1B8230, #0D4A19);
    color: var(--gold); font-style: normal; font-size: 13px; font-weight: 800;
    box-shadow: 0 6px 14px rgba(19, 98, 34, .24);
  }

  .co-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  @media (max-width: 600px) { .co-grid { grid-template-columns: 1fr; } }
  .co-field { margin-bottom: 16px; }
  .co-field:last-child { margin-bottom: 0; }
  .co-field label { display: block; font-size: 13px; font-weight: 700; color: var(--muted); margin-bottom: 7px; }
  .co-field .hint, .hint { font-weight: 500; color: var(--muted); font-size: 12px; }
  .co-in {
    width: 100%; padding: 11px 15px; min-height: 46px; border-radius: 14px;
    border: 1.5px solid var(--line); background: var(--surface); font-size: 14px;
    color: var(--ink); outline: none; transition: border-color .2s, box-shadow .2s;
  }
  .co-in:focus { border-color: var(--g); box-shadow: 0 0 0 3px rgba(19, 98, 34, .12); }
  .co-in.err { border-color: #DC2626; }
  textarea.co-in { resize: vertical; min-height: 86px; line-height: 1.5; }

  /* ---------- Pilihan Kustomisasi (krem hangat #FBF7EC seperti .fm-det-item) ---------- */
  .co-opt-grp-title { font-size: 13.5px; font-weight: 800; color: var(--g-ink); margin-bottom: 9px; }
  .co-opts { display: flex; flex-wrap: wrap; gap: 9px; }
  .co-opt { position: relative; cursor: pointer; }
  .co-opt input { position: absolute; opacity: 0; pointer-events: none; }
  .co-opt-inner {
    display: inline-flex; align-items: center; gap: 6px; min-height: 44px; padding: 9px 17px;
    border-radius: 16px; border: 1.5px solid rgba(19, 98, 34, .13); background: var(--warm);
    font-size: 13.5px; font-weight: 700; color: var(--ink);
    transition: background .2s, color .2s, border-color .2s, transform .22s var(--spring), box-shadow .2s;
  }
  .co-opt:hover .co-opt-inner { background: #fff; border-color: var(--g); transform: translateY(-2px); box-shadow: 0 8px 18px -10px rgba(19, 98, 34, .3); }
  .co-opt input:checked + .co-opt-inner {
    background: linear-gradient(135deg, #1B8230, #0D4A19);
    border-color: transparent; color: #fff;
    box-shadow: 0 10px 20px -10px rgba(19, 98, 34, .6);
  }
  .co-opt input:checked + .co-opt-inner em { color: var(--gold) !important; }
  .co-opt input:focus-visible + .co-opt-inner { outline: 3px solid var(--gold); outline-offset: 2px; }

  /* ---------- Alamat Terverifikasi ---------- */
  .co-address-locked {
    background: var(--warm); border: 1px solid rgba(19, 98, 34, .14);
    border-radius: 16px; padding: 15px 16px;
  }
  .co-address-locked .label {
    font-size: 12px; font-weight: 800; color: var(--g);
    margin-bottom: 5px; display: flex; align-items: center; gap: 6px;
  }
  .co-address-locked .text { font-size: 13.5px; line-height: 1.55; margin-bottom: 8px; font-weight: 600; color: var(--ink); }
  .co-address-locked a { font-size: 12.5px; color: var(--g); font-weight: 800; text-decoration: underline; }

  /* ---------- Peta ---------- */
  .co-map-stage {
    position: relative; margin-top: 8px; border-radius: 20px; border: 1px solid var(--line);
    overflow: hidden; background: #EAEFE9;
  }
  .co-map { height: 270px; width: 100%; position: relative; z-index: 1; }
  .co-map-layers {
    position: absolute; top: 10px; right: 10px; z-index: 500; display: inline-flex; gap: 4px;
    padding: 4px; border-radius: 999px; background: rgba(255, 255, 255, .94);
    border: 1px solid var(--line);
  }
  .co-layer-btn {
    border: 0; background: transparent; color: var(--ink);
    font-size: 11.5px; font-weight: 700; padding: 6px 12px; min-height: 30px; border-radius: 999px;
    cursor: pointer; transition: background .18s, color .18s;
  }
  .co-layer-btn:hover { background: var(--tint); color: var(--g); }
  .co-layer-btn.is-active { background: var(--g); color: #fff; }

  .co-ongkir-box { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px; }
  @media (max-width: 540px) { .co-ongkir-box { grid-template-columns: 1fr; } }
  .co-ongkir-box > div {
    padding: 11px 13px; border-radius: 15px;
    background: var(--head); border: 1px solid var(--line);
  }
  .co-ongkir-box small { display: block; font-size: 11.5px; color: var(--muted); font-weight: 700; margin-bottom: 2px; }
  .co-ongkir-box b { font-size: 14.5px; font-weight: 800; color: var(--g-ink); }
  .co-ongkir-box .free { background: var(--tint); border-color: rgba(19, 98, 34, .28); }
  .co-ongkir-box .free b { color: var(--g); }
  .co-note { font-size: 12.5px; color: var(--muted); margin-top: 9px; line-height: 1.55; }

  /* ---------- Ringkasan & Blok Total Hijau Gelap (selaras .fm-det-pricebox & .ad-s.feat) ---------- */
  .co-summary { display: grid; gap: 0; }
  .co-row {
    display: flex; justify-content: space-between; align-items: flex-start; gap: 14px;
    padding: 12px 0; border-bottom: 1px solid var(--line);
  }
  .co-row[hidden] { display: none; }
  .co-row .nm { font-size: 14px; font-weight: 700; color: var(--ink); }
  .co-row .calc { display: block; margin-top: 2px; font-size: 12px; font-weight: 500; color: var(--muted); }
  .co-row .calc b { color: var(--g); }
  .co-row .amt { font-size: 14.5px; font-weight: 800; text-align: right; white-space: nowrap; color: var(--g-ink); }
  .co-row .amt.disc, .co-row .amt.free { color: var(--g); }

  .co-total {
    position: relative; isolation: isolate; overflow: hidden;
    margin-top: 14px; padding: 18px 20px; border-radius: 20px;
    background:
      radial-gradient(85% 115% at 100% 0%, rgba(94, 163, 97, .55), transparent 65%),
      #0B4A19;
    color: #fff; display: flex; justify-content: space-between; align-items: center; gap: 12px;
    box-shadow: 0 20px 36px -20px rgba(11, 74, 25, .82);
  }
  .co-total::after {
    content: ""; position: absolute; right: -55px; bottom: -65px; width: 220px; height: 220px; z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    pointer-events: none;
  }
  .co-total .nm { font-size: 14px; font-weight: 800; }
  .co-total .nm small { display: block; font-size: 11.5px; font-weight: 500; opacity: .78; margin-top: 2px; }
  .co-total .amt {
    font-size: 27px; font-weight: 800; color: var(--gold); letter-spacing: -.02em;
  }

  /* ---------- Tombol Pill (selaras .fm-det-btn) ---------- */
  .co-actions { display: flex; justify-content: flex-end; gap: 12px; flex-wrap: wrap; margin-top: 18px; }
  .co-btn {
    position: relative; overflow: hidden;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 48px;
    padding: 0 26px; background: linear-gradient(135deg, #1B8230, #0D4A19); color: #FFFFFF;
    border-radius: 999px; font-size: 14.5px; font-weight: 800; border: 1.5px solid transparent;
    cursor: pointer; white-space: nowrap; text-decoration: none;
    box-shadow: 0 10px 22px -8px rgba(19, 98, 34, .55);
    transition: transform .22s var(--spring), box-shadow .22s, background .2s;
  }
  .co-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -10px rgba(19, 98, 34, .65); color: #FFFFFF; }
  .co-btn:active { transform: scale(.97); }
  .co-btn.shine::after {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(110deg, transparent 35%, rgba(255, 255, 255, .34) 50%, transparent 65%);
    transform: translateX(-100%); animation: coShine 3.2s ease infinite; pointer-events: none;
  }
  .co-btn.soft {
    min-height: 36px; padding: 0 15px; font-size: 12.5px; background: #fff;
    color: var(--g); border-color: rgba(19, 98, 34, .2); box-shadow: none;
  }
  .co-btn.soft:hover { border-color: var(--g); background: var(--tint); color: var(--g-deep); }
  .co-btn[disabled] { opacity: .55; pointer-events: none; }

  /* ---------- Kustomisasi Tema Modal Midtrans Snap & Overlay Loader ---------- */
  #snap-midtrans,
  .snap-overlay {
    background: rgba(7, 38, 13, 0.72) !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
  }
  #snap-midtrans iframe,
  iframe[src*="midtrans.com"] {
    border-radius: 24px !important;
    box-shadow: 0 30px 70px rgba(7, 38, 13, 0.48), 0 0 0 2px rgba(247, 189, 83, 0.42) !important;
    overflow: hidden !important;
  }

  .fm-pay-modal {
    position: fixed; inset: 0; z-index: 9999;
    display: flex; align-items: center; justify-content: center; padding: 18px;
    background: rgba(7, 38, 13, 0.72);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
  }
  .fm-pay-card {
    position: relative; isolation: isolate; overflow: hidden;
    width: 100%; max-width: 390px; padding: 26px 24px; border-radius: 28px;
    background: #FFFFFF; color: var(--ink); text-align: center;
    border: 1px solid rgba(19, 98, 34, .14);
    box-shadow: 0 30px 70px rgba(0, 0, 0, .35);
    animation: coPop .35s cubic-bezier(.34, 1.45, .64, 1);
  }
  .fm-pay-spinner {
    width: 48px; height: 48px; margin: 0 auto 14px; border-radius: 50%;
    border: 4px solid var(--tint); border-top-color: var(--g); border-right-color: var(--gold);
    animation: coSpin .85s linear infinite;
  }
  .fm-pay-badge {
    display: inline-block; padding: 5px 12px; border-radius: 999px;
    background: var(--warm-soft); color: var(--gold-deep);
    font-size: 11.5px; font-weight: 800; margin-bottom: 10px;
  }
  .fm-pay-card h3 { margin: 0 0 6px; font-size: 19px; font-weight: 800; color: var(--g-ink); }
  .fm-pay-card p { margin: 0; font-size: 13.5px; line-height: 1.55; color: var(--muted); }

  .swal2-popup.fm-co-swal {
    border-radius: 26px !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif !important;
  }
  .swal2-popup.fm-co-swal .swal2-confirm {
    border-radius: 999px !important;
    background: linear-gradient(135deg, #1B8230, #0D4A19) !important;
    font-weight: 800 !important;
  }

  @media (max-width: 520px) {
    .co-actions .co-btn { width: 100%; }
    .co-total .amt { font-size: 24px; }
  }
  @media (prefers-reduced-motion: reduce) {
    .co-rise, .co-hero::after, .co-btn.shine::after, .fm-pay-spinner { animation: none !important; }
    .co-opt-inner, .co-btn, .co-back { transition: none !important; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
  $rp = fn ($n) => \App\Support\Fmt::rp($n);
  $punyaTitik = auth()->user()->punyaTitikAlamat();
  $mulaiLangkah = ($errors->any() && ! $errors->hasAny(['durasi_hari', 'tanggal_mulai', 'opsi'])) ? 2 : 1;

  $rawImg = trim((string) ($paket->gambar_url ?? $paket->gambar ?? $paket->foto_url ?? $paket->foto ?? $paket->image ?? ''));
  $paketImg = null;
  if ($rawImg !== '') {
    if (\Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://', 'data:'])) {
      $paketImg = $rawImg;
    } else {
      $cleanImg = preg_replace('#^/?(storage|public)/#', '', ltrim($rawImg, '/'));
      $paketImg = (!file_exists(public_path('storage/' . $cleanImg)) && file_exists(public_path($cleanImg)))
        ? asset($cleanImg)
        : asset('storage/' . $cleanImg);
    }
  }
@endphp

<div class="fp co-wrap">
  <div class="co-topbar">
    <a href="{{ route('katalog.show', $paket) }}" class="co-back">
      <x-fp-i name="back" :size="15" /> Kembali ke paket
    </a>
    <span class="co-chip"><x-fp-i name="wallet" :size="15" /> Bayar lunas 100%</span>
  </div>

  <div class="co-stepper" role="tablist" aria-label="Halaman checkout">
    <button type="button" class="co-step-tab is-active" id="tabStep1" data-step="1">
      <span class="co-step-num">1</span> Kustomisasi Menu
    </button>
    <button type="button" class="co-step-tab" id="tabStep2" data-step="2">
      <span class="co-step-num">2</span> Alamat &amp; Bayar
    </button>
  </div>

  <form method="POST" action="{{ route('checkout.store', $paket) }}" id="checkoutForm">
    @csrf

    <div class="co-hero co-rise">
      <div class="co-hero-main">
        <div class="co-hero-thumb">
          <x-fp-i name="utensils" :size="26" />
          @if($paketImg)
            <img src="{{ $paketImg }}" alt="{{ $paket->nama }}" onerror="this.remove()">
          @endif
        </div>
        <div style="min-width:0">
          <div class="co-hero-kicker">{{ $paket->kategori->nama ?? 'Paket Diet' }}@if(!empty($paket->kalori)) &middot; {{ $paket->kalori }} kkal/hari @endif</div>
          <h1>{{ $paket->nama }}</h1>
          <div class="co-hero-meta">
            <span><b>{{ $rp($paket->harga_per_hari) }}</b> / hari</span>
            <span>&middot;</span>
            <span>Tanpa DP atau COD</span>
          </div>
        </div>
      </div>
      <span class="co-hero-badge" id="stepBadge">Langkah 1/2: Menu</span>
    </div>

    @if($errors->any())
      <div class="co-err co-rise" role="alert">
        @foreach($errors->all() as $e)<div>&bull; {{ $e }}</div>@endforeach
      </div>
    @endif

    {{-- HALAMAN 1: JADWAL & KUSTOMISASI MENU --}}
    <div class="co-step-pane" id="stepPane1">
      <div class="co-card co-spot co-rise" style="--i:1">
        <div class="co-body">
          <h2 class="co-sec-title"><i>1</i> Jadwal pengiriman</h2>
          <div class="co-grid">
            <div class="co-field">
              <label for="durasi">Jumlah hari</label>
              <div style="position:relative;">
                <input id="durasi" class="co-in" type="number" name="durasi_hari" min="1" max="60" value="{{ old('durasi_hari', $paket->durasi_default) }}" required style="padding-right:58px;">
                <span style="position:absolute;right:15px;top:50%;transform:translateY(-50%);font-size:13px;font-weight:700;color:var(--muted);">hari</span>
              </div>
            </div>
            <div class="co-field">
              <label for="tanggal_mulai">Mulai tanggal</label>
              <input id="tanggal_mulai" class="co-in" type="date" name="tanggal_mulai" min="{{ today()->addDay()->toDateString() }}" value="{{ old('tanggal_mulai', today()->addDay()->toDateString()) }}" required>
            </div>
          </div>
        </div>
      </div>

      @if($opsi->isNotEmpty())
        <div class="co-card co-spot co-rise" style="--i:2">
          <div class="co-body">
            <h2 class="co-sec-title"><i>2</i> Kustomisasi menu</h2>
            <p style="margin:-8px 0 18px;font-size:13.5px;color:var(--muted);">Pilih satu per kelompok, atau biarkan standar.</p>
            <div style="display:flex;flex-direction:column;gap:20px;">
              @foreach($opsi as $kelompok => $daftar)
                <div>
                  <div class="co-opt-grp-title">{{ $kelompok }}</div>
                  <div class="co-opts">
                    <label class="co-opt">
                      <input type="radio" name="opsi[{{ $kelompok }}]" value="" data-harga="0" @checked(! old("opsi.$kelompok"))>
                      <span class="co-opt-inner">Standar</span>
                    </label>
                    @foreach($daftar as $o)
                      <label class="co-opt">
                        <input type="radio" name="opsi[{{ $kelompok }}]" value="{{ $o->id }}" data-harga="{{ (float) $o->tambahan_harga }}" @checked((string) old("opsi.$kelompok") === (string) $o->id)>
                        <span class="co-opt-inner">
                          {{ $o->nama }}
                          @if($o->tambahan_harga > 0)<em style="font-style:normal;font-size:12px;color:#8A5200;margin-left:3px;">+{{ number_format($o->tambahan_harga, 0, ',', '.') }}</em>@endif
                        </span>
                      </label>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endif

      <div class="co-actions">
        <button type="button" class="co-btn shine" id="btnToStep2">
          <span>Lanjut ke Alamat &amp; Bayar</span>
          <x-fp-i name="arrow" :size="17" />
        </button>
      </div>
    </div>

    {{-- HALAMAN 2: ALAMAT, ONGKIR, PROMO & RINGKASAN --}}
    <div class="co-step-pane" id="stepPane2" hidden>
      <div style="margin-bottom:12px;">
        <button type="button" class="co-back" id="btnToStep1">
          <x-fp-i name="back" :size="15" /> Kembali ke Kustomisasi Menu
        </button>
      </div>

      <div class="co-card co-spot co-rise" style="--i:1">
        <div class="co-body">
          <h2 class="co-sec-title"><i>1</i> Kontak &amp; Alamat</h2>

          <div class="co-field">
            <label for="no_wa">Nomor WhatsApp aktif <span class="hint">(awali dengan 62)</span></label>
            <input id="no_wa" class="co-in @error('no_wa') err @enderror" type="tel" inputmode="numeric" name="no_wa" value="{{ old('no_wa', auth()->user()->no_wa) }}" placeholder="6281234567890" required>
            @error('no_wa')<p style="color:#b91c1c;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
          </div>

          <div class="co-field">
            <label>Alamat Pengiriman</label>
            @if($punyaTitik)
              <div class="co-address-locked">
                <div class="label">
                  <x-fp-i name="check" :size="14" /> Alamat Terverifikasi
                </div>
                <div class="text">{{ auth()->user()->alamat }}</div>
                <a href="{{ route('akun.edit') }}">Ubah alamat di Profil</a>
                <input type="hidden" name="alamat_pengiriman" id="alamat_pengiriman" value="{{ auth()->user()->alamat }}">
              </div>
            @else
              <textarea id="alamat_pengiriman" class="co-in @error('alamat_pengiriman') err @enderror" name="alamat_pengiriman" rows="3" placeholder="Contoh: Jl. KH. Moh. Kholil No. 12, Kemayoran, Bangkalan" required>{{ old('alamat_pengiriman', auth()->user()->alamat) }}</textarea>
              @error('alamat_pengiriman')<p style="color:#b91c1c;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
              <p class="hint" style="margin-top:8px;">Tips: lengkapi titik lokasi di <a href="{{ route('akun.edit') }}" style="color:#136222;font-weight:700;text-decoration:underline">Profil</a> agar alamat lebih akurat dan ongkir otomatis muncul.</p>
            @endif
          </div>

          <div style="margin-top:18px;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
              <label style="margin:0;font-size:13px;font-weight:700;color:var(--muted);">Lokasi Pengantaran</label>
              @if(!$punyaTitik)<button type="button" class="co-btn soft" id="btnCek"><span>Tampilkan di Peta</span></button>@endif
            </div>
            <div class="co-map-stage">
              <div class="co-map-layers" role="group" aria-label="Mode tampilan peta">
                <button type="button" class="co-layer-btn is-active" data-co-layer="satelit">Satelit</button>
                <button type="button" class="co-layer-btn" data-co-layer="jalan">Peta Jalan</button>
              </div>
              <div id="map" class="co-map" role="img" aria-label="Peta lokasi pengantaran"></div>
            </div>

            <div class="co-ongkir-box" aria-live="polite">
              <div><small>Jarak dari Dapur</small><b id="o-jarak">-</b></div>
              <div id="o-box"><small>Ongkir / Pengiriman</small><b id="o-ongkir">-</b></div>
              <div><small>Aturan</small><b style="font-size:12px;line-height:1.4;">Gratis &le; {{ config('fitmeal.gratis_km', 5) }} km<br>Rp{{ number_format(config('fitmeal.tarif_per_km', 2000), 0, ',', '.') }}/km di atasnya</b></div>
            </div>
            <p id="pinNote" class="co-note">
              @if($punyaTitik) Menghitung ongkir berdasarkan titik profil... @else Ketik alamat lengkap, lokasi di peta dan ongkir muncul otomatis. @endif
            </p>
          </div>

          <div class="co-field" style="margin-top:18px;">
            <label for="catatan">Catatan diet &amp; untuk dapur <span class="hint">(opsional)</span></label>
            <input id="catatan" class="co-in" type="text" name="catatan" value="{{ old('catatan') }}" maxlength="500" placeholder="Contoh: alergi udang, tanpa sambal, titip satpam">
          </div>
        </div>
      </div>

      <div class="co-card co-spot co-rise" style="--i:2">
        <div class="co-body">
          <h2 class="co-sec-title"><i>2</i> Kode Promo</h2>
          <input id="kode" class="co-in" type="text" name="kode_promo" value="{{ old('kode_promo') }}" maxlength="50" autocomplete="off" placeholder="Masukkan kode promo (jika ada)" style="text-transform:uppercase">
          <p id="promo-info" class="co-note">Diskon otomatis yang aktif akan dipakai.</p>
          @error('kode_promo')<p style="color:#b91c1c;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
        </div>
      </div>

      <div class="co-card co-spot co-rise" style="--i:3">
        <div class="co-body">
          <h2 class="co-sec-title"><i>3</i> Ringkasan Pembayaran</h2>
          <div class="co-summary">
            <div class="co-row">
              <div>
                <span class="nm">Subtotal paket</span>
                <span class="calc" id="s-sub-calc">-</span>
              </div>
              <span class="amt" id="s-sub">-</span>
            </div>

            <div class="co-row">
              <div>
                <span class="nm">Ongkos kirim</span>
                <span class="calc" id="s-ongkir-calc">Isi alamat untuk menghitung</span>
              </div>
              <span class="amt" id="s-ongkir">-</span>
            </div>

            <div class="co-row" id="row-diskon" hidden>
              <div>
                <span class="nm">Diskon</span>
                <span class="calc" id="s-diskon-calc"></span>
              </div>
              <span class="amt disc" id="s-diskon">-</span>
            </div>

            <div class="co-total">
              <div class="nm">Total bayar lunas<small>Lunas 100%, tanpa DP atau COD</small></div>
              <span class="amt" id="s-total">-</span>
            </div>
          </div>

          <div class="co-actions">
            <button type="submit" class="co-btn shine" id="btnBayar">
              <x-fp-i name="wallet" :size="17" />
              <span>Bayar Lunas Sekarang</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>

  {{-- Overlay transisi menuju Midtrans Snap sesuai tema FitMeal --}}
  <div class="fm-pay-modal" id="fmPayLoader" hidden role="status" aria-live="polite">
    <div class="fm-pay-card">
      <div class="fm-pay-spinner" aria-hidden="true"></div>
      <span class="fm-pay-badge">Midtrans Secure Payment</span>
      <h3>Menyiapkan Pembayaran</h3>
      <p>Mohon tunggu sebentar, sedang membuka jendela pembayaran lunas FitMeal...</p>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
  var base = {{ (float) $paket->harga_per_hari }};
  var promoUrl = @json(route('promo.cek'));
  var ongkirUrl = @json(route('ongkir.hitung'));
  var dapur = [{{ (float) config('fitmeal.dapur_lat', -7.2575) }}, {{ (float) config('fitmeal.dapur_lng', 112.7521) }}];
  var punyaTitik = @json($punyaTitik);
  var initialAlamat = document.getElementById('alamat_pengiriman').value.trim();
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var hargaHari = base, subtotal = 0, potongan = 0, perKirim = null, timer = null, reqId = 0, jarakKm = null, namaPromo = '', step = 1;
  var el = function (id) { return document.getElementById(id); };
  var hari = function () { return Math.max(1, parseInt(el('durasi').value) || 1); };
  var rp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };

  /* Spotlight kursor pada kartu */
  if (!reduced && window.matchMedia && window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.co-spot').forEach(function (card) {
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        card.style.setProperty('--my', (e.clientY - r.top) + 'px');
      });
    });
  }

  function setStep(s, noScroll) {
    step = s === 2 ? 2 : 1;
    el('stepPane1').hidden = step !== 1;
    el('stepPane2').hidden = step !== 2;
    el('tabStep1').classList.toggle('is-active', step === 1);
    el('tabStep2').classList.toggle('is-active', step === 2);
    el('stepBadge').textContent = step === 1 ? 'Langkah 1/2: Menu' : 'Langkah 2/2: Alamat & Bayar';
    if (!noScroll) window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    if (step === 2 && typeof map !== 'undefined') setTimeout(function () { map.invalidateSize(); }, 180);
  }

  el('tabStep1').addEventListener('click', function () { setStep(1); });
  el('tabStep2').addEventListener('click', function () { setStep(2); });
  el('btnToStep1').addEventListener('click', function () { setStep(1); });
  el('btnToStep2').addEventListener('click', function () { setStep(2); });

  function render() {
    var h = hari();
    var totalOngkir = perKirim === null ? 0 : perKirim * h;
    var total = Math.max(0, subtotal + totalOngkir - potongan);

    el('s-sub').textContent = rp(subtotal);
    el('s-sub-calc').innerHTML = rp(hargaHari) + ' × ' + h + ' hari';

    var oe = el('s-ongkir'), oc = el('s-ongkir-calc');
    oe.classList.remove('free');
    if (perKirim === null) {
      oe.textContent = '-'; oc.textContent = 'Isi alamat untuk menghitung';
    } else if (perKirim === 0) {
      oe.textContent = 'Gratis'; oe.classList.add('free');
      oc.textContent = (jarakKm !== null ? 'Jarak ' + jarakKm.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km · ' : '') + 'masuk area gratis ongkir';
    } else {
      oe.textContent = rp(totalOngkir);
      oc.innerHTML = rp(perKirim) + ' × ' + h + ' hari = <b>' + rp(totalOngkir) + '</b>' + (jarakKm !== null ? ' · ' + jarakKm.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km' : '');
    }

    el('row-diskon').hidden = potongan <= 0;
    el('s-diskon').textContent = '- ' + rp(potongan);
    el('s-diskon-calc').textContent = namaPromo;

    el('s-total').textContent = rp(total);
  }

  function hitungSubtotal() {
    var tambah = 0;
    document.querySelectorAll('input[type=radio][name^="opsi"]:checked').forEach(function (i) { tambah += parseFloat(i.dataset.harga || 0); });
    hargaHari = base + tambah;
    subtotal = hargaHari * hari();
  }

  function cekPromo() {
    fetch(promoUrl + '?subtotal=' + subtotal + '&kode=' + encodeURIComponent(el('kode').value.trim()), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        potongan = d.potongan || 0; namaPromo = d.nama || '';
        var i = el('promo-info');
        i.textContent = d.error ? d.error : (d.nama ? 'Promo dipakai: ' + d.nama : 'Tidak ada promo yang berlaku untuk pesanan ini.');
        i.style.color = d.error ? '#b91c1c' : (d.nama ? '#136222' : '#526856');
        i.style.fontWeight = d.nama ? '700' : '500';
        render();
      }).catch(function () {});
  }

  function ubah() { hitungSubtotal(); render(); clearTimeout(timer); timer = setTimeout(cekPromo, 300); }
  el('checkoutForm').addEventListener('input', ubah);

  /* Peta Leaflet */
  var map = L.map('map', { scrollWheelZoom: false, maxZoom: 21 }).setView(dapur, 13);
  var coGoogleHybrid = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&hl=id&x={x}&y={y}&z={z}', {
    subdomains: ['0', '1', '2', '3'], maxZoom: 21, maxNativeZoom: 20, attribution: 'Citra Satelit &copy; Google'
  });
  var coEsriHybrid = L.layerGroup([
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, attribution: '&copy; Esri, Maxar' }),
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, pane: 'overlayPane', opacity: .85 }),
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, pane: 'overlayPane', opacity: .9 })
  ]);
  var coOsmRoad = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 20, maxNativeZoom: 19, attribution: '&copy; OpenStreetMap' });
  var coSatelit = coGoogleHybrid, coMode = 'satelit', coErrs = 0;
  coGoogleHybrid.on('tileerror', function () {
    coErrs++;
    if (coErrs >= 4 && coSatelit === coGoogleHybrid) {
      if (map.hasLayer(coGoogleHybrid)) map.removeLayer(coGoogleHybrid);
      coSatelit = coEsriHybrid;
      if (coMode === 'satelit') coSatelit.addTo(map);
    }
  });
  coSatelit.addTo(map);
  document.querySelectorAll('[data-co-layer]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-co-layer');
      if (mode === coMode) return;
      coMode = mode;
      document.querySelectorAll('[data-co-layer]').forEach(function (b) { b.classList.toggle('is-active', b.getAttribute('data-co-layer') === mode); });
      if (mode === 'jalan') { if (map.hasLayer(coSatelit)) map.removeLayer(coSatelit); coOsmRoad.addTo(map); }
      else { if (map.hasLayer(coOsmRoad)) map.removeLayer(coOsmRoad); coSatelit.addTo(map); }
    });
  });
  L.circleMarker(dapur, { radius: 9, color: '#136222', fillColor: '#F7BD53', fillOpacity: 1, weight: 3 }).addTo(map).bindTooltip('Dapur FitMeal');
  L.circle(dapur, { radius: {{ (float) config('fitmeal.gratis_km', 5) * 1000 }}, color: '#5EA361', weight: 1.5, fillColor: '#5EA361', fillOpacity: .12, interactive: false }).addTo(map);

  var pin = null, lastKey = '';
  function hapusPin() { if (pin) { map.removeLayer(pin); pin = null; } }
  function setPin(lat, lng) {
    hapusPin();
    pin = L.marker([lat, lng], { draggable: false, interactive: false }).addTo(map);
    map.fitBounds([dapur, [lat, lng]], { padding: [36, 36], maxZoom: 16 });
  }
  function kosong(teks, err) {
    hapusPin(); perKirim = null; jarakKm = null; lastKey = '';
    el('o-jarak').textContent = '-'; el('o-ongkir').textContent = '-'; el('o-box').classList.remove('free');
    var n = el('pinNote'); n.style.color = err ? '#b91c1c' : '#526856'; n.textContent = teks;
    render();
  }

  function cari() {
    var a = el('alamat_pengiriman').value.trim(), note = el('pinNote');
    if (a.length < 10) { kosong('Ketik alamat lengkap, lokasi di peta dan ongkir muncul otomatis.', false); return; }
    if (a === lastKey && perKirim !== null) return;
    lastKey = a;
    var id = ++reqId;
    note.style.color = '#526856'; note.style.fontWeight = '500'; note.textContent = 'Menghitung jarak & ongkir...';

    fetch(ongkirUrl + '?alamat=' + encodeURIComponent(a), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (x) {
        if (id !== reqId) return;
        if (!x.ok) { kosong((x.d && (x.d.error || (x.d.errors && x.d.errors.alamat && x.d.errors.alamat[0]))) || 'Alamat belum ditemukan di peta. Tulis lebih lengkap.', true); return; }
        var d = x.d;
        perKirim = d.ongkir; jarakKm = d.jarak_km;
        el('o-jarak').textContent = d.jarak_km.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km';
        el('o-ongkir').textContent = d.ongkir === 0 ? 'Gratis' : rp(d.ongkir);
        el('o-box').classList.toggle('free', d.ongkir === 0);
        setPin(d.lat, d.lng);
        note.style.color = '#136222'; note.style.fontWeight = '700';
        note.textContent = (d.dari_profil ? 'Memakai titik tersimpan di profil Anda. ' : 'Lokasi terbaca: ' + String(d.nama || '').substring(0, 100) + '. ') + 'Ongkir dihitung ulang oleh server saat bayar.';
        render();
      })
      .catch(function () { if (id === reqId) kosong('Gagal mencari lokasi. Coba lagi sebentar.', true); });
  }

  if (!punyaTitik) {
    el('alamat_pengiriman').addEventListener('blur', cari);
    el('btnCek').addEventListener('click', cari);
  }

  /* Helper pembungkus Midtrans Snap agar callback & frame selaras tema FitMeal */
  window.FitMealSnapPay = function (snapToken, opts) {
    opts = opts || {};
    if (!window.snap || !snapToken) return;
    window.snap.pay(snapToken, {
      onSuccess: function (res) {
        if (window.FitMealSwal) {
          window.FitMealSwal.alert({ title: 'Pembayaran Lunas!', text: 'Pesanan Anda sedang diteruskan ke dapur FitMeal.', icon: 'success' })
            .then(function () { if (opts.onSuccess) opts.onSuccess(res); });
        } else if (opts.onSuccess) opts.onSuccess(res);
      },
      onPending: function (res) {
        if (window.FitMealSwal) {
          window.FitMealSwal.alert({ title: 'Menunggu Pembayaran', text: 'Selesaikan pembayaran sesuai instruksi sebelum batas waktu berakhir.', icon: 'info' })
            .then(function () { if (opts.onPending) opts.onPending(res); });
        } else if (opts.onPending) opts.onPending(res);
      },
      onError: function (res) {
        if (window.FitMealSwal) {
          window.FitMealSwal.alert({ title: 'Pembayaran Gagal', text: 'Terjadi kendala saat memproses pembayaran. Silakan coba lagi.', icon: 'error' });
        }
        if (opts.onError) opts.onError(res);
      },
      onClose: function () {
        if (opts.onClose) opts.onClose();
      }
    });
  };

  var form = el('checkoutForm');
  form.addEventListener('submit', function (e) {
    var bad = form.querySelector(':invalid');
    if (bad) {
      e.preventDefault();
      setStep(bad.closest('#stepPane2') ? 2 : 1, true);
      setTimeout(function () { bad.focus(); if (bad.reportValidity) bad.reportValidity(); }, 60);
      return;
    }

    if (el('alamat_pengiriman').value.trim() !== lastKey || perKirim === null) {
      e.preventDefault();
      setStep(2);
      cari();
      if (perKirim === null) el('pinNote').style.color = '#b91c1c';
      el('map').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
      if (window.FitMealSwal) {
        window.FitMealSwal.alert({
          title: 'Lokasi Pengantaran Belum Siap',
          text: 'Pastikan alamat sudah terbaca di peta dan ongkos kirim berhasil dihitung sebelum melanjutkan pembayaran.',
          icon: 'warning'
        });
      }
      return;
    }

    el('btnBayar').disabled = true;
    el('fmPayLoader').hidden = false;
  });

  setStep(@json($mulaiLangkah), true);
  hitungSubtotal(); render(); cekPromo();
  if (initialAlamat.length >= 10) cari();
  setTimeout(function () { map.invalidateSize(); }, 300);
})();
</script>
@endpush
