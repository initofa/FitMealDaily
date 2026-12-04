@extends('layouts.fitmeal')
@section('title', 'Katalog Katering Diet')
@use('App\Support\Fmt')

@section('content')
@include('partials.fp')

@php
  $user = auth()->user();
  $isPelanggan = $user && method_exists($user, 'hasRole') && $user->hasRole('pelanggan');

  $rawPakets = collect($pakets ?? []);
  $rawMenus = collect($menus ?? $itemMenus ?? (class_exists(\App\Models\Menu::class) ? \App\Models\Menu::latest('id')->get() : []));

  // Foto disimpan sebagai base64 di database. JANGAN dicetak ke HTML (bisa puluhan MB -> error
  // FUNCTION_RESPONSE_PAYLOAD_TOO_LARGE di Vercel). Cukup beri URL /gambar/{tipe}/{id}.
  $resolveImg = function ($record, string $tipe) {
    $raw = $record->gambar_url ?? $record->gambar ?? $record->foto_url ?? $record->foto ?? $record->thumbnail ?? $record->image ?? null;

    if (!$raw || !is_string($raw) || trim($raw) === '') {
      return null;
    }

    $raw = trim($raw);

    // URL biasa (mis. Supabase Storage): pakai langsung.
    if (\Illuminate\Support\Str::startsWith($raw, ['http://', 'https://'])) {
      return $raw;
    }

    // base64 / data URI: sajikan lewat rute gambar (kecil di HTML, bisa di-cache browser).
    if (\Illuminate\Support\Str::startsWith($raw, 'data:') || strlen($raw) > 512) {
      $ver = $record->updated_at ? $record->updated_at->getTimestamp() : null;

      return route('gambar.tampil', array_filter(['tipe' => $tipe, 'id' => $record->id, 'v' => $ver]));
    }

    $clean = preg_replace('#^/?(storage|public)/#', '', ltrim($raw, '/'));
    if (file_exists(public_path('storage/' . $clean))) {
      return asset('storage/' . $clean);
    }
    if (file_exists(public_path($clean))) {
      return asset($clean);
    }

    return asset('storage/' . $clean);
  };

  $katalogItems = collect();

  foreach ($rawPakets as $p) {
    $katNama = $p->kategori->nama ?? 'Paket Diet';
    $katalogItems->push([
      'id' => (int) $p->id,
      'type' => 'paket',
      'typeLabel' => 'Paket',
      'badgeLeft' => $katNama,
      'kalori' => $p->kalori ?? null,
      'waktu' => null,
      'nama' => $p->nama ?? 'Paket Diet',
      'deskripsi' => $p->deskripsi ?? 'Paket katering diet harian bergizi seimbang disiapkan segar.',
      'harga' => (int) ($p->harga_per_hari ?? 0),
      'hargaUnit' => '/ hari',
      'isPaket' => true,
      'canOrder' => false,
      'image' => $resolveImg($p, 'paket'),
      'url' => route('katalog.show', $p),
      'search' => strtolower(($p->nama ?? '') . ' ' . ($p->deskripsi ?? '') . ' ' . $katNama . ' paket ' . ($p->kalori ?? '')),
    ]);
  }

  foreach ($rawMenus as $m) {
    $jenis = ($m->jenis ?? 'makanan') === 'minuman' ? 'minuman' : 'makanan';
    $typeLabel = $jenis === 'minuman' ? 'Minuman' : 'Makanan';
    $hargaSatuan = (int) round((float) ($m->harga ?? 0));
    $aktifFlag = $m->is_active ?? $m->aktif ?? $m->tersedia ?? true;
    $dijualFlag = $m->dijual_terpisah ?? $m->is_dijual ?? true;
    $canOrder = $hargaSatuan > 0 && (bool) $aktifFlag && (bool) $dijualFlag;

    $katalogItems->push([
      'id' => (int) $m->id,
      'type' => $jenis,
      'typeLabel' => $typeLabel,
      'badgeLeft' => $typeLabel,
      'kalori' => $m->kalori ?? null,
      'waktu' => $m->estimasi_waktu_masak ?? null,
      'nama' => $m->nama ?? ('Menu ' . $typeLabel),
      'deskripsi' => $m->deskripsi ?: ('Menu ' . strtolower($typeLabel) . ' diet sehat yang diracik segar dengan takaran nutrisi terukur.'),
      'harga' => $hargaSatuan,
      'hargaUnit' => $jenis === 'minuman' ? '/ botol' : '/ porsi',
      'isPaket' => false,
      'canOrder' => $canOrder,
      'image' => $resolveImg($m, 'menu'),
      'url' => route('katalog.index'),
      'search' => strtolower(($m->nama ?? '') . ' ' . ($m->deskripsi ?? '') . ' ' . $jenis . ' ' . ($m->kalori ?? '')),
    ]);
  }

  $countAll = $katalogItems->count();
  $countPaket = $katalogItems->where('type', 'paket')->count();
  $countMakanan = $katalogItems->where('type', 'makanan')->count();
  $countMinuman = $katalogItems->where('type', 'minuman')->count();

  // Filter diskon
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
  .fm-cat-wrap, .fm-cat-wrap *, .fm-cat-wrap *::before, .fm-cat-wrap *::after,
  .fm-menu-modal, .fm-menu-modal *, .fm-menu-modal *::before, .fm-menu-modal *::after { box-sizing: border-box; }

  .fm-cat-wrap,
  .fm-menu-modal {
    --g: #136222;
    --g-mid: #166F27;
    --g-deep: #0B4A19;
    --g-ink: #07260D;
    --sage: #5EA361;
    --gold: #F7BD53;
    --gold-deep: #8A5A07;
    --surface: #FFFFFF;
    --tint: #EDF6EE;
    --warm: #FBF7EC;
    --warm-soft: #FFF8E7;
    --ink: #1E3322;
    --muted: #526856;
    --line: rgba(19, 98, 34, .13);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
    color: var(--ink);
  }

  .fm-cat-wrap {
    width: 100%; max-width: 1180px; margin: 0 auto; padding: 16px 16px 64px;
    background: transparent !important;
  }

  :has(> .fm-cat-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  /* JUDUL */
  .fm-head { margin: 8px auto 22px; max-width: 640px; text-align: center; animation: fmUp .6s var(--ease) backwards; }
  .fm-head h1 { margin: 0 0 8px; font-size: clamp(26px, 3.8vw, 36px); font-weight: 800; line-height: 1.2; letter-spacing: -.02em; color: var(--g-ink); }
  .fm-head h1 em { font-style: normal; color: var(--g); }
  .fm-head p { margin: 0; font-size: 14px; line-height: 1.6; color: var(--muted); }

  /* SEARCH & CHIPS */
  .fm-cat-bar { margin-bottom: 24px; animation: fmUp .6s .1s var(--ease) backwards; }
  .fm-cat-search-box { position: relative; display: flex; align-items: center; max-width: 640px; margin: 0 auto 16px; }
  .fm-cat-search-ico { position: absolute; left: 20px; display: inline-flex; color: var(--g); pointer-events: none; }
  .fm-cat-search-input {
    width: 100%; height: 54px; padding: 0 48px 0 52px; border-radius: 999px;
    border: 1.5px solid rgba(19,98,34,.14); background: var(--surface); color: var(--ink);
    font: 500 14.5px inherit; font-family: inherit; outline: none;
    box-shadow: 0 8px 24px rgba(19,98,34,.07); transition: .25s ease;
  }
  .fm-cat-search-input:focus { border-color: var(--g); box-shadow: 0 0 0 5px rgba(19,98,34,.1), 0 12px 28px rgba(19,98,34,.12); }
  .fm-cat-clear { position: absolute; right: 14px; width: 28px; height: 28px; border: 0; border-radius: 50%; background: #EDF6EE; color: var(--g); cursor: pointer; display: none; align-items: center; justify-content: center; transition: .25s; }
  .fm-cat-clear:hover { background: var(--g); color: #fff; transform: rotate(90deg); }

  .fm-cat-chips { position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; width: fit-content; max-width: 100%; margin: 0 auto; padding: 0; }
  .fm-chip-glider { position: absolute; top: 0; left: 0; width: 0; height: 0; border-radius: 999px; background: var(--g); box-shadow: 0 8px 18px rgba(19,98,34,.3); transition: all .4s cubic-bezier(.34,1.4,.64,1); }
  .fm-cat-chip { position: relative; display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 999px; border: 1.5px solid rgba(19,98,34,.14); background: transparent; color: var(--ink); font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; transition: color .25s, border-color .25s, transform .15s; }
  .fm-cat-chip:hover { border-color: var(--g); }
  .fm-cat-chip:active { transform: scale(.95); }
  .fm-cat-chip.is-active { color: #fff; border-color: transparent; }
  .fm-cat-chip-count { padding: 2px 8px; border-radius: 999px; background: rgba(247,189,83,.32); color: var(--g-ink); font-size: 11px; font-weight: 800; }
  .fm-cat-chip.is-active .fm-cat-chip-count { background: var(--gold); }

  /* GRID & CARD */
  .fm-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; align-content: start; perspective: 1200px; }
  @media (max-width: 960px) { .fm-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 580px) { .fm-cat-grid { grid-template-columns: 1fr; } }

  .fm-pkg-card {
    --rx: 0deg; --ry: 0deg; --mx: 50%; --my: 50%;
    position: relative; min-width: 0; display: flex; flex-direction: column; padding: 10px;
    background: var(--surface); border: 1px solid var(--line); border-radius: 28px;
    box-shadow: 0 1px 2px rgba(19,98,34,.05), 0 14px 28px -20px rgba(19,98,34,.35);
    transform: rotateX(var(--rx)) rotateY(var(--ry));
    transition: transform .18s ease-out, translate .3s ease, box-shadow .3s ease, border-color .3s ease;
  }
  .fm-pkg-card:hover { translate: 0 -8px; border-color: rgba(19,98,34,.3); box-shadow: 0 22px 36px -20px rgba(19,98,34,.45); }
  .fm-pkg-card::after { content: ''; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; background: radial-gradient(260px circle at var(--mx) var(--my), rgba(247,189,83,.18), transparent 70%); transition: opacity .3s; }
  .fm-pkg-card:hover::after { opacity: 1; }

  /* Gambar 1:1 */
  .fm-pkg-media { position: relative; width: 100%; aspect-ratio: 1 / 1; overflow: hidden; border-radius: 20px; background: linear-gradient(135deg, #EDF6EE, #DCEEDF); cursor: pointer; }
  .fm-pkg-media img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .7s var(--ease); }
  .fm-pkg-card:hover .fm-pkg-media img { transform: scale(1.1) rotate(1.5deg); }
  .fm-pkg-media::before { content: ''; position: absolute; inset: 0; z-index: 1; pointer-events: none; background: linear-gradient(115deg, transparent 35%, rgba(255,255,255,.45) 50%, transparent 65%); transform: translateX(-110%); }
  .fm-pkg-card:hover .fm-pkg-media::before { transform: translateX(110%); transition: transform .8s ease; }
  .fm-pkg-placeholder { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; color: var(--g); font-size: 13px; font-weight: 700; text-align: center; padding: 16px; }
  .fm-pkg-badge-cat, .fm-pkg-badge-kcal { position: absolute; z-index: 2; padding: 6px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 800; backdrop-filter: blur(8px); }
  .fm-pkg-badge-cat { top: 12px; left: 12px; background: rgba(255,255,255,.92); color: var(--g); }
  .fm-pkg-badge-cat.is-drink { color: #165B7A; }
  .fm-pkg-badge-kcal { right: 12px; bottom: 12px; background: rgba(7,38,13,.82); color: var(--gold); }

  .fm-pkg-body { flex: 1; display: flex; flex-direction: column; padding: 16px 8px 8px; }
  .fm-pkg-title { margin: 0 0 6px; font-size: 18px; font-weight: 800; line-height: 1.3; color: var(--g-ink); }
  .fm-pkg-desc { flex: 1; margin: 0 0 16px; font-size: 13.5px; line-height: 1.55; color: var(--muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  .fm-pkg-foot { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 14px; border-top: 1px dashed rgba(19,98,34,.18); }
  .fm-pkg-price { font-size: 18.5px; font-weight: 800; line-height: 1.15; color: var(--g); }
  .fm-pkg-price small { font-size: 11.5px; font-weight: 600; color: var(--muted); }
  .fm-pkg-custom-tag { display: block; font-size: 13.5px; font-weight: 800; color: var(--g); }

  .fm-pkg-actions { display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0; }
  .fm-pkg-cta {
    position: relative; z-index: 2; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    padding: 10px 15px; border: 1.5px solid transparent; border-radius: 999px;
    background: linear-gradient(135deg, #1B8230, #0D4A19); color: #fff; font-family: inherit;
    font-size: 12.5px; font-weight: 800; text-decoration: none; white-space: nowrap; cursor: pointer;
    box-shadow: 0 8px 18px -8px rgba(19,98,34,.5);
    transition: transform .2s var(--spring), box-shadow .2s, background .2s, border-color .2s;
  }
  .fm-pkg-cta:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 12px 22px -8px rgba(19,98,34,.6); }
  .fm-pkg-cta:active { transform: scale(.96); }
  .fm-pkg-cta svg { transition: transform .25s; }
  .fm-pkg-cta:hover svg { transform: translateX(3px); }
  .fm-pkg-cta.is-secondary {
    padding: 10px 14px; background: #EDF6EE; border-color: rgba(19,98,34,.18); color: var(--g); box-shadow: none;
  }
  .fm-pkg-cta.is-secondary:hover { background: #fff; border-color: var(--g); color: var(--g-deep); }
  .fm-pkg-cta.is-added { background: linear-gradient(135deg, #16A34A, #136222); }
  .fm-pkg-cta:disabled { opacity: .65; pointer-events: none; }
  .fm-ripple { position: absolute; border-radius: 50%; background: rgba(255,255,255,.55); pointer-events: none; transform: scale(0); animation: fmRipple .6s ease-out forwards; }

  /* EMPTY & PAGER */
  .fm-cat-empty { min-height: 340px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 40px 20px; animation: fmUp .4s ease backwards; }
  .fm-cat-empty[hidden] { display: none; }
  .fm-empty-ico { margin-bottom: 14px; color: var(--g); animation: fmBob 2s ease-in-out infinite; }
  .fm-cat-empty b { margin-bottom: 4px; font-size: 17px; color: var(--g-ink); }
  .fm-cat-empty span { font-size: 13.5px; color: var(--muted); }
  .fm-cat-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 30px; }
  .fm-cat-pg-info { font-size: 13px; color: var(--muted); }
  .fm-cat-pg-btns { display: flex; flex-wrap: wrap; gap: 6px; }
  .fm-cat-pg-btn { min-width: 40px; height: 40px; padding: 0 13px; border-radius: 13px; border: 1px solid rgba(19,98,34,.18); background: var(--surface); color: var(--ink); font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; transition: .2s; }
  .fm-cat-pg-btn:hover:not(:disabled) { border-color: var(--g); transform: translateY(-3px); }
  .fm-cat-pg-btn.is-active { background: var(--g); border-color: var(--g); color: #fff; box-shadow: 0 8px 16px rgba(19,98,34,.28); }
  .fm-cat-pg-btn:disabled { opacity: .4; cursor: not-allowed; }

  /* ============================================================
     MODAL DETAIL & TAMBAH KERANJANG (TANPA KUSTOMISASI)
     ============================================================ */
  .fm-menu-modal {
    position: fixed; inset: 0; z-index: 999;
    display: grid; place-items: center; padding: 16px;
    background: rgba(7, 38, 13, .72);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    animation: fmFade .25s ease;
  }
  .fm-menu-modal[hidden] { display: none !important; }
  .fm-menu-modal.is-closing { animation: fmFade .2s ease reverse forwards; }

  .fm-menu-modal-card {
    position: relative; width: 100%; max-width: 860px; max-height: calc(100dvh - 32px);
    overflow: hidden; display: grid; grid-template-columns: .9fr 1.1fr;
    background: #FFFFFF !important;
    color: var(--ink);
    border-radius: 28px;
    border: 1px solid rgba(19, 98, 34, .14);
    box-shadow: 0 32px 70px rgba(0, 0, 0, .38);
    animation: fmPop .42s cubic-bezier(.34, 1.45, .64, 1);
  }

  /* Kolom Kiri Modal: Foto atau Showcase Nutrisi Hijau Hutan */
  .fm-menu-modal-media {
    position: relative; width: 100%; min-height: 340px; height: 100%; overflow: hidden;
    background:
      radial-gradient(95% 110% at 15% 10%, #1F8A35 0%, rgba(31, 138, 53, 0) 60%),
      #0B4A19;
    display: flex; flex-direction: column; justify-content: space-between;
  }
  .fm-menu-modal-media::after {
    content: ""; position: absolute; right: -70px; bottom: -70px; width: 280px; height: 280px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    pointer-events: none;
  }
  .fm-menu-modal-media img {
    position: absolute; inset: 0; z-index: 2; width: 100%; height: 100%; object-fit: cover;
    animation: fmZoom .8s ease backwards;
  }
  .fm-m-showcase {
    position: relative; z-index: 1; height: 100%; padding: 26px 24px;
    display: flex; flex-direction: column; justify-content: space-between; color: #fff;
  }
  .fm-m-show-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
  .fm-m-show-tag {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 13px; border-radius: 999px;
    background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .22);
    font-size: 11.5px; font-weight: 800; color: #fff; backdrop-filter: blur(6px);
  }
  .fm-m-show-mid { margin: auto 0; padding: 18px 0; text-align: center; }
  .fm-m-show-icon {
    width: 78px; height: 78px; margin: 0 auto 16px; border-radius: 24px;
    background: linear-gradient(135deg, rgba(247, 189, 83, .26), rgba(255, 255, 255, .1));
    border: 1.5px solid rgba(247, 189, 83, .5);
    color: var(--gold); display: grid; place-items: center;
    box-shadow: 0 16px 32px rgba(0, 0, 0, .25);
  }
  .fm-m-show-mid b { display: block; font-size: 18px; font-weight: 800; line-height: 1.35; color: #fff; margin-bottom: 6px; }
  .fm-m-show-mid span { display: block; font-size: 12.5px; color: rgba(255, 255, 255, .78); line-height: 1.5; }
  .fm-m-show-stats { display: flex; flex-wrap: wrap; gap: 8px; }
  .fm-m-show-stat {
    flex: 1; min-width: 110px; padding: 10px 12px; border-radius: 16px;
    background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .16);
  }
  .fm-m-show-stat small { display: block; font-size: 10.5px; font-weight: 600; color: rgba(255, 255, 255, .72); margin-bottom: 2px; }
  .fm-m-show-stat strong { font-size: 13px; font-weight: 800; color: var(--gold); }

  /* Kolom Kanan Modal */
  .fm-menu-modal-right {
    display: flex; flex-direction: column; max-height: calc(100dvh - 32px);
    background: #FFFFFF !important; min-width: 0;
  }
  .fm-menu-modal-head {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
    padding: 20px 22px 12px; background: #FFFFFF; border-bottom: 1px solid rgba(19, 98, 34, .08);
    flex: none;
  }
  .fm-menu-modal-badges { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 6px; }
  .fm-menu-modal-badges span { padding: 4px 11px; border-radius: 999px; background: var(--tint); color: var(--g); font-size: 11px; font-weight: 800; }
  .fm-menu-modal-badges span.warn { background: var(--warm-soft); color: var(--gold-deep); }
  .fm-menu-modal-head h3 { margin: 0; font-size: 21px; font-weight: 800; line-height: 1.25; color: var(--g-ink); }

  .fm-menu-modal-close {
    flex: none; width: 38px; height: 38px; border: 1px solid rgba(19, 98, 34, .16); border-radius: 50%;
    background: var(--tint); color: var(--g); font-size: 14px; font-weight: 800; cursor: pointer;
    display: grid; place-items: center; transition: .25s;
  }
  .fm-menu-modal-close:hover { background: var(--g); border-color: var(--g); color: #fff; transform: rotate(90deg); }

  .fm-menu-modal-body {
    padding: 16px 22px 22px; overflow-y: auto; flex: 1; min-height: 0;
    background: #FFFFFF;
    scrollbar-width: thin; scrollbar-color: rgba(19, 98, 34, .25) transparent;
  }
  .fm-menu-modal-body::-webkit-scrollbar { width: 6px; }
  .fm-menu-modal-body::-webkit-scrollbar-thumb { background: rgba(19, 98, 34, .25); border-radius: 999px; }

  .fm-menu-modal-desc { margin: 0 0 16px; font-size: 13.5px; line-height: 1.6; color: var(--muted); }

  /* Tipe Pemesanan: Porsian vs Harian */
  .fm-m-sec-lbl { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 800; color: var(--g-ink); }
  .fm-m-plan { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; margin-bottom: 14px; }
  .fm-m-plan-opt { position: relative; cursor: pointer; }
  .fm-m-plan-opt input { position: absolute; opacity: 0; inset: 0; margin: 0; cursor: pointer; }
  .fm-m-plan-opt span {
    display: flex; flex-direction: column; gap: 3px; padding: 11px 14px;
    border-radius: 16px; border: 1.5px solid rgba(19, 98, 34, .16); background: #FFFFFF;
    transition: background .18s, border-color .18s, box-shadow .18s;
  }
  .fm-m-plan-opt b { font-size: 13px; font-weight: 800; color: var(--g-ink); }
  .fm-m-plan-opt small { font-size: 11.5px; font-weight: 500; color: var(--muted); line-height: 1.35; }
  .fm-m-plan-opt:hover span { border-color: var(--g); }
  .fm-m-plan-opt input:checked + span {
    background: var(--tint); border-color: var(--g);
    box-shadow: 0 6px 14px -8px rgba(19, 98, 34, .35);
  }
  .fm-m-plan-opt input:checked + span b { color: var(--g); }

  /* Stepper Jumlah & Durasi Hari */
  .fm-m-steppers {
    padding: 12px 14px; border-radius: 18px;
    background: var(--warm); border: 1px solid rgba(19, 98, 34, .13); margin-bottom: 14px;
  }
  .fm-m-st-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
  .fm-m-st-item { display: flex; align-items: center; gap: 9px; }
  .fm-m-st-item[hidden] { display: none; }
  .fm-m-st-lbl { font-size: 12.5px; font-weight: 700; color: var(--ink); }
  .fm-m-qty { display: inline-flex; align-items: center; border: 1.5px solid rgba(19, 98, 34, .18); border-radius: 999px; background: #FFFFFF; overflow: hidden; }
  .fm-m-qty button { width: 32px; height: 32px; border: 0; background: transparent; color: var(--g); font-size: 16px; font-weight: 800; cursor: pointer; transition: background .15s; }
  .fm-m-qty button:hover { background: var(--tint); }
  .fm-m-qty button:disabled { opacity: .35; pointer-events: none; }
  .fm-m-qty output { min-width: 40px; text-align: center; font-size: 13px; font-weight: 800; color: var(--g-ink); }

  .fm-m-presets { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; padding-top: 10px; border-top: 1px dashed rgba(19, 98, 34, .16); }
  .fm-m-presets[hidden] { display: none; }
  .fm-m-preset {
    border: 1px solid rgba(19, 98, 34, .18); background: #FFFFFF; color: var(--ink);
    border-radius: 999px; padding: 4px 12px; font-size: 11.5px; font-weight: 700; cursor: pointer;
    transition: background .18s, color .18s, border-color .18s;
  }
  .fm-m-preset:hover { border-color: var(--g); color: var(--g); }
  .fm-m-preset.is-on { background: var(--g); border-color: var(--g); color: #FFFFFF; }

  /* Kotak Total Harga Hijau Gelap */
  .fm-m-pricebox {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 14px 18px; margin-bottom: 14px; border-radius: 18px;
    background: linear-gradient(120deg, #07260D, #17732A, #07260D);
    background-size: 220% 100%; animation: fmSlide 8s ease infinite;
    box-shadow: 0 14px 28px -16px rgba(7, 38, 13, .75);
  }
  .fm-m-pricebox .lbl { font-size: 12.5px; font-weight: 700; color: rgba(255, 255, 255, .88); }
  .fm-m-pricebox .lbl small { display: block; font-size: 11px; font-weight: 500; color: rgba(255, 255, 255, .72); margin-top: 2px; }
  .fm-m-pricebox b { font-size: 22px; font-weight: 800; color: var(--gold); white-space: nowrap; }

  .fm-m-err {
    margin: 0 0 12px; padding: 10px 13px; border-radius: 12px;
    background: #FEF2F2; border: 1px solid #FECACA;
    font-size: 12.5px; font-weight: 700; color: #991B1B;
  }
  .fm-m-paket-note {
    padding: 14px 16px; margin-bottom: 14px; border-radius: 16px;
    background: var(--warm); border: 1px dashed rgba(19, 98, 34, .25);
    font-size: 13px; line-height: 1.55; color: var(--ink);
  }
  .fm-m-paket-note b { display: block; color: var(--g); margin-bottom: 3px; font-size: 13.5px; }
  .fm-m-role { padding: 12px 14px; border-radius: 14px; background: var(--warm-soft); color: var(--gold-deep); font-size: 13px; font-weight: 700; text-align: center; }

  @media (max-width: 740px) {
    .fm-menu-modal-card { grid-template-columns: 1fr; max-width: 440px; }
    .fm-menu-modal-media { min-height: 190px; aspect-ratio: 16 / 9; }
    .fm-m-showcase { padding: 16px 18px; }
    .fm-m-show-icon { width: 52px; height: 52px; margin-bottom: 8px; border-radius: 16px; }
    .fm-m-show-mid { padding: 6px 0; }
    .fm-m-show-mid b { font-size: 15px; }
    .fm-m-show-stats { display: none; }
    .fm-menu-modal-right { max-height: calc(100dvh - 222px); }
    .fm-menu-modal-head { padding: 16px 18px 10px; }
    .fm-menu-modal-body { padding: 14px 18px 18px; }
    .fm-m-plan { grid-template-columns: 1fr; }
  }

  @keyframes fmUp { from { opacity: 0; translate: 0 28px; scale: .96; } }
  @keyframes fmFade { from { opacity: 0; } }
  @keyframes fmPop { from { opacity: 0; transform: translateY(30px) scale(.9); } }
  @keyframes fmZoom { from { transform: scale(1.16); } }
  @keyframes fmSlide { 50% { background-position: 100% 0; } }
  @keyframes fmBob { 50% { transform: translateY(-9px) rotate(8deg); } }
  @keyframes fmRipple { to { transform: scale(2.5); opacity: 0; } }

  @media (prefers-reduced-motion: reduce) {
    .fm-cat-wrap *, .fm-cat-wrap *::before, .fm-menu-modal, .fm-menu-modal * { animation: none !important; transition: none !important; }
    .fm-head { animation: none !important; }
  }
</style>

<div class="fm-cat-wrap" id="katalogApp" data-per-page="6">
  <header class="fm-head">
    <h1>Katalog Katering <em>Diet Sehat</em></h1>
    <p>Pilih paket harian atau tambahkan makanan dan minuman sehat langsung ke keranjangmu.</p>
  </header>

  @if($filteredPromos->count() > 0)
    <div style="margin-bottom:20px">@include('partials.promo', ['promos' => $filteredPromos])</div>
  @endif

  <div class="fm-cat-bar">
    <div class="fm-cat-search-box">
      <span class="fm-cat-search-ico"><x-fp-i name="search" :size="19" /></span>
      <input type="text" id="katalogSearch" class="fm-cat-search-input" placeholder="Cari paket, makanan, atau minuman diet..." autocomplete="off">
      <button type="button" id="katalogClear" class="fm-cat-clear" aria-label="Hapus pencarian">✕</button>
    </div>

    <div class="fm-cat-chips" role="tablist" aria-label="Filter kategori katalog">
      <span class="fm-chip-glider" aria-hidden="true"></span>
      @foreach(['all' => ['Semua', $countAll], 'paket' => ['Paket', $countPaket], 'makanan' => ['Makanan', $countMakanan], 'minuman' => ['Minuman', $countMinuman]] as $key => [$label, $count])
        <button type="button" class="fm-cat-chip {{ $key === 'all' ? 'is-active' : '' }}" data-cat="{{ $key }}">
          {{ $label }} <span class="fm-cat-chip-count">{{ $count }}</span>
        </button>
      @endforeach
    </div>
  </div>

  <section class="fm-cat-grid" id="katalogGrid" aria-label="Daftar katalog katering">
    @foreach($katalogItems as $item)
      <article class="fm-pkg-card" data-pkg-item data-cat="{{ $item['type'] }}" data-search="{{ $item['search'] }}">
        <div class="fm-pkg-media"
          @if(!$item['isPaket'])
            data-menu-detail
            data-id="{{ $item['id'] }}"
            data-jenis="{{ $item['type'] }}"
            data-nama="{{ $item['nama'] }}"
            data-type="{{ $item['typeLabel'] }}"
            data-kalori="{{ $item['kalori'] ?? '' }}"
            data-waktu="{{ $item['waktu'] ?? '' }}"
            data-deskripsi="{{ $item['deskripsi'] }}"
            data-harga-num="{{ $item['harga'] }}"
            data-harga-unit="{{ $item['hargaUnit'] }}"
            data-can-order="{{ $item['canOrder'] ? '1' : '0' }}"
            data-image="{{ $item['image'] ?? '' }}"
          @endif
        >
          @if(!empty($item['image']))
            <img src="{{ $item['image'] }}" alt="{{ $item['nama'] }}" loading="lazy"
              onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
          @endif
          <div class="fm-pkg-placeholder" @if(!empty($item['image'])) style="display:none" @endif>
            <x-fp-i name="utensils" :size="40" />
            <span>{{ $item['badgeLeft'] }}</span>
          </div>

          <span class="fm-pkg-badge-cat {{ $item['type'] === 'minuman' ? 'is-drink' : '' }}">{{ $item['badgeLeft'] }}</span>
          @if(!empty($item['kalori']))
            <span class="fm-pkg-badge-kcal">{{ $item['kalori'] }} kkal</span>
          @endif
        </div>

        <div class="fm-pkg-body">
          <h2 class="fm-pkg-title">{{ $item['nama'] }}</h2>
          <p class="fm-pkg-desc">{{ $item['deskripsi'] }}</p>

          <div class="fm-pkg-foot">
            @if($item['isPaket'])
              <div class="fm-pkg-price">{{ Fmt::rp($item['harga']) }} <small>/ hari</small></div>
              <a href="{{ $item['url'] }}" class="fm-pkg-cta">Pilih <x-fp-i name="arrow" :size="15" /></a>
            @else
              <div>
                @if($item['canOrder'])
                  <div class="fm-pkg-price">{{ Fmt::rp($item['harga']) }} <small>{{ $item['hargaUnit'] }}</small></div>
                @else
                  <span class="fm-pkg-custom-tag">Menu Satuan</span>
                  <small style="font-size:11.5px;color:var(--muted);">Termasuk di paket</small>
                @endif
              </div>

              <div class="fm-pkg-actions">
                <button type="button" class="fm-pkg-cta is-secondary" data-menu-detail
                  data-id="{{ $item['id'] }}"
                  data-jenis="{{ $item['type'] }}"
                  data-nama="{{ $item['nama'] }}"
                  data-type="{{ $item['typeLabel'] }}"
                  data-kalori="{{ $item['kalori'] ?? '' }}"
                  data-waktu="{{ $item['waktu'] ?? '' }}"
                  data-deskripsi="{{ $item['deskripsi'] }}"
                  data-harga-num="{{ $item['harga'] }}"
                  data-harga-unit="{{ $item['hargaUnit'] }}"
                  data-can-order="{{ $item['canOrder'] ? '1' : '0' }}"
                  data-image="{{ $item['image'] ?? '' }}">
                  Detail
                </button>

                @if($item['canOrder'])
                  @auth
                    @if($isPelanggan)
                      <button type="button" class="fm-pkg-cta" data-quick-add
                        data-id="{{ $item['id'] }}"
                        data-jenis="{{ $item['type'] }}"
                        data-nama="{{ $item['nama'] }}">
                        + Keranjang
                      </button>
                    @endif
                  @else
                    <a href="{{ route('login') }}" class="fm-pkg-cta">+ Keranjang</a>
                  @endauth
                @endif
              </div>
            @endif
          </div>
        </div>
      </article>
    @endforeach
  </section>

  <div class="fm-cat-empty" id="katalogEmpty" hidden>
    <div class="fm-empty-ico"><x-fp-i name="search" :size="44" /></div>
    <b>Item tidak ditemukan</b>
    <span>Coba kata kunci lain atau reset pencarian &amp; filter.</span>
    <button type="button" id="katalogResetAll" class="fm-pkg-cta" style="margin-top:16px">Reset pencarian &amp; filter</button>
  </div>

  <nav class="fm-cat-pager" id="katalogPager" aria-label="Navigasi halaman katalog"></nav>
</div>

<!-- Modal Detail & Tambah ke Keranjang (Makanan / Minuman tanpa kustomisasi) -->
<div class="fm-menu-modal" id="fmMenuModal" role="dialog" aria-modal="true" aria-labelledby="fmMenuModalTitle" hidden>
  <div class="fm-menu-modal-card">
    <div class="fm-menu-modal-media" id="fmMenuModalMedia"></div>

    <div class="fm-menu-modal-right">
      <div class="fm-menu-modal-head">
        <div>
          <div class="fm-menu-modal-badges" id="fmMenuModalBadges"></div>
          <h3 id="fmMenuModalTitle"></h3>
        </div>
        <button type="button" class="fm-menu-modal-close" id="fmMenuModalClose" aria-label="Tutup">✕</button>
      </div>

      <div class="fm-menu-modal-body">
        <p class="fm-menu-modal-desc" id="fmMenuModalDesc"></p>

        {{-- Konten untuk Menu Komponen Paket (harga = 0) --}}
        <div id="fmModalPaketOnly" hidden>
          <div class="fm-m-paket-note">
            <b>Komponen Paket Katering Harian</b>
            Menu ini diracik khusus sebagai bagian dari paket langganan harian FitMeal Daily dan tidak dijual terpisah satuan.
          </div>
          <button type="button" class="fm-pkg-cta" id="fmModalPickPaket" style="width:100%;min-height:46px;font-size:14px;">
            Lihat Pilihan Paket Harian <x-fp-i name="arrow" :size="16" />
          </button>
        </div>

        {{-- Konten untuk Menu Satuan yang Dapat Dipesan --}}
        <div id="fmModalOrderable">
          @auth
            @if($isPelanggan)
              <span class="fm-m-sec-lbl">Tipe pemesanan</span>
              <div class="fm-m-plan" role="group" aria-label="Tipe pemesanan">
                <label class="fm-m-plan-opt">
                  <input type="radio" name="fm-modal-mode" value="porsian" checked>
                  <span>
                    <b>Porsian</b>
                    <small>Sekali antar pada hari pertama</small>
                  </span>
                </label>
                <label class="fm-m-plan-opt">
                  <input type="radio" name="fm-modal-mode" value="harian">
                  <span>
                    <b>Harian</b>
                    <small>Diantar tiap hari sesuai durasi</small>
                  </span>
                </label>
              </div>

              <div class="fm-m-steppers">
                <div class="fm-m-st-row">
                  <div class="fm-m-st-item">
                    <span class="fm-m-st-lbl" id="fmModalQtyLbl">Jumlah porsi</span>
                    <div class="fm-m-qty">
                      <button type="button" id="fmModalQtyDec" aria-label="Kurangi jumlah">&minus;</button>
                      <output id="fmModalQtyVal">1</output>
                      <button type="button" id="fmModalQtyInc" aria-label="Tambah jumlah">+</button>
                    </div>
                  </div>

                  <div class="fm-m-st-item" id="fmModalHariWrap" hidden>
                    <span class="fm-m-st-lbl">Durasi</span>
                    <div class="fm-m-qty">
                      <button type="button" id="fmModalHariDec" aria-label="Kurangi hari">&minus;</button>
                      <output id="fmModalHariVal">3 hr</output>
                      <button type="button" id="fmModalHariInc" aria-label="Tambah hari">+</button>
                    </div>
                  </div>
                </div>

                <div class="fm-m-presets" id="fmModalHariPresets" hidden>
                  <button type="button" class="fm-m-preset" data-m-hari="2">2 hari</button>
                  <button type="button" class="fm-m-preset is-on" data-m-hari="3">3 hari</button>
                  <button type="button" class="fm-m-preset" data-m-hari="5">5 hari</button>
                  <button type="button" class="fm-m-preset" data-m-hari="7">7 hari</button>
                </div>
              </div>

              <div class="fm-m-pricebox">
                <div class="lbl">
                  <span id="fmModalPriceLbl">Total ditambahkan</span>
                  <small id="fmModalPriceSub">1 porsi</small>
                </div>
                <b id="fmModalPriceTotal">Rp0</b>
              </div>

              <p class="fm-m-err" id="fmModalErr" hidden></p>

              <button type="button" class="fm-pkg-cta" id="fmModalSubmit" style="width:100%;min-height:46px;font-size:14px;">
                + Tambah ke Keranjang
              </button>
            @else
              <div class="fm-m-role">Akun admin/dapur tidak dapat memesan sebagai pelanggan.</div>
            @endif
          @else
            <div class="fm-m-pricebox">
              <div class="lbl">
                <span>Harga menu</span>
                <small id="fmModalGuestUnit"></small>
              </div>
              <b id="fmModalGuestPrice">Rp0</b>
            </div>
            <a href="{{ route('login') }}" class="fm-pkg-cta" style="width:100%;min-height:46px;font-size:14px;">
              Masuk untuk Memesan <x-fp-i name="arrow" :size="16" />
            </a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const app = document.getElementById('katalogApp');
  if (!app) return;

  const CFG = {
    storeUrl: @json(route('keranjang.store')),
    isPelanggan: @json($isPelanggan),
    maksQty: 20,
    maksHari: 30,
  };

  const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  const $ = (id) => document.getElementById(id);
  const rp = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const canHover = window.matchMedia('(hover: hover)').matches;
  const perPage = parseInt(app.dataset.perPage || '6', 10);
  const searchInput = $('katalogSearch');
  const clearBtn = $('katalogClear');
  const grid = $('katalogGrid');
  const emptyBox = $('katalogEmpty');
  const pager = $('katalogPager');
  const chips = Array.from(app.querySelectorAll('.fm-cat-chip'));
  const cards = Array.from(app.querySelectorAll('[data-pkg-item]'));
  const glider = app.querySelector('.fm-chip-glider');

  let activeCat = 'all';
  let currentPage = 1;

  function notify(msg, icon = 'success') {
    if (window.FitMealSwal && typeof window.FitMealSwal.toast === 'function') {
      window.FitMealSwal.toast(msg, icon);
    } else if (typeof window.Swal !== 'undefined') {
      window.Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title: msg,
        showConfirmButton: false,
        timer: 2400,
        timerProgressBar: true,
      });
    }
  }

  function syncPlanLocalStorage(itemsArr, jenis, nama, mode, hari) {
    try {
      const KEY = 'fitmeal_cart_item_plans_v1';
      const store = JSON.parse(localStorage.getItem(KEY) || '{}') || {};
      (itemsArr || []).forEach((row) => {
        if (row.jenis === jenis && row.nama === nama) {
          const ops = (row.opsi || []).map((o) => o.id || o.nama).sort().join(',');
          const sig = row.jenis + '|' + row.nama + '|' + ops;
          store['id:' + row.id] = { mode, hari };
          store['sig:' + sig] = { mode, hari };
        }
      });
      localStorage.setItem(KEY, JSON.stringify(store));
    } catch (e) {}
  }

  async function postKeranjang(payload) {
    const res = await fetch(CFG.storeUrl, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: JSON.stringify(payload),
    });
    const data = await res.json().catch(() => ({}));
    return { ok: res.ok, status: res.status, data };
  }

  function extractError(data) {
    if (data && data.errors) {
      const firstKey = Object.keys(data.errors)[0];
      if (firstKey && data.errors[firstKey][0]) return data.errors[firstKey][0];
    }
    return (data && data.message) || 'Gagal menambahkan ke keranjang.';
  }

  function moveGlider() {
    const el = app.querySelector('.fm-cat-chip.is-active');
    if (!el) return;
    Object.assign(glider.style, {
      width: el.offsetWidth + 'px',
      height: el.offsetHeight + 'px',
      transform: `translate(${el.offsetLeft}px, ${el.offsetTop}px)`,
    });
  }

  function reveal(card, order) {
    card.style.opacity = '';
    card.style.animation = `fmUp .55s cubic-bezier(.2,.8,.2,1) ${order * 0.08}s backwards`;
  }

  const observer = !reduceMotion && 'IntersectionObserver' in window
    ? new IntersectionObserver((entries) => {
        entries.filter((e) => e.isIntersecting).forEach((e, i) => {
          observer.unobserve(e.target);
          reveal(e.target, i);
        });
      }, { threshold: 0.1 })
    : null;

  function updateView() {
    const q = searchInput.value.trim().toLowerCase();
    clearBtn.style.display = q ? 'inline-flex' : 'none';

    const filtered = cards.filter((c) =>
      (activeCat === 'all' || c.dataset.cat === activeCat) && (c.dataset.search || '').includes(q)
    );
    const total = filtered.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    currentPage = Math.min(currentPage, totalPages);
    const start = (currentPage - 1) * perPage;

    cards.forEach((c) => {
      observer?.unobserve(c);
      c.style.display = 'none';
      c.style.animation = 'none';
    });

    filtered.slice(start, start + perPage).forEach((c) => {
      c.style.display = 'flex';
      if (!observer) return;
      c.style.opacity = '0';
      observer.observe(c);
    });

    grid.style.display = total ? 'grid' : 'none';
    emptyBox.hidden = total > 0;
    pager.style.display = total ? 'flex' : 'none';
    if (!total) { pager.innerHTML = ''; return; }

    const btn = (p, label, disabled, active) =>
      `<button type="button" class="fm-cat-pg-btn ${active ? 'is-active' : ''}" data-p="${p}" ${disabled ? 'disabled' : ''}>${label}</button>`;

    let btns = btn(currentPage - 1, 'Prev', currentPage === 1);
    for (let p = 1; p <= totalPages; p++) btns += btn(p, p, false, p === currentPage);
    btns += btn(currentPage + 1, 'Next', currentPage === totalPages);

    pager.innerHTML = `
      <div class="fm-cat-pg-info">Menampilkan <strong>${start + 1}–${Math.min(start + perPage, total)}</strong> dari <strong>${total}</strong> item</div>
      <div class="fm-cat-pg-btns">${btns}</div>`;

    pager.querySelectorAll('[data-p]').forEach((b) => {
      b.addEventListener('click', () => {
        const target = parseInt(b.dataset.p, 10);
        if (target === currentPage || target < 1 || target > totalPages) return;
        currentPage = target;
        updateView();
        app.querySelector('.fm-cat-bar').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
      });
    });
  }

  function setCategoryFilter(cat) {
    activeCat = cat;
    currentPage = 1;
    chips.forEach((c) => c.classList.toggle('is-active', c.dataset.cat === cat));
    moveGlider();
    updateView();
  }

  searchInput.addEventListener('input', () => { currentPage = 1; updateView(); });
  clearBtn.addEventListener('click', () => { searchInput.value = ''; currentPage = 1; searchInput.focus(); updateView(); });
  $('katalogResetAll').addEventListener('click', () => { searchInput.value = ''; setCategoryFilter('all'); searchInput.focus(); });
  chips.forEach((c) => c.addEventListener('click', () => setCategoryFilter(c.dataset.cat)));
  window.addEventListener('resize', moveGlider);
  document.fonts?.ready.then(moveGlider);

  // Efek miring 3D + cahaya mengikuti kursor
  if (!reduceMotion && canHover) {
    cards.forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width;
        const y = (e.clientY - r.top) / r.height;
        card.style.setProperty('--ry', `${(x - 0.5) * 7}deg`);
        card.style.setProperty('--rx', `${(0.5 - y) * 7}deg`);
        card.style.setProperty('--mx', `${x * 100}%`);
        card.style.setProperty('--my', `${y * 100}%`);
      });
      card.addEventListener('mouseleave', () => {
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
      });
    });
  }

  // Efek ripple pada tombol
  document.querySelectorAll('.fm-pkg-cta').forEach((b) => {
    b.addEventListener('pointerdown', (e) => {
      if (reduceMotion) return;
      const r = b.getBoundingClientRect();
      const size = Math.max(r.width, r.height);
      const dot = document.createElement('span');
      dot.className = 'fm-ripple';
      dot.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX - r.left - size / 2}px;top:${e.clientY - r.top - size / 2}px`;
      b.appendChild(dot);
      setTimeout(() => dot.remove(), 650);
    });
  });

  // Modal detail & tambah ke keranjang (tanpa opsi kustomisasi)
  const modal = $('fmMenuModal');
  const media = $('fmMenuModalMedia');
  let closeTimer;
  let activeItem = null;

  function closeModal() {
    if (modal.hidden) return;
    modal.classList.add('is-closing');
    closeTimer = setTimeout(() => {
      modal.hidden = true;
      modal.classList.remove('is-closing');
      document.body.style.overflow = '';
      activeItem = null;
    }, reduceMotion ? 0 : 200);
  }

  const makeEl = (tag, text, className) => {
    const el = document.createElement(tag);
    if (text) el.textContent = text;
    if (className) el.className = className;
    return el;
  };

  function buildShowcaseHTML(d) {
    const isDrink = d.jenis === 'minuman';
    const icoSvg = isDrink
      ? '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>'
      : '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2M7 2v20M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>';

    return `
      <div class="fm-m-showcase">
        <div class="fm-m-show-top">
          <span class="fm-m-show-tag">${esc(d.type)} &middot; FitMeal Daily</span>
        </div>
        <div class="fm-m-show-mid">
          <div class="fm-m-show-icon">${icoSvg}</div>
          <b>${esc(d.nama)}</b>
          <span>Diracik segar setiap hari dengan takaran gizi terukur.</span>
        </div>
        <div class="fm-m-show-stats">
          <div class="fm-m-show-stat">
            <small>Energi</small>
            <strong>${d.kalori ? esc(d.kalori) + ' kkal' : 'Terukur'}</strong>
          </div>
          <div class="fm-m-show-stat">
            <small>Penyajian</small>
            <strong>${d.waktu ? esc(d.waktu) + ' menit' : 'Segar Harian'}</strong>
          </div>
        </div>
      </div>`;
  }

  function updateModalCalc() {
    if (!activeItem || !activeItem.canOrder || !CFG.isPelanggan) return;
    const isHarian = activeItem.mode === 'harian';
    const hariWrap = $('fmModalHariWrap');
    const presetsWrap = $('fmModalHariPresets');
    if (hariWrap) hariWrap.hidden = !isHarian;
    if (presetsWrap) presetsWrap.hidden = !isHarian;

    $('fmModalQtyLbl').textContent = isHarian ? 'Porsi / hari' : 'Jumlah porsi';
    $('fmModalQtyVal').textContent = activeItem.qty;
    $('fmModalHariVal').textContent = activeItem.hari + ' hr';

    $('fmModalQtyDec').disabled = activeItem.qty <= 1;
    $('fmModalQtyInc').disabled = activeItem.qty >= CFG.maksQty;
    $('fmModalHariDec').disabled = activeItem.hari <= 2;
    $('fmModalHariInc').disabled = activeItem.hari >= CFG.maksHari;

    modal.querySelectorAll('[data-m-hari]').forEach((b) => {
      b.classList.toggle('is-on', parseInt(b.dataset.mHari, 10) === activeItem.hari);
    });

    const total = activeItem.harga * activeItem.qty * (isHarian ? activeItem.hari : 1);

    $('fmModalPriceLbl').textContent = isHarian
      ? `Total (${activeItem.qty} porsi × ${activeItem.hari} hari)`
      : `Total (${activeItem.qty} porsi)`;

    const subParts = [rp(activeItem.harga) + (isHarian ? '/hari' : activeItem.hargaUnit)];
    if (activeItem.kalori != null) {
      subParts.push((activeItem.kalori * activeItem.qty) + ' kkal' + (isHarian ? '/hari' : ''));
    }
    $('fmModalPriceSub').textContent = subParts.join(' · ');
    $('fmModalPriceTotal').textContent = rp(total);
  }

  function openMenuModal(d, errMsg = '') {
    media.innerHTML = buildShowcaseHTML(d);
    if (d.image) {
      const img = makeEl('img');
      img.src = d.image;
      img.alt = d.nama;
      img.onerror = () => img.remove();
      media.appendChild(img);
    }

    const badges = [d.type];
    if (d.kalori) badges.push(`${d.kalori} kkal`);
    if (d.waktu) badges.push(`Siap ${d.waktu} menit`);
    $('fmMenuModalBadges').replaceChildren(...badges.map((t, idx) => makeEl('span', t, idx === 1 ? 'warn' : '')));
    $('fmMenuModalTitle').textContent = d.nama;
    $('fmMenuModalDesc').textContent = d.deskripsi;

    const hargaNum = parseInt(d.hargaNum || '0', 10) || 0;
    const canOrder = d.canOrder === '1' && hargaNum > 0;
    const kaloriNum = d.kalori !== '' && d.kalori != null ? parseInt(d.kalori, 10) : null;

    activeItem = {
      id: parseInt(d.id, 10),
      jenis: d.jenis,
      nama: d.nama,
      harga: hargaNum,
      hargaUnit: d.hargaUnit || '/ porsi',
      kalori: kaloriNum,
      canOrder,
      qty: 1,
      mode: 'porsian',
      hari: 3,
      dataset: d,
    };

    $('fmModalPaketOnly').hidden = canOrder;
    $('fmModalOrderable').hidden = !canOrder;

    if (canOrder) {
      if (CFG.isPelanggan) {
        modal.querySelectorAll('input[name="fm-modal-mode"]').forEach((r) => {
          r.checked = r.value === 'porsian';
        });
        const errEl = $('fmModalErr');
        if (errMsg) {
          errEl.textContent = errMsg;
          errEl.hidden = false;
        } else {
          errEl.hidden = true;
        }
        updateModalCalc();
      } else if ($('fmModalGuestPrice')) {
        $('fmModalGuestPrice').textContent = rp(hargaNum);
        $('fmModalGuestUnit').textContent = d.hargaUnit || '/ porsi';
      }
    }

    clearTimeout(closeTimer);
    modal.classList.remove('is-closing');
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  document.querySelectorAll('[data-menu-detail]').forEach((b) => {
    b.addEventListener('click', () => openMenuModal(b.dataset));
  });

  // Quick Add langsung dari kartu menu
  document.querySelectorAll('[data-quick-add]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      if (btn.disabled) return;
      const d = btn.dataset;
      const id = parseInt(d.id, 10);
      const jenis = d.jenis;
      const nama = d.nama;
      const origText = btn.textContent;

      btn.disabled = true;
      btn.textContent = 'Menambah...';

      try {
        const res = await postKeranjang({
          jenis,
          id,
          qty: 1,
          opsi: [],
          hari: 1,
          mode: 'porsian',
        });

        if (!res.ok) {
          btn.disabled = false;
          btn.textContent = origText;
          notify(extractError(res.data), 'error');
          return;
        }

        const list = res.data.items || [];
        syncPlanLocalStorage(list, jenis, nama, 'porsian', 1);
        notify(res.data.pesan || `${nama} masuk keranjang`);

        btn.classList.add('is-added');
        btn.textContent = '✓ Masuk';
        setTimeout(() => {
          btn.classList.remove('is-added');
          btn.textContent = origText;
          btn.disabled = false;
        }, 1200);
      } catch (e) {
        btn.disabled = false;
        btn.textContent = origText;
        notify('Koneksi bermasalah. Coba lagi.', 'error');
      }
    });
  });

  // Event listener di dalam Modal
  if (CFG.isPelanggan) {
    modal.addEventListener('change', (e) => {
      if (!activeItem) return;
      if (e.target && e.target.name === 'fm-modal-mode') {
        activeItem.mode = e.target.value === 'harian' ? 'harian' : 'porsian';
        if (activeItem.mode === 'harian' && activeItem.hari < 2) activeItem.hari = 3;
      }
      updateModalCalc();
    });

    $('fmModalQtyDec')?.addEventListener('click', () => {
      if (activeItem && activeItem.qty > 1) { activeItem.qty--; updateModalCalc(); }
    });
    $('fmModalQtyInc')?.addEventListener('click', () => {
      if (activeItem && activeItem.qty < CFG.maksQty) { activeItem.qty++; updateModalCalc(); }
    });
    $('fmModalHariDec')?.addEventListener('click', () => {
      if (activeItem && activeItem.hari > 2) { activeItem.hari--; updateModalCalc(); }
    });
    $('fmModalHariInc')?.addEventListener('click', () => {
      if (activeItem && activeItem.hari < CFG.maksHari) { activeItem.hari++; updateModalCalc(); }
    });
    modal.querySelectorAll('[data-m-hari]').forEach((b) => {
      b.addEventListener('click', () => {
        if (!activeItem) return;
        activeItem.mode = 'harian';
        activeItem.hari = parseInt(b.dataset.mHari, 10) || 3;
        updateModalCalc();
      });
    });

    $('fmModalSubmit')?.addEventListener('click', async () => {
      if (!activeItem || !activeItem.canOrder) return;
      const btn = $('fmModalSubmit');
      const errEl = $('fmModalErr');
      const chosenMode = activeItem.mode;
      const chosenHari = chosenMode === 'harian' ? activeItem.hari : 1;

      btn.disabled = true;
      btn.textContent = 'Menambahkan...';
      errEl.hidden = true;

      try {
        const res = await postKeranjang({
          jenis: activeItem.jenis,
          id: activeItem.id,
          qty: activeItem.qty,
          opsi: [],
          hari: chosenHari,
          mode: chosenMode,
        });

        btn.disabled = false;
        btn.textContent = '+ Tambah ke Keranjang';

        if (!res.ok) {
          errEl.textContent = extractError(res.data);
          errEl.hidden = false;
          return;
        }

        const list = res.data.items || [];
        syncPlanLocalStorage(list, activeItem.jenis, activeItem.nama, chosenMode, chosenHari);
        notify(res.data.pesan || `${activeItem.nama} masuk keranjang`);
        closeModal();
      } catch (e) {
        btn.disabled = false;
        btn.textContent = '+ Tambah ke Keranjang';
        errEl.textContent = 'Koneksi bermasalah. Coba lagi.';
        errEl.hidden = false;
      }
    });
  }

  $('fmModalPickPaket')?.addEventListener('click', () => {
    closeModal();
    setCategoryFilter('paket');
    app.querySelector('.fm-cat-bar').scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
  });

  $('fmMenuModalClose').addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

  moveGlider();
  updateView();
});
</script>
@endsection