@extends('layouts.fitmeal')
@section('title', 'Produksi Harian')
@use('App\Support\Fmt')

@push('head')
<style>
  .pr-wrap, .pr-wrap *, .pr-wrap *::before, .pr-wrap *::after {
    box-sizing: border-box;
  }

  /* Token sama dengan Dashboard & Pesanan (lihat DESAIN.md) */
  .fp.pr-wrap {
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
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    display: block !important;
    width: 100% !important;
    max-width: 1120px !important;
    min-width: 0 !important;
    margin: 0 auto !important;
    padding: 24px 20px 72px !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
    background: transparent !important;
  }

  .pr-wrap a:focus-visible,
  .pr-wrap button:focus-visible,
  .pr-wrap input:focus-visible,
  .pr-wrap select:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }
  .pr-hero a:focus-visible,
  .pr-hero button:focus-visible { outline-color: var(--gold); }

  /* ---------- Reveal ---------- */
  .pr-js .pr-reveal {
    opacity: 0;
    transform: translateY(18px);
    transition: opacity .55s var(--ease), transform .65s var(--ease);
    transition-delay: calc(var(--i, 0) * 60ms);
  }
  .pr-js .pr-reveal.is-in {
    opacity: 1;
    transform: none;
  }

  .pr-stack {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
    width: 100%;
  }

  /* ---------- Header ---------- */
  .pr-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 22px;
  }
  .pr-eyebrow {
    margin: 0 0 4px;
    font-size: 13px;
    font-weight: 700;
    color: var(--muted);
  }
  .pr-title {
    margin: 0;
    font-size: clamp(30px, 4.2vw, 44px);
    font-weight: 800;
    color: var(--g-ink);
    letter-spacing: -.035em;
    line-height: 1.05;
  }

  .pr-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin: 0;
  }
  .pr-wrap .pr-date {
    width: auto !important;
    min-height: 38px;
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
  .pr-wrap .pr-date:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
    outline: none;
  }

  /* ---------- Tombol ---------- */
  .pr-btn {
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
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease;
  }
  .pr-btn:hover { transform: translateY(-2px); }
  .pr-btn:active { transform: translateY(0) scale(.97); }
  .pr-btn.g {
    background: var(--g);
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }
  .pr-btn.g:hover { background: var(--g-deep); }
  .pr-btn.line {
    background: #FFFFFF;
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .2);
  }
  .pr-btn.line:hover { background: #F4FAF5; border-color: var(--g); }
  .pr-btn.line svg { transition: transform .3s var(--spring); }
  .pr-btn.line:hover svg { transform: rotate(-12deg) scale(1.1); }

  /* ---------- Hero tanggal ---------- */
  .pr-hero {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    padding: 26px 28px;
    border-radius: 26px;
    color: #FFFFFF;
    background:
      radial-gradient(90% 130% at 0% 0%, #1D7F30 0%, rgba(29, 127, 48, 0) 60%),
      #0B4A19;
    box-shadow: 0 18px 36px -18px rgba(11, 74, 25, .75);
  }
  .pr-hero::after {
    content: "";
    position: absolute;
    right: -60px;
    top: -80px;
    width: 320px;
    height: 320px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.09'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    animation: prSpin 90s linear infinite;
  }
  @keyframes prSpin { to { transform: rotate(360deg); } }

  .pr-hero-l { min-width: 0; }
  .pr-hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--gold);
  }
  .pr-hero-date {
    margin: 0;
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
    letter-spacing: -.025em;
    line-height: 1.15;
    color: #FFFFFF;
  }
  .pr-hero-stats {
    display: flex;
    align-items: stretch;
    gap: 0;
  }
  .pr-hero-stat {
    padding: 0 26px;
    text-align: left;
  }
  .pr-hero-stat + .pr-hero-stat {
    border-left: 1.5px dashed rgba(255, 255, 255, .26);
  }
  .pr-hero-stat:last-child { padding-right: 0; }
  .pr-hero-n {
    display: block;
    font-size: clamp(34px, 4.4vw, 46px);
    font-weight: 800;
    letter-spacing: -.035em;
    line-height: 1;
    font-variant-numeric: tabular-nums;
  }
  .pr-hero-t {
    display: block;
    margin-top: 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, .78);
  }

  /* ---------- Kartu rekap ---------- */
  .pr-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 860px) {
    .pr-grid { grid-template-columns: minmax(0, 1fr); }
  }

  .pr-card {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 20px 22px;
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
  }
  .pr-card-title {
    margin: 0 0 14px;
    font-size: 16px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--g-ink);
    display: flex;
    align-items: center;
    gap: 9px;
  }
  .pr-card-title svg { color: var(--g); }

  .pr-count {
    padding: 2px 9px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .pr-list { display: grid; gap: 14px; }

  .pr-row-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 7px;
  }
  .pr-row-name {
    min-width: 0;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--ink);
    overflow-wrap: anywhere;
  }
  .pr-row-val {
    flex-shrink: 0;
    font-size: 13px;
    font-weight: 800;
    color: var(--g-deep);
    font-variant-numeric: tabular-nums;
  }
  .pr-bar {
    height: 8px;
    border-radius: 999px;
    background: #E8F4EA;
    overflow: hidden;
  }
  .pr-bar i {
    display: block;
    height: 100%;
    border-radius: inherit;
    background: var(--g);
    transform-origin: left center;
    transform: scaleX(var(--w, 0));
  }
  .pr-bar.gold i { background: var(--gold); }
  .pr-js .pr-bar i {
    transform: scaleX(0);
    transition: transform 1.1s var(--ease) calc(.25s + var(--k, 0) * 70ms);
  }
  .pr-js .is-in .pr-bar i { transform: scaleX(var(--w, 0)); }

  .pr-none {
    margin: 0;
    padding: 18px;
    border-radius: 16px;
    background: #F7FBF8;
    border: 1.5px dashed rgba(19, 98, 34, .2);
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    text-align: center;
  }

  /* ---------- Rincian ---------- */
  .pr-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin: 8px 0 14px;
  }
  .pr-section-head .pr-card-title { margin: 0; }

  .pr-toolbar { margin-bottom: 14px; }
  .pr-toolbar input:not([type="checkbox"]):not([type="radio"]),
  .pr-toolbar select {
    border-radius: 12px;
    transition: border-color .18s ease, box-shadow .2s ease;
  }
  .pr-toolbar input:not([type="checkbox"]):not([type="radio"]):focus,
  .pr-toolbar select:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
    outline: none;
  }

  .pr-items { display: grid; gap: 12px; }

  .pr-ticket {
    position: relative;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 16px 20px 16px 24px;
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 12px 24px -20px rgba(19, 98, 34, .35);
    break-inside: avoid;
    transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .2s ease;
    animation: prRow .5s var(--ease) backwards;
    animation-delay: calc(var(--r, 0) * 50ms);
  }
  .pr-ticket::before {
    content: "";
    position: absolute;
    inset: 0 auto 0 0;
    width: 5px;
    background: var(--g);
  }
  .pr-ticket:hover {
    transform: translateY(-3px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .06),
      0 20px 32px -20px rgba(19, 98, 34, .45);
  }
  @keyframes prRow {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: none; }
  }

  .pr-t-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .pr-t-id {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    min-width: 0;
  }
  .pr-wrap .mono {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--g-deep);
  }
  .pr-cust { font-size: 14px; font-weight: 700; color: var(--ink); }
  .pr-day {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: rgba(247, 189, 83, .28);
    color: var(--gold-deep);
    font-size: 11.5px;
    font-weight: 800;
  }
  .pr-menu {
    margin-top: 10px;
    font-size: 15.5px;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--g);
  }
  .pr-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 9px;
  }
  .pr-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #F1F8F2;
    border: 1px solid var(--line);
    font-size: 12px;
    font-weight: 700;
    color: var(--ink);
  }
  .pr-pill b {
    font-weight: 800;
    color: var(--muted);
  }
  .pr-note {
    margin-top: 10px;
    padding: 9px 12px;
    border-radius: 12px;
    background: #FFFDF6;
    border: 1px solid rgba(247, 189, 83, .6);
    border-left: 4px solid var(--gold);
    font-size: 12.5px;
    font-weight: 600;
    color: #5C3B03;
  }
  .pr-addr {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1.5px dashed var(--line);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--muted);
  }
  .pr-addr svg { flex-shrink: 0; margin-top: 2px; color: var(--g); }

  /* ---------- Kosong & pager ---------- */
  .pr-wrap .fp-empty {
    border-radius: 24px;
    background: #F7FBF8;
    border: 1.5px dashed rgba(19, 98, 34, .22);
    padding: 40px 18px;
    color: var(--muted);
  }
  .pr-wrap .fp-empty b { color: var(--g-ink); font-weight: 800; }
  .pr-wrap [data-fp-empty] svg { animation: prFloat 3.2s ease-in-out infinite; }
  @keyframes prFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
  }
  .pr-wrap [data-fp-pager] { margin-top: 16px; }

  /* ---------- Responsif ---------- */
  @media (max-width: 768px) {
    .fp.pr-wrap { padding: 18px 14px 56px !important; }
    .pr-btn { min-height: 44px; }
    .pr-wrap .pr-date { min-height: 44px; }
    .pr-form { width: 100%; }
    .pr-hero { padding: 22px 20px; border-radius: 22px; }
    .pr-hero-stats { width: 100%; }
    .pr-hero-stat { flex: 1; padding: 0 16px; }
    .pr-hero-stat:first-child { padding-left: 0; }
    .pr-ticket { padding: 14px 16px 14px 20px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .pr-wrap *, .pr-wrap *::before, .pr-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
  }

  /* ---------- Cetak: hemat tinta, semua konten terlihat ---------- */
  @media print {
    .pr-js .pr-reveal { opacity: 1 !important; transform: none !important; }
    .pr-js .pr-bar i { transform: scaleX(var(--w, 0)) !important; }
    .pr-wrap *, .pr-wrap *::before, .pr-wrap *::after {
      animation: none !important;
      transition: none !important;
      box-shadow: none !important;
    }
    .pr-hero {
      background: #FFFFFF !important;
      color: #000000 !important;
      border: 1px solid #999999;
    }
    .pr-hero::after { display: none; }
    .pr-hero-kicker, .pr-hero-date, .pr-hero-n, .pr-hero-t { color: #000000 !important; }
    .pr-hero-stat + .pr-hero-stat { border-left-color: #999999; }
    .pr-card, .pr-ticket { border-color: #999999; }
    .pr-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
    $maxPaket = max(1, (int) (collect($rekapPaket)->max() ?? 1));
    $maxOpsi  = max(1, (int) (collect($rekapOpsi)->max() ?? 1));
@endphp

<div class="fp pr-wrap" id="produksiApp">
    <div class="pr-head pr-reveal fp-noprint" style="--i:0">
        <div>
            <p class="pr-eyebrow">Produksi harian</p>
            <h1 class="pr-title">Lembar Kerja Dapur</h1>
        </div>
        <form method="GET" class="pr-form">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="pr-date" aria-label="Tanggal masak">
            <button class="pr-btn g">Tampilkan</button>
            <button type="button" class="pr-btn line" data-print-rekap><x-fp-i name="printer" :size="16" /> Cetak rekap</button>
        </form>
    </div>

    <div class="fp-rekap-area pr-stack">
        <section class="pr-hero pr-reveal" style="--i:1">
            <div class="pr-hero-l">
                <p class="pr-hero-kicker"><x-fp-i name="chef" :size="16" /> Jadwal masak</p>
                <h2 class="pr-hero-date">{{ Fmt::tgl($tanggal, 'l, d F Y') }}</h2>
            </div>
            <div class="pr-hero-stats">
                <div class="pr-hero-stat">
                    <span class="pr-hero-n" data-count="{{ $jadwal->count() }}">{{ $jadwal->count() }}</span>
                    <span class="pr-hero-t">porsi</span>
                </div>
                <div class="pr-hero-stat">
                    <span class="pr-hero-n" data-count="{{ count($rekapPaket) }}">{{ count($rekapPaket) }}</span>
                    <span class="pr-hero-t">jenis paket</span>
                </div>
            </div>
        </section>

        <div class="pr-grid">
            <section class="pr-card pr-reveal" style="--i:2">
                <h2 class="pr-card-title"><x-fp-i name="package" :size="20" /> Rekap per paket</h2>
                @if(count($rekapPaket))
                    <div class="pr-list">
                        @foreach($rekapPaket as $nama => $jml)
                            <div>
                                <div class="pr-row-top">
                                    <span class="pr-row-name">{{ $nama }}</span>
                                    <span class="pr-row-val">{{ $jml }} porsi</span>
                                </div>
                                <div class="pr-bar"><i style="--w:{{ round($jml / $maxPaket, 3) }};--k:{{ $loop->index }}"></i></div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="pr-none">Belum ada paket yang dijadwalkan.</p>
                @endif
            </section>

            <section class="pr-card pr-reveal" style="--i:3">
                <h2 class="pr-card-title"><x-fp-i name="utensils" :size="20" /> Rekap kustomisasi</h2>
                @if(count($rekapOpsi))
                    <div class="pr-list">
                        @foreach($rekapOpsi as $nama => $jml)
                            <div>
                                <div class="pr-row-top">
                                    <span class="pr-row-name">{{ $nama }}</span>
                                    <span class="pr-row-val">{{ $jml }}×</span>
                                </div>
                                <div class="pr-bar gold"><i style="--w:{{ round($jml / $maxOpsi, 3) }};--k:{{ $loop->index }}"></i></div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="pr-none">Tidak ada kustomisasi khusus untuk tanggal ini.</p>
                @endif
            </section>
        </div>

        <section data-fp-scope data-per-page="8">
            <div class="pr-section-head pr-reveal" style="--i:1">
                <h2 class="pr-card-title">
                    <x-fp-i name="list" :size="20" /> Rincian kotak makanan dan alamat
                    <span class="pr-count">{{ $jadwal->count() }}</span>
                </h2>
            </div>

            <div class="pr-toolbar fp-noprint pr-reveal" style="--i:2">
                @include('partials.fp-toolbar', ['placeholder' => 'Cari kode, pelanggan, paket, atau kustomisasi...', 'perPage' => true, 'default' => 10])
            </div>

            <div class="pr-items" data-fp-items>
                @foreach($jadwal as $j)
                    @php $p = $j->pesanan; $d = $p->details->first(); @endphp
                    <article class="pr-ticket" data-fp-item style="--r:{{ $loop->index % 10 }}" data-search="{{ $p->kode_pesanan }} {{ $p->user->name }} {{ $d->nama_item ?? '' }} {{ $d ? $d->kustomisasi->map(fn ($k) => $k->kelompok.' '.$k->nama)->implode(' ') : '' }}">
                        <div class="pr-t-top">
                            <div class="pr-t-id">
                                <b class="mono">{{ $p->kode_pesanan }}</b>
                                <span class="pr-cust">{{ $p->user->name }}</span>
                                <span class="pr-day">Hari ke-{{ $j->hari_ke }}</span>
                            </div>
                            @include('partials.fp-badge', ['s' => $j->status, 'label' => $j->status_label])
                        </div>
                        <div class="pr-menu">{{ $d->nama_item ?? 'Paket Katering' }}@if(($d->qty ?? 1) > 1) × {{ $d->qty }} porsi @endif</div>
                        @if($d && $d->kustomisasi->isNotEmpty())
                            <div class="pr-pills">
                                @foreach($d->kustomisasi as $k)
                                    <span class="pr-pill"><b>{{ $k->kelompok }}</b> {{ $k->nama }}</span>
                                @endforeach
                            </div>
                        @endif
                        @php $tambahan = $p->itemTambahanHari($j->hari_ke); @endphp
                        @if($tambahan->isNotEmpty())
                            <div class="pr-pills">
                                @foreach($tambahan as $t)
                                    <span class="pr-pill"><b>Tambahan</b> {{ $t->qty }}× {{ $t->nama_item }}@if($t->kustomisasi->isNotEmpty()) ({{ $t->kustomisasi->map(fn ($k) => $k->nama)->implode(', ') }})@endif</span>
                                @endforeach
                            </div>
                        @endif
                        @if($p->catatan)<div class="pr-note">Catatan: {{ $p->catatan }}</div>@endif
                        <div class="pr-addr"><x-fp-i name="pin" :size="14" /> <span>{{ $p->alamat_pengiriman }}</span></div>
                    </article>
                @endforeach
            </div>

            <div class="fp-empty" data-fp-empty @if($jadwal->isNotEmpty()) hidden @endif>
                <x-fp-i name="chef" :size="32" />
                <b>Tidak ada porsi</b>
                <span>Belum ada pesanan terkonfirmasi untuk tanggal ini atau pencarian ini.</span>
                <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
            </div>
            <nav data-fp-pager class="fp-noprint" aria-label="Navigasi halaman"></nav>
        </section>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('produksiApp');
  if (!wrap) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const nf = new Intl.NumberFormat('id-ID');
  const easeOut = (t) => 1 - Math.pow(1 - t, 3);

  function countUp(el) {
    const orig = el.textContent.trim();
    const target = parseFloat(el.dataset.count);
    if (!isFinite(target) || target === 0) return;
    const start = performance.now();
    el.textContent = '0';
    (function frame(now) {
      const t = Math.min(1, (now - start) / 1000);
      el.textContent = nf.format(Math.round(target * easeOut(t)));
      if (t < 1) requestAnimationFrame(frame);
      else el.textContent = orig;
    })(start);
  }

  wrap.classList.add('pr-js');
  const show = (el) => {
    el.classList.add('is-in');
    el.querySelectorAll('[data-count]').forEach(countUp);
  };
  const els = wrap.querySelectorAll('.pr-reveal');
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
});
</script>
@endsection
