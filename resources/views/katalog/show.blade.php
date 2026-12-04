@extends('layouts.fitmeal')
@section('title', $paket->nama)
@use('App\Support\Fmt')

@section('content')
@include('partials.fp')

@php
  // Foto base64 JANGAN dicetak ke HTML (error FUNCTION_RESPONSE_PAYLOAD_TOO_LARGE di Vercel);
  // cukup beri URL /gambar/{tipe}/{id}.
  $resolveImg = function ($record, string $tipe) {
    $raw = trim((string) ($record->gambar_url ?? $record->gambar ?? $record->foto_url ?? $record->foto ?? $record->image ?? ''));
    if ($raw === '') return null;
    if (\Illuminate\Support\Str::startsWith($raw, ['http://', 'https://'])) return $raw;
    if (\Illuminate\Support\Str::startsWith($raw, 'data:') || strlen($raw) > 512) {
      $ver = $record->updated_at ? $record->updated_at->getTimestamp() : null;
      return route('gambar.tampil', array_filter(['tipe' => $tipe, 'id' => $record->id, 'v' => $ver]));
    }
    $clean = preg_replace('#^/?(storage|public)/#', '', ltrim($raw, '/'));
    if (!file_exists(public_path('storage/' . $clean)) && file_exists(public_path($clean))) return asset($clean);
    return asset('storage/' . $clean);
  };
  $imgUrl = $resolveImg($paket, 'paket');
  $kategori = $paket->kategori->nama ?? 'Paket Diet';
  $gratisKm = config('fitmeal.gratis_km', 5);

  // Filter diskon: HANYA yang aktif, tidak memiliki limit pesanan, dan terbaru (1 promo terkini)
  $rawPromos = collect($promos ?? $diskons ?? []);
  $filteredPromos = $rawPromos->filter(function ($d) {
    $get = fn (string $key) => is_array($d) ? ($d[$key] ?? null) : ($d->{$key} ?? null);

    $activeFlag = $get('is_active') ?? $get('aktif') ?? $get('active');
    if ($activeFlag !== null && !$activeFlag) {
      return false;
    }

    $statusStr = strtolower((string) ($get('status') ?? ''));
    if ($statusStr !== '' && in_array($statusStr, ['nonaktif', 'inactive', 'expired', 'habis', 'draft'], true)) {
      return false;
    }

    $mulai = $get('berlaku_mulai') ?? $get('tanggal_mulai') ?? $get('mulai_berlaku') ?? $get('start_date');
    if (!empty($mulai) && now()->lt(\Carbon\Carbon::parse($mulai))) {
      return false;
    }

    $sampai = $get('berlaku_sampai') ?? $get('tanggal_selesai') ?? $get('akhir_berlaku') ?? $get('end_date') ?? $get('expired_at');
    if (!empty($sampai) && now()->gt(\Carbon\Carbon::parse($sampai))) {
      return false;
    }

    $limitKeys = ['limit_pesanan', 'batas_pesanan', 'max_pesanan', 'maks_pesanan', 'kuota', 'quota', 'max_usage', 'usage_limit', 'batas_penggunaan', 'limit'];
    foreach ($limitKeys as $key) {
      $val = $get($key);
      if ($val !== null && $val !== '' && is_numeric($val) && (int) $val > 0) {
        return false;
      }
    }

    return true;
  })
  ->sortByDesc(function ($d) {
    $created = is_array($d) ? ($d['created_at'] ?? null) : ($d->created_at ?? null);
    if (!empty($created)) {
      return \Carbon\Carbon::parse($created)->timestamp;
    }
    $id = is_array($d) ? ($d['id'] ?? 0) : ($d->id ?? 0);
    return (int) $id;
  })
  ->take(1)
  ->values();
@endphp

<style>
  /* ============================================================
     Samakan dengan Katalog: wrapper langsung .fm-det transparan
     ============================================================ */
  :has(> .fm-det) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  .fm-det, .fm-det *, .fm-det *::before, .fm-det *::after { box-sizing: border-box; }
  .fm-det { width: 100%; max-width: 1100px; margin: 0 auto; padding: 18px 16px 64px; font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif; color: #1E3322; background: transparent !important; }

  .fm-det-back { display: inline-flex; align-items: center; gap: 7px; margin-bottom: 18px; padding: 10px 18px; border-radius: 999px; background: #fff; border: 1.5px solid rgba(19,98,34,.16); color: #136222; font-size: 13px; font-weight: 700; text-decoration: none; transition: .22s; animation: fmUp .5s backwards; }
  .fm-det-back:hover { background: #136222; color: #fff; transform: translateX(-4px); }

  .fm-det-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px; align-items: start; }
  .fm-det-left { position: sticky; top: 110px; animation: fmUp .6s cubic-bezier(.2,.8,.2,1) backwards; }
  @media (max-width: 860px) { .fm-det-grid { grid-template-columns: minmax(0, 1fr); gap: 20px; } .fm-det-left { position: static; width: 100%; max-width: 540px; margin: 0 auto; } }

  .fm-det-frame { padding: 12px; border-radius: 32px; background: #fff; border: 1px solid rgba(19,98,34,.1); box-shadow: 0 22px 48px rgba(7,38,13,.12); }
  /* Gambar 1:1 */
  .fm-det-media { position: relative; width: 100%; aspect-ratio: 1 / 1; overflow: hidden; border-radius: 22px; background: linear-gradient(135deg, #EDF6EE, #DCEEDF); }
  .fm-det-media img { position: absolute; inset: 0; z-index: 1; width: 100%; height: 100%; object-fit: cover; animation: fmZoom 1.1s ease backwards; transition: transform .7s cubic-bezier(.2,.8,.2,1); }
  .fm-det-frame:hover .fm-det-media img { transform: scale(1.08); }
  .fm-det-ph { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; color: #136222; font-size: 13px; font-weight: 700; }
  .fm-det-badge { position: absolute; z-index: 2; padding: 7px 14px; border-radius: 999px; font-size: 12px; font-weight: 800; backdrop-filter: blur(8px); animation: fmPop .5s .35s cubic-bezier(.34,1.5,.64,1) backwards; }
  .fm-det-badge.cat { top: 14px; left: 14px; background: rgba(255,255,255,.92); color: #136222; }
  .fm-det-badge.kcal { right: 14px; bottom: 14px; background: rgba(7,38,13,.82); color: #F7BD53; }

  .fm-det-right { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
  .fm-det-panel { padding: 22px; border-radius: 26px; background: #fff; border: 1px solid rgba(19,98,34,.1); box-shadow: 0 10px 26px rgba(19,98,34,.06); animation: fmUp .6s cubic-bezier(.2,.8,.2,1) backwards; }
  .fm-det-panel:nth-child(2) { animation-delay: .12s; }
  .fm-det-panel:nth-child(3) { animation-delay: .24s; }
  .fm-det-title { margin: 0 0 10px; font-size: clamp(24px, 3.4vw, 34px); font-weight: 800; line-height: 1.2; letter-spacing: -.025em; color: #1E3322; }
  .fm-det-desc { margin: 0 0 18px; font-size: 14.5px; line-height: 1.7; color: #526856; }
  .fm-det-pricebox { display: flex; flex-wrap: wrap; align-items: baseline; gap: 6px; padding: 16px 20px; margin-bottom: 14px; border-radius: 18px; background: linear-gradient(120deg, #07260D, #17732A, #07260D); background-size: 220% 100%; animation: fmSlide 8s ease infinite; }
  .fm-det-pricebox b { font-size: 28px; font-weight: 800; color: #F7BD53; }
  .fm-det-pricebox span { font-size: 13px; color: rgba(255,255,255,.82); }
  .fm-det-pills { display: flex; flex-wrap: wrap; gap: 8px; }
  .fm-det-pills span { padding: 6px 12px; border-radius: 999px; background: #EDF6EE; color: #136222; font-size: 12px; font-weight: 700; }
  .fm-det-pills span.warn { background: #FFF8E7; color: #8A5200; }

  .fm-det-sec { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 0 0 14px; font-size: 16px; font-weight: 800; color: #136222; }
  .fm-det-sec small { padding: 4px 11px; border-radius: 999px; background: #F7BD53; color: #07260D; font-size: 11.5px; }
  .fm-det-list { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; }
  .fm-det-list li { animation: fmSide .5s cubic-bezier(.2,.8,.2,1) backwards; animation-delay: calc(.3s + var(--i) * .07s); }
  .fm-det-item { display: flex; align-items: center; gap: 13px; width: 100%; padding: 9px 14px 9px 9px; border-radius: 18px; border: 1px solid rgba(19,98,34,.1); background: #FBF7EC; color: #1E3322; font-family: inherit; text-align: left; cursor: pointer; transition: .25s; }
  .fm-det-item:hover { background: #fff; border-color: #136222; transform: translateX(6px); box-shadow: 0 10px 22px rgba(19,98,34,.12); }
  .fm-det-thumb { position: relative; flex: 0 0 62px; width: 62px; aspect-ratio: 1 / 1; display: grid; place-items: center; overflow: hidden; border-radius: 14px; background: #E3F0E5; color: #136222; }
  .fm-det-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
  .fm-det-item:hover .fm-det-thumb img { transform: scale(1.15); }
  .fm-det-info { flex: 1; min-width: 0; }
  .fm-det-info b { display: block; font-size: 14px; font-weight: 800; }
  .fm-det-info span { font-size: 12px; color: #526856; }
  .fm-det-go { display: inline-flex; color: #136222; transition: transform .25s; }
  .fm-det-item:hover .fm-det-go { transform: translateX(4px); }

  .fm-det-note { margin: 0 0 14px; font-size: 13px; line-height: 1.6; color: #526856; }
  .fm-det-btn { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 16px 20px; border-radius: 999px; background: linear-gradient(135deg, #1B8230, #0D4A19); color: #fff; font-size: 15px; font-weight: 800; text-decoration: none; transition: .25s; }
  .fm-det-btn:hover { color: #fff; transform: translateY(-3px); box-shadow: 0 14px 28px rgba(19,98,34,.32); }
  .fm-det-btn::after { content: ''; position: absolute; inset: 0; background: linear-gradient(110deg, transparent 35%, rgba(255,255,255,.35) 50%, transparent 65%); transform: translateX(-100%); animation: fmShine 3.2s ease infinite; pointer-events: none; }
  .fm-det-role { padding: 14px 16px; border-radius: 14px; background: #FFF8E7; color: #7A4900; font-size: 13.5px; font-weight: 600; text-align: center; }

  .fm-dlg { width: calc(100% - 32px); max-width: 400px; max-height: calc(100vh - 32px); margin: auto; padding: 0; border: 0; border-radius: 28px; background: #fff; color: #1E3322; box-shadow: 0 30px 70px rgba(0,0,0,.35); font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif; }
  .fm-dlg[open] { animation: fmPop .4s cubic-bezier(.34,1.45,.64,1); }
  .fm-dlg::backdrop { background: rgba(7,38,13,.68); backdrop-filter: blur(8px); }
  .fm-dlg .fm-det-media { border-radius: 0; }
  .fm-dlg-body { padding: 20px 22px 24px; }
  .fm-dlg-body h3 { margin: 10px 0 8px; font-size: 21px; font-weight: 800; }
  .fm-dlg-body p { margin: 0; font-size: 14px; line-height: 1.65; color: #526856; }
  .fm-dlg-close { position: absolute; top: 12px; right: 12px; z-index: 3; width: 36px; height: 36px; border: 0; border-radius: 50%; background: #fff; color: #136222; font-weight: 800; cursor: pointer; box-shadow: 0 6px 16px rgba(0,0,0,.18); transition: .25s; }
  .fm-dlg-close:hover { background: #136222; color: #fff; transform: rotate(90deg); }

  @keyframes fmUp { from { opacity: 0; translate: 0 26px; } }
  @keyframes fmSide { from { opacity: 0; translate: 30px 0; } }
  @keyframes fmPop { from { opacity: 0; scale: .8; } }
  @keyframes fmZoom { from { scale: 1.2; opacity: 0; } }
  @keyframes fmSlide { 50% { background-position: 100% 0; } }
  @keyframes fmShine { 55%, 100% { transform: translateX(100%); } }
  @media (prefers-reduced-motion: reduce) {
    .fm-det *, .fm-det *::after, .fm-dlg, .fm-dlg * { animation: none !important; transition: none !important; }
  }
</style>

<div class="fm-det">
  <a href="{{ route('katalog.index') }}" class="fm-det-back">
    <x-fp-i name="back" :size="15" /> Kembali ke Katalog
  </a>

  @if($filteredPromos->count() > 0)
    <div style="margin-bottom:18px">@include('partials.promo', ['promos' => $filteredPromos])</div>
  @endif

  <div class="fm-det-grid">
    <div class="fm-det-left">
      <div class="fm-det-frame">
        <div class="fm-det-media">
          <div class="fm-det-ph"><x-fp-i name="utensils" :size="44" /><span>{{ $kategori }}</span></div>
          @if($imgUrl)
            <img src="{{ $imgUrl }}" alt="{{ $paket->nama }}" onerror="this.remove()">
          @endif
          <span class="fm-det-badge cat">{{ $kategori }}</span>
          @if(!empty($paket->kalori))
            <span class="fm-det-badge kcal">{{ $paket->kalori }} kkal / hari</span>
          @endif
        </div>
      </div>
    </div>

    <div class="fm-det-right">
      <section class="fm-det-panel">
        <h1 class="fm-det-title">{{ $paket->nama }}</h1>
        <p class="fm-det-desc">{{ $paket->deskripsi }}</p>
        <div class="fm-det-pricebox"><b>{{ Fmt::rp($paket->harga_per_hari) }}</b><span>/ hari</span></div>
      </section>

      <section class="fm-det-panel">
        <h2 class="fm-det-sec">Menu di dalam paket <small>{{ count($paket->menus) }} menu</small></h2>
        <ul class="fm-det-list">
          @forelse($paket->menus as $m)
            @php $mImg = $resolveImg($m, 'menu'); @endphp
            <li style="--i: {{ min($loop->index, 8) }}">
              <button type="button" class="fm-det-item" data-menu="menu-dlg-{{ $loop->index }}">
                <span class="fm-det-thumb">
                  <x-fp-i name="utensils" :size="22" />
                  @if($mImg)<img src="{{ $mImg }}" alt="" loading="lazy" onerror="this.remove()">@endif
                </span>
                <span class="fm-det-info">
                  <b>{{ $m->nama }}</b>
                  <span>{{ !empty($m->kalori) ? $m->kalori . ' kkal' : 'Lihat detail' }}</span>
                </span>
                <span class="fm-det-go"><x-fp-i name="arrow" :size="16" /></span>
              </button>

              <dialog class="fm-dlg" id="menu-dlg-{{ $loop->index }}" aria-label="{{ $m->nama }}">
                <form method="dialog"><button class="fm-dlg-close" aria-label="Tutup">✕</button></form>
                <div class="fm-det-media">
                  <div class="fm-det-ph"><x-fp-i name="utensils" :size="40" /></div>
                  @if($mImg)<img src="{{ $mImg }}" alt="{{ $m->nama }}" loading="lazy" onerror="this.remove()">@endif
                </div>
                <div class="fm-dlg-body">
                  <div class="fm-det-pills">
                    <span>{{ ($m->jenis ?? 'makanan') === 'minuman' ? 'Minuman' : 'Makanan' }}</span>
                    @if(!empty($m->kalori))<span class="warn">{{ $m->kalori }} kkal</span>@endif
                    @if(!empty($m->estimasi_waktu_masak))<span>Siap {{ $m->estimasi_waktu_masak }} menit</span>@endif
                  </div>
                  <h3>{{ $m->nama }}</h3>
                  <p>{{ $m->deskripsi ?: 'Menu sehat yang diracik segar dengan takaran nutrisi terukur.' }}</p>
                </div>
              </dialog>
            </li>
          @empty
            <li style="--i:0;color:#526856;font-size:13.5px">Daftar menu belum diinput.</li>
          @endforelse
        </ul>
      </section>

      <section class="fm-det-panel">
        @auth
          @if(auth()->user()->hasRole('pelanggan'))
            <a href="{{ route('checkout.index', ['paket' => $paket->id]) }}" class="fm-det-btn">Atur &amp; Tambah ke Keranjang <x-fp-i name="arrow" :size="18" /></a>
          @else
            <div class="fm-det-role">Akun admin/dapur tidak dapat memesan sebagai pelanggan.</div>
          @endif
        @else
          <a href="{{ route('login') }}" class="fm-det-btn">Masuk untuk Memesan <x-fp-i name="arrow" :size="18" /></a>
        @endauth
      </section>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('[data-menu]').forEach((btn) => {
  const dlg = document.getElementById(btn.dataset.menu);
  btn.addEventListener('click', () => dlg.showModal());
  dlg.addEventListener('click', (e) => { if (e.target === dlg) dlg.close(); });
});
</script>
@endsection
