@extends('layouts.fitmeal')
@section('title', 'Kategori Diet')

@push('head')
<style>
  #kategoriPage [data-fp-detail],
  #kategoriPage .fp-iconbtn.is-detail {
    display: none !important;
  }

  #kategoriPage {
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

  @keyframes fmKatRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  /* ---------- Toolbar Pencarian & Tampil Bawaan ---------- */
  #kategoriPage .fp-toolbar,
  #kategoriPage [data-fp-toolbar] {
    padding: 10px 14px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
    animation: fmKatRise .55s var(--ease) both;
  }

  #kategoriPage .fp-toolbar input[type="search"],
  #kategoriPage .fp-toolbar input[type="text"],
  #kategoriPage [data-fp-toolbar] input {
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

  #kategoriPage .fp-toolbar input:focus,
  #kategoriPage [data-fp-toolbar] input:focus {
    outline: none;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  #kategoriPage .fp-toolbar select,
  #kategoriPage [data-fp-toolbar] select {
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
  #kategoriPage .fp-pg.is-active,
  #kategoriPage [data-fp-pager] .is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  /* ---------- Modal konfirmasi hapus: TETAP ber-background ---------- */
  .swal2-popup.fm-swal-confirm-popup {
    border-radius: 24px;
    background: #FFFFFF !important;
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
    #kategoriPage * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>
@endpush

@section('content')
<div id="kategoriPage">
    <x-admin.index-page title="Kategori Diet" :count="$items->count()" :create="route('admin.kategori.create')">
        <x-admin.table :headings="['Nama', 'Deskripsi']">
            @foreach($items as $item)
                <x-admin.row :edit="route('admin.kategori.edit', $item)" :destroy="route('admin.kategori.destroy', $item)">
                    <td data-label="Nama">{{ $item->nama }}</td>
                    <td data-label="Deskripsi">{{ $item->deskripsi ?: '-' }}</td>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>

{{-- Notifikasi berhasil/gagal ditangani layouts/flash.blade.php (toast tanpa background) --}}

<script>
document.addEventListener('DOMContentLoaded', () => {
  const page = document.getElementById('kategoriPage');
  if (!page) return;

  // Konfirmasi Hapus Kategori via SweetAlert2 (modal tetap ber-background putih)
  page.addEventListener('submit', (e) => {
    const form = e.target.closest('form');
    if (!form || form.dataset.swalOkFlag === '1') return;

    const methodInput = form.querySelector('input[name="_method"]');
    const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || form.hasAttribute('data-swal-confirm');
    if (!isDelete) return;

    e.preventDefault();
    e.stopImmediatePropagation();

    const row = form.closest('tr');
    const namaKat = row?.querySelector('[data-label="Nama"]')?.textContent?.trim();

    if (typeof window.Swal === 'undefined') return;

    window.Swal.fire({
      title: namaKat ? `Hapus kategori ${namaKat}?` : 'Hapus kategori ini?',
      text: 'Data kategori diet yang dihapus tidak dapat dikembalikan.',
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
      if (!res.isConfirmed) return;

      form.dataset.swalOkFlag = '1';
      form.dataset.confirmed = '1'; // supaya handler global di layout tidak menampilkan konfirmasi dua kali

      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
      } else {
        form.submit();
      }
      setTimeout(() => { delete form.dataset.swalOkFlag; }, 800);
    });
  }, true);
});
</script>
@endsection
