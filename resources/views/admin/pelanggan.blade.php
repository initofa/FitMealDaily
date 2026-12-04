@extends('layouts.fitmeal')
@section('title', 'Pelanggan')
@use('App\Support\Fmt')

@push('head')
<style>
  #pelangganPage {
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

  @keyframes fmPelRise {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: none; }
  }

  /* ---------- Toolbar Pencarian & Tampil ---------- */
  #pelangganPage .fp-toolbar,
  #pelangganPage [data-fp-toolbar] {
    padding: 10px 14px;
    margin-bottom: 18px;
    border-radius: 22px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid var(--line);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
    animation: fmPelRise .55s var(--ease) both;
  }

  #pelangganPage .fp-toolbar input[type="search"],
  #pelangganPage .fp-toolbar input[type="text"],
  #pelangganPage [data-fp-toolbar] input {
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

  #pelangganPage .fp-toolbar input:focus,
  #pelangganPage [data-fp-toolbar] input:focus {
    outline: none;
    border-color: var(--g);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
  }

  #pelangganPage .fp-toolbar select,
  #pelangganPage [data-fp-toolbar] select {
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
  #pelangganPage .fp-pg.is-active,
  #pelangganPage [data-fp-pager] .is-active {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
  }

  .fm-pelanggan-table th,
  .fm-pelanggan-table td,
  .fm-pelanggan-table th.r,
  .fm-pelanggan-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  .fm-pelanggan-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
  }
  @media (max-width: 768px) {
    .fm-pelanggan-table th,
    .fm-pelanggan-table td,
    .fm-pelanggan-table th.r,
    .fm-pelanggan-table td.r {
      text-align: left !important;
    }
    .fm-pelanggan-acts {
      justify-content: flex-start !important;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    #pelangganPage * {
      animation: none !important;
      transition: none !important;
    }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
<div class="fp" id="pelangganPage">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">Data Pelanggan</h1></div>
        <span class="fp-tag gold">{{ $items->count() }} pelanggan</span>
    </div>

    <div data-fp-scope data-per-page="10">
        @include('partials.fp-toolbar', ['placeholder' => 'Cari nama, email, atau nomor WA...', 'perPage' => true])

        <div class="fp-tablewrap fp-rise">
            <table class="fp-table fm-pelanggan-table">
                <thead><tr><th>Pelanggan</th><th>Email</th><th>WhatsApp</th><th>Bergabung</th><th>Pesanan</th><th>Aksi</th></tr></thead>
                <tbody data-fp-items>
                    @foreach($items as $u)
                        <tr data-fp-item>
                            <td data-label="Pelanggan"><b>{{ $u->name }}</b></td>
                            <td data-label="Email" class="sm">{{ $u->email }}</td>
                            <td data-label="WhatsApp" class="num">{{ $u->no_wa ?: '-' }}</td>
                            <td data-label="Bergabung" class="num">{{ $u->created_at?->format('d M Y') ?? '-' }}</td>
                            <td data-label="Pesanan" class="num b">{{ $u->pesanans_count }}</td>
                            <td class="acts-td">
                                <div class="fm-pelanggan-acts">
                                    @if($u->no_wa)<x-fp-icon-btn type="wa" :href="'https://wa.me/' . Fmt::normalisasiWa($u->no_wa)" :label="'Hubungi ' . $u->name . ' lewat WhatsApp'" :blank="true" />@endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="fp-empty" data-fp-empty hidden>
            <x-fp-i name="users" :size="34" />
            <b>Pelanggan tidak ditemukan</b>
            <span>Coba kata kunci lain.</span>
            <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
        </div>
        <nav data-fp-pager aria-label="Navigasi halaman"></nav>
    </div>
</div>
@endsection
