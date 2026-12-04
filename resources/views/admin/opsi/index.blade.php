@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Opsi Kustomisasi')

@push('head')
<style>
  #opsiPage [data-fp-detail],
  #opsiPage .fp-iconbtn.is-detail {
    display: none !important;
  }

  #opsiPage {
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

  @keyframes fmOpsiRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  /* ---------- Toolbar Pencarian & Tampil Bawaan ---------- */
  #opsiPage .fp-toolbar,
  #opsiPage [data-fp-toolbar] {
    padding: 10px 14px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
    animation: fmOpsiRise .55s var(--ease) both;
  }

  #opsiPage .fp-toolbar input[type="search"],
  #opsiPage .fp-toolbar input[type="text"],
  #opsiPage [data-fp-toolbar] input {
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

  #opsiPage .fp-toolbar input:focus,
  #opsiPage [data-fp-toolbar] input:focus {
    outline: none;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  #opsiPage .fp-toolbar select,
  #opsiPage [data-fp-toolbar] select {
    height: 40px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FFFFFF;
    color: var(--ink);
    font-size: 12.5px;
    font-weight: 800;
    font-family: inherit;
  }

  /* ---------- Paginasi Bawaan ---------- */
  #opsiPage .fp-pg.is-active,
  #opsiPage [data-fp-pager] .is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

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
    #opsiPage * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>
@endpush

@section('content')
<div id="opsiPage">
    <x-admin.index-page title="Opsi Kustomisasi" :count="$items->count()" :create="route('admin.opsi.create')">
        <x-admin.table :headings="['Kelompok', 'Nama', 'Tambahan harga/porsi', 'Tambahan kkal', 'Status']">
            @foreach($items as $item)
                <x-admin.row :edit="route('admin.opsi.edit', $item)" :destroy="route('admin.opsi.destroy', $item)">
                    <td data-label="Kelompok">{{ $item->kelompok }}</td>
                    <td data-label="Nama">{{ $item->nama }}</td>
                    <td data-label="Tambahan harga/porsi">{{ Fmt::rp($item->tambahan_harga) }}</td>
                    <td data-label="Tambahan kkal">{{ $item->tambahan_kalori > 0 ? '+' : '' }}{{ $item->tambahan_kalori }} kkal</td>
                    <td data-label="Status">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $fmOpsiFlash = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="fmOpsiFlashJson">{!! $fmOpsiFlash !!}</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const page = document.getElementById('opsiPage');
  if (!page) return;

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
  const flashEl = document.getElementById('fmOpsiFlashJson');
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

  // Konfirmasi Hapus Opsi Kustomisasi via SweetAlert2
  page.addEventListener('submit', (e) => {
    const form = e.target.closest('form');
    if (!form || form.dataset.swalOkFlag === '1') return;

    const methodInput = form.querySelector('input[name="_method"]');
    const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || form.hasAttribute('data-swal-confirm');
    if (!isDelete) return;

    e.preventDefault();
    e.stopImmediatePropagation();

    const row = form.closest('tr');
    const namaOpsi = row?.querySelector('[data-label="Nama"]')?.textContent?.trim();
    const kelompokOpsi = row?.querySelector('[data-label="Kelompok"]')?.textContent?.trim();
    const labelOpsi = namaOpsi
      ? (kelompokOpsi ? `${namaOpsi} (${kelompokOpsi})` : namaOpsi)
      : null;

    withSwal((Swal) => {
      Swal.fire({
        title: labelOpsi ? `Hapus opsi ${labelOpsi}?` : 'Hapus opsi kustomisasi ini?',
        text: 'Data opsi kustomisasi yang dihapus tidak dapat dikembalikan.',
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
});
</script>
@endsection
