@extends('layouts.fitmeal')
@section('title', 'Dashboard')
@use('App\Support\Fmt')

@push('head')
<style>
  .fm-dash-wrap {
    display: grid;
    gap: 18px;
  }
  .fm-dash-alert-card {
    background: #FFFDF8;
    border: 1.5px solid rgba(200, 100, 20, .28);
    border-radius: 18px;
    padding: 16px 18px;
    box-shadow: 0 10px 24px -18px rgba(7, 38, 13, .16);
  }
  .fm-dash-alert-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }
  .fm-dash-alert-title {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
    color: #9A4D0B;
  }
  .fm-dash-alert-sub {
    margin: 2px 0 0;
    font-size: 12.5px;
    color: #526856;
  }
  .fm-dash-quick-list {
    display: grid;
    gap: 8px;
  }
  .fm-dash-quick-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 10px 13px;
    border-radius: 12px;
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, .12);
  }
  .fm-dash-confirm-acts {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .fm-dash-confirm-acts form {
    margin: 0;
  }
  .fm-dash-orders {
    display: grid;
    gap: 10px;
  }
  .fm-dash-order-card {
    display: block;
    text-decoration: none;
    color: inherit;
    padding: 13px 16px;
    border-radius: 15px;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .14);
    transition: border-color .16s ease, transform .16s ease, box-shadow .16s ease;
  }
  .fm-dash-order-card:hover {
    border-color: #136222;
    transform: translateY(-1px);
    box-shadow: 0 10px 22px -18px rgba(7, 38, 13, .28);
  }
  .fm-dash-order-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .fm-dash-order-mid {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 7px;
    font-size: 13px;
  }
  /* Sembunyikan tombol detail mata yang mungkin disuntikkan otomatis di dashboard */
  .fm-dash-orders [data-fp-detail],
  .fm-dash-orders .fp-iconbtn.is-detail,
  .fm-dash-orders .fp-dfloat {
    display: none !important;
  }
</style>
@endpush

@section('content')
@include('partials.fp')
<div class="fp">
    <div class="fp-head fp-rise">
        <div>
            <h1 class="fp-title">Dashboard</h1>
            <p class="fp-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('admin.produksi') }}" class="fp-btn line sm">
            <x-fp-i name="chef" :size="17" /> Lembar kerja dapur
        </a>
    </div>

    <div class="fm-dash-wrap">
        @if($siapDiantar->isNotEmpty())
            <section class="fp-alert fp-rise" role="alert">
                <span class="fp-alert-ic"><x-fp-i name="truck" :size="22" /></span>
                <div class="grow">
                    <b style="font-size:16px">{{ $siapDiantar->count() }} pesanan Siap Diantar dari Dapur</b>
                    <div class="fp-alert-list">
                        @foreach($siapDiantar->take(6) as $j)
                            <div class="fp-alert-item">
                                <div>
                                    <b class="mono">{{ $j->pesanan->kode_pesanan }}</b>
                                    <span class="sm">· {{ $j->pesanan->user->name }} · hari ke-{{ $j->hari_ke }}</span>
                                </div>
                                <form method="POST" action="{{ route('admin.jadwal.kabari', $j) }}" target="_blank" data-confirm="Kabari {{ $j->pesanan->user->name }} lewat WhatsApp?" data-confirm-text="Status berubah menjadi Sedang Diantar dan WhatsApp terbuka." data-confirm-ok="Ya, buka WhatsApp">
                                    @csrf
                                    <button type="submit" class="fp-btn wa sm">
                                        <x-fp-i name="whatsapp" :size="16" /> Kabari
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($perluKonfirmasi->isNotEmpty())
            <section class="fm-dash-alert-card fp-rise" role="alert">
                <div class="fm-dash-alert-top">
                    <div>
                        <h2 class="fm-dash-alert-title">{{ $perluKonfirmasi->count() }} pesanan baru perlu dikonfirmasi</h2>
                        <p class="fm-dash-alert-sub">Konfirmasi agar masuk antrean Dapur tepat waktu.</p>
                    </div>
                    <div class="fm-dash-confirm-acts">
                        @foreach($perluKonfirmasi->take(3) as $p)
                            <form method="POST" action="{{ route('admin.pesanan.konfirmasi', $p) }}" data-confirm="Konfirmasi {{ $p->kode_pesanan }}?" data-confirm-ok="Ya, konfirmasi">
                                @csrf
                                <button type="submit" class="fp-btn g sm">
                                    <x-fp-i name="check" :size="16" /> {{ $p->kode_pesanan }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="fp-stats" aria-label="Statistik utama">
            <div class="fp-stat gold fp-rise" style="--i:0">
                <span class="fp-stat-ic"><x-fp-i name="bell" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Perlu konfirmasi</div>
                    <div class="fp-stat-v num">{{ $perluKonfirmasi->count() }}</div>
                </div>
            </div>
            <div class="fp-stat gold fp-rise" style="--i:1">
                <span class="fp-stat-ic"><x-fp-i name="truck" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Siap diantar</div>
                    <div class="fp-stat-v num">{{ $siapDiantar->count() }}</div>
                </div>
            </div>
            <div class="fp-stat fp-rise" style="--i:2">
                <span class="fp-stat-ic"><x-fp-i name="flame" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Dimasak hari ini</div>
                    <div class="fp-stat-v num">{{ $totalHariIni - $masakHariIni }}/{{ $totalHariIni }}</div>
                </div>
            </div>
            <div class="fp-stat fp-rise" style="--i:3">
                <span class="fp-stat-ic"><x-fp-i name="package" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Pesanan berjalan</div>
                    <div class="fp-stat-v num">{{ $pesananAktif }}</div>
                </div>
            </div>
            <div class="fp-stat fp-rise" style="--i:4">
                <span class="fp-stat-ic"><x-fp-i name="users" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Pelanggan</div>
                    <div class="fp-stat-v num">{{ $pelanggan }}</div>
                </div>
            </div>
            <div class="fp-stat fp-rise" style="--i:5">
                <span class="fp-stat-ic"><x-fp-i name="wallet" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Dibayar hari ini</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($bayarHariIni) }}</div>
                </div>
            </div>
            <div class="fp-stat fp-rise" style="--i:6">
                <span class="fp-stat-ic"><x-fp-i name="chart" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Pemasukan bulan ini</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($masukBulan) }}</div>
                </div>
            </div>
            <div class="fp-stat {{ $kasBulan < 0 ? 'red' : '' }} fp-rise" style="--i:7">
                <span class="fp-stat-ic"><x-fp-i name="receipt" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Arus kas bersih</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($kasBulan) }}</div>
                </div>
            </div>
        </section>

        <section class="fp-card fp-rise">
            <h2 class="fp-card-title"><x-fp-i name="chart" :size="20" /> Arus kas 6 bulan terakhir</h2>
            @include('partials.fp-chart', ['id' => 'grafikDash', 'labels' => $labels, 'a' => $serieMasuk, 'b' => $serieKeluar, 'namaA' => 'Pemasukan', 'namaB' => 'Pengeluaran', 'tinggi' => 260])
        </section>

        <section data-fp-scope data-per-page="6" class="fp-card fp-rise">
            <div class="fp-head" style="margin-bottom:12px">
                <h2 class="fp-card-title" style="margin:0"><x-fp-i name="inbox" :size="20" /> Pesanan terbaru</h2>
                <a href="{{ route('admin.pesanan.index') }}" class="sm b" style="color:var(--g)">Lihat semua</a>
            </div>
            @include('partials.fp-toolbar', ['placeholder' => 'Cari kode atau pelanggan...'])

            <div class="fm-dash-orders" data-fp-items>
                @foreach($terbaru as $p)
                    <a href="{{ route('admin.pesanan.show', $p) }}" class="fm-dash-order-card" data-fp-item data-no-detail data-search="{{ $p->kode_pesanan }} {{ $p->user->name }} {{ $p->status_label }}">
                        <div class="fm-dash-order-top">
                            <b class="mono" style="color:#07260D">{{ $p->kode_pesanan }}</b>
                            <div class="row" style="gap:6px">
                                @include('partials.fp-badge', ['s' => $p->status_pesanan, 'label' => $p->status_label])
                                @if($p->sudahLunas())<span class="fp-b done">Lunas</span>@endif
                            </div>
                        </div>
                        <div class="fm-dash-order-mid">
                            <span class="muted" style="font-weight:600">{{ $p->user->name }}</span>
                            <b class="num" style="color:#136222">{{ Fmt::rp($p->total_harga) }}</b>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="fp-empty" data-fp-empty hidden>
                <x-fp-i name="inbox" :size="30" />
                <b>Pesanan tidak ditemukan</b>
            </div>
            <nav data-fp-pager aria-label="Navigasi halaman"></nav>
        </section>
    </div>
</div>
@endsection
