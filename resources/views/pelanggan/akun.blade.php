@extends('layouts.fitmeal')
@section('title', 'Profil Saya')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.ak-wrap,
.ak-wrap * {
    box-sizing: border-box;
}

.ak-wrap {
    max-width: 720px;
    margin: 0 auto;
    padding: 16px 4px 48px;
}

.ak-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 18px;
    color: #526856;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 700;
    transition: color 0.18s ease;
}
.ak-back:hover {
    color: #136222;
}

.ak-card {
    background: #ffffff;
    border: 1.5px solid rgba(19, 98, 34, 0.14);
    border-radius: 24px;
    padding: 26px 24px;
    margin-bottom: 18px;
    box-shadow: 0 12px 30px -18px rgba(7, 38, 13, 0.22);
}
@media (max-width: 600px) {
    .ak-card {
        padding: 20px 16px;
        border-radius: 20px;
    }
}

.ak-google-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fbf4e4;
    border-color: rgba(19, 98, 34, 0.18);
    padding: 16px 18px;
}

.ak-head {
    margin-bottom: 22px;
}
.ak-head h1 {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: #136222;
    letter-spacing: -0.02em;
}
.ak-head p {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: #526856;
    line-height: 1.5;
}

.ak-field {
    margin-bottom: 18px;
}
.ak-field label {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: #1e3322;
    margin-bottom: 7px;
}
.ak-field .hint {
    font-weight: 600;
    color: #6b7a71;
    font-size: 12px;
    margin-left: 4px;
}

.ak-in {
    width: 100%;
    min-height: 44px;
    padding: 12px 15px;
    border-radius: 14px;
    border: 1.5px solid rgba(19, 98, 34, 0.18);
    background: #fcfdfb;
    font-size: 14px;
    font-weight: 600;
    color: #1e3322;
    outline: none;
    transition: all 0.18s ease;
    font-family: inherit;
}
.ak-in::placeholder {
    color: #96a59b;
    font-weight: 500;
}
.ak-in:focus {
    border-color: #136222;
    background: #ffffff;
    box-shadow: 0 0 0 3.5px rgba(19, 98, 34, 0.12);
}
.ak-in.err {
    border-color: #dc2626;
    background: #fef2f2;
}
textarea.ak-in {
    resize: vertical;
    min-height: 92px;
    line-height: 1.55;
}

.ak-addr {
    margin-top: 24px;
    padding: 18px;
    border-radius: 20px;
    background: #f8faf8;
    border: 1.5px solid rgba(19, 98, 34, 0.14);
}
@media (max-width: 600px) {
    .ak-addr {
        padding: 14px;
        border-radius: 16px;
    }
}

.ak-addr-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}
.ak-addr-title {
    font-size: 15px;
    font-weight: 800;
    color: #136222;
}

.ak-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}
.ak-status.no {
    background: #fff1f2;
    color: #c8232c;
    border-color: #fecdd3;
}
.ak-status.ok {
    background: #edf6ee;
    color: #136222;
    border-color: #bbf7d0;
}
.ak-status.loading {
    background: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
}
.ak-status.loading svg {
    animation: spin 1s linear infinite;
}
@keyframes spin {
    100% { transform: rotate(360deg); }
}

.ak-search {
    display: flex;
    gap: 8px;
    margin-bottom: 12px;
    align-items: stretch;
}
.ak-search .ak-in {
    flex: 1;
    min-width: 0;
    background: #ffffff;
}

.ak-btn-locate {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 15px;
    border-radius: 14px;
    background: #ffffff;
    color: #136222;
    border: 1.5px solid rgba(19, 98, 34, 0.2);
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    font-family: inherit;
    transition: all 0.18s ease;
}
.ak-btn-locate:hover {
    background: #edf6ee;
    border-color: #136222;
}
.ak-btn-locate svg {
    width: 17px;
    height: 17px;
}

.ak-btn-search {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0 18px;
    border-radius: 14px;
    background: #136222;
    color: #ffffff;
    border: 0;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    font-family: inherit;
    transition: all 0.18s ease;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, 0.45);
}
.ak-btn-search:hover {
    background: #0d4618;
    transform: translateY(-1px);
}
.ak-btn-search[disabled] {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

@media (max-width: 480px) {
    .ak-btn-locate span {
        display: none;
    }
    .ak-btn-locate,
    .ak-btn-search {
        padding: 0 13px;
    }
}

.ak-suggest {
    list-style: none;
    margin: 0 0 14px;
    padding: 8px;
    background: #ffffff;
    border: 1.5px solid rgba(19, 98, 34, 0.16);
    border-radius: 16px;
    max-height: 240px;
    overflow-y: auto;
    box-shadow: 0 12px 28px -8px rgba(7, 38, 13, 0.16);
}
.ak-suggest li {
    margin: 0;
}
.ak-suggest button {
    width: 100%;
    text-align: left;
    padding: 11px 13px;
    background: transparent;
    border: 0;
    border-radius: 12px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
    font-size: 13px;
    font-weight: 600;
    color: #1e3322;
    cursor: pointer;
    font-family: inherit;
}
.ak-suggest button:hover {
    background: #edf6ee;
}
.ak-suggest button svg {
    flex-shrink: 0;
    color: #136222;
    margin-top: 2px;
}

.ak-info {
    font-size: 13px;
    font-weight: 600;
    color: #4b5b51;
    line-height: 1.5;
    padding: 12px 15px;
    background: #ffffff;
    border-radius: 12px;
    border: 1px dashed rgba(19, 98, 34, 0.28);
    margin-bottom: 14px;
}
.ak-info.err {
    color: #c8232c;
    border-color: #fca5a5;
    background: #fef2f2;
    border-style: solid;
}

.ak-map-stage {
    position: relative;
    margin-top: 6px;
    border-radius: 18px;
    overflow: hidden;
    border: 1.5px solid rgba(19, 98, 34, 0.22);
    box-shadow: 0 14px 30px -16px rgba(7, 38, 13, 0.28);
    background: #e9efe9;
}

.ak-map {
    height: 340px;
    width: 100%;
    position: relative;
    z-index: 1;
}
@media (min-width: 720px) {
    .ak-map {
        height: 420px;
    }
}

.ak-map-layers {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 500;
    display: inline-flex;
    gap: 4px;
    padding: 4px;
    border-radius: 999px;
    background: rgba(255, 253, 248, 0.92);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(19, 98, 34, 0.18);
    box-shadow: 0 8px 20px -8px rgba(7, 38, 13, 0.3);
}
.ak-layer-btn {
    border: 0;
    background: transparent;
    color: #1e3322;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.18s ease;
}
.ak-layer-btn:hover {
    background: rgba(19, 98, 34, 0.08);
    color: #136222;
}
.ak-layer-btn.is-active {
    background: #136222;
    color: #ffffff;
    box-shadow: 0 4px 10px -4px rgba(19, 98, 34, 0.55);
}

.ak-map-hud {
    position: absolute;
    left: 12px;
    bottom: 28px;
    z-index: 500;
    max-width: calc(100% - 24px);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 7px 12px;
    border-radius: 12px;
    background: rgba(7, 38, 13, 0.82);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #fbf4e4;
    font-size: 11.5px;
    font-weight: 600;
    pointer-events: none;
}
.ak-map-hud code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 11.5px;
    font-weight: 700;
    color: #f7bd53;
    font-variant-numeric: tabular-nums;
}

.ak-map .leaflet-control-zoom {
    border: 1.5px solid rgba(19, 98, 34, 0.2) !important;
    border-radius: 12px !important;
    overflow: hidden;
    box-shadow: 0 8px 18px -8px rgba(7, 38, 13, 0.35) !important;
    margin: 12px 0 0 12px !important;
}
.ak-map .leaflet-control-zoom a {
    width: 34px !important;
    height: 34px !important;
    line-height: 32px !important;
    color: #136222 !important;
    font-weight: 800 !important;
    background: rgba(255, 255, 255, 0.96) !important;
}
.ak-map .leaflet-control-zoom a:hover {
    background: #edf6ee !important;
}
.ak-map .leaflet-control-attribution {
    font-size: 10px !important;
    background: rgba(255, 255, 255, 0.78) !important;
    padding: 1px 6px !important;
}

.ak-map-actions {
    display: flex;
    gap: 10px;
    margin-top: 12px;
    flex-wrap: wrap;
}
.ak-map-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 10px;
    background: #ffffff;
    color: #136222;
    border: 1.5px solid rgba(19, 98, 34, 0.2);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.18s ease;
}
.ak-map-btn:hover {
    background: #edf6ee;
    border-color: #136222;
}

.ak-confirm {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    margin-top: 18px;
    padding: 14px 16px;
    background: #ffffff;
    border: 1.5px solid rgba(19, 98, 34, 0.2);
    border-radius: 14px;
    cursor: pointer;
    font-size: 13px;
    color: #1e3322;
    line-height: 1.5;
    transition: all 0.18s ease;
}
.ak-confirm:hover {
    border-color: #136222;
}
.ak-confirm input[type="checkbox"] {
    margin-top: 2px;
    width: 18px;
    height: 18px;
    accent-color: #136222;
    cursor: pointer;
    flex-shrink: 0;
}
.ak-confirm input:checked ~ span {
    color: #136222;
    font-weight: 700;
}

.ak-foot {
    display: flex;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid rgba(19, 98, 34, 0.12);
    margin-top: 22px;
}

.ak-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 13px 22px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    border: 0;
    font-family: inherit;
    transition: all 0.18s ease;
}
.ak-btn.g {
    background: #136222;
    color: #ffffff;
    box-shadow: 0 8px 18px -8px rgba(19, 98, 34, 0.5);
    width: 100%;
    height: 48px;
}
.ak-btn.g:hover:not(:disabled) {
    background: #0d4618;
    transform: translateY(-1px);
}
.ak-btn.g:disabled {
    background: #b8c7bc;
    color: #f4f7f5;
    box-shadow: none;
    cursor: not-allowed;
    pointer-events: none;
}

.ak-btn.danger {
    background: #fff1f2;
    color: #c8232c;
    border: 1.5px solid #fecdd3;
    padding: 10px 16px;
    font-size: 13px;
    border-radius: 999px;
}
.ak-btn.danger:hover {
    background: #c8232c;
    color: #ffffff;
    border-color: #c8232c;
}

.ak-pin-marker {
    background: transparent !important;
    border: 0 !important;
}
.ak-pin-wrap {
    position: relative;
    width: 38px;
    height: 44px;
    display: flex;
    align-items: flex-start;
    justify-content: center;
}
.ak-pin-pulse {
    position: absolute;
    bottom: -3px;
    left: 50%;
    width: 14px;
    height: 14px;
    transform: translateX(-50%);
    border-radius: 50%;
    background: rgba(247, 189, 83, 0.55);
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 4px rgba(19, 98, 34, 0.3);
}
.ak-pin-inner {
    position: relative;
    z-index: 2;
    width: 34px;
    height: 34px;
    background: radial-gradient(circle at 35% 30%, #2b8a3e 0%, #136222 60%, #0a3312 100%);
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    box-shadow: 0 6px 14px rgba(0, 0, 0, .42), inset 0 -2px 0 rgba(0, 0, 0, .2);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2.5px solid #fff;
}
.ak-pin-inner::after {
    content: "";
    width: 10px;
    height: 10px;
    background: #f7bd53;
    border-radius: 50%;
    transform: rotate(45deg);
}
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $f = config('fitmeal');
    $punyaTitik = method_exists($user, 'punyaTitikAlamat')
        ? $user->punyaTitikAlamat()
        : ($user->lat_alamat && $user->lng_alamat);
@endphp

<div class="ak-wrap">
    <a href="{{ route('katalog.index') }}" class="ak-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        Kembali ke Katalog
    </a>

    @if($user->google_id)
        <div class="ak-card ak-google-card">
            @if($user->avatar)
                <img src="{{ $user->avatar }}" alt="" width="48" height="48" style="border-radius:50%;object-fit:cover;flex-shrink:0;box-shadow:0 4px 10px rgba(0,0,0,0.1)">
            @else
                <div style="width:48px;height:48px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(0,0,0,0.05)">
                    <svg width="24" height="24" viewBox="0 0 48 48"><path fill="#4285F4" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#34A853" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#EA4335" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                </div>
            @endif
            <div style="font-size:14px;color:#2d3a32">
                Terhubung dengan Google<br><b style="color:#136222">{{ $user->email }}</b>
            </div>
        </div>
    @endif

    <form id="akProfilForm" method="POST" action="{{ route('akun.update') }}" class="ak-card">
        @csrf
        @method('PATCH')

        <div class="ak-head">
            <h1>Profil Pelanggan</h1>
        </div>

        @if($errors->any())
            <div class="ak-info err" style="margin-bottom:22px">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="ak-field">
            <label for="name">Nama Lengkap</label>
            <input id="name" class="ak-in @error('name') err @enderror" type="text"
                   name="name" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama lengkap">
        </div>

        <div class="ak-field">
            <label for="no_wa">Nomor WhatsApp <span class="hint">(Awali dengan 62)</span></label>
            <input id="no_wa" class="ak-in @error('no_wa') err @enderror" type="tel" inputmode="numeric"
                   name="no_wa" value="{{ old('no_wa', $user->no_wa) }}"
                   placeholder="6281234567890" required>
        </div>

        <section class="ak-addr" aria-labelledby="addrTitle">
            <div class="ak-addr-top">
                <span class="ak-addr-title" id="addrTitle">Alamat Pengiriman</span>
                <span class="ak-status {{ $punyaTitik ? 'ok' : 'no' }}" id="addrStatus">
                    @if($punyaTitik)
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    @else
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.2 7-11a7 7 0 0 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    @endif
                    <span>{{ $punyaTitik ? 'Lokasi Tersimpan' : 'Belum Ada Titik' }}</span>
                </span>
            </div>

            <div class="ak-field" style="margin:0 0 12px">
                <label for="addrQ">Cari Alamat / Area Peta <span class="hint">(Ketik nama jalan, kelurahan, atau kecamatan)</span></label>
                <div class="ak-search">
                    <input id="addrQ" class="ak-in" type="search" value="{{ old('alamat', $user->alamat) }}" placeholder="Contoh: Jl. Trunojoyo No. 12, Bangkalan" autocomplete="off">

                    <button type="button" class="ak-btn-locate" id="addrLocate" title="Gunakan lokasi GPS saat ini">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/><circle cx="12" cy="12" r="8"/></svg>
                        <span>Lokasi Saya</span>
                    </button>

                    <button type="button" class="ak-btn-search" id="addrCari">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        Cari
                    </button>
                </div>
            </div>

            <ul class="ak-suggest" id="addrHasil" aria-live="polite" hidden></ul>

            <div class="ak-info" id="addrInfo">
                Klik <strong>Cari</strong> untuk mencari alamat yang terisi, atau gunakan <strong>Lokasi Saya</strong>. Zoom maksimal lalu geser pin tepat di atas atap rumah Anda.
            </div>

            <div class="ak-map-stage">
                <div class="ak-map-layers" role="group" aria-label="Mode tampilan peta">
                    <button type="button" class="ak-layer-btn is-active" data-map-layer="satelit">Satelit</button>
                    <button type="button" class="ak-layer-btn" data-map-layer="jalan">Peta Jalan</button>
                </div>
                <div id="addrMap" class="ak-map" role="application" aria-label="Peta lokasi alamat utama"></div>
                <div class="ak-map-hud" id="addrHud" hidden>
                    <span>Pin:</span>
                    <code id="addrCoords">-</code>
                    <span id="addrAcc"></span>
                </div>
            </div>

            <div class="ak-map-actions">
                <button type="button" class="ak-map-btn" id="btnCenterPin">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                    Fokus Atap Rumah
                </button>
                <button type="button" class="ak-map-btn" id="btnUseSavedAddr">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    Cari dari Detail Alamat
                </button>
                <button type="button" class="ak-map-btn" id="btnResetView">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg>
                    Reset Tampilan
                </button>
            </div>

            <input type="hidden" name="lat_alamat" id="latA" value="{{ old('lat_alamat', $user->lat_alamat) }}">
            <input type="hidden" name="lng_alamat" id="lngA" value="{{ old('lng_alamat', $user->lng_alamat) }}">
            <input type="hidden" name="dasar_lat" id="dasarLat" value="{{ old('dasar_lat', $user->dasar_lat ?? '') }}">
            <input type="hidden" name="dasar_lng" id="dasarLng" value="{{ old('dasar_lng', $user->dasar_lng ?? '') }}">
            <input type="hidden" name="dasar_sig" id="dasarSig" value="{{ old('dasar_sig', $user->dasar_sig ?? '') }}">

            @error('lat_alamat')
                <div class="ak-info err" style="margin-top:12px">{{ $message }}</div>
            @enderror

            <div class="ak-field" style="margin-top:18px;margin-bottom:0">
                <label for="alamat">Detail Alamat Lengkap <span class="hint">(Jalan, No. Rumah, RT/RW, Patokan)</span></label>
                <textarea id="alamat" class="ak-in @error('alamat') err @enderror" name="alamat" rows="3"
                          placeholder="Contoh: Jl. Mawar No. 5, RT 02/RW 03, Kel. Rungkut Kidul, Surabaya (Pagar Hijau)">{{ old('alamat', $user->alamat) }}</textarea>
                @error('alamat')
                    <div class="ak-info err" style="margin-top:8px">{{ $message }}</div>
                @enderror
            </div>

            <label class="ak-confirm" id="addrKonfirm" hidden>
                <input type="checkbox" name="konfirmasi_lokasi" value="1" id="addrCek" @checked(old('konfirmasi_lokasi'))>
                <span>Saya sudah memeriksa peta dan memastikan pin sudah tepat di lokasi rumah/alamat pengiriman saya.</span>
            </label>
            @error('konfirmasi_lokasi')
                <div class="ak-info err" style="margin-top:8px">{{ $message }}</div>
            @enderror
        </section>

        <div class="ak-foot">
            <button type="submit" id="akSimpanBtn" class="ak-btn g">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Profil
            </button>
        </div>
    </form>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:6px;padding:0 4px">
        @unless($user->google_id)
            <a href="{{ route('profile.edit') }}" style="font-size:13.5px;color:#136222;font-weight:700;text-decoration:none">
                Ubah email atau password
            </a>
        @endunless
        <form method="POST" action="{{ route('logout') }}" style="margin-left:auto"
              data-confirm="Yakin ingin keluar?"
              data-confirm-text="Anda perlu masuk lagi untuk memakai {{ $f['nama'] ?? config('fitmeal.nama', 'FitMeal Daily') }}."
              data-confirm-ok="Ya, keluar">
            @csrf
            <button type="submit" class="ak-btn danger">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar Akun
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    var BATAS = 1500;
    var cariUrl = @json(route('alamat.cari'));
    var defaultLat = {{ (float) config('fitmeal.dapur_lat', -7.2575) }};
    var defaultLng = {{ (float) config('fitmeal.dapur_lng', 112.7521) }};

    var $ = function (id) { return document.getElementById(id); };
    var esc = function (s) {
        return String(s).replace(/[&<>"]/g, function (c) {
            return { '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;' }[c];
        });
    };

    var latEl = $('latA').value.trim();
    var lngEl = $('lngA').value.trim();
    var initialLat = latEl ? parseFloat(latEl) : null;
    var initialLng = lngEl ? parseFloat(lngEl) : null;
    var hasInitial = initialLat !== null && !isNaN(initialLat) && initialLng !== null && !isNaN(initialLng);

    var map = L.map('addrMap', {
        scrollWheelZoom: false,
        zoomControl: true,
        maxZoom: 21,
    }).setView(hasInitial ? [initialLat, initialLng] : [defaultLat, defaultLng], hasInitial ? 19 : 13);

    L.control.scale({ imperial: false, position: 'bottomright' }).addTo(map);

    var googleHybrid = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&hl=id&x={x}&y={y}&z={z}', {
        subdomains: ['0', '1', '2', '3'],
        maxZoom: 21,
        maxNativeZoom: 20,
        attribution: 'Citra Satelit &copy; Google',
    });

    var esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 20,
        maxNativeZoom: 18,
        attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics',
    });
    var esriRoads = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 20,
        maxNativeZoom: 18,
        pane: 'overlayPane',
        opacity: 0.85,
    });
    var esriLabels = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 20,
        maxNativeZoom: 18,
        pane: 'overlayPane',
        opacity: 0.92,
    });
    var esriHybrid = L.layerGroup([esriImagery, esriRoads, esriLabels]);

    var osmRoad = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 20,
        maxNativeZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
    });

    var satelitLayer = googleHybrid;
    var activeMode = 'satelit';
    var googleErrorCount = 0;

    googleHybrid.on('tileerror', function () {
        googleErrorCount++;
        if (googleErrorCount >= 4 && satelitLayer === googleHybrid) {
            if (map.hasLayer(googleHybrid)) map.removeLayer(googleHybrid);
            satelitLayer = esriHybrid;
            if (activeMode === 'satelit') satelitLayer.addTo(map);
        }
    });

    satelitLayer.addTo(map);

    document.querySelectorAll('[data-map-layer]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var mode = btn.getAttribute('data-map-layer');
            if (mode === activeMode) return;
            activeMode = mode;

            document.querySelectorAll('[data-map-layer]').forEach(function (b) {
                b.classList.toggle('is-active', b.getAttribute('data-map-layer') === mode);
            });

            if (mode === 'jalan') {
                if (map.hasLayer(satelitLayer)) map.removeLayer(satelitLayer);
                osmRoad.addTo(map);
            } else {
                if (map.hasLayer(osmRoad)) map.removeLayer(osmRoad);
                satelitLayer.addTo(map);
            }
        });
    });

    var pinIcon = L.divIcon({
        className: 'ak-pin-marker',
        html: '<div class="ak-pin-wrap"><span class="ak-pin-pulse"></span><div class="ak-pin-inner"></div></div>',
        iconSize: [38, 44],
        iconAnchor: [19, 41],
    });

    var pin = null, ring = null, gpsCircle = null, base = null;

    var profilForm = $('akProfilForm');
    var simpanBtn = $('akSimpanBtn');
    var initialSnapshot = '';

    function getFormSnapshot() {
        if (!profilForm) return '';
        var names = ['name', 'no_wa', 'alamat', 'lat_alamat', 'lng_alamat', 'dasar_lat', 'dasar_lng', 'dasar_sig'];
        return names.map(function (n) {
            var el = profilForm.querySelector('[name="' + n + '"]');
            return n + ':' + (el ? el.value : '');
        }).join('|');
    }

    function syncSimpanBtn() {
        if (!simpanBtn) return;
        var changed = getFormSnapshot() !== initialSnapshot;
        var konfirmVisible = !$('addrKonfirm').hidden;
        var konfirmOk = !konfirmVisible || $('addrCek').checked;
        simpanBtn.disabled = !(changed && konfirmOk);
    }

    function setInfo(text, isError) {
        var i = $('addrInfo');
        i.textContent = text;
        i.classList.toggle('err', !!isError);
    }
    function setStatus(ok, text, loading) {
        var s = $('addrStatus');
        s.className = 'ak-status ' + (loading ? 'loading' : (ok ? 'ok' : 'no'));
        s.querySelector('span').textContent = text;
    }
    function updateHud(lat, lng, note) {
        var hud = $('addrHud');
        var coords = $('addrCoords');
        var acc = $('addrAcc');
        if (!hud || !coords) return;
        hud.hidden = false;
        coords.textContent = (+lat).toFixed(6) + ', ' + (+lng).toFixed(6);
        if (acc) acc.textContent = note ? '· ' + note : '· Zoom ' + map.getZoom();
    }
    function isiPin(lat, lng, note) {
        $('latA').value = (+lat).toFixed(7);
        $('lngA').value = (+lng).toFixed(7);
        updateHud(lat, lng, note);
    }
    function tampilKonfirm(on) {
        $('addrKonfirm').hidden = !on;
        $('addrCek').required = on;
        syncSimpanBtn();
    }
    function setDasar(lat, lng, sig) {
        $('dasarLat').value = (+lat).toFixed(7);
        $('dasarLng').value = (+lng).toFixed(7);
        $('dasarSig').value = sig || 'self';
    }

    function taruh(lat, lng, bisaGeser) {
        if (pin) map.removeLayer(pin);
        pin = L.marker([lat, lng], { draggable: !!bisaGeser, icon: pinIcon }).addTo(map);
        if (bisaGeser) {
            pin.on('dragend', function () {
                var p = pin.getLatLng();
                if (base && map.distance([base.lat, base.lng], p) > BATAS) {
                    pin.setLatLng([base.lat, base.lng]);
                    isiPin(base.lat, base.lng);
                    setInfo('Pin hanya boleh digeser maksimal ' + BATAS + ' m dari hasil pencarian.', true);
                } else {
                    isiPin(p.lat, p.lng, 'Pin disesuaikan');
                    setInfo('Titik disesuaikan di atap rumah. Periksa lagi lalu centang konfirmasi.');
                }
                syncSimpanBtn();
            });
        }
    }

    function pilihLokasi(h) {
        base = { lat: +h.lat, lng: +h.lng };
        setDasar(base.lat, base.lng, h.sig || 'search');

        if (gpsCircle) { map.removeLayer(gpsCircle); gpsCircle = null; }
        if (ring) map.removeLayer(ring);
        ring = L.circle([base.lat, base.lng], {
            radius: BATAS, color: '#136222', weight: 1.5, dashArray: '5 6',
            fillColor: '#136222', fillOpacity: .06, interactive: false,
        }).addTo(map);

        taruh(base.lat, base.lng, true);
        map.setView([base.lat, base.lng], 19);
        isiPin(base.lat, base.lng, 'Hasil pencarian');

        if (!$('alamat').value.trim()) $('alamat').value = h.nama;

        $('addrHasil').hidden = true;
        tampilKonfirm(true);
        setStatus(false, 'Belum disimpan');
        setInfo('Lokasi ditemukan! Geser pin tepat ke atas atap rumah Anda, centang konfirmasi, lalu simpan.');
    }

    function cari() {
        var q = $('addrQ').value.trim();
        if (!q && $('alamat')) {
            q = $('alamat').value.trim();
            $('addrQ').value = q;
        }
        var ul = $('addrHasil');
        if (q.length < 2) {
            setInfo('Ketik minimal 2 huruf untuk mencari alamat atau area.', true);
            return;
        }
        setInfo('Mencari lokasi...');
        ul.hidden = true;
        $('addrCari').disabled = true;

        fetch(cariUrl + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw 0; return r.json(); })
            .then(function (d) {
                var list = d.hasil || [];
                if (!list.length) {
                    setInfo('Lokasi tidak ditemukan. Coba sertakan nama jalan & kota/kabupaten.', true);
                    return;
                }
                ul.innerHTML = '';
                list.forEach(function (h) {
                    var li = document.createElement('li');
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.2 7-11a7 7 0 0 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>' + esc(h.nama) + '</span>';
                    b.addEventListener('click', function () { pilihLokasi(h); });
                    li.appendChild(b); ul.appendChild(li);
                });
                ul.hidden = false;
                setInfo('Pilih hasil yang paling dekat dengan rumah Anda.');
            })
            .catch(function () { setInfo('Gagal mencari lokasi. Periksa koneksi Anda.', true); })
            .finally(function () { $('addrCari').disabled = false; });
    }

    function gunakanLokasiSaya() {
        if (!navigator.geolocation) { setInfo('Browser tidak mendukung geolokasi.', true); return; }
        setInfo('Mengambil posisi GPS presisi tinggi...');
        setStatus(false, 'Mengambil lokasi...', true);

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                var lat = pos.coords.latitude, lng = pos.coords.longitude;
                var accM = Math.round(pos.coords.accuracy || 0);
                base = { lat: lat, lng: lng };
                setDasar(lat, lng, 'geo');

                if (ring) map.removeLayer(ring);
                ring = L.circle([lat, lng], {
                    radius: BATAS, color: '#136222', weight: 1.5, dashArray: '5 6',
                    fillColor: '#136222', fillOpacity: .05, interactive: false,
                }).addTo(map);

                if (gpsCircle) map.removeLayer(gpsCircle);
                if (accM > 0 && accM <= 1000) {
                    gpsCircle = L.circle([lat, lng], {
                        radius: accM, color: '#2563eb', weight: 1.5,
                        fillColor: '#3b82f6', fillOpacity: .12, interactive: false,
                    }).addTo(map);
                }

                taruh(lat, lng, true);
                map.setView([lat, lng], 19);
                isiPin(lat, lng, accM ? ('GPS ±' + accM + ' m') : 'GPS aktif');
                tampilKonfirm(true);
                setStatus(false, 'Belum disimpan');
                setInfo('GPS terdeteksi' + (accM ? ' (akurasi ±' + accM + ' m)' : '') + '. Geser pin tepat di atas atap rumah, lalu centang konfirmasi.');
            },
            function () {
                setInfo('Gagal mengambil lokasi. Cek izin lokasi browser Anda.', true);
                setStatus(false, 'Gagal mengambil lokasi');
            },
            { enableHighAccuracy: true, maximumAge: 0, timeout: 12000 }
        );
    }

    $('addrCari').addEventListener('click', cari);
    $('addrQ').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); cari(); } });
    $('addrLocate').addEventListener('click', gunakanLokasiSaya);

    var btnSaved = $('btnUseSavedAddr');
    if (btnSaved) {
        btnSaved.addEventListener('click', function () {
            var detail = $('alamat') ? $('alamat').value.trim() : '';
            if (!detail) {
                setInfo('Detail alamat di bawah masih kosong.', true);
                if ($('alamat')) $('alamat').focus();
                return;
            }
            $('addrQ').value = detail;
            cari();
        });
    }

    $('btnCenterPin').addEventListener('click', function () {
        if (pin) {
            var ll = pin.getLatLng();
            map.setView(ll, Math.max(map.getZoom(), 19));
            updateHud(ll.lat, ll.lng);
        } else {
            setInfo('Belum ada pin. Cari alamat atau gunakan Lokasi Saya dulu.', true);
        }
    });

    $('btnResetView').addEventListener('click', function () {
        if (pin) map.setView(pin.getLatLng(), 18);
        else map.setView([defaultLat, defaultLng], 13);
    });

    map.on('zoomend', function () {
        if (pin) {
            var ll = pin.getLatLng();
            updateHud(ll.lat, ll.lng);
        }
    });

    if (hasInitial) {
        var dasarLat = parseFloat($('dasarLat').value);
        var dasarLng = parseFloat($('dasarLng').value);
        var dasarSig = $('dasarSig').value;

        if (!isNaN(dasarLat) && !isNaN(dasarLng) && dasarSig) {
            base = { lat: dasarLat, lng: dasarLng };
            ring = L.circle([dasarLat, dasarLng], {
                radius: BATAS, color: '#136222', weight: 1.5, dashArray: '5 6',
                fillColor: '#136222', fillOpacity: .06, interactive: false,
            }).addTo(map);
            taruh(initialLat, initialLng, true);
            tampilKonfirm(true);
            setStatus(false, 'Belum disimpan');
        } else {
            base = { lat: initialLat, lng: initialLng };
            setDasar(initialLat, initialLng, 'self');
            taruh(initialLat, initialLng, true);
            tampilKonfirm(true);
            setStatus(true, 'Lokasi tersimpan');
        }
        map.setView([initialLat, initialLng], 19);
        updateHud(initialLat, initialLng, 'Lokasi tersimpan');
    } else {
        setInfo('Klik Cari untuk mencari alamat yang tersimpan, atau gunakan Lokasi Saya, lalu tempatkan pin di atas atap rumah.');
    }

    map.on('click', function (e) {
        if (!pin) {
            base = { lat: e.latlng.lat, lng: e.latlng.lng };
            setDasar(e.latlng.lat, e.latlng.lng, 'manual');
            taruh(e.latlng.lat, e.latlng.lng, true);
            isiPin(e.latlng.lat, e.latlng.lng, 'Pin manual');
            tampilKonfirm(true);
            setInfo('Pin diletakkan. Zoom dan geser tepat ke atap rumah, lalu centang konfirmasi.');
            return;
        }
        if (base && map.distance([base.lat, base.lng], e.latlng) > BATAS) {
            setInfo('Terlalu jauh dari area pencarian (' + BATAS + ' m). Klik Cari lagi untuk pindah area.', true);
            return;
        }
        pin.setLatLng(e.latlng);
        isiPin(e.latlng.lat, e.latlng.lng, 'Pin disesuaikan');
        setInfo('Titik disesuaikan. Periksa atap rumah lalu centang konfirmasi.');
        syncSimpanBtn();
    });

    if (profilForm) {
        profilForm.addEventListener('input', syncSimpanBtn);
        profilForm.addEventListener('change', syncSimpanBtn);
    }

    initialSnapshot = getFormSnapshot();
    syncSimpanBtn();

    setTimeout(function () { map.invalidateSize(); }, 300);
})();
</script>
@endpush
