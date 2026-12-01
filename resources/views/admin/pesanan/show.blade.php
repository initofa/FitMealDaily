@extends('layouts.fitmeal')
@section('title', $pesanan->kode_pesanan)
@use('App\Support\Fmt')

@push('head')
<style>
  .fm-od-wrap {
    display: grid;
    gap: 18px;
  }
  .fm-od-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(19, 98, 34, .12);
  }
  .fm-od-code {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: #07260D;
    line-height: 1.2;
  }
  .fm-od-pkg {
    margin: 4px 0 0;
    font-size: 13.5px;
    font-weight: 600;
    color: #526856;
  }
  .fm-od-dl {
    margin: 14px 0 0;
  }
  .fm-od-dl .fp-kv {
    padding: 9px 0;
    border-bottom: 1px dashed rgba(19, 98, 34, .12);
  }
  .fm-od-dl .fp-kv:last-child {
    border-bottom: 0;
    padding-bottom: 0;
  }
  .fm-od-item {
    padding: 11px 13px;
    border-radius: 13px;
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, .13);
    margin-bottom: 10px;
  }
  .fm-od-item-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
    font-weight: 800;
    color: #1E3322;
    font-size: 13.5px;
  }
  .fm-od-item-meta {
    margin-top: 5px;
    font-size: 12px;
    color: #526856;
    line-height: 1.45;
  }
  .fm-od-item-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 7px;
  }
  .fm-od-chip {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .2);
    color: #136222;
    font-size: 11.5px;
    font-weight: 700;
  }
  .fm-od-pay-row {
    padding: 10px 12px;
    border-radius: 12px;
    background: #FCFDFC;
    border: 1px solid rgba(19, 98, 34, .12);
    margin-bottom: 8px;
  }
  .fm-od-pay-row:last-child {
    margin-bottom: 0;
  }
  .fm-od-quick-acts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
  }
  .fm-od-quick-acts > :only-child {
    grid-column: 1 / -1;
  }
  @media (max-width: 480px) {
    .fm-od-quick-acts {
      grid-template-columns: 1fr;
    }
  }
  .fm-od-day-acts {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-top: 8px;
  }
  .fm-od-day-acts form {
    margin: 0;
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $langkah = [
        'menunggu_pembayaran' => 'Bayar',
        'menunggu_konfirmasi' => 'Konfirmasi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
    ];
    $urut = array_keys($langkah);
    $posisi = array_search($pesanan->status_pesanan, $urut, true);
    $wa = $pesanan->user->no_wa ? 'https://wa.me/' . Fmt::normalisasiWa($pesanan->user->no_wa) : null;
@endphp

<div class="fp">
    <a href="{{ route('admin.pesanan.index') }}" class="fp-crumb">
        <x-fp-i name="back" :size="16" /> Semua pesanan
    </a>

    <div class="fp-layout two fm-od-wrap">
        <div class="stack">
            <section class="fp-card fp-rise">
                <div class="fm-od-header">
                    <div>
                        <h1 class="fm-od-code mono">{{ $pesanan->kode_pesanan }}</h1>
                        <p class="fm-od-pkg">{{ $pesanan->labelPaket() }}</p>
                    </div>
                    @include('partials.fp-badge', ['s' => $pesanan->status_pesanan, 'label' => $pesanan->status_label])
                </div>

                @if($pesanan->status_pesanan !== 'dibatalkan')
                    <ol class="fp-steps" style="margin-top:16px">
                        @foreach($langkah as $kode => $label)
                            @php $idx = array_search($kode, $urut, true); @endphp
                            <li class="{{ $posisi !== false && $idx <= $posisi ? 'on' : '' }} {{ $idx === $posisi ? 'now' : '' }}">
                                <i></i>{{ $label }}
                            </li>
                        @endforeach
                    </ol>
                @endif

                <dl class="fm-od-dl">
                    <div class="fp-kv">
                        <dt>Pelanggan</dt>
                        <dd>
                            {{ $pesanan->user->name }}
                            @if($pesanan->user->no_wa)
                                <br><span class="xs muted num">{{ $pesanan->user->no_wa }}</span>
                            @endif
                        </dd>
                    </div>
                    <div class="fp-kv">
                        <dt>Alamat</dt>
                        <dd class="muted" style="font-weight:600">{{ $pesanan->alamat_pengiriman }}</dd>
                    </div>
                    @if($pesanan->linkPeta())
                        <div class="fp-kv">
                            <dt>Titik antar</dt>
                            <dd>
                                <a href="{{ $pesanan->linkPeta() }}" target="_blank" rel="noopener" style="color:var(--g);font-weight:700">
                                    Buka pin di peta{{ $pesanan->jarak_km ? ' · ' . number_format($pesanan->jarak_km, 1, ',', '.') . ' km' : '' }}
                                </a>
                            </dd>
                        </div>
                    @endif
                    <div class="fp-kv">
                        <dt>Jadwal mulai</dt>
                        <dd class="num">{{ Fmt::tgl($pesanan->tanggal_mulai) }} ({{ $pesanan->durasi_hari }} hari)</dd>
                    </div>
                    @if($pesanan->catatan)
                        <div class="fp-kv">
                            <dt>Catatan</dt>
                            <dd class="muted" style="font-weight:600">{{ $pesanan->catatan }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="fp-card fp-rise">
                <h2 class="fp-card-title"><x-fp-i name="receipt" :size="20" /> Rincian dan kustomisasi</h2>

                @foreach($pesanan->details as $d)
                    <div class="fm-od-item">
                        <div class="fm-od-item-top">
                            <span>{{ $d->nama_item }} · {{ $d->qty }} hari</span>
                            <span class="num">{{ Fmt::rp($d->subtotal) }}</span>
                        </div>
                        @if($d->isi_menu)
                            <div class="fm-od-item-meta">Menu: {{ $d->isi_menu }}</div>
                        @endif
                        @if($d->kustomisasi->isNotEmpty())
                            <div class="fm-od-item-tags">
                                @foreach($d->kustomisasi as $k)
                                    <span class="fm-od-chip">{{ $k->kelompok }}: {{ $k->nama }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <hr class="fp-hr">

                <div class="fp-kv">
                    <dt>Subtotal</dt>
                    <dd class="num">{{ Fmt::rp($pesanan->subtotal) }}</dd>
                </div>
                <div class="fp-kv">
                    <dt>
                        Ongkir{{ $pesanan->jarak_km ? ' (' . number_format($pesanan->jarak_km, 1, ',', '.') . ' km' . ($pesanan->biaya_ongkir > 0 && $pesanan->durasi_hari > 1 && config('fitmeal.ongkir_per_hari') ? ' × ' . $pesanan->durasi_hari . ' hari' : '') . ')' : '' }}
                    </dt>
                    <dd class="num">{{ $pesanan->biaya_ongkir > 0 ? Fmt::rp($pesanan->biaya_ongkir) : 'Gratis' }}</dd>
                </div>
                @if($pesanan->nominal_diskon > 0)
                    <div class="fp-kv">
                        <dt>Diskon{{ $pesanan->diskon ? ' (' . $pesanan->diskon->nama_promo . ')' : '' }}</dt>
                        <dd class="num" style="color:#C86414">- {{ Fmt::rp($pesanan->nominal_diskon) }}</dd>
                    </div>
                @endif
                <div class="fp-kv total">
                    <dt>Total akhir (lunas 100%)</dt>
                    <dd class="num">{{ Fmt::rp($pesanan->total_harga) }}</dd>
                </div>
                <div class="fp-kv">
                    <dt>Dibayar</dt>
                    <dd class="num">{{ Fmt::rp($pesanan->total_dibayar) }}</dd>
                </div>
            </section>

            <section class="fp-card fp-rise">
                <h2 class="fp-card-title"><x-fp-i name="wallet" :size="20" /> Transaksi pembayaran</h2>
                @forelse($pesanan->pembayarans->sortByDesc('id') as $b)
                    <div class="fm-od-pay-row">
                        <div class="fp-kv" style="padding:0;border:0">
                            <dt>
                                Lunas 100%, {{ $b->metode_label }}
                                <br><span class="xs mono muted" style="overflow-wrap:anywhere">{{ $b->midtrans_order_id }}, {{ $b->status }}</span>
                            </dt>
                            <dd class="num" style="color:var(--g)">{{ Fmt::rp($b->nominal) }}</dd>
                        </div>
                    </div>
                @empty
                    <p class="sm muted" style="margin:0">Belum ada transaksi.</p>
                @endforelse
            </section>
        </div>

        <div class="stack">
            @if($pesanan->status_pesanan === 'menunggu_konfirmasi')
                <form method="POST" action="{{ route('admin.pesanan.konfirmasi', $pesanan) }}" class="fp-alert" data-confirm="Konfirmasi pesanan ini?" data-confirm-text="Pesanan akan masuk antrean Dapur sesuai tanggal makan." data-confirm-ok="Ya, konfirmasi">
                    @csrf
                    <span class="fp-alert-ic"><x-fp-i name="bell" :size="22" /></span>
                    <div class="grow">
                        <b>Pesanan baru sudah dibayar</b>
                        <p class="sm">Periksa data, lalu konfirmasi agar Dapur mulai memasak.</p>
                        <button type="submit" class="fp-btn g block" style="margin-top:12px">Konfirmasi pesanan</button>
                    </div>
                </form>
            @endif

            @if($pesanan->status_pesanan === 'diproses' && $pesanan->dikonfirmasi_pada)
                <section class="fp-card tight fp-rise">
                    <div class="sm muted">Dikonfirmasi {{ $pesanan->dikonfirmasi_pada->format('d/m/Y H:i') }}</div>
                    <a href="{{ $pesanan->waKonfirmasiLink() }}" target="_blank" rel="noopener" class="fp-btn wa sm block" style="margin-top:10px">
                        <x-fp-i name="whatsapp" :size="17" /> Beri tahu pelanggan: dikonfirmasi
                    </a>
                </section>
            @endif

            @if($pesanan->jadwal->isNotEmpty())
                <section class="fp-card fp-rise">
                    <h2 class="fp-card-title"><x-fp-i name="calendar" :size="20" /> Jadwal harian</h2>
                    <div data-fp-scope data-per-page="7">
                        <div data-fp-items>
                            @foreach($pesanan->jadwal as $j)
                                <div class="fp-day {{ $j->hari_ini ? 'today' : '' }}" data-fp-item data-no-detail>
                                    <div>
                                        <div class="tg">
                                            Hari ke-{{ $j->hari_ke }}, {{ Fmt::tgl($j->tanggal, 'D, d M') }}
                                            @if($j->hari_ini) <span class="fm-od-chip" style="margin-left:4px">Hari ini</span> @endif
                                        </div>
                                        <div style="margin-top:5px">
                                            @include('partials.fp-badge', ['s' => $j->status, 'label' => $j->status_label])
                                        </div>
                                        @if($j->siap_pada)
                                            <div class="xs muted" style="margin-top:4px">Selesai masak {{ $j->siap_pada->format('d/m H:i') }}</div>
                                        @endif
                                        @if(in_array($j->status, ['siap_diantar', 'diantar'], true))
                                            <div class="fm-od-day-acts">
                                                <form method="POST" action="{{ route('admin.jadwal.kabari', $j) }}" target="_blank" data-confirm="Kabari pelanggan lewat WhatsApp?" data-confirm-text="WhatsApp terbuka dengan pesan siap kirim." data-confirm-ok="Ya, buka WhatsApp">
                                                    @csrf
                                                    <button type="submit" class="fp-btn wa sm">
                                                        <x-fp-i name="whatsapp" :size="16" /> {{ $j->status === 'diantar' ? 'Kirim ulang' : 'Kabari' }}
                                                    </button>
                                                </form>
                                                @if($j->status === 'diantar')
                                                    <form method="POST" action="{{ route('admin.jadwal.terima', $j) }}" data-confirm="Tandai hari ini sudah diterima pelanggan?" data-confirm-ok="Ya, diterima">
                                                        @csrf
                                                        <button type="submit" class="fp-btn g sm">Tandai diterima</button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <nav data-fp-pager aria-label="Navigasi halaman jadwal"></nav>
                    </div>
                </section>
            @endif

            @if($wa || $pesanan->sudahLunas())
                <div class="fm-od-quick-acts">
                    @if($wa)
                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="fp-btn wa">
                            <x-fp-i name="whatsapp" :size="17" /> Chat pelanggan
                        </a>
                    @endif
                    @if($pesanan->sudahLunas())
                        <a href="{{ route('struk.show', $pesanan) }}" target="_blank" class="fp-btn line">
                            <x-fp-i name="printer" :size="17" /> Cetak struk
                        </a>
                    @endif
                </div>
            @endif

            @if(in_array($pesanan->status_pesanan, ['menunggu_pembayaran', 'menunggu_konfirmasi'], true))
                <form method="POST" action="{{ route('admin.pesanan.batalkan', $pesanan) }}" data-confirm="Batalkan pesanan ini?" data-confirm-text="{{ $pesanan->sudahLunas() ? 'Pesanan sudah dibayar. Refund dilakukan manual lewat dashboard Midtrans.' : 'Pesanan belum dibayar.' }}" data-confirm-ok="Ya, batalkan">
                    @csrf
                    <button type="submit" class="fp-btn danger block">Batalkan pesanan</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
