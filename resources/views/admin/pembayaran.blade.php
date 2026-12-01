@extends('layouts.fitmeal')
@section('title', 'Pembayaran')
@use('App\Support\Fmt')

@push('head')
<style>
  .fm-bayar-table th,
  .fm-bayar-table td,
  .fm-bayar-table th.r,
  .fm-bayar-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  .fm-bayar-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
  }
  /* Sisakan hanya tombol/ikon mata paling kanan di kolom Aksi */
  .fm-bayar-acts > :not(:last-child) {
    display: none !important;
  }
  .fm-bayar-acts .fp-iconbtn:not(:last-child) {
    display: none !important;
  }
  @media (max-width: 768px) {
    .fm-bayar-table th,
    .fm-bayar-table td,
    .fm-bayar-table th.r,
    .fm-bayar-table td.r {
      text-align: left !important;
    }
    .fm-bayar-acts {
      justify-content: flex-start !important;
    }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $st = ['' => 'Semua', 'berhasil' => 'Lunas', 'pending' => 'Pending', 'gagal' => 'Gagal', 'expire' => 'Kadaluarsa'];
    $chips = [];
    foreach ($st as $v => $l) { $chips[] = ['label' => $l, 'value' => $v, 'n' => $v === '' ? $items->count() : $items->where('status', $v)->count()]; }
@endphp
<div class="fp">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">Riwayat Pembayaran</h1></div>
        <span class="fp-tag gold">{{ $items->count() }} transaksi</span>
    </div>

    <div data-fp-scope data-per-page="10">
        @include('partials.fp-toolbar', ['placeholder' => 'Cari order ID, kode pesanan, atau pelanggan...', 'chips' => $chips, 'perPage' => true])

        <div class="fp-tablewrap fp-rise">
            <table class="fp-table fm-bayar-table">
                <thead><tr><th>Order ID</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Dibayar</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody data-fp-items>
                    @foreach($items as $b)
                        <tr data-fp-item data-f="{{ $b->status }}">
                            <td data-label="Order ID" class="mono xs">{{ $b->midtrans_order_id ?? ('PAY-'.$b->id) }}</td>
                            <td data-label="Pesanan"><b class="mono">{{ $b->pesanan->kode_pesanan ?? '-' }}</b></td>
                            <td data-label="Pelanggan">{{ $b->pesanan->user->name ?? 'Pelanggan' }}</td>
                            <td data-label="Metode">{{ $b->metode_label ?? 'Midtrans' }}</td>
                            <td data-label="Dibayar" class="num">{{ $b->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td data-label="Nominal" class="num b">{{ Fmt::rp($b->nominal) }}</td>
                            <td data-label="Status">@include('partials.fp-badge', ['s' => $b->status, 'label' => $b->status === 'berhasil' ? 'Lunas' : ucfirst($b->status)])</td>
                            <td class="acts-td">
                                <div class="fm-bayar-acts">
                                    @if($b->pesanan_id)<x-fp-icon-btn type="view" :href="route('admin.pesanan.show', $b->pesanan_id)" label="Lihat detail pesanan" />@endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="fp-empty" data-fp-empty hidden><x-fp-i name="wallet" :size="34" /><b>Transaksi tidak ditemukan</b><span>Transaksi dari Midtrans otomatis tercatat di sini.</span></div>
        <nav data-fp-pager aria-label="Navigasi halaman"></nav>
    </div>
</div>
@endsection
