@extends('layouts.fitmeal')
@section('title', 'Paket Katering Diet')
@use('App\Support\Fmt')

@section('content')
@include('partials.fp')

<style>
  .fm-cat-wrap,
  .fm-cat-wrap *,
  .fm-cat-wrap *::before,
  .fm-cat-wrap *::after {
    box-sizing: border-box;
  }

  /* Pertahankan gradasi lembut, tetapi hilangkan garis batas kiri-kanan yang lurus kaku */
  .fm-cat-backdrop {
    position: relative;
    width: 100%;
    max-width: 1240px;
    margin: 0 auto;
    padding: 16px 24px 56px;
    border-radius: 28px;
    -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 3.5%, #000 96.5%, transparent 100%);
    mask-image: linear-gradient(90deg, transparent 0%, #000 3.5%, #000 96.5%, transparent 100%);
  }

  .fm-cat-wrap {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
    background: transparent !important;
    background-image: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: #1E3322;
  }

  .fm-cat-head,
  .fm-cat-bar,
  .fm-cat-grid,
  .fm-cat-empty,
  .fm-cat-pager {
    background: transparent !important;
    background-image: none !important;
  }

  .fm-cat-head {
    width: 100%;
    margin-bottom: 16px;
    animation: fmCatFade 0.25s ease both;
  }
  .fm-cat-head h1 {
    margin: 0 0 5px;
    font-size: clamp(24px, 3.2vw, 32px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #1E3322;
  }
  .fm-cat-head p {
    margin: 0;
    font-size: 14px;
    line-height: 1.55;
    color: #526856;
  }

  .fm-cat-bar {
    width: 100%;
    margin-bottom: 20px;
    animation: fmCatFade 0.28s ease both;
  }
  .fm-cat-search-box {
    position: relative;
    width: 100%;
    display: flex;
    align-items: center;
    margin-bottom: 12px;
  }
  .fm-cat-search-ico {
    position: absolute;
    left: 15px;
    color: #136222;
    pointer-events: none;
    display: inline-flex;
  }
  .fm-cat-search-input {
    width: 100%;
    height: 44px;
    padding: 0 42px 0 44px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, 0.18);
    background: #FFFFFF;
    color: #1E3322;
    font-size: 14px;
    font-weight: 500;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .fm-cat-search-input:focus {
    border-color: #136222;
    box-shadow: 0 0 0 3px rgba(19, 98, 34, 0.1);
  }
  .fm-cat-clear {
    position: absolute;
    right: 10px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 0;
    background: rgba(19, 98, 34, 0.12);
    color: #136222;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
  }
  .fm-cat-clear:hover {
    background: #136222;
    color: #FFFFFF;
  }

  .fm-cat-chips {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .fm-cat-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, 0.15);
    background: #FFFFFF;
    color: #1E3322;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .fm-cat-chip:hover {
    border-color: #136222;
    background: #EDF6EE;
  }
  .fm-cat-chip.is-active {
    background: #136222;
    border-color: #136222;
    color: #FFFFFF;
  }
  .fm-cat-chip-count {
    font-size: 11px;
    padding: 2px 7px;
    border-radius: 999px;
    background: rgba(247, 189, 83, 0.3);
    color: #07260D;
    font-weight: 800;
  }
  .fm-cat-chip.is-active .fm-cat-chip-count {
    background: #F7BD53;
    color: #07260D;
  }

  .fm-cat-grid {
    width: 100%;
    min-height: 430px;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    align-content: start;
  }
  @media (max-width: 960px) {
    .fm-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 620px) {
    .fm-cat-grid { grid-template-columns: 1fr; }
    .fm-cat-backdrop { padding: 14px 12px 48px; }
  }

  .fm-pkg-card {
    width: 100%;
    min-width: 0;
    display: flex;
    flex-direction: column;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, 0.12);
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 8px 22px rgba(19, 98, 34, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .fm-pkg-card:hover {
    transform: translateY(-3px);
    border-color: rgba(19, 98, 34, 0.28);
    box-shadow: 0 14px 28px rgba(7, 38, 13, 0.09);
  }

  .fm-pkg-media {
    position: relative;
    width: 100%;
    height: 190px;
    flex-shrink: 0;
    background: #F3F7F4;
    overflow: hidden;
  }
  .fm-pkg-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
  }
  .fm-pkg-card:hover .fm-pkg-media img {
    transform: scale(1.03);
  }
  .fm-pkg-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: #136222;
    font-size: 12px;
    font-weight: 700;
  }
  .fm-pkg-badge-cat {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 5px 11px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.94);
    color: #136222;
    font-size: 11.5px;
    font-weight: 800;
  }
  .fm-pkg-badge-kcal {
    position: absolute;
    bottom: 12px;
    right: 12px;
    padding: 5px 11px;
    border-radius: 999px;
    background: rgba(7, 38, 13, 0.85);
    color: #F7BD53;
    font-size: 11.5px;
    font-weight: 700;
  }

  .fm-pkg-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 18px;
    background: #FFFFFF;
  }
  .fm-pkg-title {
    margin: 0 0 6px;
    font-size: 18px;
    font-weight: 800;
    color: #1E3322;
    line-height: 1.3;
  }
  .fm-pkg-desc {
    margin: 0 0 16px;
    font-size: 13.5px;
    line-height: 1.55;
    color: #526856;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .fm-pkg-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 14px;
    border-top: 1px dashed rgba(19, 98, 34, 0.15);
  }
  .fm-pkg-price {
    font-size: 19px;
    font-weight: 800;
    color: #136222;
    line-height: 1.15;
  }
  .fm-pkg-price small {
    font-size: 12px;
    font-weight: 600;
    color: #526856;
  }
  .fm-pkg-cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    border-radius: 999px;
    background: #136222;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.18s ease, background 0.18s ease;
    white-space: nowrap;
  }
  .fm-pkg-cta:hover {
    background: #07260D;
    transform: translateY(-2px);
  }

  /* Ukuran tetap sama saat hasil pencarian kosong */
  .fm-cat-empty {
    width: 100%;
    min-height: 430px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px 20px;
  }
  .fm-cat-empty[hidden] {
    display: none !important;
  }
  .fm-cat-empty b {
    display: block;
    font-size: 16px;
    font-weight: 800;
    color: #1E3322;
    margin-bottom: 4px;
  }
  .fm-cat-empty span {
    font-size: 13.5px;
    color: #526856;
  }

  .fm-cat-pager {
    width: 100%;
    margin-top: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .fm-cat-pg-info {
    font-size: 13px;
    color: #526856;
  }
  .fm-cat-pg-btns {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .fm-cat-pg-btn {
    min-width: 36px;
    height: 36px;
    padding: 0 11px;
    border-radius: 10px;
    border: 1px solid rgba(19, 98, 34, 0.18);
    background: #FFFFFF;
    color: #1E3322;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .fm-cat-pg-btn:hover:not(:disabled) {
    border-color: #136222;
    background: #EDF6EE;
  }
  .fm-cat-pg-btn.is-active {
    background: #136222;
    border-color: #136222;
    color: #FFFFFF;
  }
  .fm-cat-pg-btn:disabled {
    opacity: 0.42;
    cursor: not-allowed;
  }

  @keyframes fmCatFade {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @media (prefers-reduced-motion: reduce) {
    .fm-cat-head, .fm-cat-bar, .fm-pkg-card {
      animation: none !important;
      transition: none !important;
    }
  }
</style>

<div class="fm-cat-backdrop">
  <div class="fm-cat-wrap" id="katalogApp" data-per-page="6">
    <section class="fm-cat-head">
      <h1>Paket Katering Diet</h1>
    </section>

    @if(isset($promos) && count($promos) > 0)
      <div style="margin-bottom:16px">@include('partials.promo', ['promos' => $promos])</div>
    @endif

    <div class="fm-cat-bar">
      <div class="fm-cat-search-box">
        <span class="fm-cat-search-ico"><x-fp-i name="search" :size="18" /></span>
        <input
          type="text"
          id="katalogSearch"
          class="fm-cat-search-input"
          placeholder="Cari paket diet..."
          autocomplete="off"
        >
        <button type="button" id="katalogClear" class="fm-cat-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
      </div>

      <div class="fm-cat-chips" role="tablist" aria-label="Filter kategori diet">
        <button type="button" class="fm-cat-chip is-active" data-cat="all">
          Semua <span class="fm-cat-chip-count">{{ $pakets->count() }}</span>
        </button>
        @foreach($kategoris as $k)
          <button type="button" class="fm-cat-chip" data-cat="k{{ $k->id }}">
            {{ $k->nama }}
            <span class="fm-cat-chip-count">{{ $pakets->where('kategori_id', $k->id)->count() }}</span>
          </button>
        @endforeach
      </div>
    </div>

    <section class="fm-cat-grid" id="katalogGrid" aria-label="Daftar paket katering">
      @foreach($pakets as $p)
        @php
          $imgUrl = $p->gambar_url ?? ($p->gambar ? asset('storage/' . ltrim($p->gambar, '/')) : null);
          $searchBlob = strtolower(($p->nama ?? '') . ' ' . ($p->deskripsi ?? '') . ' ' . ($p->kategori->nama ?? '') . ' ' . ($p->kalori ?? ''));
        @endphp
        <article
          class="fm-pkg-card"
          data-pkg-item
          data-cat="k{{ $p->kategori_id }}"
          data-search="{{ $searchBlob }}"
        >
          <div class="fm-pkg-media">
            @if($imgUrl)
              <img src="{{ $imgUrl }}" alt="{{ $p->nama }}" loading="lazy">
            @else
              <div class="fm-pkg-placeholder">
                <x-fp-i name="utensils" :size="30" />
                <span>{{ $p->kategori->nama ?? 'Menu Diet' }}</span>
              </div>
            @endif
            <span class="fm-pkg-badge-cat">{{ $p->kategori->nama ?? 'Paket Diet' }}</span>
            @if(!empty($p->kalori))
              <span class="fm-pkg-badge-kcal">{{ $p->kalori }} kkal</span>
            @endif
          </div>

          <div class="fm-pkg-body">
            <h2 class="fm-pkg-title">{{ $p->nama }}</h2>
            <p class="fm-pkg-desc">{{ $p->deskripsi }}</p>

            <div class="fm-pkg-foot">
              <div class="fm-pkg-price">
                {{ Fmt::rp($p->harga_per_hari) }}
                <small>/ hari</small>
              </div>
              <a href="{{ route('katalog.show', $p) }}" class="fm-pkg-cta">
                Pilih <x-fp-i name="arrow" :size="15" />
              </a>
            </div>
          </div>
        </article>
      @endforeach
    </section>

    <div class="fm-cat-empty" id="katalogEmpty" hidden>
      <b>Paket tidak ditemukan</b>
      <span>Coba kata kunci lain atau reset pencarian.</span>
      <button type="button" id="katalogResetAll" class="fm-pkg-cta" style="margin-top:14px;border:0;cursor:pointer">Reset pencarian &amp; filter</button>
    </div>

    <nav class="fm-cat-pager" id="katalogPager" aria-label="Navigasi halaman katalog"></nav>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('katalogApp');
  if (!app) return;
  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const perPage = parseInt(app.dataset.perPage || '6', 10);
  const searchInput = document.getElementById('katalogSearch');
  const clearBtn = document.getElementById('katalogClear');
  const resetAllBtn = document.getElementById('katalogResetAll');
  const chips = Array.from(app.querySelectorAll('.fm-cat-chip'));
  const cards = Array.from(app.querySelectorAll('[data-pkg-item]'));
  const grid = document.getElementById('katalogGrid');
  const emptyBox = document.getElementById('katalogEmpty');
  const pager = document.getElementById('katalogPager');

  let activeCat = 'all';
  let currentPage = 1;

  function updateView() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (clearBtn) {
      clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';
    }

    const filtered = cards.filter((card) => {
      const matchCat = activeCat === 'all' || card.dataset.cat === activeCat;
      const matchText = q === '' || (card.dataset.search || '').includes(q);
      return matchCat && matchText;
    });

    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    cards.forEach((card) => {
      card.style.display = 'none';
    });

    filtered.slice(start, end).forEach((card, idx) => {
      card.style.display = 'flex';
      if (reduceMotion) return;
      card.style.animation = 'none';
      card.offsetHeight;
      card.style.animation = `fmCatFade 0.22s ease ${Math.min(idx, 8) * 0.035}s both`;
    });

    grid.style.display = total > 0 ? 'grid' : 'none';
    emptyBox.hidden = total > 0;

    if (total === 0) {
      pager.style.display = 'none';
      pager.innerHTML = '';
      return;
    }

    pager.style.display = 'flex';
    const fromNum = start + 1;
    const toNum = Math.min(end, total);

    let btns = `<button type="button" class="fm-cat-pg-btn" data-p="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="fm-cat-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}">${p}</button>`;
    }
    btns += `<button type="button" class="fm-cat-pg-btn" data-p="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pager.innerHTML = `
      <div class="fm-cat-pg-info">Menampilkan <strong>${fromNum}–${toNum}</strong> dari <strong>${total}</strong> paket</div>
      <div class="fm-cat-pg-btns">${btns}</div>
    `;

    pager.querySelectorAll('[data-p]').forEach((b) => {
      b.addEventListener('click', () => {
        const target = parseInt(b.dataset.p, 10);
        if (target >= 1 && target <= totalPages && target !== currentPage) {
          currentPage = target;
          updateView();
        }
      });
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      currentPage = 1;
      updateView();
    });
  }

  if (clearBtn && searchInput) {
    clearBtn.addEventListener('click', () => {
      searchInput.value = '';
      currentPage = 1;
      searchInput.focus();
      updateView();
    });
  }

  if (resetAllBtn) {
    resetAllBtn.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      activeCat = 'all';
      chips.forEach((c) => c.classList.toggle('is-active', c.dataset.cat === 'all'));
      currentPage = 1;
      updateView();
      if (searchInput) searchInput.focus();
    });
  }

  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      chips.forEach((c) => c.classList.remove('is-active'));
      chip.classList.add('is-active');
      activeCat = chip.dataset.cat || 'all';
      currentPage = 1;
      updateView();
    });
  });

  updateView();
});
</script>
@endsection
