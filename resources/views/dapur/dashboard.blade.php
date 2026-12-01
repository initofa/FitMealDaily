@extends('layouts.fitmeal')
@section('title', 'Antrean Masak Dapur')
@use('App\Support\Fmt')

@push('head')
<style>
  .dk-wrap, .dk-wrap *, .dk-wrap *::before, .dk-wrap *::after { box-sizing: border-box; }
  .dk-wrap {
    --g: #136222; --g-mid: #166F27; --g-deep: #07260D; --sage: #5EA361;
    --gold: #F7BD53; --cream: #FBF4E4; --ink: #1E3322; --muted: #526856;
    --line: rgba(19, 98, 34, .14);
    position: relative; z-index: 1; width: 100%; max-width: 1040px;
    margin: 0 auto; padding: 18px 16px 64px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif; color: var(--ink);
  }

  .dk-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 14px; flex-wrap: wrap; margin-bottom: 16px;
  }
  .dk-title { margin: 0 0 4px; font-size: clamp(22px, 3vw, 28px); font-weight: 800; color: var(--g-deep); letter-spacing: -.02em; }
  .dk-sub { margin: 0; font-size: 13.5px; color: var(--muted); font-weight: 600; }

  .dk-dates { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px; }
  .dk-date {
    display: inline-flex; align-items: center; padding: 7px 14px; border-radius: 999px;
    border: 1.5px solid var(--line); background: #fff; color: var(--ink);
    text-decoration: none; font-size: 13px; font-weight: 700; transition: all .18s ease;
  }
  .dk-date:hover { border-color: var(--g); background: #EDF6EE; }
  .dk-date.on { background: var(--g); border-color: var(--g); color: #fff; }

  .dk-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-bottom: 18px; }
  @media (max-width: 540px) { .dk-stats { grid-template-columns: 1fr; } }
  .dk-stat {
    display: flex; align-items: center; gap: 14px; padding: 16px 18px;
    border-radius: 20px; background: #FFFDF8; border: 1px solid var(--line);
    box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
  }
  .dk-stat.gold { background: #FFF8E7; border-color: rgba(247, 189, 83, .55); }
  .dk-stat-l { font-size: 12.5px; font-weight: 700; color: var(--muted); }
  .dk-stat-v { font-size: 24px; font-weight: 800; color: var(--g-deep); line-height: 1.2; }

  .dk-rekap-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 18px; }
  @media (max-width: 720px) { .dk-rekap-grid { grid-template-columns: 1fr; } }

  .dk-card {
    background: #FFFDF8; border: 1px solid var(--line); border-radius: 22px;
    padding: 18px 20px; box-shadow: 0 8px 22px rgba(19, 98, 34, .05); margin-bottom: 16px;
  }
  .dk-card-title {
    margin: 0 0 12px; font-size: 15px; font-weight: 800; color: var(--ink);
    display: flex; align-items: center; gap: 8px;
  }

  /* Klik rekap paket untuk memfilter antrean */
  .dk-pills { display: flex; flex-wrap: wrap; gap: 8px; }
  .dk-pill {
    display: inline-flex; align-items: center; gap: 7px; padding: 7px 13px;
    border-radius: 999px; border: 1.5px solid var(--line); background: #fff;
    color: var(--ink); font-size: 12.5px; font-weight: 700; cursor: pointer;
    font-family: inherit; transition: all .18s ease;
  }
  .dk-pill:hover { border-color: var(--g); background: #EDF6EE; }
  .dk-pill.is-active { background: var(--g); border-color: var(--g); color: #fff; }
  .dk-pill b {
    padding: 1px 7px; border-radius: 999px; background: rgba(247, 189, 83, .35);
    color: var(--g-deep); font-size: 11.5px; font-weight: 800;
  }
  .dk-pill.is-active b { background: var(--gold); color: var(--g-deep); }
  .dk-pill-static {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px;
    border-radius: 999px; background: var(--cream); border: 1px solid var(--line);
    font-size: 12.5px; font-weight: 700; color: var(--ink);
  }

  /* Filter & Search Bar */
  .dk-filter-panel {
    background: #FFFDF8; border: 1px solid var(--line); border-radius: 22px;
    padding: 16px 18px; margin-bottom: 16px; box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
  }
  .dk-search-row { position: relative; width: 100%; margin-bottom: 12px; }
  .dk-search-in {
    width: 100%; height: 44px; padding: 0 38px 0 15px; border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .2); background: #fff; font-size: 13.5px;
    color: var(--ink); outline: none; font-family: inherit;
  }
  .dk-search-in:focus { border-color: var(--g); box-shadow: 0 0 0 3px rgba(19, 98, 34, .1); }
  .dk-search-clr {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    width: 26px; height: 26px; border-radius: 50%; border: 0;
    background: rgba(19, 98, 34, .12); color: var(--g); font-weight: 800;
    cursor: pointer; display: none; align-items: center; justify-content: center;
  }
  .dk-filter-line {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px; flex-wrap: wrap;
  }
  .dk-status-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
  .dk-st-btn {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px;
    border-radius: 999px; border: 1.5px solid var(--line); background: #fff;
    color: var(--ink); font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;
  }
  .dk-st-btn.is-active { background: var(--g); border-color: var(--g); color: #fff; }
  .dk-paket-select {
    min-height: 36px; padding: 6px 12px; border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2); background: #fff; color: var(--ink);
    font-size: 12.5px; font-weight: 700; font-family: inherit; outline: none;
  }
  .dk-paket-select:focus { border-color: var(--g); }

  /* Item Antrean + Badge Batch Menu Sama */
  .dk-list { display: grid; gap: 12px; min-height: 220px; align-content: start; }
  .dk-item {
    background: #FFFFFF; border: 1px solid var(--line); border-radius: 20px;
    padding: 16px 18px; box-shadow: 0 6px 18px rgba(19, 98, 34, .05);
    transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  }
  .dk-item:hover { transform: translateY(-2px); border-color: rgba(19, 98, 34, .28); }
  .dk-item.cooking { border-left: 5px solid var(--gold); background: #FFFDF7; }

  .dk-item-top {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 10px; flex-wrap: wrap;
  }
  .dk-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 15px; font-weight: 800; color: var(--g-deep); }
  .dk-batch-tag {
    display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px;
    border-radius: 999px; background: #FFF8E7; border: 1px solid rgba(247, 189, 83, .75);
    color: #8A5A07; font-size: 11.5px; font-weight: 800; margin-left: 6px;
  }
  .dk-pkg { font-size: 16px; font-weight: 800; color: var(--ink); margin-top: 3px; }

  .dk-mods { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
  .dk-mod {
    padding: 4px 10px; border-radius: 999px; background: #EDF6EE;
    color: var(--g); font-size: 12px; font-weight: 700;
  }
  .dk-note {
    margin-top: 10px; padding: 9px 12px; border-radius: 12px;
    background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; font-size: 12.5px;
  }

  .dk-acts { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
  .dk-acts form.grow { flex: 1; min-width: 140px; margin: 0; }
  .dk-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    min-height: 40px; padding: 0 14px; border-radius: 12px; font-size: 13px; font-weight: 800;
    border: 0; cursor: pointer; text-decoration: none; font-family: inherit; transition: all .18s ease;
  }
  .dk-btn.g { background: var(--g); color: #fff; width: 100%; }
  .dk-btn.g:hover { background: var(--g-deep); }
  .dk-btn.line { background: #fff; color: var(--g); border: 1.5px solid rgba(19, 98, 34, .24); }
  .dk-btn.line.full { width: 100%; }
  .dk-btn.line:hover { background: #EDF6EE; border-color: var(--g); }
  .dk-btn.sm { min-height: 34px; padding: 0 11px; font-size: 12px; }

  .dk-day-row {
    display: flex; justify-content: space-between; align-items: center;
    gap: 12px; flex-wrap: wrap; padding: 12px 0; border-bottom: 1px dashed var(--line);
  }
  .dk-day-row:last-child { border-bottom: 0; }

  .dk-empty {
    text-align: center; padding: 36px 18px; border-radius: 20px;
    background: #FFFDF8; border: 1px dashed var(--line); color: var(--muted);
  }
  .dk-empty[hidden] { display: none !important; }

  .dk-pager {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px; flex-wrap: wrap; margin-top: 14px; font-size: 12.5px; color: var(--muted);
  }
  .dk-pg-btns { display: flex; gap: 6px; flex-wrap: wrap; }
  .dk-pg-btn {
    min-width: 34px; height: 34px; padding: 0 10px; border-radius: 10px;
    border: 1px solid var(--line); background: #fff; color: var(--ink);
    font-weight: 700; cursor: pointer; font-family: inherit;
  }
  .dk-pg-btn.is-active { background: var(--g); border-color: var(--g); color: #fff; }
  .dk-pg-btn:disabled { opacity: .45; cursor: not-allowed; }

  @media print {
    .fp-noprint, .dk-date, .dk-filter-panel, .dk-acts, .dk-pager { display: none !important; }
    body { background: #fff; }
    .dk-wrap { max-width: none; padding: 0; }
    .dk-item { box-shadow: none; break-inside: avoid; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
  // Hitung jumlah batch identik (paket + kustomisasi + catatan) agar dapur tahu jika menu sama bisa dimasak bareng.
  $batchCounts = [];
  foreach ($antrean as $itemJ) {
      $itemP = $itemJ->pesanan;
      $itemD = $itemP->details->first();
      $modSig = $itemD ? $itemD->kustomisasi->map(fn ($k) => $k->kelompok . ':' . $k->nama)->sort()->implode('|') : '';
      $sigKey = strtolower(trim(($itemD->nama_item ?? '-') . '||' . $modSig . '||' . ($itemP->catatan ?? '')));
      $batchCounts[$sigKey] = ($batchCounts[$sigKey] ?? 0) + 1;
  }
@endphp

<div class="dk-wrap" id="dapurAntreanApp" data-per-page="6">
  <div class="dk-head fp-noprint">
    <div>
      <h1 class="dk-title">Antrean Masak</h1>
      <p class="dk-sub">{{ Fmt::tgl($tanggal, 'l, d F Y') }}</p>
    </div>
    <button type="button" class="dk-btn line" data-print-rekap>
      <x-fp-i name="printer" :size="16" /> Cetak rekap produksi
    </button>
  </div>

  <nav class="dk-dates fp-noprint" aria-label="Tanggal masak">
    @foreach($hari as $h)
      @php $isSame = $tanggal->isSameDay($h['tanggal']) ? 'on' : ''; @endphp
      <a href="{{ route('dapur.dashboard', ['tanggal' => $h['tanggal']->toDateString()]) }}" class="dk-date {{ $isSame }}">
        {{ $h['label'] }}, {{ Fmt::tgl($h['tanggal'], 'd M') }}
      </a>
    @endforeach
  </nav>

  <section class="dk-stats" aria-label="Ringkasan antrean">
    <div class="dk-stat gold">
      <span class="fp-stat-ic"><x-fp-i name="flame" :size="22" /></span>
      <div>
        <div class="dk-stat-l">Perlu dimasak</div>
        <div class="dk-stat-v num">{{ $antrean->count() }}</div>
      </div>
    </div>
    <div class="dk-stat">
      <span class="fp-stat-ic"><x-fp-i name="check" :size="22" /></span>
      <div>
        <div class="dk-stat-l">Selesai, tunggu kabar admin</div>
        <div class="dk-stat-v num">{{ $siap->count() }}</div>
      </div>
    </div>
  </section>

  @if($antrean->isNotEmpty())
    <div class="dk-rekap-grid">
      <section class="dk-card" style="margin-bottom:0">
        <h2 class="dk-card-title"><x-fp-i name="package" :size="19" /> Rekap per paket (klik untuk filter)</h2>
        <div class="dk-pills" id="rekapPaketPills">
          <button type="button" class="dk-pill is-active" data-paket="">
            Semua paket <b>{{ $antrean->count() }}</b>
          </button>
          @foreach($rekapPaket as $nama => $jml)
            <button type="button" class="dk-pill" data-paket="{{ strtolower(trim($nama)) }}">
              {{ $nama }} <b>{{ $jml }}</b>
            </button>
          @endforeach
        </div>
      </section>

      <section class="dk-card" style="margin-bottom:0">
        <h2 class="dk-card-title"><x-fp-i name="utensils" :size="19" /> Rekap kustomisasi</h2>
        <div class="dk-pills">
          @forelse($rekapOpsi as $nama => $jml)
            <span class="dk-pill-static">{{ $nama }} <b>{{ $jml }}×</b></span>
          @empty
            <span class="dk-sub">Tidak ada kustomisasi</span>
          @endforelse
        </div>
      </section>
    </div>
  @endif

  <div class="dk-filter-panel fp-noprint">
    <div class="dk-search-row">
      <input type="text" id="dapurSearch" class="dk-search-in" placeholder="Cari kode, paket, atau kustomisasi..." autocomplete="off">
      <button type="button" id="dapurSearchClear" class="dk-search-clr" aria-label="Hapus pencarian">✕</button>
    </div>

    <div class="dk-filter-line">
      <div class="dk-status-tabs" role="tablist" aria-label="Filter status masak">
        <button type="button" class="dk-st-btn is-active" data-st="">
          Semua <span>({{ $antrean->count() }})</span>
        </button>
        <button type="button" class="dk-st-btn" data-st="menunggu">
          Menunggu <span>({{ $antrean->where('status', 'menunggu')->count() }})</span>
        </button>
        <button type="button" class="dk-st-btn" data-st="dimasak">
          Sedang dimasak <span>({{ $antrean->where('status', 'dimasak')->count() }})</span>
        </button>
      </div>

      <select id="dapurPaketSelect" class="dk-paket-select" aria-label="Filter per paket">
        <option value="">Semua paket</option>
        @foreach($rekapPaket as $nama => $jml)
          <option value="{{ strtolower(trim($nama)) }}">{{ $nama }} ({{ $jml }})</option>
        @endforeach
      </select>
    </div>
  </div>

  <section aria-label="Daftar antrean masak">
    <div class="dk-list" id="dapurAntreanList">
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
          class="dk-item {{ $j->status === 'dimasak' ? 'cooking' : '' }}"
          data-q-item
          data-st="{{ $j->status }}"
          data-paket="{{ strtolower(trim($namaPaket)) }}"
          data-batch="{{ $sigKey }}"
          data-search="{{ $searchText }}"
        >
          <div class="dk-item-top">
            <div>
              <div class="dk-code">
                {{ $p->kode_pesanan }}
                <span class="dk-sub" style="margin-left:4px">&middot; {{ \Illuminate\Support\Str::before($p->user->name, ' ') }}</span>
                @if($samaJumlah > 1)
                  <span class="dk-batch-tag" title="Ada {{ $samaJumlah }} porsi dengan paket &amp; opsi sama — bisa dimasak bareng">
                    Menu sama: {{ $samaJumlah }}×
                  </span>
                @endif
              </div>
              <div class="dk-pkg">{{ $namaPaket }}</div>
              <div class="dk-sub">Hari ke-{{ $j->hari_ke }} dari {{ $p->durasi_hari }}</div>
            </div>
            @include('partials.fp-badge', ['s' => $j->status, 'label' => $j->status_label])
          </div>

          @if($d && $d->kustomisasi->isNotEmpty())
            <div style="margin-top:10px">
              <div class="dk-sub" style="font-size:11px;text-transform:uppercase;letter-spacing:.03em">Kustomisasi pelanggan</div>
              <div class="dk-mods">
                @foreach($d->kustomisasi as $k)
                  <span class="dk-mod">{{ $k->kelompok }}: {{ $k->nama }}</span>
                @endforeach
              </div>
            </div>
          @endif

          @if($p->catatan)
            <div class="dk-note"><b>Catatan diet:</b> {{ $p->catatan }}</div>
          @endif

          @if($p->paket && $p->paket->menus->isNotEmpty())
            <div class="dk-mods" style="align-items:center;margin-top:10px">
              <span class="dk-sub">Resep:</span>
              @foreach($p->paket->menus as $m)
                <a href="{{ route('dapur.resep', $m) }}" class="dk-date" style="margin:0;padding:4px 10px;font-size:12px">{{ $m->nama }}</a>
              @endforeach
            </div>
          @endif

          <div class="dk-acts fp-noprint">
            @if($j->status === 'menunggu')
              <form method="POST" action="{{ route('dapur.mulai', $j) }}" class="grow">
                @csrf
                <button type="submit" class="dk-btn line full"><x-fp-i name="flame" :size="16" /> Mulai masak</button>
              </form>
            @endif
            <button type="button" class="dk-btn line" data-label-url="{{ route('dapur.label', $j) }}" title="Pratinjau dan cetak label 80mm" aria-label="Label kotak {{ $p->kode_pesanan }}">
              <x-fp-i name="printer" :size="16" /> Label
            </button>
            <form method="POST" action="{{ route('dapur.siap', $j) }}" class="grow" data-confirm="Pesanan {{ $p->kode_pesanan }} sudah selesai dimasak dan dikemas?" data-confirm-text="Data masuk ke admin untuk dikabari ke pelanggan." data-confirm-ok="Ya, selesai">
              @csrf
              <button type="submit" class="dk-btn g"><x-fp-i name="check" :size="16" /> Selesai dimasak</button>
            </form>
          </div>
        </article>
      @endforeach
    </div>

    <div class="dk-empty" id="dapurAntreanEmpty" @if($antrean->isNotEmpty()) hidden @endif>
      <x-fp-i name="chef" :size="32" />
      <div style="font-weight:800;color:var(--ink);margin-top:8px">Antrean kosong</div>
      <div class="dk-sub" style="margin-top:4px">Tidak ada pesanan yang perlu dimasak pada tanggal atau filter ini.</div>
    </div>

    <nav class="dk-pager fp-noprint" id="dapurAntreanPager" aria-label="Navigasi halaman"></nav>
  </section>

  @if($siap->isNotEmpty())
    <section class="dk-card fp-noprint" style="margin-top:20px" data-fp-scope data-per-page="5">
      <h2 class="dk-card-title"><x-fp-i name="truck" :size="19" /> Selesai, menunggu kabar admin</h2>
      <div data-fp-items>
        @foreach($siap as $j)
          <div class="dk-day" data-fp-item>
            <div>
              <span class="dk-code">{{ $j->pesanan->kode_pesanan }}</span>
              <div class="dk-sub">{{ $j->pesanan->details->first()->nama_item ?? '' }}, hari ke-{{ $j->hari_ke }} &middot; selesai {{ $j->siap_pada?->diffForHumans() }}</div>
            </div>
            <div class="dk-acts" style="margin-top:0">
              <button type="button" class="dk-btn line sm" data-label-url="{{ route('dapur.label', $j) }}" title="Cetak ulang label" aria-label="Cetak ulang label {{ $j->pesanan->kode_pesanan }}">
                <x-fp-i name="printer" :size="15" /> Label
              </button>
              <a href="{{ $j->waAdminLink() }}" target="_blank" rel="noopener" class="dk-btn g sm" style="width:auto">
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
        <button type="button" class="dk-btn line sm" data-close>Tutup</button>
        <div class="dk-acts" style="margin-top:0">
          <a href="#" target="_blank" rel="noopener" class="dk-btn line sm" data-open>Buka tab baru</a>
          <button type="button" class="dk-btn g sm" data-print style="width:auto"><x-fp-i name="printer" :size="15" /> Cetak 80mm</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('dapurAntreanApp');
  if (!wrap) return;

  const perPage = parseInt(wrap.dataset.perPage || '6', 10);
  const searchInput = document.getElementById('dapurSearch');
  const clearBtn = document.getElementById('dapurSearchClear');
  const paketSelect = document.getElementById('dapurPaketSelect');
  const paketPills = Array.from(wrap.querySelectorAll('#rekapPaketPills .dk-pill'));
  const statusBtns = Array.from(wrap.querySelectorAll('.dk-st-btn'));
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
    filtered.slice(start, end).forEach((it) => {
      it.style.display = 'block';
    });

    listEl.style.display = total > 0 ? 'grid' : 'none';
    emptyEl.hidden = total > 0;

    if (total === 0) {
      pagerEl.style.display = 'none';
      pagerEl.innerHTML = '';
      return;
    }

    pagerEl.style.display = 'flex';
    const fromN = start + 1;
    const toN = Math.min(end, total);

    let btns = `<button type="button" class="dk-pg-btn" data-p="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="dk-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}">${p}</button>`;
    }
    btns += `<button type="button" class="dk-pg-btn" data-p="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pagerEl.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> antrean</div>
      <div class="dk-pg-btns">${btns}</div>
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
