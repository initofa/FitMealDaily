@extends('layouts.fitmeal')
@section('title', 'Kelola Pesanan')
@use('App\Support\Fmt')

@push('head')
<style>
  .fm-pesanan-table th,
  .fm-pesanan-table td,
  .fm-pesanan-table th.r,
  .fm-pesanan-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  .fm-pesanan-status {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: wrap;
  }
  .fm-pesanan-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
  }
  @media (max-width: 768px) {
    .fm-pesanan-table th,
    .fm-pesanan-table td,
    .fm-pesanan-table th.r,
    .fm-pesanan-table td.r {
      text-align: left !important;
    }
    .fm-pesanan-status,
    .fm-pesanan-acts {
      justify-content: flex-start !important;
    }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
<div class="fp">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">Pesanan</h1></div>
        <span class="fp-tag gold">{{ $totalOrders }} pesanan</span>
    </div>

    <div data-fp-scope data-per-page="10">
        @php
            $chips = [];
            foreach ($tab as $kode => $label) { $chips[] = ['label' => $label, 'value' => $kode, 'n' => $kode === '' ? $totalOrders : ($jumlah[$kode] ?? 0)]; }
        @endphp
        @include('partials.fp-toolbar', ['placeholder' => 'Cari kode pesanan, pelanggan, atau paket...', 'chips' => $chips, 'perPage' => true])

        <div class="fp-tablewrap fp-rise">
            <table class="fp-table fm-pesanan-table">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Paket</th><th>Mulai</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody data-fp-items>
                    @foreach($pesanans as $p)
                        @php $d = $p->details->first(); $wa = $p->user->no_wa ? 'https://wa.me/' . Fmt::normalisasiWa($p->user->no_wa) . '?text=' . rawurlencode('Halo ' . $p->user->name . ', terkait pesanan ' . $p->kode_pesanan . ' di ' . config('fitmeal.nama') . '.') : null; @endphp
                        <tr data-fp-item data-f="{{ $p->status_pesanan }}">
                            <td data-label="Kode"><b class="mono">{{ $p->kode_pesanan }}</b></td>
                            <td data-label="Pelanggan">{{ $p->user->name ?? 'Pelanggan' }}</td>
                            <td data-label="Paket">{{ $d->nama_item ?? $p->labelPaket() }}</td>
                            <td data-label="Mulai" class="num">{{ $p->tanggal_mulai ? Fmt::tgl($p->tanggal_mulai, 'd M Y') : '-' }}</td>
                            <td data-label="Total" class="num b">{{ Fmt::rp($p->total_harga) }}</td>
                            <td data-label="Status">
                                <div class="fm-pesanan-status">
                                    @include('partials.fp-badge', ['s' => $p->status_pesanan, 'label' => $p->status_label])
                                    @if($p->sudahLunas())<span class="fp-b done">Lunas</span>@endif
                                </div>
                            </td>
                            <td class="acts-td">
                                <div class="fm-pesanan-acts">
                                    @if($wa)<x-fp-icon-btn type="wa" :href="$wa" :label="'Chat ' . $p->user->name . ' lewat WhatsApp'" :blank="true" />@endif
                                    @if($p->sudahLunas())<x-fp-icon-btn type="print" :href="route('struk.show', $p)" :label="'Cetak struk ' . $p->kode_pesanan" :blank="true" />@endif
                                    <x-fp-icon-btn type="view" :href="route('admin.pesanan.show', $p)" :label="'Detail ' . $p->kode_pesanan" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="fp-empty" data-fp-empty hidden>
            <x-fp-i name="inbox" :size="34" />
            <b>Pesanan tidak ditemukan</b>
            <span>Ubah kata kunci atau filter status.</span>
            <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset filter</button>
        </div>
        <nav data-fp-pager aria-label="Navigasi halaman"></nav>
    </div>
</div>
@endsection
