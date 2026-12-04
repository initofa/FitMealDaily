@extends('layouts.fitmeal')
@section('title', 'Profil Saya')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
.ak-wrap,
.ak-wrap *,
.ak-wrap *::before,
.ak-wrap *::after {
    box-sizing: border-box;
}

.ak-wrap {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #072E10;
    --sage: #5EA361;
    --mint: #D9EFDD;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --surface: #FFFFFF;
    --soft-green: #E8F4EA;
    --soft-cream: #F4FAF5;
    --soft-gold: #FFFDF6;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);

    position: relative;
    z-index: 1;
    max-width: 720px;
    margin: 0 auto;
    padding: 18px 16px 56px;
    background: transparent !important;
    background-image: none !important;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
    animation: akRise .5s var(--ease) both;
}

:has(> .ak-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
}

@keyframes akRise {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: none; }
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}

@media (prefers-reduced-motion: reduce) {
    .ak-wrap, .ak-wrap *, .ak-wrap *::before, .ak-wrap *::after {
        animation: none !important;
        transition: none !important;
    }
}

.ak-wrap a:focus-visible,
.ak-wrap button:focus-visible,
.ak-wrap input:focus-visible,
.ak-wrap textarea:focus-visible {
    outline: 2px solid var(--g);
    outline-offset: 2px;
}

.ak-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 38px;
    margin-bottom: 16px;
    padding: 0 15px;
    border-radius: 12px;
    background: var(--surface);
    border: 1.5px solid rgba(19, 98, 34, .18);
    color: var(--g);
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 800;
    box-shadow: 0 1px 2px rgba(19, 98, 34, .05), 0 8px 18px -14px rgba(19, 98, 34, .35);
    transition: transform .2s var(--spring), background-color .18s ease, color .18s ease, border-color .18s ease;
}
.ak-back:hover {
    background: var(--g);
    border-color: var(--g);
    color: #FFFFFF;
    transform: translateX(-3px);
}

.ak-card {
    position: relative;
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 24px;
    margin-bottom: 18px;
    box-shadow:
        0 1px 2px rgba(19, 98, 34, .05),
        0 14px 28px -20px rgba(19, 98, 34, .35);
}
@media (max-width: 600px) {
    .ak-card {
        padding: 18px 16px;
        border-radius: 20px;
    }
}

.ak-orders-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    text-decoration: none;
    padding: 16px 20px;
    transition: transform .2s var(--spring), border-color .18s ease, box-shadow .2s ease;
}
.ak-orders-card:hover {
    border-color: var(--g);
    transform: translateY(-2px);
    box-shadow:
        0 4px 10px rgba(19, 98, 34, .08),
        0 18px 32px -18px rgba(19, 98, 34, .42);
}
.ak-orders-left {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}
.ak-orders-ico {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: var(--soft-green);
    color: var(--g);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.ak-orders-title {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--g-ink);
}
.ak-orders-sub {
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
    margin-top: 2px;
    line-height: 1.4;
}
.ak-orders-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.ak-orders-badge {
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--gold);
    color: var(--ink);
    font-size: 11.5px;
    font-weight: 800;
    white-space: nowrap;
}

.ak-google-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: var(--soft-gold);
    border: 1.5px solid rgba(247, 189, 83, .75);
    border-left: 5px solid var(--gold);
    padding: 15px 18px;
    box-shadow: 0 12px 24px -18px rgba(138, 90, 7, .45);
}

.ak-head {
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px dashed var(--line);
}
.ak-head h1 {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: var(--g-ink);
    letter-spacing: -0.02em;
}
.ak-head p {
    margin: 6px 0 0;
    font-size: 13px;
    font-weight: 600;
    color: var(--muted);
    line-height: 1.5;
}

.ak-field {
    margin-bottom: 18px;
}
.ak-field label {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: var(--g-ink);
    margin-bottom: 7px;
}
.ak-field .hint {
    font-weight: 600;
    color: var(--muted);
    font-size: 12px;
    margin-left: 4px;
}

.ak-in {
    width: 100%;
    min-height: 44px;
    padding: 11px 15px;
    border-radius: 12px;
    border: 1.5px solid rgba(19, 98, 34, .18);
    background: var(--soft-cream);
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink);
    outline: none;
    transition: border-color .18s ease, box-shadow .2s ease, background-color .18s ease;
    font-family: inherit;
}
.ak-in::placeholder {
    color: #829686;
    font-weight: 500;
}
.ak-in:focus {
    border-color: var(--g);
    background: var(--surface);
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .12);
}
.ak-in.err {
    border-color: #DC2626;
    background: #FEF2F2;
}
textarea.ak-in {
    resize: vertical;
    min-height: 90px;
    line-height: 1.55;
}

.ak-addr {
    margin-top: 22px;
    padding: 18px;
    border-radius: 20px;
    background: var(--soft-cream);
    border: 1px solid var(--line);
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
    margin-bottom: 16px;
}
.ak-addr-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--g-ink);
}

.ak-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 800;
    transition: all .2s ease;
    border: 1px solid transparent;
}
.ak-status.no {
    background: #FEF2F2;
    color: #991B1B;
    border-color: #FECACA;
}
.ak-status.ok {
    background: var(--soft-green);
    color: var(--g-deep);
    border-color: rgba(19, 98, 34, .22);
}
.ak-status.loading {
    background: var(--soft-gold);
    color: var(--gold-deep);
    border-color: rgba(247, 189, 83, .75);
}
.ak-status.loading svg {
    animation: spin 1s linear infinite;
}

.ak-search {
    position: relative;
    display: flex;
    gap: 8px;
    margin-bottom: 10px;
    align-items: stretch;
}
.ak-search-box {
    position: relative;
    flex: 1;
    min-width: 0;
    display: flex;
    align-items: center;
}
.ak-search-box .ak-in {
    width: 100%;
    padding-right: 76px;
    background: var(--surface);
}
.ak-search-state {
    position: absolute;
    right: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    pointer-events: auto;
}
.ak-spinner {
    width: 16px;
    height: 16px;
    border: 2px solid rgba(19, 98, 34, .2);
    border-top-color: var(--g);
    border-radius: 50%;
    animation: spin .75s linear infinite;
}
.ak-clear-q {
    border: 0;
    background: var(--soft-green);
    color: var(--g-deep);
    width: 24px;
    height: 24px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 13px;
    font-weight: 800;
    line-height: 1;
    transition: background-color .15s ease, color .15s ease;
}
.ak-clear-q:hover {
    background: var(--g);
    color: #FFFFFF;
}

.ak-btn-locate {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 15px;
    border-radius: 12px;
    background: var(--surface);
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .2);
    cursor: pointer;
    font-size: 12.5px;
    font-weight: 800;
    font-family: inherit;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease;
}
.ak-btn-locate:hover {
    background: var(--soft-green);
    border-color: var(--g);
    transform: translateY(-1px);
}
.ak-btn-locate svg {
    width: 17px;
    height: 17px;
}

@media (max-width: 480px) {
    .ak-btn-locate span {
        display: none;
    }
    .ak-btn-locate {
        padding: 0 13px;
    }
}

.ak-suggest {
    list-style: none;
    margin: 0 0 14px;
    padding: 6px;
    background: var(--surface);
    border: 1.5px solid rgba(19, 98, 34, .18);
    border-radius: 16px;
    max-height: 260px;
    overflow-y: auto;
    box-shadow: 0 14px 28px -14px rgba(11, 74, 25, .28);
}
.ak-suggest li {
    margin: 0;
}
.ak-suggest button {
    width: 100%;
    text-align: left;
    padding: 10px 12px;
    background: transparent;
    border: 0;
    border-radius: 12px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    cursor: pointer;
    font-family: inherit;
    line-height: 1.4;
    transition: background-color .14s ease, color .14s ease;
}
.ak-suggest button:hover,
.ak-suggest button.is-active {
    background: var(--soft-green);
    color: var(--g-ink);
}
.ak-suggest button svg {
    flex-shrink: 0;
    color: var(--g);
    margin-top: 2px;
}
.ak-suggest-main {
    display: block;
    font-weight: 700;
    color: var(--g-ink);
}
.ak-suggest-sub {
    display: block;
    font-size: 11.5px;
    font-weight: 500;
    color: var(--muted);
    margin-top: 2px;
}

.ak-info {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--muted);
    line-height: 1.55;
    padding: 12px 15px;
    background: var(--surface);
    border-radius: 12px;
    border: 1px dashed rgba(19, 98, 34, .25);
    margin-bottom: 14px;
}
.ak-info.err {
    color: #991B1B;
    border-color: #FECACA;
    background: #FEF2F2;
    border-style: solid;
}

.ak-map-stage {
    position: relative;
    margin-top: 6px;
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid var(--line);
    box-shadow: 0 14px 28px -18px rgba(11, 74, 25, .35);
    background: var(--soft-green);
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
    background: rgba(255, 255, 255, .92);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(19, 98, 34, .18);
    box-shadow: 0 8px 20px -8px rgba(11, 74, 25, .3);
}
.ak-layer-btn {
    border: 0;
    background: transparent;
    color: var(--ink);
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    padding: 6px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all .18s ease;
}
.ak-layer-btn:hover {
    background: var(--soft-cream);
    color: var(--g);
}
.ak-layer-btn.is-active {
    background: var(--g);
    color: #FFFFFF;
    box-shadow: 0 4px 10px -4px rgba(19, 98, 34, .55);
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
    background: rgba(11, 74, 25, .88);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, .18);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
    pointer-events: none;
}
.ak-map-hud code {
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--gold);
    font-variant-numeric: tabular-nums;
}

.ak-map .leaflet-control-zoom {
    border: 1.5px solid rgba(19, 98, 34, .2) !important;
    border-radius: 12px !important;
    overflow: hidden;
    box-shadow: 0 8px 18px -8px rgba(11, 74, 25, .35) !important;
    margin: 12px 0 0 12px !important;
}
.ak-map .leaflet-control-zoom a {
    width: 34px !important;
    height: 34px !important;
    line-height: 32px !important;
    color: var(--g) !important;
    font-weight: 800 !important;
    background: rgba(255, 255, 255, .96) !important;
}
.ak-map .leaflet-control-zoom a:hover {
    background: var(--soft-cream) !important;
}
.ak-map .leaflet-control-attribution {
    font-size: 10px !important;
    background: rgba(255, 255, 255, .82) !important;
    padding: 1px 6px !important;
}

.ak-map-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    flex-wrap: wrap;
}
.ak-map-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 36px;
    padding: 0 13px;
    border-radius: 11px;
    background: var(--surface);
    color: var(--g);
    border: 1.5px solid rgba(19, 98, 34, .18);
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    font-family: inherit;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease;
}
.ak-map-btn:hover {
    background: var(--soft-cream);
    border-color: var(--g);
    transform: translateY(-1px);
}

.ak-confirm {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    margin-top: 18px;
    padding: 14px 16px;
    background: var(--surface);
    border: 1.5px solid rgba(19, 98, 34, .18);
    border-radius: 14px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    line-height: 1.5;
    transition: border-color .18s ease, background-color .18s ease;
}
.ak-confirm:hover {
    border-color: var(--g);
    background: #FAFDFB;
}
.ak-confirm input[type="checkbox"] {
    margin-top: 2px;
    width: 18px;
    height: 18px;
    accent-color: var(--g);
    cursor: pointer;
    flex-shrink: 0;
}
.ak-confirm input:checked ~ span {
    color: var(--g-deep);
    font-weight: 800;
}

.ak-foot {
    display: flex;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px dashed var(--line);
    margin-top: 22px;
}

.ak-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    border: 0;
    font-family: inherit;
    transition: transform .2s var(--spring), background-color .18s ease, border-color .18s ease, box-shadow .2s ease;
}
.ak-btn.g {
    background: var(--g);
    color: #FFFFFF;
    box-shadow: 0 6px 14px -6px rgba(19, 98, 34, .55);
    width: 100%;
    min-height: 44px;
}
.ak-btn.g:hover:not(:disabled) {
    background: var(--g-deep);
    transform: translateY(-2px);
}
.ak-btn.g:disabled {
    background: #C4D4C8;
    color: #F4F7F5;
    box-shadow: none;
    cursor: not-allowed;
    pointer-events: none;
}

.ak-btn.danger {
    background: var(--surface);
    color: #991B1B;
    border: 1.5px solid #FECACA;
    min-height: 38px;
    padding: 0 16px;
    font-size: 12.5px;
    border-radius: 12px;
}
.ak-btn.danger:hover {
    background: #FEF2F2;
    border-color: #DC2626;
    transform: translateY(-1px);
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
    background: rgba(247, 189, 83, .6);
    border: 2px solid #FFFFFF;
    box-shadow: 0 0 0 4px rgba(19, 98, 34, .3);
}
.ak-pin-inner {
    position: relative;
    z-index: 2;
    width: 34px;
    height: 34px;
    background: radial-gradient(circle at 35% 30%, #1D7F30 0%, #136222 60%, #0B4A19 100%);
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    box-shadow: 0 6px 14px rgba(0, 0, 0, .42), inset 0 -2px 0 rgba(0, 0, 0, .2);
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2.5px solid #FFFFFF;
}
.ak-pin-inner::after {
    content: "";
    width: 10px;
    height: 10px;
    background: var(--gold);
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

    $pesananQuery = \App\Models\Pesanan::where('user_id', $user->id);
    if (\Illuminate\Support\Facades\Schema::hasColumn('pesanan', 'status_pesanan')) {
        $pesananQuery->whereNotIn('status_pesanan', ['selesai', 'dibatalkan']);
    } elseif (\Illuminate\Support\Facades\Schema::hasColumn('pesanan', 'status')) {
        $pesananQuery->whereNotIn('status', ['selesai', 'dibatalkan']);
    }
    $pesananAktifCount = $pesananQuery->count();
@endphp

<div class="ak-wrap">
    <a href="{{ route('katalog.index') }}" class="ak-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        Kembali ke Katalog
    </a>

    <a href="{{ route('pesanan.index') }}" class="ak-card ak-orders-card">
        <div class="ak-orders-left">
            <div class="ak-orders-ico">
                <x-icon name="package" :size="20" />
            </div>
            <div style="min-width:0">
                <div class="ak-orders-title">Pesanan Saya</div>
                <div class="ak-orders-sub">
                    Lihat status pembayaran, jadwal antar harian, dan riwayat order
                </div>
            </div>
        </div>
        <div class="ak-orders-right">
            @if($pesananAktifCount > 0)
                <span class="ak-orders-badge">{{ $pesananAktifCount }} Aktif</span>
            @endif
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#136222" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </div>
    </a>

    @if($user->google_id)
        <div class="ak-card ak-google-card">
            @if($user->avatar)
                <img src="{{ $user->avatar }}" alt="" width="48" height="48" style="border-radius:50%;object-fit:cover;flex-shrink:0;box-shadow:0 4px 10px rgba(0,0,0,0.1)">
            @else
                <div style="width:48px;height:48px;border-radius:50%;background:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(0,0,0,0.05)">
                    <svg width="24" height="24" viewBox="0 0 48 48"><path fill="#4285F4" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#34A853" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#EA4335" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                </div>
            @endif
            <div style="font-size:13.5px;font-weight:600;color:#526856">
                Terhubung dengan Google<br><b style="color:#072E10;font-weight:800">{{ $user->email }}</b>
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
            <label for="no_wa">Nomor WhatsApp</label>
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
                <label for="addrQ">Cari Alamat / Area Peta <span class="hint">(Ketik jalan, kelurahan, kecamatan, atau kota)</span></label>
                <div class="ak-search">
                    <div class="ak-search-box">
                        <input id="addrQ"
                               class="ak-in"
                               type="search"
                               value="{{ old('alamat', $user->alamat) }}"
                               placeholder="Contoh: Jl. Trunojoyo, Bangkalan atau Jl. Raya Telang"
                               autocomplete="off"
                               role="combobox"
                               aria-expanded="false"
                               aria-controls="addrHasil"
                               aria-autocomplete="list">
                        <div class="ak-search-state">
                            <span id="addrSpinner" class="ak-spinner" hidden aria-hidden="true"></span>
                            <button type="button" id="addrClear" class="ak-clear-q" hidden aria-label="Hapus pencarian" title="Hapus pencarian">&times;</button>
                        </div>
                    </div>

                    <button type="button" class="ak-btn-locate" id="addrLocate" title="Gunakan lokasi GPS saat ini">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/><circle cx="12" cy="12" r="8"/></svg>
                        <span>Lokasi Saya</span>
                    </button>
                </div>
            </div>

            <ul class="ak-suggest" id="addrHasil" role="listbox" aria-label="Saran alamat" hidden></ul>

            <div class="ak-info" id="addrInfo">
                Ketik nama jalan, desa/kelurahan, atau kecamatan untuk menampilkan saran lokasi otomatis, atau pakai <strong>Lokasi Saya</strong>.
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
                    Cari dari Alamat Tersimpan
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
                          placeholder="Contoh: Jl. Trunojoyo No. 12, RT 02/RW 03, Bangkalan (Pagar Hijau)">{{ old('alamat', $user->alamat) }}</textarea>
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
            <a href="{{ route('profile.edit') }}" style="font-size:13px;color:#136222;font-weight:800;text-decoration:none">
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
    var DEBOUNCE_MS = 420;
    var MIN_CHARS = 3;
    var cariUrl = @json(route('alamat.cari'));
    var defaultLat = {{ (float) config('fitmeal.dapur_lat', -7.2575) }};
    var defaultLng = {{ (float) config('fitmeal.dapur_lng', 112.7521) }};

    var $ = function (id) { return document.getElementById(id); };
    var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) {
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
            var field = profilForm.querySelector('[name="' + n + '"]');
            return n + ':' + (field ? field.value : '');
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
                    setInfo('Titik disesuaikan di peta. Centang konfirmasi lalu simpan.');
                }
                syncSimpanBtn();
            });
        }
    }

    function splitNama(full) {
        var str = String(full || '').trim();
        var parts = str.split(',').map(function (x) { return x.trim(); }).filter(Boolean);
        if (!parts.length) return { main: str, sub: '' };
        return {
            main: parts[0],
            sub: parts.slice(1, 4).join(', '),
        };
    }

    var searchTimer = null;
    var activeController = null;
    var searchCache = Object.create(null);
    var currentSuggestions = [];
    var activeIndex = -1;
    var suppressNextAutoSearch = false;

    function hideSuggestions() {
        var ul = $('addrHasil');
        ul.hidden = true;
        ul.innerHTML = '';
        currentSuggestions = [];
        activeIndex = -1;
        $('addrQ').setAttribute('aria-expanded', 'false');
    }

    function setLoadingSearch(isLoading) {
        $('addrSpinner').hidden = !isLoading;
    }

    function syncClearBtn() {
        var hasVal = $('addrQ').value.length > 0;
        $('addrClear').hidden = !hasVal;
    }

    function highlightSuggestion(idx) {
        var ul = $('addrHasil');
        var btns = ul.querySelectorAll('button[data-idx]');
        if (!btns.length) return;
        activeIndex = (idx + btns.length) % btns.length;
        btns.forEach(function (b, i) {
            var selected = i === activeIndex;
            b.classList.toggle('is-active', selected);
            b.setAttribute('aria-selected', selected ? 'true' : 'false');
            if (selected) b.scrollIntoView({ block: 'nearest' });
        });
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

        suppressNextAutoSearch = true;
        $('addrQ').value = h.nama;
        if ($('alamat') && !$('alamat').value.trim()) {
            $('alamat').value = h.nama;
        }
        syncClearBtn();

        hideSuggestions();
        tampilKonfirm(true);
        setInfo('Lokasi dipilih! Geser pin bila perlu, centang konfirmasi, lalu simpan.');
        syncSimpanBtn();
    }

    function renderSuggestions(list, queryText) {
        var ul = $('addrHasil');
        ul.innerHTML = '';
        currentSuggestions = list || [];
        activeIndex = -1;

        if (!currentSuggestions.length) {
            ul.hidden = true;
            $('addrQ').setAttribute('aria-expanded', 'false');
            setInfo('Alamat "' + queryText + '" belum ditemukan. Coba tulis nama jalan, desa/kelurahan, kecamatan, atau kota.', true);
            return;
        }

        currentSuggestions.forEach(function (h, idx) {
            var parsed = splitNama(h.nama);
            var li = document.createElement('li');
            var b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('role', 'option');
            b.setAttribute('aria-selected', 'false');
            b.setAttribute('data-idx', String(idx));
            b.innerHTML =
                '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.2 7-11a7 7 0 0 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>' +
                '<span><span class="ak-suggest-main">' + esc(parsed.main) + '</span>' +
                (parsed.sub ? '<span class="ak-suggest-sub">' + esc(parsed.sub) + '</span>' : '') +
                '</span>';
            b.addEventListener('mousedown', function (e) {
                e.preventDefault();
                pilihLokasi(h);
            });
            li.appendChild(b);
            ul.appendChild(li);
        });

        ul.hidden = false;
        $('addrQ').setAttribute('aria-expanded', 'true');
        setInfo('Pilih saran alamat yang sesuai, lalu geser pin bila diperlukan.');
    }

    function jalankanPencarian(rawQuery) {
        var q = String(rawQuery || '').trim().replace(/\s+/g, ' ');
        var key = q.toLowerCase();

        if (activeController) {
            activeController.abort();
            activeController = null;
        }

        if (!q) {
            setLoadingSearch(false);
            hideSuggestions();
            setInfo('Ketik nama jalan, desa/kelurahan, atau kecamatan untuk mencari alamat.');
            return;
        }

        if (q.length < MIN_CHARS) {
            setLoadingSearch(false);
            hideSuggestions();
            setInfo('Ketik minimal ' + MIN_CHARS + ' huruf agar hasil pencarian lebih akurat.');
            return;
        }

        if (Object.prototype.hasOwnProperty.call(searchCache, key)) {
            setLoadingSearch(false);
            renderSuggestions(searchCache[key], q);
            return;
        }

        setLoadingSearch(true);
        setInfo('Mencari alamat "' + q + '"...');

        var controller = new AbortController();
        activeController = controller;

        var center = map.getCenter();
        var url = cariUrl + '?q=' + encodeURIComponent(q) +
            '&lat=' + encodeURIComponent(center.lat.toFixed(6)) +
            '&lng=' + encodeURIComponent(center.lng.toFixed(6));

        fetch(url, {
            headers: { 'Accept': 'application/json' },
            signal: controller.signal,
        })
            .then(function (r) {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(function (d) {
                if (activeController !== controller) return;
                var list = Array.isArray(d.hasil) ? d.hasil : [];
                searchCache[key] = list;
                renderSuggestions(list, q);
            })
            .catch(function (err) {
                if (err && err.name === 'AbortError') return;
                hideSuggestions();
                setInfo('Gagal memuat saran alamat. Periksa koneksi internet Anda.', true);
            })
            .finally(function () {
                if (activeController === controller) {
                    activeController = null;
                    setLoadingSearch(false);
                }
            });
    }

    function jadwalPencarian(delay) {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            jalankanPencarian($('addrQ').value);
        }, typeof delay === 'number' ? delay : DEBOUNCE_MS);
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
                setStatus(true, 'Lokasi Terdeteksi');
                setInfo('GPS terdeteksi' + (accM ? ' (akurasi ±' + accM + ' m)' : '') + '. Geser pin bila perlu, lalu centang konfirmasi.');
                syncSimpanBtn();
            },
            function () {
                setInfo('Gagal mengambil lokasi. Cek izin lokasi browser Anda.', true);
                setStatus(false, 'Gagal mengambil lokasi');
            },
            { enableHighAccuracy: true, maximumAge: 0, timeout: 12000 }
        );
    }

    var addrQEl = $('addrQ');
    addrQEl.addEventListener('input', function () {
        syncClearBtn();
        if (suppressNextAutoSearch) {
            suppressNextAutoSearch = false;
            return;
        }
        jadwalPencarian(DEBOUNCE_MS);
    });

    addrQEl.addEventListener('focus', function () {
        if (addrQEl.value.trim().length >= MIN_CHARS && currentSuggestions.length === 0) {
            jadwalPencarian(120);
        }
    });

    addrQEl.addEventListener('keydown', function (e) {
        var ul = $('addrHasil');
        var isOpen = !ul.hidden && currentSuggestions.length > 0;

        if (e.key === 'ArrowDown') {
            if (isOpen) {
                e.preventDefault();
                highlightSuggestion(activeIndex + 1);
            }
        } else if (e.key === 'ArrowUp') {
            if (isOpen) {
                e.preventDefault();
                highlightSuggestion(activeIndex - 1);
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (isOpen && activeIndex >= 0 && currentSuggestions[activeIndex]) {
                pilihLokasi(currentSuggestions[activeIndex]);
            } else if (isOpen && currentSuggestions[0]) {
                pilihLokasi(currentSuggestions[0]);
            } else {
                jadwalPencarian(0);
            }
        } else if (e.key === 'Escape') {
            hideSuggestions();
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.ak-search, #addrHasil')) {
            hideSuggestions();
        }
    });

    $('addrClear').addEventListener('click', function () {
        clearTimeout(searchTimer);
        if (activeController) {
            activeController.abort();
            activeController = null;
        }
        setLoadingSearch(false);
        addrQEl.value = '';
        syncClearBtn();
        hideSuggestions();
        setInfo('Ketik nama jalan, desa/kelurahan, atau kecamatan untuk mencari alamat.');
        addrQEl.focus();
    });

    $('addrLocate').addEventListener('click', gunakanLokasiSaya);

    var btnSaved = $('btnUseSavedAddr');
    if (btnSaved) {
        btnSaved.addEventListener('click', function () {
            var q = addrQEl.value.trim();
            if (!q) {
                setInfo('Kolom pencarian masih kosong.', true);
                addrQEl.focus();
                return;
            }
            addrQEl.focus();
            jadwalPencarian(0);
        });
    }

    $('btnCenterPin').addEventListener('click', function () {
        if (pin) {
            var ll = pin.getLatLng();
            map.setView(ll, Math.max(map.getZoom(), 19));
            updateHud(ll.lat, ll.lng);
        } else {
            setInfo('Belum ada pin. Ketik alamat di atas atau gunakan Lokasi Saya dulu.', true);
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
        var hasDasar = !isNaN(dasarLat) && !isNaN(dasarLng);

        if (hasDasar) {
            base = { lat: dasarLat, lng: dasarLng };
            ring = L.circle([dasarLat, dasarLng], {
                radius: BATAS, color: '#136222', weight: 1.5, dashArray: '5 6',
                fillColor: '#136222', fillOpacity: .06, interactive: false,
            }).addTo(map);
        } else {
            base = { lat: initialLat, lng: initialLng };
            setDasar(initialLat, initialLng, 'self');
        }

        taruh(initialLat, initialLng, true);
        tampilKonfirm(true);
        setStatus(!hasDasar, hasDasar ? 'Belum disimpan' : 'Lokasi tersimpan');
        map.setView([initialLat, initialLng], 19);
        updateHud(initialLat, initialLng, 'Lokasi tersimpan');
    } else {
        setInfo('Ketik nama jalan, desa/kelurahan, atau kecamatan untuk mencari alamat, atau pakai Lokasi Saya.');
    }

    map.on('click', function (e) {
        if (!pin) {
            base = { lat: e.latlng.lat, lng: e.latlng.lng };
            setDasar(e.latlng.lat, e.latlng.lng, 'manual');
            taruh(e.latlng.lat, e.latlng.lng, true);
            isiPin(e.latlng.lat, e.latlng.lng, 'Pin manual');
            tampilKonfirm(true);
            setInfo('Pin diletakkan. Geser bila perlu, lalu centang konfirmasi.');
            return;
        }
        if (base && map.distance([base.lat, base.lng], e.latlng) > BATAS) {
            setInfo('Terlalu jauh dari area pencarian (' + BATAS + ' m). Ketik alamat baru di kolom pencarian untuk pindah area.', true);
            return;
        }
        pin.setLatLng(e.latlng);
        isiPin(e.latlng.lat, e.latlng.lng, 'Pin disesuaikan');
        setInfo('Titik disesuaikan. Periksa pin lalu centang konfirmasi.');
        syncSimpanBtn();
    });

    if (profilForm) {
        profilForm.addEventListener('input', syncSimpanBtn);
        profilForm.addEventListener('change', syncSimpanBtn);
    }

    syncClearBtn();
    initialSnapshot = getFormSnapshot();
    syncSimpanBtn();

    setTimeout(function () { map.invalidateSize(); }, 300);
})();
</script>
@endpush
