@extends('layouts.fitmeal')
@section('title', $paket->nama)
@use('App\Support\Fmt')

@section('content')
@include('partials.fp')

<style>
  .fm-det-wrap,
  .fm-det-wrap *,
  .fm-det-wrap *::before,
  .fm-det-wrap *::after {
    box-sizing: border-box;
  }

  .fm-det-wrap {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    padding: 18px 18px 56px;
    background: transparent !important;
    background-image: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: #1E3322;
    animation: fmDetFadeUp 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
  }

  .fm-det-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 15px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1.5px solid rgba(19, 98, 34, 0.16);
    color: #136222;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    margin-bottom: 16px;
    transition: all 0.18s ease;
  }
  .fm-det-back:hover {
    background: #136222;
    border-color: #136222;
    color: #FFFFFF;
    transform: translateX(-2px);
  }

  .fm-det-card {
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, 0.12);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(19, 98, 34, 0.07);
  }

  .fm-det-hero {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 8;
    background: #F3F7F4;
    overflow: hidden;
  }
  .fm-det-hero img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
  }
  .fm-det-card:hover .fm-det-hero img {
    transform: scale(1.02);
  }
  .fm-det-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #136222;
    font-size: 13px;
    font-weight: 700;
  }

  .fm-det-badge-cat {
    position: absolute;
    top: 14px;
    left: 14px;
    padding: 6px 13px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.95);
    color: #136222;
    font-size: 12px;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  }
  .fm-det-badge-kcal {
    position: absolute;
    bottom: 14px;
    right: 14px;
    padding: 6px 13px;
    border-radius: 999px;
    background: rgba(7, 38, 13, 0.88);
    color: #F7BD53;
    font-size: 12px;
    font-weight: 700;
  }

  .fm-det-body {
    padding: 24px;
    background: #FFFFFF;
  }
  @media (max-width: 620px) {
    .fm-det-body {
      padding: 18px;
    }
  }

  .fm-det-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }
  .fm-det-title {
    margin: 0;
    font-size: clamp(22px, 3vw, 30px);
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #1E3322;
  }
  .fm-det-price {
    font-size: 25px;
    font-weight: 800;
    color: #136222;
    line-height: 1.15;
  }
  .fm-det-price small {
    font-size: 13px;
    font-weight: 600;
    color: #526856;
  }

  .fm-det-badges {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .fm-det-pill-ok {
    padding: 6px 12px;
    border-radius: 999px;
    background: #EDF6EE;
    color: #136222;
    font-size: 12px;
    font-weight: 700;
  }
  .fm-det-pill-info {
    padding: 6px 12px;
    border-radius: 999px;
    background: #FFF8E7;
    color: #9A5B00;
    border: 1px solid rgba(247, 189, 83, 0.5);
    font-size: 12px;
    font-weight: 700;
  }

  .fm-det-desc {
    margin: 0 0 22px;
    color: #526856;
    font-size: 14.5px;
    line-height: 1.65;
  }

  .fm-det-section-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 8px;
    color: #136222;
  }

  .fm-det-menu-list {
    list-style: none;
    padding: 0;
    margin: 12px 0 0;
    display: grid;
    gap: 8px;
  }
  .fm-det-menu-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 15px;
    border-radius: 14px;
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, 0.1);
    font-size: 14px;
    font-weight: 600;
    color: #1E3322;
    transition: border-color 0.18s ease, transform 0.18s ease;
  }
  .fm-det-menu-item:hover {
    border-color: rgba(19, 98, 34, 0.28);
    transform: translateX(2px);
  }
  .fm-det-menu-kcal {
    padding: 3px 10px;
    border-radius: 999px;
    background: #FFFFFF;
    color: #136222;
    font-size: 12px;
    font-weight: 800;
    border: 1px solid rgba(19, 98, 34, 0.14);
    white-space: nowrap;
  }

  .fm-det-note {
    margin-top: 20px;
    padding: 13px 16px;
    border-radius: 14px;
    background: #F5F9F5;
    border: 1px solid rgba(19, 98, 34, 0.1);
    font-size: 13px;
    color: #526856;
    line-height: 1.55;
  }

  .fm-det-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 14px 20px;
    border-radius: 999px;
    background: #136222;
    color: #FFFFFF;
    font-size: 15px;
    font-weight: 800;
    text-decoration: none;
    transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
  }
  .fm-det-btn:hover {
    background: #07260D;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(7, 38, 13, 0.18);
  }

  .fm-det-role-note {
    text-align: center;
    padding: 13px 16px;
    border-radius: 14px;
    background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, 0.45);
    color: #7A4900;
    font-size: 13.5px;
    font-weight: 600;
  }

  @keyframes fmDetFadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @media (prefers-reduced-motion: reduce) {
    .fm-det-wrap, .fm-det-hero img, .fm-det-menu-item, .fm-det-btn, .fm-det-back {
      animation: none !important;
      transition: none !important;
    }
  }
</style>

<div class="fm-det-wrap">
  <a href="{{ route('katalog.index') }}" class="fm-det-back">
    <x-fp-i name="back" :size="15" /> Kembali ke Katalog
  </a>

  @if(isset($promos) && count($promos) > 0)
    <div style="margin-bottom:16px">@include('partials.promo', ['promos' => $promos])</div>
  @endif

  <article class="fm-det-card">
    @php
      $imgUrl = $paket->gambar_url ?? ($paket->gambar ? asset('storage/' . ltrim($paket->gambar, '/')) : null);
    @endphp
    <div class="fm-det-hero">
      @if($imgUrl)
        <img src="{{ $imgUrl }}" alt="{{ $paket->nama }}" loading="lazy">
      @else
        <div class="fm-det-placeholder">
          <x-fp-i name="utensils" :size="36" />
          <span>{{ $paket->kategori->nama ?? 'Paket Diet' }}</span>
        </div>
      @endif
      <span class="fm-det-badge-cat">{{ $paket->kategori->nama ?? 'Paket Diet' }}</span>
      @if(!empty($paket->kalori))
        <span class="fm-det-badge-kcal">{{ $paket->kalori }} kkal / hari</span>
      @endif
    </div>

    <div class="fm-det-body">
      <div class="fm-det-top">
        <h1 class="fm-det-title">{{ $paket->nama }}</h1>
        <div class="fm-det-price">{{ Fmt::rp($paket->harga_per_hari) }} <small>/ hari</small></div>
      </div>

      <div class="fm-det-badges">
        <span class="fm-det-pill-ok">Gratis ongkir ≤ {{ config('fitmeal.gratis_km', 5) }} km</span>
        <span class="fm-det-pill-info">Rp{{ number_format(config('fitmeal.tarif_per_km', 2000), 0, ',', '.') }}/km di atas {{ config('fitmeal.gratis_km', 5) }} km</span>
        <span class="fm-det-pill-ok">Bayar Lunas 100%</span>
      </div>

      <p class="fm-det-desc">{{ $paket->deskripsi }}</p>

      <h2 class="fm-det-section-title">
        <x-fp-i name="utensils" :size="18" /> Menu di dalam paket
      </h2>

      <ul class="fm-det-menu-list">
        @forelse($paket->menus as $m)
          <li class="fm-det-menu-item">
            <span>{{ $m->nama }}</span>
            @if(!empty($m->kalori))
              <span class="fm-det-menu-kcal">{{ $m->kalori }} kkal</span>
            @endif
          </li>
        @empty
          <li class="fm-det-menu-item" style="color:#526856">Daftar menu belum diinput.</li>
        @endforelse
      </ul>

      <div class="fm-det-note">
        Pembayaran penuh 100% via Midtrans Snap. Jarak &amp; ongkos kirim dihitung otomatis dari titik pin di peta saat checkout.
      </div>

      <div style="margin-top:18px">
        @auth
          @if(auth()->user()->role === 'pelanggan')
            <a href="{{ route('checkout.create', $paket) }}" class="fm-det-btn">
              Pesan &amp; Atur Kustomisasi <x-fp-i name="arrow" :size="18" />
            </a>
          @else
            <div class="fm-det-role-note">
              Akun admin/dapur tidak dapat memesan sebagai pelanggan.
            </div>
          @endif
        @else
          <a href="{{ route('login') }}" class="fm-det-btn">
            Masuk untuk Memesan <x-fp-i name="arrow" :size="18" />
          </a>
        @endauth
      </div>
    </div>
  </article>
</div>
@endsection
