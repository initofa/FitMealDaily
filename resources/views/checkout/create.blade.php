@extends('layouts.fitmeal')
@section('title', 'Checkout - ' . $paket->nama)
@section('nofooter', '1')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
  .co-wrap, .co-wrap *, .co-wrap *::before, .co-wrap *::after { box-sizing: border-box; }
  .co-wrap {
    --g: #136222; --g-mid: #166F27; --g-deep: #07260D; --sage: #5EA361; --gold: #F7BD53; --gold-h: #E5A536;
    --cream: #FBF4E4; --ink: #1E3322; --muted: #526856; --line: rgba(19, 98, 34, .14);
    position: relative; z-index: 1; width: 100%; max-width: 780px; margin: 0 auto; padding: 20px 16px 56px;
    font-family: 'Plus Jakarta Sans', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: var(--ink);
  }
  .co-rise { animation: coRise .42s cubic-bezier(.22, 1, .36, 1) backwards; animation-delay: calc(var(--i, 0) * 60ms); }
  @keyframes coRise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }

  .co-back { display: inline-flex; align-items: center; gap: 7px; padding: 8px 15px; border-radius: 999px; background: #fff; border: 1.5px solid var(--line);
    margin-bottom: 16px; color: var(--g); text-decoration: none; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .2s, color .2s, transform .2s; }
  .co-back:hover { background: var(--g); border-color: var(--g); color: #fff; transform: translateX(-3px); }

  /* Stepper 2 Halaman: 1. Kustomisasi Menu | 2. Alamat */
  .co-stepper { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px; }
  .co-step-tab { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 14px; border-radius: 16px;
    border: 1.5px solid var(--line); background: #fff; color: var(--muted); font-size: 13.5px; font-weight: 700; cursor: pointer; transition: all .18s ease; }
  .co-step-tab.is-active { background: var(--g); border-color: var(--g); color: #fff; box-shadow: 0 8px 18px rgba(19, 98, 34, .2); }
  .co-step-num { width: 22px; height: 22px; border-radius: 50%; background: rgba(19, 98, 34, .12); color: var(--g); font-size: 12px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; }
  .co-step-tab.is-active .co-step-num { background: var(--gold); color: var(--g-deep); }
  .co-step-pane[hidden] { display: none !important; }

  /* Hero */
  .co-hero { position: relative; overflow: hidden; border-radius: 26px; padding: 24px 26px; margin-bottom: 18px; color: #fff;
    background: linear-gradient(135deg, var(--g) 0%, var(--g-mid) 55%, var(--g-deep) 150%); box-shadow: 0 16px 36px rgba(7, 38, 13, .2);
    display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; }
  .co-hero::after { content: ""; position: absolute; right: -50px; top: -60px; width: 220px; height: 220px; border-radius: 50%;
    background: radial-gradient(circle, rgba(247, 189, 83, .4), transparent 68%); pointer-events: none; }
  .co-hero h1 { margin: 0 0 6px; font-size: clamp(21px, 3vw, 26px); font-weight: 800; letter-spacing: -.02em; }
  .co-hero p { margin: 0; font-size: 13.5px; font-weight: 600; color: rgba(255, 255, 255, .85); }
  .co-hero-badge { position: relative; z-index: 1; padding: 7px 15px; border-radius: 999px; background: var(--gold); color: var(--g-deep); font-size: 12.5px; font-weight: 800; box-shadow: 0 8px 18px rgba(247, 189, 83, .4); }

  .co-card { background: #FFFDF8; border: 1px solid var(--line); border-radius: 24px; box-shadow: 0 10px 28px rgba(19, 98, 34, .06); margin-bottom: 18px; overflow: hidden; }
  .co-body { padding: 22px 24px; }
  @media (max-width: 600px) { .co-body { padding: 18px; } .co-hero { padding: 20px 18px; border-radius: 22px; } }

  .co-sec-title { display: flex; align-items: center; gap: 11px; font-size: 16px; font-weight: 800; color: var(--ink); margin: 0 0 18px; padding-bottom: 14px; border-bottom: 1px dashed var(--line); }
  .co-sec-title i { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; flex: none; border-radius: 50%;
    background: linear-gradient(135deg, var(--g-mid), var(--g)); color: #fff; font-style: normal; font-size: 13px; font-weight: 800; box-shadow: 0 6px 14px rgba(19, 98, 34, .28); }

  .co-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  @media (max-width: 600px) { .co-grid { grid-template-columns: 1fr; } }
  .co-field { margin-bottom: 16px; }
  .co-field:last-child { margin-bottom: 0; }
  .co-field label { display: block; font-size: 13.5px; font-weight: 700; color: var(--ink); margin-bottom: 7px; }
  .co-field .hint, .hint { font-weight: 500; color: #6b7a71; font-size: 12px; }
  .co-in { width: 100%; padding: 12px 15px; min-height: 46px; border-radius: 14px; border: 1.5px solid rgba(19, 98, 34, .2); background: #fff; font-size: 14px; color: var(--ink);
    outline: none; transition: border-color .2s, box-shadow .2s; font-family: inherit; }
  .co-in:focus { border-color: var(--sage); box-shadow: 0 0 0 4px rgba(94, 163, 97, .24); }
  .co-in.err { border-color: #B91C1C; }
  textarea.co-in { resize: vertical; min-height: 88px; line-height: 1.5; }

  /* Pilihan kustomisasi */
  .co-opts { display: flex; flex-wrap: wrap; gap: 10px; }
  .co-opt { position: relative; cursor: pointer; }
  .co-opt input { position: absolute; opacity: 0; pointer-events: none; }
  .co-opt-inner { display: inline-flex; align-items: center; gap: 4px; min-height: 44px; padding: 10px 18px; border-radius: 999px; border: 1.5px solid rgba(19, 98, 34, .18); background: #fff;
    font-size: 13.5px; font-weight: 700; color: #3d4f43; transition: background .2s, color .2s, border-color .2s, transform .2s, box-shadow .2s; }
  .co-opt:hover .co-opt-inner { border-color: var(--sage); transform: translateY(-1px); }
  .co-opt input:checked + .co-opt-inner { background: var(--g); border-color: var(--g); color: #fff; box-shadow: 0 8px 18px rgba(19, 98, 34, .26); }
  .co-opt input:checked + .co-opt-inner em { color: var(--gold) !important; }
  .co-opt input:focus-visible + .co-opt-inner { outline: 3px solid var(--gold); outline-offset: 2px; }

  /* Alamat terverifikasi */
  .co-address-locked { background: rgba(94, 163, 97, .12); border: 1.5px dashed rgba(19, 98, 34, .35); border-radius: 16px; padding: 16px; }
  .co-address-locked .label { font-size: 12px; font-weight: 800; color: var(--g); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; }
  .co-address-locked .text { font-size: 14px; line-height: 1.55; margin-bottom: 10px; font-weight: 500; }
  .co-address-locked a { font-size: 13px; color: var(--g); font-weight: 700; text-decoration: underline; }

  .co-map-stage { position: relative; margin-top: 10px; border-radius: 18px; border: 1.5px solid var(--line); overflow: hidden; background: #EAEFE9; }
  .co-map { height: 270px; width: 100%; position: relative; z-index: 1; }
  .co-map-layers { position: absolute; top: 10px; right: 10px; z-index: 500; display: inline-flex; gap: 4px; padding: 4px; border-radius: 999px; background: rgba(255, 253, 248, .92); backdrop-filter: blur(8px); border: 1px solid rgba(19, 98, 34, .18); box-shadow: 0 6px 16px -6px rgba(7, 38, 13, .28); }
  .co-layer-btn { border: 0; background: transparent; color: var(--ink); font-family: inherit; font-size: 11.5px; font-weight: 700; padding: 5px 11px; border-radius: 999px; cursor: pointer; transition: all .18s ease; }
  .co-layer-btn:hover { background: rgba(19, 98, 34, .08); color: var(--g); }
  .co-layer-btn.is-active { background: var(--g); color: #fff; }

  .co-ongkir-box { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 14px; }
  @media (max-width: 540px) { .co-ongkir-box { grid-template-columns: 1fr; } }
  .co-ongkir-box > div { display: flex; flex-direction: column; gap: 3px; padding: 13px 14px; border-radius: 16px; background: var(--cream); border: 1px solid var(--line); text-align: center; }
  .co-ongkir-box small { font-size: 11px; color: #6b7a71; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; }
  .co-ongkir-box b { font-size: 16px; font-weight: 800; color: var(--ink); }
  .co-ongkir-box .free { background: rgba(94, 163, 97, .16); border-color: rgba(19, 98, 34, .3); }
  .co-ongkir-box .free b { color: var(--g); }
  .co-note { font-size: 12.5px; color: #6b7a71; margin-top: 10px; line-height: 1.5; }

  /* Ringkasan */
  .co-summary { background: linear-gradient(180deg, var(--cream), #FFFDF8); border: 1px solid var(--line); border-radius: 20px; padding: 6px 20px 18px; }
  .co-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; padding: 13px 0; border-bottom: 1px dashed var(--line); }
  .co-row[hidden] { display: none; }
  .co-row .nm { font-size: 14.5px; font-weight: 700; color: var(--ink); }
  .co-row .calc { display: block; margin-top: 3px; font-size: 12.5px; font-weight: 600; color: var(--muted); font-variant-numeric: tabular-nums; }
  .co-row .calc b { color: var(--g); }
  .co-row .amt { font-size: 15px; font-weight: 800; text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
  .co-row .amt.disc { color: #C86414; }
  .co-row .amt.free { color: var(--g); }
  .co-total { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding-top: 16px; }
  .co-total .nm { font-size: 15px; font-weight: 800; }
  .co-total .nm small { display: block; font-size: 12px; font-weight: 600; color: var(--muted); }
  .co-total .amt { font-size: 26px; font-weight: 800; color: var(--g); font-variant-numeric: tabular-nums; letter-spacing: -.01em; }

  /* Tombol Aksi di Alur Halaman */
  .co-actions { display: flex; justify-content: flex-end; gap: 12px; flex-wrap: wrap; margin-top: 16px; }
  .co-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 48px; padding: 0 26px;
    background: #136222 !important; background-image: linear-gradient(180deg, #166F27, #136222) !important; color: #FFFFFF !important;
    border-radius: 14px; font-size: 14.5px; font-weight: 800; border: 0; cursor: pointer; white-space: nowrap;
    box-shadow: 0 8px 20px rgba(19, 98, 34, .28); transition: transform .2s, box-shadow .2s, filter .2s; font-family: inherit;
    text-decoration: none;
  }
  .co-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(19, 98, 34, .36); filter: brightness(1.06); color: #FFFFFF !important; }
  .co-btn.soft { min-height: 36px; padding: 0 14px; font-size: 12.5px; background: #EDF6EE !important; background-image: none !important; color: #136222 !important; border: 1px solid rgba(19, 98, 34, .25); box-shadow: none; }
  @media (max-width: 480px) { .co-actions .co-btn { width: 100%; } }
  @media (prefers-reduced-motion: reduce) { .co-rise { animation: none; } .co-opt-inner, .co-btn, .co-back { transition: none; } }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
  $rp = fn ($n) => \App\Support\Fmt::rp($n);
  $punyaTitik = auth()->user()->punyaTitikAlamat();
@endphp

<div class="co-wrap">
  <a href="{{ route('katalog.show', $paket) }}" class="co-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
    Kembali ke paket
  </a>

  <div class="co-stepper" role="tablist" aria-label="Halaman checkout">
    <button type="button" class="co-step-tab is-active" id="tabStep1" data-step="1">
      <span class="co-step-num">1</span> Kustomisasi Menu
    </button>
    <button type="button" class="co-step-tab" id="tabStep2" data-step="2">
      <span class="co-step-num">2</span> Alamat &amp; Bayar
    </button>
  </div>

  <form method="POST" action="{{ route('checkout.store', $paket) }}" id="checkoutForm">
    @csrf

    <div class="co-hero co-rise">
      <div>
        <h1>Pesan {{ $paket->nama }}</h1>
        <p class="num">{{ $rp($paket->harga_per_hari) }} per hari &middot; bayar lunas 100%</p>
      </div>
      <span class="co-hero-badge" id="stepBadge">Halaman 1/2: Menu</span>
    </div>

    @if($errors->any())
      <div class="co-rise" style="background:#fef2f2;color:#b91c1c;padding:15px 18px;border-radius:16px;margin-bottom:18px;border:1px solid #fecaca;font-size:13.5px;">
        @foreach($errors->all() as $e)<div>&bull; {{ $e }}</div>@endforeach
      </div>
    @endif

    {{-- HALAMAN 1: JADWAL & KUSTOMISASI MENU --}}
    <div class="co-step-pane" id="stepPane1">
      <div class="co-card co-rise" style="--i:1">
        <div class="co-body">
          <h2 class="co-sec-title"><i>1</i> Jadwal pengiriman</h2>
          <div class="co-grid">
            <div class="co-field">
              <label for="durasi">Jumlah hari</label>
              <div style="position:relative;">
                <input id="durasi" class="co-in" type="number" name="durasi_hari" min="1" max="60" value="{{ old('durasi_hari', $paket->durasi_default) }}" required style="padding-right:58px;">
                <span style="position:absolute;right:15px;top:50%;transform:translateY(-50%);font-size:13px;font-weight:700;color:#6b7a71;">hari</span>
              </div>
            </div>
            <div class="co-field">
              <label for="tanggal_mulai">Mulai tanggal</label>
              <input id="tanggal_mulai" class="co-in" type="date" name="tanggal_mulai" min="{{ today()->addDay()->toDateString() }}" value="{{ old('tanggal_mulai', today()->addDay()->toDateString()) }}" required>
            </div>
          </div>
        </div>
      </div>

      @if($opsi->isNotEmpty())
        <div class="co-card co-rise" style="--i:2">
          <div class="co-body">
            <h2 class="co-sec-title"><i>2</i> Kustomisasi menu</h2>
            <p style="margin:-8px 0 18px;font-size:13.5px;color:#6b7a71;">Pilih satu per kelompok, atau biarkan standar.</p>
            <div style="display:flex;flex-direction:column;gap:20px;">
              @foreach($opsi as $kelompok => $daftar)
                <div>
                  <div style="font-size:14px;font-weight:800;color:#1E3322;margin-bottom:10px;">{{ $kelompok }}</div>
                  <div class="co-opts">
                    <label class="co-opt">
                      <input type="radio" name="opsi[{{ $kelompok }}]" value="" data-harga="0" @checked(! old("opsi.$kelompok"))>
                      <span class="co-opt-inner">Standar</span>
                    </label>
                    @foreach($daftar as $o)
                      <label class="co-opt">
                        <input type="radio" name="opsi[{{ $kelompok }}]" value="{{ $o->id }}" data-harga="{{ (float) $o->tambahan_harga }}" @checked((string) old("opsi.$kelompok") === (string) $o->id)>
                        <span class="co-opt-inner">
                          {{ $o->nama }}
                          @if($o->tambahan_harga > 0)<em style="font-style:normal;font-size:12px;color:#C86414;margin-left:4px;">+{{ number_format($o->tambahan_harga, 0, ',', '.') }}</em>@endif
                        </span>
                      </label>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endif

      <div class="co-actions">
        <button type="button" class="co-btn" id="btnToStep2">
          <span>Lanjut ke Alamat</span>
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>
      </div>
    </div>

    {{-- HALAMAN 2: ALAMAT, ONGKIR, PROMO & RINGKASAN --}}
    <div class="co-step-pane" id="stepPane2" hidden>
      <div style="margin-bottom:12px;">
        <button type="button" class="co-back" id="btnToStep1">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          Kembali ke Kustomisasi Menu
        </button>
      </div>

      <div class="co-card co-rise" style="--i:1">
        <div class="co-body">
          <h2 class="co-sec-title"><i>1</i> Kontak &amp; Alamat</h2>

          <div class="co-field">
            <label for="no_wa">Nomor WhatsApp aktif <span class="hint">(awali dengan 62)</span></label>
            <input id="no_wa" class="co-in @error('no_wa') err @enderror" type="tel" inputmode="numeric" name="no_wa" value="{{ old('no_wa', auth()->user()->no_wa) }}" placeholder="6281234567890" required>
            @error('no_wa')<p style="color:#b91c1c;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
          </div>

          <div class="co-field">
            <label>Alamat Pengiriman</label>
            @if($punyaTitik)
              <div class="co-address-locked">
                <div class="label">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                  Alamat Terverifikasi
                </div>
                <div class="text">{{ auth()->user()->alamat }}</div>
                <a href="{{ route('akun.edit') }}">Ubah alamat di Profil</a>
                <input type="hidden" name="alamat_pengiriman" id="alamat_pengiriman" value="{{ auth()->user()->alamat }}">
              </div>
            @else
              <textarea id="alamat_pengiriman" class="co-in @error('alamat_pengiriman') err @enderror" name="alamat_pengiriman" rows="3" placeholder="Contoh: Jl. KH. Moh. Kholil No. 12, Kemayoran, Bangkalan" required>{{ old('alamat_pengiriman', auth()->user()->alamat) }}</textarea>
              @error('alamat_pengiriman')<p style="color:#b91c1c;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
              <p class="hint" style="margin-top:8px;">Tips: lengkapi titik lokasi di <a href="{{ route('akun.edit') }}" style="color:#136222;font-weight:700;text-decoration:underline">Profil</a> agar alamat lebih akurat dan ongkir otomatis muncul.</p>
            @endif
          </div>

          <div style="margin-top:18px;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
              <label style="margin:0;font-size:13.5px;font-weight:700;">Lokasi Pengantaran</label>
              @if(!$punyaTitik)<button type="button" class="co-btn soft" id="btnCek"><span>Tampilkan di Peta</span></button>@endif
            </div>
            <div class="co-map-stage">
              <div class="co-map-layers" role="group" aria-label="Mode tampilan peta">
                <button type="button" class="co-layer-btn is-active" data-co-layer="satelit">Satelit</button>
                <button type="button" class="co-layer-btn" data-co-layer="jalan">Peta Jalan</button>
              </div>
              <div id="map" class="co-map" role="img" aria-label="Peta lokasi pengantaran"></div>
            </div>

            <div class="co-ongkir-box" aria-live="polite">
              <div><small>Jarak dari Dapur</small><b id="o-jarak" class="num">-</b></div>
              <div id="o-box"><small>Ongkir / Pengiriman</small><b id="o-ongkir" class="num">-</b></div>
              <div><small>Aturan</small><b style="font-size:12px;line-height:1.4;">Gratis &le; {{ config('fitmeal.gratis_km', 5) }} km<br>Rp{{ number_format(config('fitmeal.tarif_per_km', 2000), 0, ',', '.') }}/km di atasnya</b></div>
            </div>
            <p id="pinNote" class="co-note">
              @if($punyaTitik) Menghitung ongkir berdasarkan titik profil... @else Ketik alamat lengkap, lokasi di peta dan ongkir muncul otomatis. @endif
            </p>
          </div>

          <div class="co-field" style="margin-top:18px;">
            <label for="catatan">Catatan diet &amp; untuk dapur <span class="hint">(opsional)</span></label>
            <input id="catatan" class="co-in" type="text" name="catatan" value="{{ old('catatan') }}" maxlength="500" placeholder="Contoh: alergi udang, tanpa sambal, titip satpam">
          </div>
        </div>
      </div>

      <div class="co-card co-rise" style="--i:2">
        <div class="co-body">
          <h2 class="co-sec-title"><i>2</i> Kode Promo</h2>
          <input id="kode" class="co-in" type="text" name="kode_promo" value="{{ old('kode_promo') }}" maxlength="50" autocomplete="off" placeholder="Masukkan kode promo (jika ada)" style="text-transform:uppercase">
          <p id="promo-info" class="co-note">Diskon otomatis yang aktif akan dipakai.</p>
          @error('kode_promo')<p style="color:#b91c1c;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
        </div>
      </div>

      <div class="co-card co-rise" style="--i:3">
        <div class="co-body">
          <h2 class="co-sec-title"><i>3</i> Ringkasan Pembayaran</h2>
          <div class="co-summary">
            <div class="co-row">
              <div>
                <span class="nm">Subtotal paket</span>
                <span class="calc" id="s-sub-calc">-</span>
              </div>
              <span class="amt" id="s-sub">-</span>
            </div>

            <div class="co-row">
              <div>
                <span class="nm">Ongkos kirim</span>
                <span class="calc" id="s-ongkir-calc">Isi alamat untuk menghitung</span>
              </div>
              <span class="amt" id="s-ongkir">-</span>
            </div>

            <div class="co-row" id="row-diskon" hidden>
              <div>
                <span class="nm">Diskon</span>
                <span class="calc" id="s-diskon-calc"></span>
              </div>
              <span class="amt disc" id="s-diskon">-</span>
            </div>

            <div class="co-total">
              <div class="nm">Total bayar lunas<small>Lunas 100%, tanpa DP atau COD</small></div>
              <span class="amt" id="s-total">-</span>
            </div>
          </div>

          <div class="co-actions">
            <button type="submit" class="co-btn" id="btnBayar">
              <span>Bayar Lunas Sekarang</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
  var base = {{ (float) $paket->harga_per_hari }};
  var promoUrl = @json(route('promo.cek'));
  var ongkirUrl = @json(route('ongkir.hitung'));
  var dapur = [{{ (float) config('fitmeal.dapur_lat', -7.2575) }}, {{ (float) config('fitmeal.dapur_lng', 112.7521) }}];
  var punyaTitik = @json($punyaTitik);
  var initialAlamat = document.getElementById('alamat_pengiriman').value.trim();

  var hargaHari = base, subtotal = 0, potongan = 0, perKirim = null, timer = null, reqId = 0, jarakKm = null, namaPromo = '', step = 1;
  var el = function (id) { return document.getElementById(id); };
  var hari = function () { return Math.max(1, parseInt(el('durasi').value) || 1); };
  var rp = function (n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); };

  function setStep(s) {
    step = s === 2 ? 2 : 1;
    el('stepPane1').hidden = step !== 1;
    el('stepPane2').hidden = step !== 2;
    el('tabStep1').classList.toggle('is-active', step === 1);
    el('tabStep2').classList.toggle('is-active', step === 2);
    el('stepBadge').textContent = step === 1 ? 'Halaman 1/2: Menu' : 'Halaman 2/2: Alamat & Bayar';
    window.scrollTo({ top: 0, behavior: 'smooth' });
    if (step === 2 && typeof map !== 'undefined') setTimeout(function () { map.invalidateSize(); }, 180);
  }

  el('tabStep1').addEventListener('click', function () { setStep(1); });
  el('tabStep2').addEventListener('click', function () { setStep(2); });
  el('btnToStep1').addEventListener('click', function () { setStep(1); });
  el('btnToStep2').addEventListener('click', function () { setStep(2); });

  function render() {
    var h = hari();
    var totalOngkir = perKirim === null ? 0 : perKirim * h;
    var total = Math.max(0, subtotal + totalOngkir - potongan);

    el('s-sub').textContent = rp(subtotal);
    el('s-sub-calc').innerHTML = rp(hargaHari) + ' × ' + h + ' hari';

    var oe = el('s-ongkir'), oc = el('s-ongkir-calc');
    oe.classList.remove('free');
    if (perKirim === null) {
      oe.textContent = '-'; oc.textContent = 'Isi alamat untuk menghitung';
    } else if (perKirim === 0) {
      oe.textContent = 'Gratis'; oe.classList.add('free');
      oc.textContent = (jarakKm !== null ? 'Jarak ' + jarakKm.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km · ' : '') + 'masuk area gratis ongkir';
    } else {
      oe.textContent = rp(totalOngkir);
      oc.innerHTML = rp(perKirim) + ' × ' + h + ' hari = <b>' + rp(totalOngkir) + '</b>' + (jarakKm !== null ? ' · ' + jarakKm.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km' : '');
    }

    el('row-diskon').hidden = potongan <= 0;
    el('s-diskon').textContent = '- ' + rp(potongan);
    el('s-diskon-calc').textContent = namaPromo;

    el('s-total').textContent = rp(total);
  }

  function hitungSubtotal() {
    var tambah = 0;
    document.querySelectorAll('input[type=radio][name^="opsi"]:checked').forEach(function (i) { tambah += parseFloat(i.dataset.harga || 0); });
    hargaHari = base + tambah;
    subtotal = hargaHari * hari();
  }

  function cekPromo() {
    fetch(promoUrl + '?subtotal=' + subtotal + '&kode=' + encodeURIComponent(el('kode').value.trim()), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        potongan = d.potongan || 0; namaPromo = d.nama || '';
        var i = el('promo-info');
        i.textContent = d.error ? d.error : (d.nama ? 'Promo dipakai: ' + d.nama : 'Tidak ada promo yang berlaku untuk pesanan ini.');
        i.style.color = d.error ? '#b91c1c' : (d.nama ? '#136222' : '#6b7a71');
        i.style.fontWeight = d.nama ? '700' : '400';
        render();
      }).catch(function () {});
  }

  function ubah() { hitungSubtotal(); render(); clearTimeout(timer); timer = setTimeout(cekPromo, 300); }
  el('checkoutForm').addEventListener('input', ubah);

  var map = L.map('map', { scrollWheelZoom: false, maxZoom: 21 }).setView(dapur, 13);
  var coGoogleHybrid = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&hl=id&x={x}&y={y}&z={z}', {
    subdomains: ['0', '1', '2', '3'], maxZoom: 21, maxNativeZoom: 20, attribution: 'Citra Satelit &copy; Google'
  });
  var coEsriHybrid = L.layerGroup([
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, attribution: '&copy; Esri, Maxar' }),
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, pane: 'overlayPane', opacity: .85 }),
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, pane: 'overlayPane', opacity: .9 })
  ]);
  var coOsmRoad = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 20, maxNativeZoom: 19, attribution: '&copy; OpenStreetMap' });
  var coSatelit = coGoogleHybrid, coMode = 'satelit', coErrs = 0;
  coGoogleHybrid.on('tileerror', function () {
    coErrs++;
    if (coErrs >= 4 && coSatelit === coGoogleHybrid) {
      if (map.hasLayer(coGoogleHybrid)) map.removeLayer(coGoogleHybrid);
      coSatelit = coEsriHybrid;
      if (coMode === 'satelit') coSatelit.addTo(map);
    }
  });
  coSatelit.addTo(map);
  document.querySelectorAll('[data-co-layer]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-co-layer');
      if (mode === coMode) return;
      coMode = mode;
      document.querySelectorAll('[data-co-layer]').forEach(function (b) { b.classList.toggle('is-active', b.getAttribute('data-co-layer') === mode); });
      if (mode === 'jalan') { if (map.hasLayer(coSatelit)) map.removeLayer(coSatelit); coOsmRoad.addTo(map); }
      else { if (map.hasLayer(coOsmRoad)) map.removeLayer(coOsmRoad); coSatelit.addTo(map); }
    });
  });
  L.circleMarker(dapur, { radius: 9, color: '#136222', fillColor: '#F7BD53', fillOpacity: 1, weight: 3 }).addTo(map).bindTooltip('Dapur FitMeal');
  L.circle(dapur, { radius: {{ (float) config('fitmeal.gratis_km', 5) * 1000 }}, color: '#5EA361', weight: 1.5, fillColor: '#5EA361', fillOpacity: .12, interactive: false }).addTo(map);

  var pin = null, lastKey = '';
  function hapusPin() { if (pin) { map.removeLayer(pin); pin = null; } }
  function setPin(lat, lng) {
    hapusPin();
    pin = L.marker([lat, lng], { draggable: false, interactive: false }).addTo(map);
    map.fitBounds([dapur, [lat, lng]], { padding: [36, 36], maxZoom: 16 });
  }
  function kosong(teks, err) {
    hapusPin(); perKirim = null; jarakKm = null; lastKey = '';
    el('o-jarak').textContent = '-'; el('o-ongkir').textContent = '-'; el('o-box').classList.remove('free');
    var n = el('pinNote'); n.style.color = err ? '#b91c1c' : '#6b7a71'; n.textContent = teks;
    render();
  }

  function cari() {
    var a = el('alamat_pengiriman').value.trim(), note = el('pinNote');
    if (a.length < 10) { kosong('Ketik alamat lengkap, lokasi di peta dan ongkir muncul otomatis.', false); return; }
    if (a === lastKey && perKirim !== null) return;
    lastKey = a;
    var id = ++reqId;
    note.style.color = '#6b7a71'; note.style.fontWeight = '400'; note.textContent = 'Menghitung jarak & ongkir...';

    fetch(ongkirUrl + '?alamat=' + encodeURIComponent(a), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (x) {
        if (id !== reqId) return;
        if (!x.ok) { kosong((x.d && (x.d.error || (x.d.errors && x.d.errors.alamat && x.d.errors.alamat[0]))) || 'Alamat belum ditemukan di peta. Tulis lebih lengkap.', true); return; }
        var d = x.d;
        perKirim = d.ongkir; jarakKm = d.jarak_km;
        el('o-jarak').textContent = d.jarak_km.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km';
        el('o-ongkir').textContent = d.ongkir === 0 ? 'Gratis' : rp(d.ongkir);
        el('o-box').classList.toggle('free', d.ongkir === 0);
        setPin(d.lat, d.lng);
        note.style.color = '#136222'; note.style.fontWeight = '600';
        note.textContent = (d.dari_profil ? 'Memakai titik tersimpan di profil Anda. ' : 'Lokasi terbaca: ' + String(d.nama || '').substring(0, 100) + '. ') + 'Ongkir dihitung ulang oleh server saat bayar.';
        render();
      })
      .catch(function () { if (id === reqId) kosong('Gagal mencari lokasi. Coba lagi sebentar.', true); });
  }

  if (!punyaTitik) {
    el('alamat_pengiriman').addEventListener('blur', cari);
    el('btnCek').addEventListener('click', cari);
  }

  el('checkoutForm').addEventListener('submit', function (e) {
    if (el('alamat_pengiriman').value.trim() !== lastKey || perKirim === null) {
      e.preventDefault();
      setStep(2);
      cari();
      if (perKirim === null) el('pinNote').style.color = '#b91c1c';
      el('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
      if (window.FitMealSwal) {
        window.FitMealSwal.alert({
          title: 'Lokasi Pengantaran Belum Siap',
          text: 'Pastikan alamat sudah terbaca di peta dan ongkos kirim berhasil dihitung sebelum melanjutkan pembayaran.',
          icon: 'warning'
        });
      }
    }
  });

  setStep(1);
  hitungSubtotal(); render(); cekPromo();
  if (initialAlamat.length >= 10) cari();
  setTimeout(function () { map.invalidateSize(); }, 300);
})();
</script>
@endpush
