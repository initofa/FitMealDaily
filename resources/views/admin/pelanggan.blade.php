@extends('layouts.fitmeal')
@section('title', 'Pelanggan')
@use('App\Support\Fmt')

@push('head')
<style>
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
</style>
@endpush

@section('content')
@include('partials.fp')
<div class="fp">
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
