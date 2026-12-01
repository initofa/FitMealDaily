@extends('layouts.fitmeal')
@section('title', 'Riwayat Pesanan')
@use('App\Support\Fmt')
@use('App\Http\Controllers\Pelanggan\PesananController')

@push('head')
<style>
  .fm-ord-wrap,
  .fm-ord-wrap *,
  .fm-ord-wrap *::before,
  .fm-ord-wrap *::after {
    box-sizing: border-box;
  }

  .fm-ord-wrap {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 1040px;
    margin: 0 auto;
    padding: 18px 18px 56px;
    background: transparent !important;
    background-image: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: #1E3322;
    animation: fmOrdFade 0.28s ease both;
  }

  .fm-ord-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .fm-ord-head h1 {
    margin: 0 0 4px;
    font-size: clamp(24px, 3vw, 30px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #1E3322;
  }
  .fm-ord-head p {
    margin: 0;
    font-size: 14px;
    color: #526856;
  }
  .fm-ord-count {
    padding: 6px 14px;
    border-radius: 999px;
    background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, 0.55);
    color: #8A5A07;
    font-size: 12.5px;
    font-weight: 800;
  }

  /* Search Full-Width + Filter Chip */
  .fm-ord-bar {
    width: 100%;
    margin-bottom: 18px;
  }
  .fm-ord-search-box {
    position: relative;
    width: 100%;
    display: flex;
    align-items: center;
    margin-bottom: 12px;
  }
  .fm-ord-search-ico {
    position: absolute;
    left: 16px;
    color: #136222;
    pointer-events: none;
    display: inline-flex;
  }
  .fm-ord-search-in {
    width: 100%;
    height: 46px;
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
  .fm-ord-search-in:focus {
    border-color: #136222;
    box-shadow: 0 0 0 3px rgba(19, 98, 34, 0.1);
  }
  .fm-ord-clear {
    position: absolute;
    right: 11px;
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
  .fm-ord-clear:hover {
    background: #136222;
    color: #FFFFFF;
  }

  .fm-ord-chips {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .fm-ord-chip {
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
  .fm-ord-chip:hover {
    border-color: #136222;
    background: #EDF6EE;
  }
  .fm-ord-chip.is-active {
    background: #136222;
    border-color: #136222;
    color: #FFFFFF;
  }
  .fm-ord-chip-n {
    font-size: 11px;
    padding: 2px 7px;
    border-radius: 999px;
    background: rgba(247, 189, 83, 0.32);
    color: #07260D;
    font-weight: 800;
  }
  .fm-ord-chip.is-active .fm-ord-chip-n {
    background: #F7BD53;
    color: #07260D;
  }

  /* Daftar Pesanan */
  .fm-ord-list {
    width: 100%;
    min-height: 380px;
    display: grid;
    gap: 14px;
    align-content: start;
  }
  .fm-ord-card {
    display: block;
    text-decoration: none;
    color: inherit;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, 0.12);
    border-radius: 20px;
    padding: 18px 20px;
    box-shadow: 0 8px 22px rgba(19, 98, 34, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .fm-ord-card:hover {
    transform: translateY(-3px);
    border-color: rgba(19, 98, 34, 0.3);
    box-shadow: 0 14px 28px rgba(7, 38, 13, 0.09);
  }
  .fm-ord-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 10px;
  }
  .fm-ord-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 16px;
    font-weight: 800;
    color: #07260D;
  }
  .fm-ord-mid {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-top: 10px;
    border-top: 1px dashed rgba(19, 98, 34, 0.14);
  }
  .fm-ord-pkg {
    font-size: 15px;
    font-weight: 700;
    color: #1E3322;
  }
  .fm-ord-meta {
    font-size: 13px;
    color: #526856;
    margin-top: 2px;
  }
  .fm-ord-day {
    display: inline-block;
    margin-top: 5px;
    font-size: 12px;
    font-weight: 700;
    color: #8A5A07;
  }
  .fm-ord-total {
    font-size: 18px;
    font-weight: 800;
    color: #136222;
  }

  /* Ukuran tetap konsisten saat pencarian tidak ada hasil */
  .fm-ord-empty {
    width: 100%;
    min-height: 380px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 36px 20px;
  }
  .fm-ord-empty[hidden] {
    display: none !important;
  }
  .fm-ord-empty b {
    font-size: 16px;
    font-weight: 800;
    color: #1E3322;
    margin: 8px 0 4px;
  }
  .fm-ord-empty span {
    font-size: 13.5px;
    color: #526856;
    margin-bottom: 14px;
  }
  .fm-ord-empty-btn {
    display: inline-flex;
    align-items: center;
    padding: 10px 18px;
    border-radius: 999px;
    background: #136222;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
  }
  .fm-ord-empty-btn:hover {
    background: #07260D;
  }

  /* Pagination */
  .fm-ord-pager {
    width: 100%;
    margin-top: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .fm-ord-pg-info {
    font-size: 13px;
    color: #526856;
  }
  .fm-ord-pg-btns {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .fm-ord-pg-btn {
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
  .fm-ord-pg-btn:hover:not(:disabled) {
    border-color: #136222;
    background: #EDF6EE;
  }
  .fm-ord-pg-btn.is-active {
    background: #136222;
    border-color: #136222;
    color: #FFFFFF;
  }
  .fm-ord-pg-btn:disabled {
    opacity: 0.42;
    cursor: not-allowed;
  }

  @keyframes fmOrdFade {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

<div class="fm-ord-wrap" id="pesananApp" data-per-page="6">
  <div class="fm-ord-head">
    <div>
      <h1>Riwayat Pesanan</h1>
      <p>Pantau pembayaran, progres masak, dan jadwal antar harian.</p>
    </div>
    <span class="fm-ord-count">{{ $pesanans->count() }} pesanan</span>
  </div>

  <div class="fm-ord-bar">
    <div class="fm-ord-search-box">
      <span class="fm-ord-search-ico"><x-fp-i name="search" :size="18" /></span>
      <input
        type="text"
        id="pesananSearch"
        class="fm-ord-search-in"
        placeholder="Cari kode pesanan atau paket (ketik 1 huruf langsung muncul)..."
        autocomplete="off"
      >
      <button type="button" id="pesananClear" class="fm-ord-clear" title="Hapus pencarian" aria-label="Hapus pencarian">✕</button>
    </div>

    <div class="fm-ord-chips" role="tablist" aria-label="Filter status pesanan">
      @foreach($tabs as $kode => $label)
        @php
          $n = ($kode === '') ? $pesanans->count() : ($jumlah[$kode] ?? 0);
          $isAct = ($kode === '') ? 'is-active' : '';
        @endphp
        <button type="button" class="fm-ord-chip {{ $isAct }}" data-f="{{ $kode }}">
          {{ $label }} <span class="fm-ord-chip-n">{{ $n }}</span>
        </button>
      @endforeach
    </div>
  </div>

  <section class="fm-ord-list" id="pesananList" aria-label="Daftar pesanan">
    @foreach($pesanans as $itemPesanan)
      @php
        $j = $itemPesanan->jadwalSekarang();
        $kelompok = PesananController::kelompok($itemPesanan->status_pesanan);
        $labelPaket = $itemPesanan->labelPaket();
        $tglMulai = Fmt::tgl($itemPesanan->tanggal_mulai, 'd M Y');
        $blob = strtolower(($itemPesanan->kode_pesanan ?? '') . ' ' . ($labelPaket ?? '') . ' ' . ($itemPesanan->status_label ?? '') . ' ' . ($tglMulai ?? ''));
      @endphp
      <a
        href="{{ route('pesanan.show', $itemPesanan) }}"
        class="fm-ord-card"
        data-ord-item
        data-f="{{ $kelompok }}"
        data-search="{{ $blob }}"
      >
        <div class="fm-ord-top">
          <span class="fm-ord-code">{{ $itemPesanan->kode_pesanan }}</span>
          <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
            @include('partials.fp-badge', ['s' => $itemPesanan->status_pesanan, 'label' => $itemPesanan->status_label])
            @if($itemPesanan->sudahLunas())
              <span class="fp-b done">Lunas</span>
            @endif
          </div>
        </div>

        <div class="fm-ord-mid">
          <div>
            <div class="fm-ord-pkg">{{ $labelPaket }}</div>
            <div class="fm-ord-meta">Mulai {{ $tglMulai }} &bull; {{ $itemPesanan->durasi_hari }} hari</div>
            @if($j && $itemPesanan->status_pesanan === 'diproses')
              <span class="fm-ord-day">Hari ke-{{ $j->hari_ke }}: {{ $j->status_label }}</span>
            @endif
          </div>
          <div class="fm-ord-total">{{ Fmt::rp($itemPesanan->total_harga) }}</div>
        </div>
      </a>
    @endforeach
  </section>

  <div class="fm-ord-empty" id="pesananEmpty" hidden>
    <x-fp-i name="inbox" :size="34" />
    <b>Belum ada pesanan</b>
    <span>Tidak ada pesanan yang cocok dengan pencarian atau filter ini.</span>
    <a class="fm-ord-empty-btn" href="{{ route('katalog.index') }}">Lihat paket katering</a>
  </div>

  <nav class="fm-ord-pager" id="pesananPager" aria-label="Navigasi halaman"></nav>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('pesananApp');
  if (!app) return;

  const perPage = parseInt(app.dataset.perPage || '6', 10);
  const searchInput = document.getElementById('pesananSearch');
  const clearBtn = document.getElementById('pesananClear');
  const chips = Array.from(app.querySelectorAll('.fm-ord-chip'));
  const cards = Array.from(app.querySelectorAll('[data-ord-item]'));
  const list = document.getElementById('pesananList');
  const emptyBox = document.getElementById('pesananEmpty');
  const pager = document.getElementById('pesananPager');

  let activeFilter = '';
  let currentPage = 1;

  function render() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    if (clearBtn) {
      clearBtn.style.display = q.length > 0 ? 'inline-flex' : 'none';
    }

    const filtered = cards.filter((c) => {
      const okFilter = activeFilter === '' || c.dataset.f === activeFilter;
      const okSearch = q === '' || (c.dataset.search || '').includes(q);
      return okFilter && okSearch;
    });

    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * perPage;
    const end = start + perPage;

    cards.forEach((c) => (c.style.display = 'none'));
    filtered.slice(start, end).forEach((c, idx) => {
      c.style.display = 'block';
      c.style.animation = 'none';
      c.offsetHeight;
      c.style.animation = `fmOrdFade 0.22s ease ${idx * 0.025}s both`;
    });

    list.style.display = total > 0 ? 'grid' : 'none';
    emptyBox.hidden = total > 0;

    if (total === 0) {
      pager.style.display = 'none';
      pager.innerHTML = '';
      return;
    }

    pager.style.display = 'flex';
    const fromNum = start + 1;
    const toNum = Math.min(end, total);

    let btns = `<button type="button" class="fm-ord-pg-btn" data-p="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
    for (let p = 1; p <= totalPages; p++) {
      btns += `<button type="button" class="fm-ord-pg-btn ${p === currentPage ? 'is-active' : ''}" data-p="${p}">${p}</button>`;
    }
    btns += `<button type="button" class="fm-ord-pg-btn" data-p="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;

    pager.innerHTML = `
      <div class="fm-ord-pg-info">Menampilkan <strong>${fromNum}–${toNum}</strong> dari <strong>${total}</strong> pesanan</div>
      <div class="fm-ord-pg-btns">${btns}</div>
    `;

    pager.querySelectorAll('[data-p]').forEach((b) => {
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
  chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      chips.forEach((c) => c.classList.remove('is-active'));
      chip.classList.add('is-active');
      activeFilter = chip.dataset.f || '';
      currentPage = 1;
      render();
    });
  });

  render();
});
</script>
@endsection
