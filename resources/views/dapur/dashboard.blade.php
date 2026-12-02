@extends('layouts.fitmeal')
@section('title', 'Antrean Masak Dapur')
@use('App\Support\Fmt')

@push('head')
<style>
  .rm-wrap, .rm-wrap *, .rm-wrap *::before, .rm-wrap *::after {
    box-sizing: border-box;
  }

  .fp.rm-wrap {
    --g: #136222;
    --g-deep: #07260D;
    --gold: #F7BD53;
    --cream: #FBF4E4;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .14);
    display: block !important;
    width: 100% !important;
    max-width: 1260px !important;
    min-width: 0 !important;
    margin: 0 auto !important;
    padding: 20px 24px 64px !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  @media (max-width: 640px) {
    .fp.rm-wrap {
      padding: 16px 14px 56px !important;
    }
  }

  /* Hilangkan ikon mata bawaan partials.fp dan tombol tab baru */
  .rm-wrap [data-fp-detail],
  .rm-wrap .fp-iconbtn.is-detail,
  .rm-wrap .fp-detail-btn,
  .rm-day > button:not(.rm-btn),
  .rm-day > [role="button"]:not(.rm-btn),
  #fpLabelModal [data-open] {
    display: none !important;
  }

  /* Header */
  .rm-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 12px;
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 16px;
  }

  .rm-title {
    margin: 0 0 4px;
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    color: var(--g-deep);
  }

  .rm-sub {
    margin: 0;
    font-size: 13.5px;
    color: var(--muted);
    font-weight: 600;
  }

  /* Navigasi Tanggal */
  .rm-dates {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 16px;
  }

  .rm-date {
    display: inline-flex;
    align-items: center;
    padding: 7px 14px;
    border-radius: 999px;
    border: 1.5px solid var(--line);
    background: #fff;
    color: var(--ink);
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: all .18s ease;
  }

  .rm-date:hover {
    border-color: var(--g);
    background: #EDF6EE;
  }

  .rm-date.on {
    background: var(--g);
    border-color: var(--g);
    color: #fff;
  }

  /* Grid Statistik & Rekap */
  .rm-stats,
  .rm-rekap-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    width: 100%;
    margin-bottom: 16px;
  }

  @media (max-width: 720px) {
    .rm-stats,
    .rm-rekap-grid {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  .rm-stat {
    display: flex;
    align-items: center;
    gap: 14px;
    width: 100%;
    padding: 16px 18px;
    border-radius: 20px;
    background: #FFFDF8;
    border: 1px solid var(--line);
    box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
  }

  .rm-stat.gold {
    background: #FFF8E7;
    border-color: rgba(247, 189, 83, .7);
  }

  .rm-stat-l {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--muted);
  }

  .rm-stat-v {
    font-size: 24px;
    font-weight: 800;
    color: var(--g-deep);
    line-height: 1.2;
  }

  /* Kartu */
  .rm-card {
    width: 100%;
    background: #FFFDF8;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 18px 20px;
    box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
    margin: 0;
  }

  .rm-done-card {
    margin-top: 20px;
  }

  .rm-card-title {
    margin: 0 0 12px;
    font-size: 15px;
    font-weight: 800;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .rm-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .rm-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    border-radius: 999px;
    border: 1.5px solid var(--line);
    background: #fff;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all .18s ease;
  }

  .rm-pill:hover {
    border-color: var(--g);
    background: #EDF6EE;
  }

  .rm-pill.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #fff;
  }

  .rm-pill b {
    padding: 1px 7px;
    border-radius: 999px;
    background: rgba(247, 189, 83, .35);
    color: var(--g-deep);
    font-size: 11.5px;
    font-weight: 800;
  }

  .rm-pill.is-active b {
    background: var(--gold);
    color: var(--g-deep);
  }

  .rm-pill-static {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: var(--cream);
    border: 1px solid var(--line);
    font-size: 12.5px;
    font-weight: 700;
    color: var(--ink);
  }

  /* Pencarian & Filter */
  .rm-filter-panel {
    width: 100%;
    background: #FFFDF8;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 16px 18px;
    margin-bottom: 18px;
    box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
  }

  .rm-search-box {
    position: relative;
    width: 100%;
    margin-bottom: 12px;
  }

  .rm-search {
    width: 100%;
    height: 44px;
    padding: 0 40px 0 15px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #fff;
    font-size: 13.5px;
    color: var(--ink);
    outline: none;
    font-family: inherit;
  }

  .rm-search:focus {
    border-color: var(--g);
    box-shadow: 0 0 0 3px rgba(19, 98, 34, .1);
  }

  .rm-clear {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 0;
    background: rgba(19, 98, 34, .12);
    color: var(--g);
    font-weight: 800;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
  }

  .rm-filter-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
  }

  .rm-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .rm-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    border: 1.5px solid var(--line);
    background: #fff;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all .18s ease;
  }

  .rm-tab:hover {
    border-color: var(--g);
    background: #EDF6EE;
  }

  .rm-tab.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #fff;
  }

  .rm-select {
    min-width: 220px;
    min-height: 38px;
    padding: 6px 14px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #fff;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 700;
    font-family: inherit;
    outline: none;
  }

  .rm-select:focus {
    border-color: var(--g);
  }

  @media (max-width: 640px) {
    .rm-select {
      width: 100%;
    }
  }

  /* Daftar Item Antrean */
  .rm-list {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
    width: 100%;
  }

  .rm-item {
    width: 100%;
    background: #FFFDF8;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 18px 20px;
    box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
  }

  .rm-item:hover {
    transform: translateY(-2px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow: 0 12px 24px rgba(19, 98, 34, .1);
  }

  .rm-item.cooking {
    border-left: 5px solid var(--gold);
  }

  .rm-item-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
  }

  .rm-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 15px;
    font-weight: 800;
    color: var(--g-deep);
  }

  .rm-customer {
    margin-left: 4px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
  }

  .rm-batch-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 999px;
    background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, .7);
    color: #8A5A07;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    font-size: 11.5px;
    font-weight: 800;
    margin-left: 6px;
  }

  .rm-pkg {
    font-size: 16px;
    font-weight: 800;
    color: var(--g-deep);
    margin-top: 3px;
  }

  .rm-mod-wrap {
    margin-top: 12px;
  }

  .rm-mod-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: 5px;
  }

  .rm-mods {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
  }

  .rm-mod {
    padding: 4px 10px;
    border-radius: 999px;
    background: #EDF6EE;
    color: var(--g);
    font-size: 12px;
    font-weight: 700;
  }

  .rm-resep-row {
    margin-top: 12px;
  }

  .rm-resep-pill {
    margin: 0;
    padding: 4px 11px;
    font-size: 12px;
  }

  .rm-note {
    margin-top: 12px;
    padding: 10px 14px;
    border-radius: 12px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #991B1B;
    font-size: 12.5px;
  }

  /* Tombol Aksi */
  .rm-acts {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px dashed var(--line);
  }

  .rm-acts form.grow {
    flex: 1 1 160px;
    margin: 0;
  }

  .rm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 11px;
    font-size: 12.5px;
    font-weight: 800;
    border: 0;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    transition: all .18s ease;
    white-space: nowrap;
  }

  .rm-btn.g {
    background: var(--g);
    color: #fff;
    width: 100%;
  }

  .rm-btn.g:hover {
    background: var(--g-deep);
  }

  .rm-btn.line {
    background: #fff;
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .25);
  }

  .rm-btn.line.full {
    width: 100%;
  }

  .rm-btn.line:hover {
    background: #EDF6EE;
  }

  .rm-btn.sm {
    min-height: 34px;
    padding: 0 12px;
    font-size: 12px;
    width: auto;
  }

  /* Baris Selesai */
  .rm-day {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    width: 100%;
    padding: 12px 0;
    border-bottom: 1px solid var(--line);
  }

  .rm-day:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }

  .rm-day-acts {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  /* Kosong & Paginasi */
  .rm-empty {
    width: 100%;
    text-align: center;
    padding: 36px 18px;
    border-radius: 20px;
    background: #FFFDF8;
    border: 1px dashed var(--line);
    color: var(--muted);
  }

  .rm-empty[hidden] {
    display: none !important;
  }

  .rm-empty-title {
    font-weight: 800;
    color: var(--ink);
    margin-top: 8px;
  }

  .rm-empty-sub {
    margin-top: 4px;
  }

  .rm-pager {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
    margin-top: 18px;
    font-size: 12.5px;
    color: var(--muted);
  }

  .rm-pg-btns {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
  }

  .rm-pg-btn {
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border-radius: 10px;
    border: 1px solid var(--line);
    background: #fff;
    color: var(--ink);
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
  }

  .rm-pg-btn.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #fff;
  }

  .rm-pg-btn:disabled {
    opacity: .45;
    cursor: not-allowed;
  }

  @keyframes rmFadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @media (prefers-reduced-motion: reduce) {
    .rm-wrap * { animation: none !important; transition: none !important; }
    .rm-item:hover { transform: none !important; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
  $batchCounts = [];
  foreach ($antrean as $itemJ) {
      $itemP = $itemJ->pesanan;
      $itemD = $itemP->details->first();
      $modSig = $itemD ? $itemD->kustomisasi->map(fn ($k) => $k->kelompok . ':' . $k->nama)->sort()->implode('|') : '';
      $sigKey = strtolower(trim(($itemD->nama_item ?? '-') . '||' . $modSig . '||' . ($itemP->catatan ?? '')));
      $batchCounts[$sigKey] = ($batchCounts[$sigKey] ?? 0) + 1;
  }

  $rekapCetakPaket = [];
  $rekapCetakOpsi = [];
  $rekapCetakBatch = [];

  foreach (['belum' => $antrean, 'selesai' => $siap] as $tahap => $koleksi) {
      foreach ($koleksi as $rowJ) {
          $rowP = $rowJ->pesanan;
          $rowD = $rowP->details->first();
          $pktNama = $rowD->nama_item ?? '-';
          $menuList = $rowP->paket && $rowP->paket->menus->isNotEmpty()
              ? $rowP->paket->menus->pluck('nama')->implode(', ')
              : '-';

          if (! isset($rekapCetakPaket[$pktNama])) {
              $rekapCetakPaket[$pktNama] = [
                  'nama' => $pktNama,
                  'menus' => $menuList,
                  'belum' => 0,
                  'selesai' => 0,
                  'total' => 0,
              ];
          }
          $rekapCetakPaket[$pktNama][$tahap]++;
          $rekapCetakPaket[$pktNama]['total']++;

          $opsiStrings = [];
          if ($rowD && $rowD->kustomisasi->isNotEmpty()) {
              foreach ($rowD->kustomisasi as $k) {
                  $opsiLabel = $k->kelompok . ': ' . $k->nama;
                  $opsiStrings[] = $opsiLabel;
                  if (! isset($rekapCetakOpsi[$opsiLabel])) {
                      $rekapCetakOpsi[$opsiLabel] = ['nama' => $opsiLabel, 'belum' => 0, 'selesai' => 0, 'total' => 0];
                  }
                  $rekapCetakOpsi[$opsiLabel][$tahap]++;
                  $rekapCetakOpsi[$opsiLabel]['total']++;
              }
          }

          sort($opsiStrings);
          $opsiJoined = ! empty($opsiStrings) ? implode(', ', $opsiStrings) : 'Standar (tanpa kustomisasi)';
          $catatanStr = trim((string) ($rowP->catatan ?? ''));
          $bKey = strtolower($pktNama . '||' . $opsiJoined . '||' . $catatanStr);

          if (! isset($rekapCetakBatch[$bKey])) {
              $rekapCetakBatch[$bKey] = [
                  'paket' => $pktNama,
                  'opsi' => $opsiJoined,
                  'catatan' => $catatanStr !== '' ? $catatanStr : '-',
                  'belum' => 0,
                  'selesai' => 0,
                  'total' => 0,
              ];
          }
          $rekapCetakBatch[$bKey][$tahap]++;
          $rekapCetakBatch[$bKey]['total']++;
      }
  }

  $printRekapPayload = [
      'brand' => strtoupper(config('fitmeal.nama', 'FitMeal Daily')),
      'tanggal' => Fmt::tgl($tanggal, 'l, d F Y'),
      'dicetak' => now()->format('d/m/Y H:i') . ' WIB',
      'belum_count' => $antrean->count(),
      'selesai_count' => $siap->count(),
      'total_count' => $antrean->count() + $siap->count(),
      'paket' => array_values($rekapCetakPaket),
      'opsi' => array_values($rekapCetakOpsi),
      'batch' => array_values($rekapCetakBatch),
  ];
@endphp

<div class="fp rm-wrap" id="dapurAntreanApp" data-per-page="6">
  <div class="rm-head fp-noprint">
    <div>
      <h1 class="rm-title">Antrean Masak</h1>
      <p class="rm-sub">{{ Fmt::tgl($tanggal, 'l, d F Y') }}</p>
    </div>
    <button type="button" class="rm-btn line" id="btnPrintRekapProduksi">
      <x-fp-i name="printer" :size="16" /> Cetak rekap produksi
    </button>
  </div>

  <nav class="rm-dates fp-noprint" aria-label="Tanggal masak">
    @foreach($hari as $h)
      @php $isSame = $tanggal->isSameDay($h['tanggal']) ? 'on' : ''; @endphp
      <a href="{{ route('dapur.dashboard', ['tanggal' => $h['tanggal']->toDateString()]) }}" class="rm-date {{ $isSame }}">
        {{ $h['label'] }}, {{ Fmt::tgl($h['tanggal'], 'd M') }}
      </a>
    @endforeach
  </nav>

  <section class="rm-stats" aria-label="Ringkasan antrean">
    <div class="rm-stat gold">
      <span class="fp-stat-ic"><x-fp-i name="flame" :size="22" /></span>
      <div>
        <div class="rm-stat-l">Perlu dimasak</div>
        <div class="rm-stat-v num">{{ $antrean->count() }}</div>
      </div>
    </div>
    <div class="rm-stat">
      <span class="fp-stat-ic"><x-fp-i name="check" :size="22" /></span>
      <div>
        <div class="rm-stat-l">Selesai, tunggu kabar admin</div>
        <div class="rm-stat-v num">{{ $siap->count() }}</div>
      </div>
    </div>
  </section>

  @if($antrean->isNotEmpty())
    <div class="rm-rekap-grid">
      <section class="rm-card">
        <h2 class="rm-card-title"><x-fp-i name="package" :size="19" /> Rekap per paket (klik untuk filter)</h2>
        <div class="rm-pills" id="rekapPaketPills">
          <button type="button" class="rm-pill is-active" data-paket="">
            Semua paket <b>{{ $antrean->count() }}</b>
          </button>
          @foreach($rekapPaket as $nama => $jml)
            <button type="button" class="rm-pill" data-paket="{{ strtolower(trim($nama)) }}">
              {{ $nama }} <b>{{ $jml }}</b>
            </button>
          @endforeach
        </div>
      </section>

      <section class="rm-card">
        <h2 class="rm-card-title"><x-fp-i name="utensils" :size="19" /> Rekap kustomisasi</h2>
        <div class="rm-pills">
          @forelse($rekapOpsi as $nama => $jml)
            <span class="rm-pill-static">{{ $nama }} <b>{{ $jml }}×</b></span>
          @empty
            <span class="rm-sub">Tidak ada kustomisasi</span>
          @endforelse
        </div>
      </section>
    </div>
  @endif

  <div class="rm-filter-panel fp-noprint">
    <div class="rm-search-box">
      <input type="text" id="dapurSearch" class="rm-search" placeholder="Cari kode, paket, atau kustomisasi..." autocomplete="off">
      <button type="button" id="dapurSearchClear" class="rm-clear" aria-label="Hapus pencarian">✕</button>
    </div>

    <div class="rm-filter-line">
      <div class="rm-tabs" role="tablist" aria-label="Filter status masak">
        <button type="button" class="rm-tab is-active" data-st="">
          Semua <span>({{ $antrean->count() }})</span>
        </button>
        <button type="button" class="rm-tab" data-st="menunggu">
          Menunggu <span>({{ $antrean->where('status', 'menunggu')->count() }})</span>
        </button>
        <button type="button" class="rm-tab" data-st="dimasak">
          Sedang dimasak <span>({{ $antrean->where('status', 'dimasak')->count() }})</span>
        </button>
      </div>

      <select id="dapurPaketSelect" class="rm-select" aria-label="Filter per paket">
        <option value="">Semua paket</option>
        @foreach($rekapPaket as $nama => $jml)
          <option value="{{ strtolower(trim($nama)) }}">{{ $nama }} ({{ $jml }})</option>
        @endforeach
      </select>
    </div>
  </div>

  <section aria-label="Daftar antrean masak">
    <div class="rm-list" id="dapurAntreanList">
      @foreach($antrean as $j)
        @php
          $p = $j->pesanan;
          $d = $p->details->first();
          $namaPaket = $d->nama_item ?? '-';
          $modSig = $d ? $d->kustomisasi->map(fn ($k) => $k->kelompok . ':' . $k->nama)->sort()->implode('|') : '';
          $sigKey = strtolower(trim($namaPaket . '||' . $modSig . '||' . ($p->catatan ?? '')));
          $samaJumlah = $batchCounts[$sigKey] ?? 1;
          $searchText = strtolower(($p->kode_pesanan ?? '') . ' ' . $namaPaket . ' ' . ($d ? $d->kustomisasi->map(fn ($k) => $k->kelompok . ' ' . $k->nama)->implode(' ') : '') . ' ' . ($p->catatan ?? ''));
        @endphp
        <article
          class="rm-item {{ $j->status === 'dimasak' ? 'cooking' : '' }}"
          data-q-item
          data-st="{{ $j->status }}"
          data-paket="{{ strtolower(trim($namaPaket)) }}"
          data-batch="{{ $sigKey }}"
          data-search="{{ $searchText }}"
        >
          <div class="rm-item-top">
            <div>
              <div class="rm-code">
                {{ $p->kode_pesanan }}
                <span class="rm-sub rm-customer">&middot; {{ \Illuminate\Support\Str::before($p->user->name, ' ') }}</span>
                @if($samaJumlah > 1)
                  <span class="rm-batch-tag" title="Ada {{ $samaJumlah }} porsi dengan paket &amp; opsi sama — bisa dimasak bareng">
                    Menu sama: {{ $samaJumlah }}×
                  </span>
                @endif
              </div>
              <div class="rm-pkg">{{ $namaPaket }}</div>
              <div class="rm-sub">Hari ke-{{ $j->hari_ke }} dari {{ $p->durasi_hari }}</div>
            </div>
            @include('partials.fp-badge', ['s' => $j->status, 'label' => $j->status_label])
          </div>

          @if($d && $d->kustomisasi->isNotEmpty())
            <div class="rm-mod-wrap">
              <div class="rm-sub rm-mod-label">Kustomisasi pelanggan</div>
              <div class="rm-mods">
                @foreach($d->kustomisasi as $k)
                  <span class="rm-mod">{{ $k->kelompok }}: {{ $k->nama }}</span>
                @endforeach
              </div>
            </div>
          @endif

          @if($p->catatan)
            <div class="rm-note"><b>Catatan diet:</b> {{ $p->catatan }}</div>
          @endif

          @if($p->paket && $p->paket->menus->isNotEmpty())
            <div class="rm-mods rm-resep-row">
              <span class="rm-sub">Resep:</span>
              @foreach($p->paket->menus as $m)
                <a href="{{ route('dapur.resep', $m) }}" class="rm-date rm-resep-pill">{{ $m->nama }}</a>
              @endforeach
            </div>
          @endif

          <div class="rm-acts fp-noprint">
            @if($j->status === 'menunggu')
              <form method="POST" action="{{ route('dapur.mulai', $j) }}" class="grow">
                @csrf
                <button type="submit" class="rm-btn line full"><x-fp-i name="flame" :size="16" /> Mulai masak</button>
              </form>
            @endif
            <button type="button" class="rm-btn line" data-label-url="{{ route('dapur.label', $j) }}" title="Pratinjau dan cetak label 80mm" aria-label="Label kotak {{ $p->kode_pesanan }}">
              <x-fp-i name="printer" :size="16" /> Label
            </button>
            <form method="POST" action="{{ route('dapur.siap', $j) }}" class="grow" data-confirm="Pesanan {{ $p->kode_pesanan }} sudah selesai dimasak dan dikemas?" data-confirm-text="Data masuk ke admin untuk dikabari ke pelanggan." data-confirm-ok="Ya, selesai">
              @csrf
              <button type="submit" class="rm-btn g"><x-fp-i name="check" :size="16" /> Selesai dimasak</button>
            </form>
          </div>
        </article>
      @endforeach
    </div>

    <div class="rm-empty" id="dapurAntreanEmpty" @if($antrean->isNotEmpty()) hidden @endif>
      <x-fp-i name="chef" :size="32" />
      <div class="rm-empty-title">Antrean kosong</div>
      <div class="rm-sub rm-empty-sub">Tidak ada pesanan yang perlu dimasak pada tanggal atau filter ini.</div>
      <button type="button" class="rm-btn line sm" id="dapurResetAll" style="margin-top:12px" @if($antrean->isEmpty()) hidden @endif>Reset pencarian &amp; filter</button>
    </div>

    <nav class="rm-pager fp-noprint" id="dapurAntreanPager" aria-label="Navigasi halaman"></nav>
  </section>

  @if($siap->isNotEmpty())
    <section class="rm-card rm-done-card fp-noprint" data-fp-scope data-per-page="5">
      <h2 class="rm-card-title"><x-fp-i name="truck" :size="19" /> Selesai, menunggu kabar admin</h2>
      <div data-fp-items>
        @foreach($siap as $j)
          <div class="rm-day" data-fp-item>
            <div>
              <span class="rm-code">{{ $j->pesanan->kode_pesanan }}</span>
              <div class="rm-sub">{{ $j->pesanan->details->first()->nama_item ?? '' }}, hari ke-{{ $j->hari_ke }} &middot; selesai {{ $j->siap_pada?->diffForHumans() }}</div>
            </div>
            <div class="rm-day-acts">
              <button type="button" class="rm-btn line sm" data-label-url="{{ route('dapur.label', $j) }}" title="Cetak ulang label" aria-label="Cetak ulang label {{ $j->pesanan->kode_pesanan }}">
                <x-fp-i name="printer" :size="15" /> Label
              </button>
              <a href="{{ $j->waAdminLink() }}" target="_blank" rel="noopener" class="rm-btn g sm">
                <x-fp-i name="whatsapp" :size="15" /> Ingatkan admin
              </a>
            </div>
          </div>
        @endforeach
      </div>
      <nav data-fp-pager aria-label="Navigasi halaman selesai"></nav>
    </section>
  @endif

  <div class="fp-modal" id="fpLabelModal" role="dialog" aria-modal="true" aria-label="Pratinjau label 80mm">
    <div class="fp-modal-box">
      <iframe title="Pratinjau label" src="about:blank"></iframe>
      <div class="fp-modal-bar">
        <button type="button" class="rm-btn line sm" data-close>Tutup</button>
        <div class="rm-day-acts">
          <a href="#" data-open hidden aria-hidden="true"></a>
          <button type="button" class="rm-btn g sm" data-print><x-fp-i name="printer" :size="15" /> Cetak 80mm</button>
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

  // Samakan lebar kontainer dengan bilah navigasi utama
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

  function removeInjectedEyeButtons() {
    wrap.querySelectorAll('[data-fp-detail], .fp-iconbtn.is-detail, .fp-detail-btn').forEach((el) => el.remove());
  }
  removeInjectedEyeButtons();
  const eyeObserver = new MutationObserver(removeInjectedEyeButtons);
  eyeObserver.observe(wrap, { childList: true, subtree: true });

  wrap.addEventListener('click', (e) => {
    if (e.target.closest('.rm-day') && !e.target.closest('a, button')) {
      e.stopPropagation();
    }
  }, true);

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

    const paketRows = (data.paket && data.paket.length)
      ? data.paket.map((r, i) => `
          <tr>
            <td class="c">${i + 1}</td>
            <td><strong>${escHtml(r.nama)}</strong></td>
            <td>${escHtml(r.menus)}</td>
            <td class="c">${r.belum}</td>
            <td class="c">${r.selesai}</td>
            <td class="c"><strong>${r.total} porsi</strong></td>
          </tr>
        `).join('')
      : `<tr><td colspan="6" class="c muted">Tidak ada jadwal paket pada tanggal ini.</td></tr>`;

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
            <td><strong>${escHtml(r.paket)}</strong></td>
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

  <h2>1. Rekap Jumlah per Paket Diet</h2>
  <table class="tbl">
    <thead>
      <tr>
        <th class="c" style="width:36px">No</th>
        <th style="width:24%">Nama Paket</th>
        <th>Komposisi Menu</th>
        <th class="c" style="width:82px">Belum Masak</th>
        <th class="c" style="width:74px">Selesai</th>
        <th class="c" style="width:86px">Total</th>
      </tr>
    </thead>
    <tbody>
      ${paketRows}
      <tr>
        <td colspan="3" style="text-align:right"><strong>TOTAL KESELURUHAN</strong></td>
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
        <th style="width:22%">Paket</th>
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

  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const perPage = parseInt(wrap.dataset.perPage || '6', 10);
  const searchInput = document.getElementById('dapurSearch');
  const clearBtn = document.getElementById('dapurSearchClear');
  const resetAllBtn = document.getElementById('dapurResetAll');
  const paketSelect = document.getElementById('dapurPaketSelect');
  const paketPills = Array.from(wrap.querySelectorAll('#rekapPaketPills .rm-pill'));
  const statusBtns = Array.from(wrap.querySelectorAll('.rm-tab'));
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

  function render() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (clearBtn) clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    const filtered = items.filter((it) => {
      const okSt = activeStatus === '' || it.dataset.st === activeStatus;
      const okPkg = activePaket === '' || it.dataset.paket === activePaket;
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
      it.offsetHeight;
      it.style.animation = `rmFadeUp 0.28s cubic-bezier(.22,1,.36,1) ${Math.min(idx, 6) * 40}ms both`;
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

    let btns = `<button type="button" class="rm-pg-btn" data-p="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="rm-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}">${p}</button>`;
    }
    btns += `<button type="button" class="rm-pg-btn" data-p="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerEl.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> antrean</div>
      <div class="rm-pg-btns">${btns}</div>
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
