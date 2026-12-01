@extends('layouts.fitmeal')
@section('title', 'Panduan Resep Dapur')

@push('head')
<style>
  .rm-wrap, .rm-wrap *, .rm-wrap *::before, .rm-wrap *::after { box-sizing: border-box; }
  .rm-wrap {
    --g: #136222; --g-deep: #07260D; --gold: #F7BD53; --cream: #FBF4E4;
    --ink: #1E3322; --muted: #526856; --line: rgba(19, 98, 34, .14);
    max-width: 1040px; margin: 0 auto; padding: 18px 16px 64px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif; color: var(--ink);
  }
  .rm-head {
    display: flex; justify-content: space-between; align-items: flex-end;
    gap: 12px; flex-wrap: wrap; margin-bottom: 18px;
  }
  .rm-title { margin: 0 0 4px; font-size: clamp(22px, 3vw, 28px); font-weight: 800; color: var(--g-deep); }
  .rm-sub { margin: 0; font-size: 13.5px; color: var(--muted); font-weight: 600; }
  .rm-badge {
    padding: 7px 14px; border-radius: 999px; background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, .7); color: #8A5A07;
    font-size: 12.5px; font-weight: 800;
  }
  .rm-search-box { position: relative; margin-bottom: 18px; }
  .rm-search {
    width: 100%; height: 44px; padding: 0 40px 0 15px; border-radius: 999px;
    border: 1.5px solid rgba(19, 98, 34, .2); background: #fff; font-size: 13.5px;
    color: var(--ink); outline: none; font-family: inherit;
  }
  .rm-search:focus { border-color: var(--g); box-shadow: 0 0 0 3px rgba(19, 98, 34, .1); }
  .rm-clear {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    width: 26px; height: 26px; border-radius: 50%; border: 0;
    background: rgba(19, 98, 34, .12); color: var(--g); font-weight: 800;
    cursor: pointer; display: none; align-items: center; justify-content: center;
  }
  .rm-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px;
  }
  .rm-card {
    display: flex; flex-direction: column; text-decoration: none; color: var(--ink);
    background: #FFFDF8; border: 1px solid var(--line); border-radius: 20px;
    overflow: hidden; box-shadow: 0 8px 20px rgba(19, 98, 34, .05);
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
  }
  .rm-card:hover { transform: translateY(-3px); border-color: rgba(19, 98, 34, .3); box-shadow: 0 12px 24px rgba(19, 98, 34, .1); }
  .rm-img {
    position: relative; aspect-ratio: 16 / 10; background: var(--cream);
    display: flex; align-items: center; justify-content: center; overflow: hidden;
  }
  .rm-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .rm-chip-time {
    position: absolute; top: 10px; right: 10px; padding: 4px 10px;
    border-radius: 999px; background: rgba(7, 38, 13, .82); color: var(--gold);
    font-size: 11.5px; font-weight: 800;
  }
  .rm-body { padding: 14px 16px; display: flex; flex-direction: column; flex: 1; }
  .rm-name { margin: 0 0 6px; font-size: 15.5px; font-weight: 800; color: var(--g-deep); }
  .rm-desc { margin: 0 0 12px; font-size: 12.5px; color: var(--muted); flex: 1; }
  .rm-cta {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    min-height: 36px; padding: 0 14px; border-radius: 11px;
    background: var(--g); color: #fff; font-size: 12.5px; font-weight: 800;
  }
  .rm-empty {
    text-align: center; padding: 36px 18px; border-radius: 20px;
    background: #FFFDF8; border: 1px dashed var(--line); color: var(--muted);
  }
  .rm-empty[hidden] { display: none !important; }

  .rm-pager {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px; flex-wrap: wrap; margin-top: 18px; font-size: 12.5px; color: var(--muted);
  }
  .rm-pg-btns { display: flex; gap: 6px; flex-wrap: wrap; }
  .rm-pg-btn {
    min-width: 34px; height: 34px; padding: 0 10px; border-radius: 10px;
    border: 1px solid var(--line); background: #fff; color: var(--ink);
    font-weight: 700; cursor: pointer; font-family: inherit;
  }
  .rm-pg-btn.is-active { background: var(--g); border-color: var(--g); color: #fff; }
  .rm-pg-btn:disabled { opacity: .45; cursor: not-allowed; }
</style>
@endpush

@section('content')
@include('partials.fp')
<div class="rm-wrap" id="resepMenuApp" data-per-page="6">
    <div class="rm-head">
        <div>
            <h1 class="rm-title">Panduan Resep</h1>
            <p class="rm-sub">Takaran bahan per porsi, estimasi waktu masak, dan catatan koki.</p>
        </div>
        <span class="rm-badge">{{ $menus->count() }} resep</span>
    </div>

    <div class="rm-search-box">
        <input type="text" id="resepSearch" class="rm-search" placeholder="Cari nama resep atau bahan..." autocomplete="off">
        <button type="button" id="resepClear" class="rm-clear" aria-label="Hapus pencarian">✕</button>
    </div>

    <section class="rm-grid" id="resepGrid" aria-label="Daftar panduan resep">
        @foreach($menus as $m)
            <a href="{{ route('dapur.resep', $m) }}" class="rm-card" data-resep-card data-search="{{ strtolower(($m->nama ?? '') . ' ' . ($m->bahan_takaran ?? '')) }}">
                <div class="rm-img">
                    @if($m->foto_url)
                        <img src="{{ $m->foto_url }}" alt="{{ $m->nama }}" loading="lazy">
                    @else
                        <x-fp-i name="book" :size="36" />
                    @endif
                    @if($m->estimasi_waktu_masak)
                        <span class="rm-chip-time">{{ $m->estimasi_waktu_masak }} menit</span>
                    @endif
                </div>
                <div class="rm-body">
                    <h2 class="rm-name">{{ $m->nama }}</h2>
                    <p class="rm-desc">{{ $m->bahan_takaran ? 'Takaran dan langkah memasak tersedia' : 'Resep belum diisi admin' }}</p>
                    <span class="rm-cta">Buka resep <x-fp-i name="arrow" :size="15" /></span>
                </div>
            </a>
        @endforeach
    </section>

    <div class="rm-empty" id="resepEmpty" @if($menus->isNotEmpty()) hidden @endif>
        <x-fp-i name="book" :size="32" />
        <div style="font-weight:800;color:var(--ink);margin-top:8px">Resep tidak ditemukan</div>
        <div class="rm-sub" style="margin-top:4px">Coba kata kunci lain.</div>
    </div>

    <nav class="rm-pager" id="resepPager" aria-label="Navigasi halaman resep"></nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.getElementById('resepMenuApp');
  const input = document.getElementById('resepSearch');
  const clearBtn = document.getElementById('resepClear');
  const cards = Array.from(document.querySelectorAll('[data-resep-card]'));
  const grid = document.getElementById('resepGrid');
  const empty = document.getElementById('resepEmpty');
  const pager = document.getElementById('resepPager');
  if (!wrap || !input || !grid || !empty || !pager) return;

  const perPage = parseInt(wrap.dataset.perPage || '6', 10);
  let currentPage = 1;

  function renderPage() {
    const q = input.value.trim().toLowerCase();
    clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';

    const matched = cards.filter((c) => q === '' || (c.dataset.search || '').includes(q));
    const total = matched.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    cards.forEach((c) => { c.style.display = 'none'; });
    matched.slice(start, end).forEach((c) => { c.style.display = 'flex'; });

    grid.style.display = total > 0 ? 'grid' : 'none';
    empty.hidden = total > 0;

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

  renderPage();
});
</script>
@endsection
