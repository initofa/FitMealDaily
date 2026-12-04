@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Pengeluaran')

@push('head')
<style>
  #pengeluaranPage {
    --g: #136222;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --g-tint: #F1F8F2;
    --surface: #FFFFFF;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --line-strong: rgba(19, 98, 34, .26);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  #pengeluaranPage [data-fp-detail],
  #pengeluaranPage .fp-iconbtn.is-detail {
    display: none !important;
  }

  @keyframes fmPengRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  /* ---------- Toolbar Pencarian & Tampil ---------- */
  #pengeluaranPage .fp-toolbar,
  #pengeluaranPage [data-fp-toolbar] {
    padding: 10px 14px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
    animation: fmPengRise .55s var(--ease) both;
  }

  #pengeluaranPage .fp-toolbar input[type="search"],
  #pengeluaranPage .fp-toolbar input[type="text"],
  #pengeluaranPage [data-fp-toolbar] input {
    height: 40px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .2);
    background: #FFFFFF;
    color: var(--ink);
    font-size: 13px;
    font-weight: 600;
    font-family: inherit;
    transition: border-color .18s ease, box-shadow .2s ease;
  }

  #pengeluaranPage .fp-toolbar input:focus,
  #pengeluaranPage [data-fp-toolbar] input:focus {
    outline: none;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  #pengeluaranPage .fp-toolbar select,
  #pengeluaranPage [data-fp-toolbar] select {
    height: 40px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FFFFFF;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 800;
    font-family: inherit;
  }

  /* ---------- Paginasi ---------- */
  #pengeluaranPage .fp-pg.is-active,
  #pengeluaranPage [data-fp-pager] .is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  /* ---------- SweetAlert2 ---------- */
  .swal2-popup.fm-swal-confirm-popup {
    border-radius: 24px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
  }
  .swal2-popup.fm-swal-confirm-popup .swal2-title {
    font-weight: 800;
    letter-spacing: -.02em;
  }
  .swal2-popup.fm-swal-confirm-popup .swal2-styled {
    border-radius: 12px;
    font-weight: 800;
  }

  @media (prefers-reduced-motion: reduce) {
    #pengeluaranPage * {
      animation: none !important;
      transition: none !important;
    }
  }

  .fm-bukti-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    border: 1px solid rgba(19, 98, 34, .28);
    background: #EDF6EE;
    color: #136222;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background .16s ease, color .16s ease, border-color .16s ease;
  }

  .fm-bukti-btn:hover {
    background: #136222;
    color: #FFFFFF;
    border-color: #136222;
  }

  /* Desain modal menyamai modal detail produk FitMeal */
  .fm-detail-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(7, 38, 13, .65);
    backdrop-filter: blur(3px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
  }

  .fm-detail-modal[hidden] {
    display: none !important;
  }

  .fm-detail-dialog {
    background: #FFFDF8;
    border-radius: 20px;
    max-width: 500px;
    width: 100%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(7, 38, 13, .36);
    animation: fmDetailPop .18s ease-out;
  }

  @keyframes fmDetailPop {
    from { opacity: 0; transform: scale(.96); }
    to   { opacity: 1; transform: scale(1); }
  }

  .fm-detail-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 20px;
    background: #136222;
    color: #FFFFFF;
    flex-shrink: 0;
  }

  .fm-detail-head-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.35;
  }

  .fm-detail-x {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    border: none;
    background: rgba(255, 255, 255, .16);
    color: #FFFFFF;
    font-size: 19px;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background .15s ease;
  }

  .fm-detail-x:hover {
    background: rgba(255, 255, 255, .28);
  }

  .fm-detail-body {
    padding: 20px;
    overflow-y: auto;
    flex: 1;
  }

  .fm-detail-media {
    width: 100%;
    background: #FBF4E4;
    border-radius: 14px;
    padding: 10px;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .fm-detail-media img {
    width: 100%;
    max-height: 310px;
    object-fit: contain;
    border-radius: 10px;
    display: block;
  }

  .fm-detail-media iframe {
    width: 100%;
    height: 340px;
    border: none;
    border-radius: 10px;
    background: #FFFFFF;
  }

  .fm-detail-name {
    margin: 16px 0 4px;
    font-size: 16px;
    font-weight: 800;
    color: #1E3322;
  }

  .fm-detail-sub {
    margin: 0;
    font-size: 13px;
    color: #526856;
  }

  .fm-detail-price {
    margin: 12px 0 14px;
    font-size: 18px;
    font-weight: 800;
    color: #1E3322;
    font-variant-numeric: tabular-nums;
  }

  .fm-detail-foot {
    padding: 13px 20px;
    background: #FFFDF8;
    border-top: 1px solid rgba(19, 98, 34, .1);
    display: flex;
    justify-content: flex-end;
    flex-shrink: 0;
  }

  .fm-detail-close-btn {
    padding: 8px 18px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .22);
    background: #FFFFFF;
    color: #1E3322;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background .15s ease, border-color .15s ease;
  }

  .fm-detail-close-btn:hover {
    background: #FBF4E4;
    border-color: rgba(19, 98, 34, .4);
  }
</style>
@endpush

@section('content')
<div id="pengeluaranPage">
    <x-admin.index-page title="Pengeluaran" :count="$items->count()" :create="route('admin.pengeluaran.create')">
        <x-admin.table :headings="['Tanggal', 'Biaya', 'Kategori', 'Nominal', 'Bukti']">
            @foreach($items as $item)
                <x-admin.row :edit="route('admin.pengeluaran.edit', $item)" :destroy="route('admin.pengeluaran.destroy', $item)">
                    <td data-label="Tanggal">{{ Fmt::tgl($item->tanggal, 'd M Y') }}</td>
                    <td data-label="Biaya">{{ $item->nama_biaya }}</td>
                    <td data-label="Kategori">{{ $item->kategori->nama ?? '-' }}</td>
                    <td data-label="Nominal">{{ Fmt::rp($item->nominal) }}</td>
                    <td data-label="Bukti">
                        @if($item->bukti_url)
                            <button type="button"
                                    class="fm-bukti-btn"
                                    data-bukti-preview
                                    data-bukti-src="{{ $item->bukti_url }}"
                                    data-bukti-biaya="{{ $item->nama_biaya }}"
                                    data-bukti-tanggal="{{ Fmt::tgl($item->tanggal, 'd M Y') }}"
                                    data-bukti-kategori="{{ $item->kategori->nama ?? '-' }}"
                                    data-bukti-nominal="{{ Fmt::rp($item->nominal) }}">
                                Lihat
                            </button>
                        @else
                            -
                        @endif
                    </td>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>

<div class="fm-detail-modal" id="fmBuktiModal" hidden role="dialog" aria-modal="true" aria-labelledby="fmBuktiHeadTitle">
    <div class="fm-detail-dialog">
        <div class="fm-detail-head">
            <h3 class="fm-detail-head-title" id="fmBuktiHeadTitle">Bukti Pengeluaran</h3>
            <button type="button" class="fm-detail-x" id="fmBuktiCloseTop" aria-label="Tutup">&times;</button>
        </div>

        <div class="fm-detail-body">
            <div class="fm-detail-media">
                <img id="fmBuktiImg" src="" alt="Bukti Pengeluaran" hidden>
                <iframe id="fmBuktiFrame" src="" title="Dokumen Bukti Pengeluaran" hidden></iframe>
            </div>

            <div class="fm-detail-name" id="fmBuktiName"></div>
            <p class="fm-detail-sub">Bukti transaksi pengeluaran operasional</p>
            <div class="fm-detail-price" id="fmBuktiNominal"></div>

            <div class="fp-rich-detail">
                <div class="fp-rich-grid">
                    <div class="fp-rich-box">
                        <span class="fp-rich-k">Tanggal</span>
                        <span class="fp-rich-v" id="fmBuktiTanggal"></span>
                    </div>
                    <div class="fp-rich-box">
                        <span class="fp-rich-k">Kategori</span>
                        <span class="fp-rich-v" id="fmBuktiKategori"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="fm-detail-foot">
            <button type="button" class="fm-detail-close-btn" id="fmBuktiCloseBottom">Tutup</button>
        </div>
    </div>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $fmPengeluaranFlash = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="fmPengeluaranFlashJson">{!! $fmPengeluaranFlash !!}</script>
@endif

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const page = document.getElementById('pengeluaranPage');

    function withSwal(cb) {
      if (typeof window.Swal !== 'undefined') {
        cb(window.Swal);
        return;
      }
      const existing = document.getElementById('swal2CdnScript');
      if (existing) {
        existing.addEventListener('load', () => {
          if (typeof window.Swal !== 'undefined') cb(window.Swal);
        }, { once: true });
        return;
      }
      const s = document.createElement('script');
      s.id = 'swal2CdnScript';
      s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
      s.async = true;
      s.onload = () => {
        if (typeof window.Swal !== 'undefined') cb(window.Swal);
      };
      document.head.appendChild(s);
    }

    // Flash Message Laravel -> SweetAlert2
    const flashEl = document.getElementById('fmPengeluaranFlashJson');
    if (flashEl) {
      let flash = {};
      try { flash = JSON.parse(flashEl.textContent || '{}'); } catch (e) {}
      const msg = flash.error || flash.warning || flash.success;
      const icon = flash.error ? 'error' : (flash.warning ? 'warning' : 'success');
      if (msg) {
        withSwal((Swal) => {
          Swal.fire({
            icon,
            title: flash.error ? 'Gagal' : (flash.warning ? 'Perhatian' : 'Berhasil'),
            text: msg,
            confirmButtonColor: '#136222',
            background: '#FFFFFF',
            color: '#1E3322',
            customClass: { popup: 'fm-swal-confirm-popup' },
          });
        });
      }
    }

    // Konfirmasi Hapus Pengeluaran via SweetAlert2
    if (page) {
      page.addEventListener('submit', (e) => {
        const form = e.target.closest('form');
        if (!form || form.dataset.swalOkFlag === '1') return;

        const methodInput = form.querySelector('input[name="_method"]');
        const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || form.hasAttribute('data-swal-confirm');
        if (!isDelete) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        const row = form.closest('tr');
        const namaBiaya = row?.querySelector('[data-label="Biaya"]')?.textContent?.trim();
        const nominalBiaya = row?.querySelector('[data-label="Nominal"]')?.textContent?.trim();
        const labelBiaya = namaBiaya
          ? (nominalBiaya ? `${namaBiaya} (${nominalBiaya})` : namaBiaya)
          : null;

        withSwal((Swal) => {
          Swal.fire({
            title: labelBiaya ? `Hapus pengeluaran ${labelBiaya}?` : 'Hapus data pengeluaran ini?',
            text: 'Data pengeluaran yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#B91C1C',
            cancelButtonColor: '#6B7280',
            reverseButtons: true,
            background: '#FFFFFF',
            color: '#1E3322',
            customClass: { popup: 'fm-swal-confirm-popup' },
          }).then((res) => {
            if (res.isConfirmed) {
              form.dataset.swalOkFlag = '1';
              if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
              } else {
                form.submit();
              }
              setTimeout(() => delete form.dataset.swalOkFlag, 800);
            }
          });
        });
      }, true);
    }

    // Modal Preview Bukti Pengeluaran
    const modal = document.getElementById('fmBuktiModal');
    if (!modal) return;

    const headTitleEl = document.getElementById('fmBuktiHeadTitle');
    const nameEl = document.getElementById('fmBuktiName');
    const nominalEl = document.getElementById('fmBuktiNominal');
    const tanggalEl = document.getElementById('fmBuktiTanggal');
    const kategoriEl = document.getElementById('fmBuktiKategori');
    const imgEl = document.getElementById('fmBuktiImg');
    const frameEl = document.getElementById('fmBuktiFrame');
    const closeTopBtn = document.getElementById('fmBuktiCloseTop');
    const closeBottomBtn = document.getElementById('fmBuktiCloseBottom');

    function openBukti(btn) {
      const src = btn.dataset.buktiSrc || '';
      const biaya = btn.dataset.buktiBiaya || 'Bukti Pengeluaran';

      headTitleEl.textContent = biaya;
      nameEl.textContent = biaya;
      nominalEl.textContent = btn.dataset.buktiNominal || '-';
      tanggalEl.textContent = btn.dataset.buktiTanggal || '-';
      kategoriEl.textContent = btn.dataset.buktiKategori || '-';

      const isPdf = /^data:application\/pdf;/i.test(src) || /\.pdf(\?.*)?$/i.test(src);
      if (isPdf) {
        imgEl.hidden = true;
        imgEl.src = '';
        frameEl.src = src;
        frameEl.hidden = false;
      } else {
        frameEl.hidden = true;
        frameEl.src = '';
        imgEl.src = src;
        imgEl.alt = biaya;
        imgEl.hidden = false;
      }

      modal.hidden = false;
      document.body.style.overflow = 'hidden';
      closeBottomBtn.focus();
    }

    function closeBukti() {
      modal.hidden = true;
      imgEl.src = '';
      imgEl.hidden = true;
      frameEl.src = '';
      frameEl.hidden = true;
      document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
      const trigger = e.target.closest('[data-bukti-preview]');
      if (trigger) {
        e.preventDefault();
        e.stopPropagation();
        openBukti(trigger);
      }
    });

    closeTopBtn.addEventListener('click', closeBukti);
    closeBottomBtn.addEventListener('click', closeBukti);

    modal.addEventListener('click', function (e) {
      if (e.target === modal) closeBukti();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) {
        closeBukti();
      }
    });
  });
</script>
@endsection