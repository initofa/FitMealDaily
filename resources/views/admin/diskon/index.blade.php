@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Diskon dan Promo')

@push('head')
<style>
  #diskonPage {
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

  @keyframes fmDiskonRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  /* ---------- Toolbar Pencarian & Tampil ---------- */
  #diskonPage .fp-toolbar,
  #diskonPage [data-fp-toolbar] {
    padding: 10px 14px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
    animation: fmDiskonRise .55s var(--ease) both;
  }

  #diskonPage .fp-toolbar input[type="search"],
  #diskonPage .fp-toolbar input[type="text"],
  #diskonPage [data-fp-toolbar] input {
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

  #diskonPage .fp-toolbar input:focus,
  #diskonPage [data-fp-toolbar] input:focus {
    outline: none;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  #diskonPage .fp-toolbar select,
  #diskonPage [data-fp-toolbar] select {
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
  #diskonPage .fp-pg.is-active,
  #diskonPage [data-fp-pager] .is-active {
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
    #diskonPage * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>
@endpush

@section('content')
<div id="diskonPage">
    <x-admin.index-page title="Diskon dan Promo" :count="$items->count()" :create="route('admin.diskon.create')">
        <x-admin.table :headings="['Promo', 'Potongan', 'Mode', 'Periode', 'Minimal', 'Kuota', 'Status']">
            @foreach($items as $item)
                @php
                    $potongan  = $item->labelNilai() . ($item->maksimal_diskon ? ' (maks ' . Fmt::rp($item->maksimal_diskon) . ')' : '');
                    $mode      = $item->is_otomatis ? 'Otomatis' : 'Kode: ' . ($item->kode_promo ?: '-');
                    $periode   = Fmt::tgl($item->tanggal_mulai, 'd M Y') . ' - ' . Fmt::tgl($item->tanggal_selesai, 'd M Y');
                    $kuotaLabel = $item->kuota_pesanan !== null
                        ? ($item->jumlah_terpakai . ' / ' . $item->kuota_pesanan . ' pesanan')
                        : ($item->jumlah_terpakai . ' terpakai (Tanpa batas)');
                    if ($item->batas_per_pelanggan) {
                        $kuotaLabel .= ' · maks ' . $item->batas_per_pelanggan . 'x/akun';
                    }
                    $status = ! $item->is_active
                        ? 'Nonaktif'
                        : ($item->kuotaHabis()
                            ? 'Kuota habis'
                            : ($item->berlakuSekarang() ? 'Berlaku sekarang' : 'Di luar periode'));
                @endphp
                <x-admin.row :edit="route('admin.diskon.edit', $item)" :destroy="route('admin.diskon.destroy', $item)"
                             :details="[
                                 'Promo' => $item->nama_promo,
                                 'Potongan' => $potongan,
                                 'Mode' => $mode,
                                 'Periode' => $periode,
                                 'Minimal' => Fmt::rp($item->minimal_transaksi),
                                 'Kuota' => $kuotaLabel,
                                 'Status' => $status,
                             ]">
                    <td data-label="Promo">{{ $item->nama_promo }}</td>
                    <td data-label="Potongan">{{ $potongan }}</td>
                    <td data-label="Mode">{{ $mode }}</td>
                    <td data-label="Periode">{{ $periode }}</td>
                    <td data-label="Minimal">{{ Fmt::rp($item->minimal_transaksi) }}</td>
                    <td data-label="Kuota">{{ $kuotaLabel }}</td>
                    <td data-label="Status">{{ $status }}</td>

                    <x-slot:aksi>
                        <form method="POST" action="{{ route('admin.diskon.toggle', $item) }}"
                              data-confirm="{{ $item->is_active ? 'Nonaktifkan promo ' . $item->nama_promo . '?' : 'Aktifkan promo ' . $item->nama_promo . '?' }}"
                              data-confirm-text="{{ $item->is_active ? 'Promo tidak akan berlaku hingga diaktifkan kembali.' : 'Promo akan langsung tersedia sesuai periode dan syarat.' }}"
                              data-confirm-ok="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="fm-icon-toggle {{ $item->is_active ? 'is-active' : 'is-inactive' }}"
                                    title="{{ $item->is_active ? 'Nonaktifkan promo' : 'Aktifkan promo' }}"
                                    aria-label="{{ ($item->is_active ? 'Nonaktifkan promo ' : 'Aktifkan promo ') . $item->nama_promo }}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="{{ $item->is_active ? 'M9 9l6 6' : 'M8.5 12.5l2.5 2.5 4.5-5' }}"/>
                                </svg>
                            </button>
                        </form>
                    </x-slot:aksi>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>

@if(session('success') || session('error') || session('warning'))
@php
  $fmDiskonFlash = json_encode([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
  ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp
<script type="application/json" id="fmDiskonFlashJson">{!! $fmDiskonFlash !!}</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const page = document.getElementById('diskonPage');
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
  const flashEl = document.getElementById('fmDiskonFlashJson');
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

  // Konfirmasi Hapus Diskon & Promo via SweetAlert2
  page.addEventListener('submit', (e) => {
    const form = e.target.closest('form');
    if (!form || form.dataset.swalOkFlag === '1') return;

    const methodInput = form.querySelector('input[name="_method"]');
    const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || form.hasAttribute('data-swal-confirm');
    if (!isDelete) return;

    e.preventDefault();
    e.stopImmediatePropagation();

    const row = form.closest('tr');
    const namaPromo = row?.querySelector('[data-label="Promo"]')?.textContent?.trim();

    withSwal((Swal) => {
      Swal.fire({
        title: namaPromo ? `Hapus promo ${namaPromo}?` : 'Hapus promo ini?',
        text: 'Data diskon atau promo yang dihapus tidak dapat dikembalikan.',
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