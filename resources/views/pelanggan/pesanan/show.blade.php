@extends('layouts.fitmeal')
@section('title', $pesanan->kode_pesanan)
@use('App\Support\Fmt')

@push('head')
<style>
  /* ============================================================
     Background transparan — samakan dengan Katalog, Keranjang,
     Detail Paket, Checkout & Antrean Dapur.
     ============================================================ */
  :has(> .psd-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  .psd-wrap {
    max-width: 780px;
    margin: 0 auto;
    padding: 20px 16px 60px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    background: transparent !important;
    animation: psdFade 0.28s ease both;
  }

  .psd-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 16px;
    padding: 8px 14px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1.5px solid rgba(19, 98, 34, 0.15);
    color: #136222;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: all 0.18s ease;
  }
  .psd-back:hover {
    background: #136222;
    color: #FFFFFF;
  }

  .psd-card {
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, 0.12);
    border-radius: 24px;
    box-shadow: 0 12px 30px rgba(19, 98, 34, 0.06);
    overflow: hidden;
    margin-bottom: 20px;
  }

  .psd-head {
    padding: 24px;
    background: #F4F9F5;
    border-bottom: 1px dashed rgba(19, 98, 34, 0.2);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    flex-wrap: wrap;
  }
  .psd-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 23px;
    font-weight: 800;
    color: #136222;
    margin: 0 0 5px;
  }
  .psd-paket {
    font-size: 14.5px;
    font-weight: 600;
    color: #4b5b51;
    margin: 0;
  }
  .psd-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    background: #FFF8E7;
    color: #B45309;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 800;
    border: 1px solid rgba(247, 189, 83, 0.6);
  }

  .psd-body {
    padding: 24px;
  }
  @media (max-width: 600px) {
    .psd-body { padding: 18px; }
  }

  .psd-steps {
    display: flex;
    justify-content: space-between;
    margin-bottom: 28px;
    position: relative;
    padding: 0;
    list-style: none;
  }
  .psd-steps::before {
    content: '';
    position: absolute;
    top: 14px;
    left: 0;
    right: 0;
    height: 2px;
    background: #e5ece7;
    z-index: 1;
  }
  .psd-step {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex: 1;
  }
  .psd-step i {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #d5dfd8;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
  }
  .psd-step span {
    font-size: 12px;
    font-weight: 600;
    color: #8a988f;
    text-align: center;
  }
  .psd-step.on i {
    background: #136222;
    border-color: #136222;
  }
  .psd-step.on i::after {
    content: '';
    width: 10px;
    height: 10px;
    background: #fff;
    border-radius: 50%;
  }
  .psd-step.on span { color: #136222; }
  .psd-step.now i { box-shadow: 0 0 0 4px rgba(19, 98, 34, 0.16); }
  .psd-step.now span { color: #136222; font-weight: 800; }

  .psd-title {
    font-size: 15.5px;
    font-weight: 800;
    color: #1E3322;
    margin: 0 0 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .psd-title svg { color: #136222; }

  .psd-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    padding: 9px 0;
    font-size: 14px;
    color: #2d3a32;
  }
  .psd-row dt { flex: 1; margin: 0; }
  .psd-row dd { margin: 0; font-weight: 700; white-space: nowrap; color: #1E3322; }
  .psd-row .sub {
    font-size: 12.5px;
    color: #6b7a71;
    margin-top: 3px;
    display: block;
    font-weight: 500;
  }

  .psd-hr {
    border: 0;
    border-top: 1px dashed rgba(19, 98, 34, 0.18);
    margin: 14px 0;
  }

  .psd-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 18px;
    background: #EDF6EE;
    border-radius: 14px;
    margin-top: 14px;
    color: #136222;
  }
  .psd-total dt { font-size: 15px; font-weight: 800; margin: 0; }
  .psd-total dd { font-size: 20px; font-weight: 800; margin: 0; }

  .psd-info-box {
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, 0.12);
    border-radius: 14px;
    padding: 16px;
    margin-top: 18px;
    font-size: 13.5px;
    color: #4b5b51;
    line-height: 1.6;
  }
  .psd-info-box b { color: #1E3322; }

  .psd-day {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 13px 16px;
    border: 1px solid rgba(19, 98, 34, 0.12);
    border-radius: 14px;
    margin-bottom: 10px;
    background: #ffffff;
  }
  .psd-day.today {
    border-color: #5EA361;
    background: #F4F9F5;
  }
  .psd-day-tgl { font-size: 13.5px; font-weight: 700; color: #1E3322; }
  .psd-day-tgl span { font-size: 12px; color: #136222; font-weight: 800; display: block; margin-top: 2px; }

  .psd-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 24px;
  }
  .psd-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 20px;
    border-radius: 14px;
    font-size: 14.5px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: 0;
    transition: all 0.18s ease;
    width: 100%;
  }
  .psd-btn.g { background: #136222; color: #ffffff; }
  .psd-btn.g:hover { background: #07260D; transform: translateY(-1px); }
  .psd-btn.line { background: #ffffff; color: #136222; border: 1.5px solid rgba(19, 98, 34, 0.22); }
  .psd-btn.line:hover { background: #EDF6EE; border-color: #136222; }
  .psd-btn.danger { background: #ffffff; color: #dc2626; border: 1.5px solid #fecaca; }
  .psd-btn.danger:hover { background: #fef2f2; border-color: #dc2626; }

  .psd-notice {
    background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, 0.55);
    color: #92400E;
    padding: 13px 16px;
    border-radius: 14px;
    font-size: 13.5px;
    line-height: 1.5;
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
  }
  .psd-notice svg { flex-shrink: 0; margin-top: 2px; }

  .psd-mini-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: #f3f4f6;
    color: #4b5563;
  }
  .psd-mini-badge.on { background: #dcfce7; color: #136222; }

  @keyframes psdFade {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
  $langkah = ['menunggu_pembayaran' => 'Bayar', 'menunggu_konfirmasi' => 'Konfirmasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];
  $urut = array_keys($langkah);
  $posisi = array_search($pesanan->status_pesanan, $urut);
  $bisaBayar = $pesanan->status_pesanan === 'menunggu_pembayaran' && $pesanan->status_pembayaran === 'belum_bayar';
@endphp

<div class="psd-wrap">
  <a href="{{ route('pesanan.index') }}" class="psd-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
    Riwayat Pesanan
  </a>

  <div class="psd-card">
    <div class="psd-head">
      <div>
        <h1 class="psd-code">{{ $pesanan->kode_pesanan }}</h1>
        <p class="psd-paket">{{ $pesanan->labelPaket() }}</p>
      </div>
      <div>
        <span class="psd-status">{{ $pesanan->status_label }}</span>
      </div>
    </div>

    <div class="psd-body">
      @if($pesanan->status_pesanan !== 'dibatalkan')
        <ol class="psd-steps">
          @foreach($langkah as $kode => $label)
            @php $idx = array_search($kode, $urut); @endphp
            <li class="psd-step {{ $posisi !== false && $idx <= $posisi ? 'on' : '' }} {{ $idx === $posisi ? 'now' : '' }}">
              <i></i><span>{{ $label }}</span>
            </li>
          @endforeach
        </ol>
      @endif

      @if($pesanan->status_pesanan === 'menunggu_konfirmasi')
        <div class="psd-notice">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <div>Pembayaran diterima. Pesanan menunggu konfirmasi admin sebelum masuk jadwal dapur.</div>
        </div>
      @elseif($pesanan->status_pesanan === 'diproses')
        <div class="psd-notice">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
          <div>Pesanan dikonfirmasi. Dapur memasak tiap hari sesuai jadwal dan Anda akan dikabari lewat WhatsApp saat siap diantar.</div>
        </div>
      @endif

      <section>
        <h2 class="psd-title">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          Rincian Pesanan
        </h2>

        @foreach($pesanan->details as $d)
          <div class="psd-row">
            <dt>
              {{ $d->nama_item }}
              <span class="sub">{{ $d->labelJumlah($pesanan->durasi_hari) }}@if($d->kalori_satuan) · {{ number_format($d->kalori_satuan, 0, ',', '.') }} kkal/porsi @endif</span>
            </dt>
            <dd>{{ Fmt::rp($d->hargaDasar() * $d->pengali($pesanan->durasi_hari)) }}</dd>
          </div>
          @foreach($d->kustomisasi as $k)
            <div class="psd-row" style="padding-top:0; padding-bottom:6px; font-size:12.5px; color:#6b7a71;">
              <dt>↳ {{ $k->kelompok }}: {{ $k->nama }}</dt>
              <dd style="font-weight:500; color:#8a988f;">{{ $k->tambahan_harga > 0 ? '+'.Fmt::rp($k->tambahan_harga * $d->pengali($pesanan->durasi_hari)) : '' }}</dd>
            </div>
          @endforeach
        @endforeach

        <hr class="psd-hr">

        <div class="psd-row">
          <dt>Subtotal</dt>
          <dd>{{ Fmt::rp($pesanan->subtotal) }}</dd>
        </div>
        <div class="psd-row">
          <dt>Ongkir
            @if($pesanan->jarak_km)
              <span class="sub">({{ number_format($pesanan->jarak_km, 1, ',', '.') }} km{{ $pesanan->biaya_ongkir > 0 && $pesanan->durasi_hari > 1 && config('fitmeal.ongkir_per_hari') ? ' × '.$pesanan->durasi_hari.' hari' : '' }})</span>
            @endif
          </dt>
          <dd>{{ $pesanan->biaya_ongkir > 0 ? Fmt::rp($pesanan->biaya_ongkir) : 'Gratis' }}</dd>
        </div>
        @if($pesanan->nominal_diskon > 0)
          <div class="psd-row" style="color:#059669;">
            <dt>Diskon{{ $pesanan->diskon ? ' ('.$pesanan->diskon->nama_promo.')' : '' }}</dt>
            <dd>- {{ Fmt::rp($pesanan->nominal_diskon) }}</dd>
          </div>
        @endif

        <div class="psd-total">
          <dt>{{ $pesanan->sudahLunas() ? 'Total Dibayar' : 'Total Bayar' }}</dt>
          <dd>{{ Fmt::rp($pesanan->total_harga) }}</dd>
        </div>
      </section>

      <div class="psd-info-box">
        <div style="margin-bottom:8px"><b>Mulai:</b> {{ Fmt::tgl($pesanan->tanggal_mulai) }}, {{ $pesanan->durasi_hari }} hari</div>
        <div style="margin-bottom:8px"><b>Alamat:</b> {{ $pesanan->alamat_pengiriman }}</div>
        @if($pesanan->catatan)
          <div><b>Catatan:</b> {{ $pesanan->catatan }}</div>
        @endif
      </div>

      @if($pesanan->jadwal->isNotEmpty() && in_array($pesanan->status_pesanan, ['menunggu_konfirmasi', 'diproses', 'selesai'], true))
        <section style="margin-top:28px;">
          <h2 class="psd-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Jadwal Harian
          </h2>

          <div data-fp-scope data-per-page="7">
            <div data-fp-items>
              @foreach($pesanan->jadwal as $j)
                <div class="psd-day {{ $j->hari_ini ? 'today' : '' }}" data-fp-item data-no-detail>
                  <div>
                    <div class="psd-day-tgl">
                      Hari ke-{{ $j->hari_ke }}, {{ Fmt::tgl($j->tanggal, 'l, d M') }}
                      @if($j->hari_ini) <span>(Hari Ini)</span> @endif
                    </div>
                    <div style="margin-top:6px;">
                      <span class="psd-mini-badge {{ $j->status === 'selesai' || $j->status === 'diantar' ? 'on' : '' }}">{{ $j->status_label }}</span>
                    </div>
                  </div>
                  @if($j->status === 'diantar')
                    <form method="POST" action="{{ route('jadwal.terima', $j) }}" data-confirm="Pesanan hari ini sudah Anda terima?" data-confirm-ok="Ya, sudah">
                      @csrf
                      <button class="psd-btn g" style="padding:8px 14px; font-size:12.5px; width:auto;">Diterima</button>
                    </form>
                  @endif
                </div>
              @endforeach
            </div>
            <nav data-fp-pager aria-label="Navigasi halaman jadwal" style="margin-top:16px;"></nav>
          </div>
        </section>
      @endif

      @if($pesanan->pembayarans->isNotEmpty())
        <section style="margin-top:28px;">
          <h2 class="psd-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            Riwayat Pembayaran
          </h2>
          @foreach($pesanan->pembayarans->sortByDesc('id') as $b)
            <div class="psd-row" style="border-bottom:1px solid #f0f0f0;">
              <dt>
                <b>{{ $b->metode_label }}</b>
                <span class="sub">{{ $b->status }}{{ $b->paid_at ? ', '.$b->paid_at->format('d/m/Y H:i') : '' }}</span>
              </dt>
              <dd style="color:#136222;">{{ Fmt::rp($b->nominal) }}</dd>
            </div>
          @endforeach
        </section>
      @endif

      <div class="psd-actions">
        @if($bisaBayar)
          <button id="btn-bayar" type="button" class="psd-btn g">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            Bayar Lunas {{ Fmt::rp($pesanan->nominalBayar()) }}
          </button>
        @endif

        @if($pesanan->sudahLunas())
          <a href="{{ route('struk.show', $pesanan) }}" target="_blank" class="psd-btn line">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Lihat atau Cetak Struk
          </a>
        @endif

        @if($bisaBayar)
          <form method="POST" action="{{ route('pesanan.batal', $pesanan) }}" data-confirm="Batalkan pesanan ini?">
            @csrf
            <button class="psd-btn danger">Batalkan Pesanan</button>
          </form>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@if($pesanan->status_pesanan === 'menunggu_pembayaran' && $pesanan->status_pembayaran === 'belum_bayar')
<script src="{{ $snapUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
  (function () {
    var csrf = document.querySelector('meta[name=csrf-token]').content;
    var tombol = document.getElementById('btn-bayar');

    function sinkronLalu(url) {
      return fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
        .catch(function () {})
        .then(function () { location.reload(); });
    }

    async function bayar() {
      if (tombol) tombol.disabled = true;
      try {
        var r = await fetch(@json(route('pesanan.token', $pesanan)), {
          method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        });
        var d = await r.json();
        if (!r.ok) {
          window.FitMealSwal.alert({ title: 'Pembayaran belum bisa dimulai', text: d.message || 'Coba lagi beberapa saat.', icon: 'error' });
          if (tombol) tombol.disabled = false;
          return;
        }
        window.snap.pay(d.snap_token, {
          onSuccess: function () { sinkronLalu(d.sinkron_url); },
          onPending: function () { sinkronLalu(d.sinkron_url); },
          onError:   function () { window.FitMealSwal.alert({ title: 'Pembayaran gagal', text: 'Silakan coba metode pembayaran lain.', icon: 'error' }).then(function () { sinkronLalu(d.sinkron_url); }); },
          onClose:   function () { if (tombol) tombol.disabled = false; }
        });
      } catch (e) {
        window.FitMealSwal.alert({ title: 'Koneksi bermasalah', text: 'Periksa internet Anda lalu coba lagi.', icon: 'error' });
        if (tombol) tombol.disabled = false;
      }
    }

    if (tombol) tombol.addEventListener('click', bayar);
    @if(session('auto_bayar') && $pesanan->status_pembayaran === 'belum_bayar')
      window.addEventListener('load', bayar);
    @endif
  })();
</script>
@endif
@endpush