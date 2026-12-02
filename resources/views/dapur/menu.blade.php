@extends('layouts.fitmeal')
@section('title', 'Panduan Resep Dapur')

@push('head')
<style>
  .rm-wrap, .rm-wrap *, .rm-wrap *::before, .rm-wrap *::after {
    box-sizing: border-box;
  }

  .fp.rm-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #07260D;
    --sage: #5EA361;
    --gold: #F7BD53;
    --cream: #FBF4E4;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .14);
    width: 100% !important;
    max-width: 1260px !important;
    margin: 0 auto !important;
    padding: 20px 24px 64px !important;
    color: var(--ink);
  }

  @media (max-width: 640px) {
    .fp.rm-wrap {
      padding: 16px 14px 56px !important;
    }
  }

  /* Header Halaman */
  .rm-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 14px;
    flex-wrap: wrap;
    width: 100%;
    margin-bottom: 16px;
  }

  .rm-title {
    margin: 0 0 4px;
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    color: var(--g-deep);
    letter-spacing: -.02em;
  }

  .rm-sub {
    margin: 0;
    font-size: 13.5px;
    color: var(--muted);
    font-weight: 600;
  }

  .rm-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 999px;
    background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, .7);
    color: #8A5A07;
    font-size: 12.5px;
    font-weight: 800;
  }

  /* Panel Pencarian & Filter Status Resep */
  .rm-filter-panel {
    width: 100%;
    background: #FFFDF8;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 16px 20px;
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
    padding: 0 40px 0 16px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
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

  .rm-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .rm-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 999px;
    border: 1.5px solid var(--line);
    background: #FFFFFF;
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
    color: #FFFFFF;
  }

  /* Grid Kartu Resep (4 Kolom Sejajar pada Layar Lebar) */
  .rm-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    width: 100%;
  }

  @media (max-width: 1080px) {
    .rm-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 780px) {
    .rm-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 500px) {
    .rm-grid {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  .rm-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: var(--ink);
    background: #FFFDF8;
    border: 1px solid var(--line);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
  }

  .rm-card:hover {
    transform: translateY(-3px);
    border-color: rgba(19, 98, 34, .3);
    box-shadow: 0 12px 24px rgba(19, 98, 34, .1);
  }

  .rm-img {
    position: relative;
    aspect-ratio: 16 / 10;
    background: var(--cream);
    color: var(--sage);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-bottom: 1px solid var(--line);
  }

  .rm-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .rm-chip-time {
    position: absolute;
    top: 10px;
    right: 10px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(7, 38, 13, .85);
    color: var(--gold);
    font-size: 11.5px;
    font-weight: 800;
  }

  .rm-chip-cal {
    position: absolute;
    bottom: 10px;
    left: 10px;
    padding: 3px 9px;
    border-radius: 999px;
    background: rgba(255, 253, 248, .94);
    color: var(--g-deep);
    font-size: 11px;
    font-weight: 800;
    border: 1px solid var(--line);
  }

  .rm-body {
    padding: 15px 16px 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .rm-name {
    margin: 0 0 6px;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--g-deep);
    line-height: 1.3;
  }

  .rm-desc {
    margin: 0 0 14px;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--muted);
    flex: 1;
  }

  .rm-desc.is-missing {
    color: #9A3412;
  }

  .rm-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    min-height: 38px;
    padding: 0 14px;
    border-radius: 12px;
    background: var(--g);
    color: #FFFFFF;
    font-size: 12.5px;
    font-weight: 800;
    transition: background .18s ease;
  }

  .rm-card:hover .rm-cta {
    background: var(--g-deep);
  }

  /* Kosong & Paginasi */
  .rm-empty {
    width: 100%;
    text-align: center;
    padding: 38px 20px;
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
    background: #FFFFFF;
    color: var(--ink);
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
  }

  .rm-pg-btn.is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  .rm-pg-btn:disabled {
    opacity: .45;
    cursor: not-allowed;
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
  $siapCount = $menus->filter(fn ($m) => filled($m->bahan_takaran))->count();
  $kosongCount = $menus->count() - $siapCount;
@endphp

<div class="fp rm-wrap" id="resepMenuApp" data-per-page="8">
    <div class="rm-head">
        <div>
            <h1 class="rm-title">Panduan Resep</h1>
            <p class="rm-sub">Takaran bahan per porsi, estimasi waktu masak, dan catatan koki.</p>
        </div>
        <span class="rm-badge">{{ $menus->count() }} resep</span>
    </div>

    <div class="rm-filter-panel">
        <div class="rm-search-box">
            <input type="text" id="resepSearch" class="rm-search" placeholder="Cari nama resep atau bahan..." autocomplete="off">
            <button type="button" id="resepClear" class="rm-clear" aria-label="Hapus pencarian">✕</button>
        </div>

        <div class="rm-tabs" role="tablist" aria-label="Filter kelengkapan resep">
            <button type="button" class="rm-tab is-active" data-ready="">
                Semua <span>({{ $menus->count() }})</span>
            </button>
            <button type="button" class="rm-tab" data-ready="1">
                Resep tersedia <span>({{ $siapCount }})</span>
            </button>
            @if($kosongCount > 0)
                <button type="button" class="rm-tab" data-ready="0">
                    Belum diisi <span>({{ $kosongCount }})</span>
                </button>
            @endif
        </div>
    </div>

    <section class="rm-grid" id="resepGrid" aria-label="Daftar panduan resep">
        @foreach($menus as $m)
            @php $hasRecipe = filled($m->bahan_takaran); @endphp
            <a
                href="{{ route('dapur.resep', $m) }}"
                class="rm-card"
                data-resep-card
                data-ready="{{ $hasRecipe ? '1' : '0' }}"
                data-search="{{ strtolower(($m->nama ?? '') . ' ' . ($m->bahan_takaran ?? '')) }}"
            >
                <div class="rm-img">
                    @if($m->foto_url)
                        <img src="{{ $m->foto_url }}" alt="{{ $m->nama }}" loading="lazy">
                    @else
                        <x-fp-i name="book" :size="36" />
                    @endif
                    @if($m->estimasi_waktu_masak)
                        <span class="rm-chip-time"><x-fp-i name="clock" :size="12" /> {{ $m->estimasi_waktu_masak }} menit</span>
                    @endif
                    @if($m->kalori)
                        <span class="rm-chip-cal">{{ $m->kalori }} kkal</span>
                    @endif
                </div>
                <div class="rm-body">
                    <h2 class="rm-name">{{ $m->nama }}</h2>
                    <p class="rm-desc {{ $hasRecipe ? '' : 'is-missing' }}">
                        {{ $hasRecipe ? 'Takaran bahan dan langkah memasak tersedia' : 'Resep belum diisi admin' }}
                    </p>
                    <span class="rm-cta">Buka resep <x-fp-i name="arrow" :size="15" /></span>
                </div>
            </a>
        @endforeach
    </section>

    <div class="rm-empty" id="resepEmpty" @if($menus->isNotEmpty()) hidden @endif>
        <x-fp-i name="book" :size="32" />
        <div class="rm-empty-title">Resep tidak ditemukan</div>
        <div class="rm-sub rm-empty-sub">Coba kata kunci atau filter lain.</div>
        <button type="button" id="resepResetAll" class="rm-pg-btn" style="margin-top:12px;padding:0 16px" @if($menus->isEmpty()) hidden @endif>Reset filter</button>
    </div>

    <nav class="rm-pager" id="resepPager" aria-label="Navigasi halaman resep"></nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('resepMenuApp');
  const input = document.getElementById('resepSearch');
  const clearBtn = document.getElementById('resepClear');
  const resetAllBtn = document.getElementById('resepResetAll');
  const tabs = Array.from(document.querySelectorAll('.rm-tab'));
  const cards = Array.from(document.querySelectorAll('[data-resep-card]'));
  const grid = document.getElementById('resepGrid');
  const empty = document.getElementById('resepEmpty');
  const pager = document.getElementById('resepPager');
  if (!wrap || !input || !grid || !empty || !pager) return;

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

  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const perPage = parseInt(wrap.dataset.perPage || '8', 10);
  let activeReady = '';
  let currentPage = 1;

  function renderPage() {
    const q = input.value.trim().toLowerCase();
    clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    const matched = cards.filter((c) => {
      const okReady = activeReady === '' || c.dataset.ready === activeReady;
      const okSearch = q === '' || (c.dataset.search || '').includes(q);
      return okReady && okSearch;
    });

    const total = matched.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    cards.forEach((c) => { c.style.display = 'none'; });
    matched.slice(start, end).forEach((c, idx) => {
      c.style.display = 'flex';
      if (reduceMotion) return;
      c.style.animation = 'none';
      c.offsetHeight;
      c.style.animation = `fpRise 0.34s cubic-bezier(.22,1,.36,1) ${Math.min(idx, 8) * 40}ms both`;
    });

    grid.style.display = total > 0 ? 'grid' : 'none';
    empty.hidden = total > 0;
    if (resetAllBtn) resetAllBtn.hidden = !(cards.length > 0 && total === 0);

    if (total === 0) {
      pager.style.display = 'none';
      pager.innerHTML = '';
      return;
    }

    pager.style.display = 'flex';
    const fromN = start + 1;
    const toN = Math.min(end, total);

    let btns = `<button type="button" class="rm-pg-btn" data-p="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="rm-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}">${p}</button>`;
    }
    btns += `<button type="button" class="rm-pg-btn" data-p="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pager.innerHTML = `
      <div>Menampilkan <strong>${fromN}–${toN}</strong> dari <strong>${total}</strong> resep</div>
      <div class="rm-pg-btns">${btns}</div>
    `;

    pager.querySelectorAll('[data-p]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = parseInt(btn.dataset.p, 10);
        if (target >= 1 && target <= totalPages && target !== currentPage) {
          currentPage = target;
          renderPage();
        }
      });
    });
  }

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      tabs.forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      activeReady = tab.dataset.ready || '';
      currentPage = 1;
      renderPage();
    });
  });

  input.addEventListener('input', () => {
    currentPage = 1;
    renderPage();
  });
  clearBtn.addEventListener('click', () => {
    input.value = '';
    currentPage = 1;
    input.focus();
    renderPage();
  });

  if (resetAllBtn) {
    resetAllBtn.addEventListener('click', () => {
      input.value = '';
      activeReady = '';
      tabs.forEach((t) => t.classList.toggle('is-active', (t.dataset.ready || '') === ''));
      currentPage = 1;
      renderPage();
      input.focus();
    });
  }

  renderPage();
});
</script>
@endsection
