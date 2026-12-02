@extends('layouts.fitmeal')
@section('title', 'Laporan Keuangan')
@use('App\Support\Fmt')

@push('head')
<style>
  .fm-lap-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 4px;
    border-top: 1px solid var(--line);
  }
  .fm-lap-row:first-child {
    border-top: 0;
  }
  .fm-lap-title {
    font-weight: 800;
    color: #1E3322;
    font-size: 13.5px;
    word-break: break-word;
  }
  .fm-lap-sub {
    display: block;
    font-size: 12px;
    color: #526856;
    margin-top: 2px;
  }
  .fm-lap-amt {
    font-weight: 800;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .fm-lap-rekap {
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px dashed rgba(19, 98, 34, .2);
  }
  .fm-lap-rekap-title {
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: #526856;
    margin-bottom: 8px;
  }
  .fm-lap-rekap-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 6px 4px;
    font-size: 13px;
  }
</style>
@endpush

@section('content')
@include('partials.fp')
<div class="fp">
    <div class="fp-head fp-rise">
        <div>
            <h1 class="fp-title">Laporan Keuangan</h1>
        </div>
        <span class="fp-tag gold"><x-fp-i name="calendar" :size="14" /> {{ $judul }}</span>
    </div>

    <nav class="fp-chips fp-rise" style="margin-bottom:14px" aria-label="Periode">
        @foreach(['harian' => 'Per Hari', 'mingguan' => 'Per Minggu', 'bulanan' => 'Per Bulan', 'tahunan' => 'Per Tahun'] as $k => $label)
            <a href="{{ route('admin.laporan', ['periode' => $k]) }}" class="fp-chip {{ $periode === $k ? 'on' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>

    <form method="GET" class="row fp-rise" style="margin-bottom:18px">
        <input type="hidden" name="periode" value="{{ $periode }}">
        @if($periode === 'harian' || $periode === 'mingguan')
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="fp-in" style="width:auto" aria-label="Tanggal">
        @elseif($periode === 'bulanan')
            <input type="month" name="bulan" value="{{ $bulan }}" class="fp-in" style="width:auto" aria-label="Bulan">
        @else
            <input type="number" name="tahun" value="{{ $tahun }}" min="2000" max="2100" class="fp-in" style="width:130px" aria-label="Tahun">
        @endif
        <button type="submit" class="fp-btn g sm">Tampilkan</button>
        @if($periode === 'mingguan')
            <span class="xs muted">Pilih tanggal mana pun di minggu target (Senin sampai Minggu).</span>
        @endif
    </form>

    <div class="stack">
        <section class="fp-stats">
            <div class="fp-stat fp-rise" style="--i:0">
                <span class="fp-stat-ic"><x-fp-i name="wallet" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Pemasukan diterima</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($totalMasuk) }}</div>
                </div>
            </div>
            <div class="fp-stat red fp-rise" style="--i:1">
                <span class="fp-stat-ic"><x-fp-i name="receipt" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Pengeluaran</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($totalKeluar) }}</div>
                </div>
            </div>
            <div class="fp-stat {{ $kas < 0 ? 'red' : '' }} fp-rise" style="--i:2">
                <span class="fp-stat-ic"><x-fp-i name="chart" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Arus kas bersih</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($kas) }}</div>
                </div>
            </div>
            <div class="fp-stat gold fp-rise" style="--i:3">
                <span class="fp-stat-ic"><x-fp-i name="tag" :size="22" /></span>
                <div>
                    <div class="fp-stat-l">Total diskon</div>
                    <div class="fp-stat-v num">{{ Fmt::rp($totalDiskon) }}</div>
                </div>
            </div>
        </section>

        @if(($periode === 'bulanan' || $periode === 'tahunan') && $margin !== null)
            <div class="fp-note fp-rise">
                Margin bersih periode ini: <b class="num">{{ number_format($margin, 1, ',', '.') }}%</b> (arus kas bersih dibagi pemasukan lunas).
            </div>
        @endif

        <section class="fp-card fp-rise">
            <h2 class="fp-card-title"><x-fp-i name="chart" :size="20" /> Perbandingan arus kas</h2>
            @include('partials.fp-chart', ['id' => 'grafik', 'labels' => $labels, 'a' => $serieMasuk, 'b' => $serieKeluar, 'namaA' => 'Pemasukan', 'namaB' => 'Pengeluaran'])
        </section>

        <div class="fp-layout even">
            <section data-fp-scope data-per-page="8" class="fp-card">
                <h2 class="fp-card-title"><x-fp-i name="wallet" :size="20" /> Pemasukan ({{ $masuk->count() }})</h2>
                @include('partials.fp-toolbar', ['placeholder' => 'Cari pemasukan...'])
                <div data-fp-items>
                    @foreach($masuk as $p)
                        <div class="fm-lap-row" data-fp-item data-no-detail>
                            <div>
                                <div class="fm-lap-title">{{ $p->pesanan->kode_pesanan ?? '-' }} · {{ $p->pesanan->user->name ?? '-' }}</div>
                                <span class="fm-lap-sub">{{ $p->paid_at?->format('d/m/Y H:i') }} · {{ $p->metode_label }}</span>
                            </div>
                            <div class="fm-lap-amt num" style="color:var(--g)">{{ Fmt::rp($p->nominal) }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="fp-empty" data-fp-empty hidden>
                    <b>Tidak ada pemasukan</b>
                    <span>pada periode atau pencarian ini.</span>
                    <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
                </div>
                <nav data-fp-pager aria-label="Navigasi halaman"></nav>
            </section>

            <section data-fp-scope data-per-page="8" class="fp-card">
                <h2 class="fp-card-title"><x-fp-i name="receipt" :size="20" /> Pengeluaran ({{ $keluar->count() }})</h2>
                @include('partials.fp-toolbar', ['placeholder' => 'Cari pengeluaran...'])
                <div data-fp-items>
                    @foreach($keluar as $k)
                        <div class="fm-lap-row" data-fp-item data-no-detail>
                            <div>
                                <div class="fm-lap-title">{{ $k->nama_biaya }}</div>
                                <span class="fm-lap-sub">{{ Fmt::tgl($k->tanggal, 'd/m/Y') }} · {{ $k->kategori->nama ?? '-' }}</span>
                            </div>
                            <div class="fm-lap-amt num" style="color:#B91C1C">{{ Fmt::rp($k->nominal) }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="fp-empty" data-fp-empty hidden>
                    <b>Tidak ada pengeluaran</b>
                    <span>pada periode atau pencarian ini.</span>
                    <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
                </div>
                <nav data-fp-pager aria-label="Navigasi halaman"></nav>

                @if($perKategori->isNotEmpty())
                    <div class="fm-lap-rekap">
                        <div class="fm-lap-rekap-title">Rekap per kategori biaya</div>
                        @foreach($perKategori as $nama => $jml)
                            <div class="fm-lap-rekap-row">
                                <span style="font-weight:700;color:#1E3322">{{ $nama }}</span>
                                <span class="num" style="font-weight:800;color:#1E3322">{{ Fmt::rp($jml) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
