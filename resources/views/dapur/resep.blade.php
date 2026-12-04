@extends('layouts.fitmeal')
@section('title', $menu->nama)

@push('head')
<style>
  .rd-wrap, .rd-wrap *, .rd-wrap *::before, .rd-wrap *::after {
    box-sizing: border-box;
  }

  /* ============================================================
     TOKEN WARNA — sesuai DESAIN.md bagian 2
     ============================================================ */
  .fp.rd-wrap {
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
  :has(> .rd-wrap),
  :has(> #dapurResepDetailApp) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }
  #dapurResepDetailApp {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
  }

  .rd-wrap a:focus-visible,
  .rd-wrap button:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
  }

  @media (max-width: 640px) {
    .fp.rd-wrap { padding: 16px 14px 56px !important; }
  }

  /* ---------- Animasi masuk (DESAIN.md bagian 6) ---------- */
  @keyframes rdRise {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: none; }
  }
  .rd-js .rd-reveal {
    opacity: 0;
    transform: translateY(16px);
    transition:
      opacity .55s var(--ease),
      transform .65s var(--ease);
    transition-delay: calc(var(--i, 0) * 60ms);
  }
  .rd-js .rd-reveal.is-in {
    opacity: 1;
    transform: none;
  }

  @media (prefers-reduced-motion: reduce) {
    .rd-wrap *, .rd-wrap *::before, .rd-wrap *::after {
      animation: none !important;
      transition: none !important;
    }
    .rd-js .rd-reveal { opacity: 1; transform: none; }
  }

  /* ---------- Bar Navigasi Atas ---------- */
  .rd-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 16px;
  }

  .rd-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 12px;
    background: var(--surface);
    border: 1.5px solid rgba(19, 98, 34, .2);
    color: var(--g);
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    font-family: inherit;
    transition: background-color .18s ease, border-color .18s ease, color .18s ease, transform .2s var(--spring);
  }
  .rd-back:hover {
    background: #F4FAF5;
    border-color: var(--g);
    transform: translateY(-2px);
  }
  .rd-back:active { transform: scale(.97); }
  .rd-back svg { transition: transform .3s var(--spring); }
  .rd-back:hover svg { transform: translateX(-3px); }

  .rd-btn-print {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 12px;
    background: var(--g);
    border: 0;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    transition: background-color .18s ease, transform .2s var(--spring);
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
  }
  .rd-btn-print:hover {
    background: var(--g-deep);
    transform: translateY(-2px);
  }
  .rd-btn-print:active { transform: translateY(0) scale(.97); }
  .rd-btn-print svg { transition: transform .3s var(--spring); }
  .rd-btn-print:hover svg { transform: rotate(-8deg) scale(1.08); }

  /* ---------- Kartu Umum ---------- */
  .rd-card {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 22px 24px;
    margin: 0;
    box-shadow:
      0 1px 2px rgba(19, 98, 34, .05),
      0 14px 28px -20px rgba(19, 98, 34, .35);
    transition: border-color .2s ease, box-shadow .28s var(--ease);
  }
  .rd-card:hover {
    border-color: rgba(19, 98, 34, .24);
  }

  /* ---------- Hero Resep ---------- */
  .rd-hero {
    margin-bottom: 16px;
  }

  .rd-hero.has-media {
    display: grid;
    grid-template-columns: 340px minmax(0, 1fr);
    gap: 22px;
    align-items: center;
  }

  @media (max-width: 820px) {
    .rd-hero.has-media {
      grid-template-columns: minmax(0, 1fr);
      gap: 16px;
    }
  }

  .rd-hero-media {
    width: 100%;
    border-radius: 16px;
    overflow: hidden;
    background: #F1F8F2;
    border: 1px solid var(--line);
  }

  .rd-hero-img {
    width: 100%;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    display: block;
    transition: transform .6s var(--ease);
  }
  .rd-hero:hover .rd-hero-img { transform: scale(1.03); }

  .rd-title {
    margin: 0 0 10px;
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    color: var(--g-ink);
    letter-spacing: -.02em;
    line-height: 1.25;
  }

  .rd-meta {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }

  .rd-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 13px;
    border-radius: 999px;
    background: #E8F4EA;
    color: var(--g);
    font-size: 12.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .rd-tag.gold {
    background: #FFFDF6;
    color: var(--gold-deep);
    border: 1px solid rgba(247, 189, 83, .7);
  }

  .rd-desc {
    margin: 0;
    color: var(--muted);
    font-size: 13.5px;
    line-height: 1.6;
    font-weight: 500;
  }

  /* ---------- Grid 2 Kolom: Bahan & Langkah ---------- */
  .rd-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    width: 100%;
    align-items: start;
  }

  @media (max-width: 820px) {
    .rd-grid { grid-template-columns: minmax(0, 1fr); }
  }

  .rd-col-stack {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
    width: 100%;
  }

  .rd-sec-title {
    margin: 0 0 14px;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--g-ink);
    letter-spacing: -.01em;
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--line);
  }
  .rd-sec-title svg { color: var(--g); }

  /* ---------- Daftar Bahan ---------- */
  .rd-ing {
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .rd-ing li {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 14px;
    padding: 10px 4px;
    border-bottom: 1px dashed var(--line);
    font-size: 14px;
    transition: background-color .15s ease;
  }

  .rd-ing li:hover {
    background: #F4FAF5;
    border-radius: 8px;
  }

  .rd-ing li:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .rd-ing b {
    color: var(--g);
    font-weight: 800;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
  }

  /* ---------- Daftar Langkah ---------- */
  .rd-steps {
    margin: 0;
    padding-left: 22px;
  }

  .rd-steps li {
    padding: 9px 0;
    font-size: 14px;
    line-height: 1.65;
    border-bottom: 1px dashed var(--line);
    transition: padding-left .2s var(--ease);
  }

  .rd-steps li:hover {
    padding-left: 6px;
  }

  .rd-steps li:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .rd-steps li::marker {
    color: var(--g);
    font-weight: 800;
  }

  .rd-empty-text {
    margin: 0;
    color: var(--muted);
    font-size: 13.5px;
    font-style: italic;
  }

  /* ---------- Catatan Koki ---------- */
  .rd-note {
    width: 100%;
    padding: 16px 20px;
    border-radius: 20px;
    background: #FFFDF6;
    border: 1px solid rgba(247, 189, 83, .75);
    border-left: 5px solid var(--gold);
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--ink);
    box-shadow: 0 8px 20px rgba(19, 98, 34, .04);
  }

  .rd-note-title {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: var(--gold-deep);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: .03em;
  }

  /* ---------- Print: paksa tampil, hilangkan shadow ---------- */
  @media print {
    .rd-js .rd-reveal { opacity: 1 !important; transform: none !important; }
    .rd-wrap *, .rd-wrap *::before, .rd-wrap *::after {
      animation: none !important;
      transition: none !important;
      box-shadow: none !important;
    }
    .rd-card { background: #FFFFFF !important; border: 1px solid #999999 !important; }
    .rd-hero-img { display: none !important; }
    .rd-tag, .rd-tag.gold { background: #FFFFFF !important; border: 1px solid #999999 !important; color: #000000 !important; }
    .rd-note { background: #FFFFFF !important; border: 1px solid #999999 !important; color: #000000 !important; }
    .rd-note-title { color: #000000 !important; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $baris = fn ($t) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $t))));
    $bahanRaw = $baris($menu->bahan_takaran);
    $langkah = $baris($menu->langkah_pembuatan);

    $bahanParsed = [];
    foreach ($bahanRaw as $b) {
        $pisah = preg_split('/\s*(?:-|–|:)\s*(?=\d)/u', $b, 2);
        $bahanParsed[] = [
            'nama' => $pisah[0] ?? $b,
            'takaran' => $pisah[1] ?? '-',
        ];
    }

    $printResepPayload = [
        'brand' => strtoupper(config('fitmeal.nama', 'FitMeal Daily')),
        'nama' => $menu->nama,
        'waktu' => $menu->estimasi_waktu_masak ? $menu->estimasi_waktu_masak . ' menit' : '-',
        'kalori' => $menu->kalori ? $menu->kalori . ' kkal / porsi' : '-',
        'deskripsi' => $menu->deskripsi ?? '',
        'bahan' => $bahanParsed,
        'langkah' => $langkah,
        'catatan' => $menu->catatan_koki ?? '',
        'dicetak' => now()->format('d/m/Y H:i') . ' WIB',
    ];
@endphp

<div class="fp rd-wrap" id="dapurResepDetailApp">
  <div class="rd-top rd-reveal fp-noprint" style="--i:1">
    <a href="{{ route('dapur.menu') }}" class="rd-back">
      <x-fp-i name="back" :size="16" /> Semua resep
    </a>
    <button type="button" class="rd-btn-print" id="btnPrintResepMenu">
      <x-fp-i name="printer" :size="16" /> Cetak resep
    </button>
  </div>

  <article>
    <section class="rd-card rd-hero rd-reveal {{ $menu->foto_url ? 'has-media' : '' }}" style="--i:2">
      @if($menu->foto_url)
        <div class="rd-hero-media">
          <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama }}" class="rd-hero-img" loading="lazy">
        </div>
      @endif

      <div>
        <h1 class="rd-title">{{ $menu->nama }}</h1>
        <div class="rd-meta">
          @if($menu->estimasi_waktu_masak)
            <span class="rd-tag gold">
              <x-fp-i name="clock" :size="13" /> {{ $menu->estimasi_waktu_masak }} menit
            </span>
          @endif
          @if($menu->kalori)
            <span class="rd-tag">
              <span data-count="{{ $menu->kalori }}">{{ $menu->kalori }}</span> kkal per porsi
            </span>
          @endif
        </div>
        @if($menu->deskripsi)
          <p class="rd-desc">{{ $menu->deskripsi }}</p>
        @endif
      </div>
    </section>

    <div class="rd-grid">
      <section class="rd-card rd-reveal" style="--i:3">
        <h2 class="rd-sec-title">
          <x-fp-i name="utensils" :size="19" /> Bahan dan gramasi per porsi
        </h2>
        @if($bahanParsed)
          <ul class="rd-ing">
            @foreach($bahanParsed as $item)
              <li>
                <span>{{ $item['nama'] }}</span>
                @if($item['takaran'] !== '-')
                  <b>{{ $item['takaran'] }}</b>
                @endif
              </li>
            @endforeach
          </ul>
        @else
          <p class="rd-empty-text">Admin belum mengisi bahan.</p>
        @endif
      </section>

      <div class="rd-col-stack">
        <section class="rd-card rd-reveal" style="--i:4">
          <h2 class="rd-sec-title">
            <x-fp-i name="list" :size="19" /> Langkah memasak
          </h2>
          @if($langkah)
            <ol class="rd-steps">
              @foreach($langkah as $l)
                <li>{{ $l }}</li>
              @endforeach
            </ol>
          @else
            <p class="rd-empty-text">Admin belum mengisi langkah.</p>
          @endif
        </section>

        @if($menu->catatan_koki)
          <section class="rd-note rd-reveal" style="--i:5">
            <span class="rd-note-title">Catatan koki</span>
            <span>{{ $menu->catatan_koki }}</span>
          </section>
        @endif
      </div>
    </div>
  </article>
</div>

<script type="application/json" id="rdPrintResepData">@json($printResepPayload)</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('dapurResepDetailApp');
  if (!wrap) return;

  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Reveal + hitung naik angka ---------- */
  if (!reduceMotion) {
    wrap.classList.add('rd-js');
    const nf = new Intl.NumberFormat('id-ID');
    const easeOut = (t) => 1 - Math.pow(1 - t, 3);

    function countUp(el) {
      const target = parseFloat(el.dataset.count);
      if (!isFinite(target) || target === 0) return;
      const orig = el.textContent.trim();
      const t0 = performance.now();
      el.textContent = '0';
      (function frame(now) {
        const t = Math.min(1, (now - t0) / 900);
        el.textContent = nf.format(Math.round(target * easeOut(t)));
        if (t < 1) requestAnimationFrame(frame);
        else el.textContent = orig;
      })(t0);
    }

    const revealEls = wrap.querySelectorAll('.rd-reveal');
    const showEl = (el) => {
      el.classList.add('is-in');
      el.querySelectorAll('[data-count]').forEach(countUp);
    };

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
          if (!en.isIntersecting) return;
          showEl(en.target);
          io.unobserve(en.target);
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
      revealEls.forEach((el) => io.observe(el));
    } else {
      revealEls.forEach(showEl);
    }
  }

  /* ---------- Samakan lebar kontainer dengan navbar ---------- */
  function syncContainerWidthWithNavbar() {
    const navInner = document.querySelector('header nav, header .fp-nav, .fp-topbar-in, nav[aria-label*="Utama"]');
    if (!navInner) return;
    const rect = navInner.getBoundingClientRect();
    if (rect.width > 640 && window.innerWidth >= 768) {
      wrap.style.maxWidth = Math.round(rect.width) + 'px';
    } else {
      wrap.style.maxWidth = '';
    }
  }
  syncContainerWidthWithNavbar();
  window.addEventListener('resize', syncContainerWidthWithNavbar);

  /* ---------- Cetak khusus lembar resep ---------- */
  const printBtn = document.getElementById('btnPrintResepMenu');
  const payloadEl = document.getElementById('rdPrintResepData');

  function escHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function printResepOnly() {
    if (!payloadEl) return;
    let data;
    try {
      data = JSON.parse(payloadEl.textContent || '{}');
    } catch (e) {
      return;
    }

    const bahanRows = (data.bahan && data.bahan.length)
      ? data.bahan.map((b, i) => `
          <tr>
            <td class="c">${i + 1}</td>
            <td>${escHtml(b.nama)}</td>
            <td class="r"><strong>${escHtml(b.takaran)}</strong></td>
          </tr>
        `).join('')
      : `<tr><td colspan="3" class="c muted">Belum ada data bahan dan gramasi.</td></tr>`;

    const langkahRows = (data.langkah && data.langkah.length)
      ? data.langkah.map((step, i) => `
          <tr>
            <td class="c"><strong>${i + 1}</strong></td>
            <td>${escHtml(step)}</td>
          </tr>
        `).join('')
      : `<tr><td colspan="2" class="c muted">Belum ada data langkah memasak.</td></tr>`;

    const catatanHtml = data.catatan
      ? `<div class="note-box"><strong>CATATAN KOKI:</strong><br>${escHtml(data.catatan)}</div>`
      : '';

    const htmlDoc = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Resep Dapur - ${escHtml(data.nama)}</title>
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
  .doc-title { font-size: 12.5px; font-weight: 700; margin-top: 2px; color: #374151; }
  .meta { text-align: right; font-size: 11px; color: #374151; }
  .menu-head {
    border: 1px solid #9ca3af;
    padding: 10px 12px;
    margin-bottom: 14px;
    background: #f9fafb;
  }
  .menu-name { font-size: 16px; font-weight: 800; color: #000; margin: 0 0 4px; }
  .menu-specs { font-size: 11.5px; font-weight: 700; color: #136222; }
  .menu-desc { font-size: 11px; color: #374151; margin-top: 5px; }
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
  .r { text-align: right !important; }
  .muted { color: #6b7280; font-style: italic; }
  .note-box {
    margin-top: 12px;
    padding: 9px 12px;
    border: 1.5px solid #374151;
    background: #fffbeb;
    font-size: 11.5px;
  }
</style>
</head>
<body>
  <div class="kop">
    <div>
      <div class="brand">${escHtml(data.brand)}</div>
      <div class="doc-title">STANDAR RESEP &amp; GRAMASI DAPUR</div>
    </div>
    <div class="meta">
      <div><strong>Dicetak:</strong> ${escHtml(data.dicetak)}</div>
    </div>
  </div>

  <div class="menu-head">
    <div class="menu-name">${escHtml(data.nama)}</div>
    <div class="menu-specs">Estimasi Masak: ${escHtml(data.waktu)} &nbsp;|&nbsp; Nilai Gizi: ${escHtml(data.kalori)}</div>
    ${data.deskripsi ? `<div class="menu-desc">${escHtml(data.deskripsi)}</div>` : ''}
  </div>

  <h2>1. Bahan dan Gramasi per Porsi</h2>
  <table class="tbl">
    <thead>
      <tr>
        <th class="c" style="width:38px">No</th>
        <th>Nama Bahan</th>
        <th class="r" style="width:140px">Takaran / Gramasi</th>
      </tr>
    </thead>
    <tbody>
      ${bahanRows}
    </tbody>
  </table>

  <h2>2. Langkah Memasak</h2>
  <table class="tbl">
    <thead>
      <tr>
        <th class="c" style="width:38px">No</th>
        <th>Instruksi Pengolahan</th>
      </tr>
    </thead>
    <tbody>
      ${langkahRows}
    </tbody>
  </table>

  ${catatanHtml}
</body>
</html>`;

    const oldFrame = document.getElementById('rdPrintResepFrame');
    if (oldFrame) oldFrame.remove();

    const iframe = document.createElement('iframe');
    iframe.id = 'rdPrintResepFrame';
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
      printResepOnly();
    });
  }
});
</script>
@endsection
