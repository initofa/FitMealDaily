@extends('layouts.fitmeal')
@section('title', 'Akun Dapur')

@push('head')
<style>
  #dapurPage {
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

  @keyframes fmDapurRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  /* ---------- Toolbar Pencarian & Tampil ---------- */
  #dapurPage .fp-toolbar,
  #dapurPage [data-fp-toolbar] {
    padding: 10px 14px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
    animation: fmDapurRise .55s var(--ease) both;
  }

  #dapurPage .fp-toolbar input[type="search"],
  #dapurPage .fp-toolbar input[type="text"],
  #dapurPage [data-fp-toolbar] input {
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

  #dapurPage .fp-toolbar input:focus,
  #dapurPage [data-fp-toolbar] input:focus {
    outline: none;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  #dapurPage .fp-toolbar select,
  #dapurPage [data-fp-toolbar] select {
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
  #dapurPage .fp-pg.is-active,
  #dapurPage [data-fp-pager] .is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  @media (prefers-reduced-motion: reduce) {
    #dapurPage * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>
@endpush

@section('content')
<div id="dapurPage">
    <x-admin.index-page title="Akun Dapur" :count="$items->count()" :create="route('admin.dapur.create')">
        <x-admin.table :headings="['Nama', 'Email', 'Status']">
            @foreach($items as $item)
                <x-admin.row :edit="route('admin.dapur.edit', $item)" :destroy="route('admin.dapur.destroy', $item)" no-detail>
                    <td data-label="Nama">{{ $item->name }}</td>
                    <td data-label="Email">{{ $item->email }}</td>
                    <td data-label="Status">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>
@endsection
