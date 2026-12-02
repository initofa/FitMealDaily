@extends('layouts.fitmeal')
@section('title', 'Produksi Harian')
@use('App\Support\Fmt')
@section('content')
@include('partials.fp')
<div class="fp">
    <div class="fp-head fp-rise fp-noprint">
        <div><h1 class="fp-title">Lembar Kerja Dapur</h1></div>
        <form method="GET" class="row">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="fp-in" style="width:auto" aria-label="Tanggal masak">
            <button class="fp-btn g sm">Tampilkan</button>
            <button type="button" class="fp-btn line sm" data-print-rekap><x-fp-i name="printer" :size="16" /> Cetak rekap</button>
        </form>
    </div>

    <div class="fp-rekap-area stack">
        <section class="fp-hero fp-rise" style="margin:0">
            <h1 style="font-size:22px">Jadwal masak: {{ Fmt::tgl($tanggal, 'l, d F Y') }}</h1>
            <p><b class="num">{{ $jadwal->count() }}</b> porsi · <b class="num">{{ count($rekapPaket) }}</b> jenis paket</p>
        </section>

        <div class="fp-layout even">
            <section class="fp-card fp-rise">
                <h2 class="fp-card-title"><x-fp-i name="package" :size="20" /> Rekap per paket</h2>
                @forelse($rekapPaket as $nama => $jml)
                    <div class="fp-kv"><dt style="color:var(--ink);font-weight:600">{{ $nama }}</dt><dd><span class="fp-tag gold num">{{ $jml }} porsi</span></dd></div>
                @empty<p class="sm muted">Belum ada paket yang dijadwalkan.</p>@endforelse
            </section>
            <section class="fp-card fp-rise">
                <h2 class="fp-card-title"><x-fp-i name="utensils" :size="20" /> Rekap kustomisasi</h2>
                @forelse($rekapOpsi as $nama => $jml)
                    <div class="fp-kv"><dt style="color:var(--ink);font-weight:600">{{ $nama }}</dt><dd><span class="fp-tag num">{{ $jml }}×</span></dd></div>
                @empty<p class="sm muted">Tidak ada kustomisasi khusus untuk tanggal ini.</p>@endforelse
            </section>
        </div>

        <section data-fp-scope data-per-page="8">
            <h2 class="fp-card-title"><x-fp-i name="list" :size="20" /> Rincian kotak makanan dan alamat</h2>
            <div class="fp-noprint">@include('partials.fp-toolbar', ['placeholder' => 'Cari kode, pelanggan, paket, atau kustomisasi...', 'perPage' => true, 'default' => 10])</div>
            <div class="stack-s stack" data-fp-items>
                @foreach($jadwal as $j)
                    @php $p = $j->pesanan; $d = $p->details->first(); @endphp
                    <article class="fp-card tight" data-fp-item style="break-inside:avoid" data-search="{{ $p->kode_pesanan }} {{ $p->user->name }} {{ $d->nama_item ?? '' }} {{ $d ? $d->kustomisasi->map(fn ($k) => $k->kelompok.' '.$k->nama)->implode(' ') : '' }}">
                        <div class="row between">
                            <div class="row"><b class="mono">{{ $p->kode_pesanan }}</b><span>{{ $p->user->name }}</span><span class="fp-tag gold">Hari ke-{{ $j->hari_ke }}</span></div>
                            @include('partials.fp-badge', ['s' => $j->status, 'label' => $j->status_label])
                        </div>
                        <div class="b" style="color:var(--g);margin-top:6px">{{ $d->nama_item ?? 'Paket Katering' }}</div>
                        @if($d && $d->kustomisasi->isNotEmpty())<div class="fp-mod" style="margin-top:6px">{{ $d->kustomisasi->map(fn ($k) => $k->kelompok . ': ' . $k->nama)->implode(' · ') }}</div>@endif
                        @if($p->catatan)<div class="fp-note" style="margin-top:6px">Catatan: {{ $p->catatan }}</div>@endif
                        <div class="sm muted" style="margin-top:6px"><x-fp-i name="pin" :size="14" /> {{ $p->alamat_pengiriman }}</div>
                    </article>
                @endforeach
            </div>
            <div class="fp-empty" data-fp-empty @if($jadwal->isNotEmpty()) hidden @endif>
                <x-fp-i name="chef" :size="32" />
                <b>Tidak ada porsi</b>
                <span>Belum ada pesanan terkonfirmasi untuk tanggal ini atau pencarian ini.</span>
                <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
            </div>
            <nav data-fp-pager class="fp-noprint" aria-label="Navigasi halaman"></nav>
        </section>
    </div>
</div>
@endsection
