<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ auth()->check() && auth()->user()->isAdmin() ? '#F2F8F3' : '#244B3C' }}">
    <title>@yield('title', 'Beranda') - {{ config('fitmeal.nama', 'FitMeal Daily') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if(file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link rel="stylesheet" href="{{ asset('css/fitmeal.css') }}?v=26">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=26">
    <link rel="stylesheet" href="{{ asset('css/fitmeal-ui.css') }}?v=28">
    <style>
        /* ================= NOTIFIKASI (TOAST) TANPA BACKGROUND ================= */
        .swal2-container.fm-toast-container,
        body.swal2-toast-shown .swal2-container.fm-toast-container,
        body.swal2-toast-shown .swal2-container.fm-toast-container.swal2-backdrop-show,
        body.swal2-toast-shown .swal2-container.fm-toast-container.swal2-top-end {
            background: none !important;
            background-color: transparent !important;
            background-image: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: none !important;
            border: 0 !important;
            filter: none !important;
            pointer-events: none !important;
        }
        /* Container hanya seukuran toast, bukan kolom penuh di sisi kanan */
        .swal2-container.fm-toast-container {
            inset: 0 0 auto auto !important;
            width: auto !important;
            height: auto !important;
            padding: 12px !important;
        }
        .swal2-container.fm-toast-container::before,
        .swal2-container.fm-toast-container::after {
            display: none !important;
            content: none !important;
        }
        .swal2-container.fm-toast-container .swal2-popup {
            pointer-events: auto;
        }
        .swal2-popup.swal2-toast.fm-swal-toast {
            background: #FFFFFF !important;
            background-color: #FFFFFF !important;
            border: 1px solid rgba(19, 98, 34, .12) !important;
            border-radius: 14px !important;
            box-shadow: 0 10px 30px rgba(7, 38, 13, .18), 0 2px 6px rgba(7, 38, 13, .08) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            padding: 12px 18px !important;
            margin-top: 8px !important;
        }
        .fm-swal-toast .swal2-title {
            color: #1E3322 !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
        }
        .fm-swal-toast .swal2-timer-progress-bar {
            background: rgba(19, 98, 34, .35) !important;
        }

        /* Modal non-toast: lapisan teratas & backdrop gelap standar tanpa blur putih */
        .swal2-container:not(.fm-toast-container),
        .swal2-container:not(.fm-toast-container).swal2-backdrop-show {
            z-index: 2147483647 !important;
            background: rgba(7, 38, 13, 0.52) !important;
            background-color: rgba(7, 38, 13, 0.52) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            pointer-events: auto !important;
        }
        .swal2-container:not(.fm-toast-container) .swal2-popup,
        .swal2-container:not(.fm-toast-container) .swal2-actions,
        .swal2-container:not(.fm-toast-container) button {
            pointer-events: auto !important;
        }

        /* Navbar Kapsul Mengambang Efek Glass (Guest & Login Pelanggan / Dapur) */
        .fm-float-nav-wrap {
            position: fixed;
            top: 14px;
            left: 0;
            right: 0;
            z-index: 120;
            padding: 0 16px;
            pointer-events: none;
        }

        .fm-float-nav {
            pointer-events: auto;
            max-width: 1120px;
            margin: 0 auto;
            height: 60px;
            padding: 0 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(251, 244, 228, 0.72), rgba(241, 248, 242, 0.62));
            backdrop-filter: blur(20px) saturate(165%);
            -webkit-backdrop-filter: blur(20px) saturate(165%);
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.85),
                inset 0 -1px 0 rgba(19, 98, 34, 0.12),
                0 14px 34px rgba(7, 38, 13, 0.16);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .fm-nav-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #136222;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: -0.02em;
            flex-shrink: 0;
        }

        .fm-nav-brand img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.85);
            padding: 2px;
            display: block;
            flex-shrink: 0;
            box-shadow: inset 0 0 0 2px #f7bd53;
        }

        .fm-nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fm-nav-links a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: #425946;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 999px;
            transition: color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
        }

        .fm-nav-links a:hover,
        .fm-nav-links a.is-current {
            color: #136222;
            background: rgba(255, 255, 255, 0.58);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.75);
        }

        /* Badge Jumlah Keranjang Realtime */
        @keyframes fmBadgePop {
            0% { transform: scale(0.72); }
            60% { transform: scale(1.18); }
            100% { transform: scale(1); }
        }

        .fm-nav-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background: #136222;
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 800;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .fm-nav-badge[hidden],
        .fm-dock-badge[hidden] {
            display: none !important;
        }

        .fm-nav-badge.is-pop,
        .fm-dock-badge.is-pop {
            animation: fmBadgePop 0.28s cubic-bezier(.34, 1.56, .64, 1);
        }

        @media (max-width: 820px) {
            .fm-nav-links {
                display: none;
            }
        }

        .fm-nav-auth {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .fm-nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.18s ease;
        }

        .fm-nav-btn:hover {
            transform: translateY(-1px);
        }

        .fm-nav-btn-outline {
            background: rgba(255, 255, 255, 0.45);
            color: #136222;
            border-color: rgba(19, 98, 34, 0.24);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .fm-nav-btn-outline:hover {
            background: rgba(255, 255, 255, 0.72);
            border-color: #136222;
        }

        .fm-nav-btn-accent {
            background: rgba(247, 189, 83, 0.92);
            color: #1e3322;
            border-color: rgba(255, 255, 255, 0.55);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.65);
        }

        .fm-nav-btn-accent:hover {
            background: #f7bd53;
        }

        .fm-floating-dock {
            position: fixed;
            left: 14px;
            right: 14px;
            bottom: 14px;
            z-index: 120;
            min-height: 62px;
            padding: 4px 6px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(255, 253, 248, 0.78), rgba(241, 248, 242, 0.68));
            backdrop-filter: blur(20px) saturate(165%);
            -webkit-backdrop-filter: blur(20px) saturate(165%);
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.85),
                0 12px 30px rgba(7, 38, 13, 0.16);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            align-items: center;
        }

        @media (min-width: 821px) {
            .fm-floating-dock {
                display: none;
            }
        }

        .fm-floating-dock a {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            text-decoration: none;
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1.1;
            color: #425946;
            min-height: 50px;
            padding: 4px 2px;
            border-radius: 18px;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .fm-floating-dock a:hover,
        .fm-floating-dock a.is-current {
            color: #136222;
            background: rgba(255, 255, 255, 0.6);
        }

        .fm-dock-badge {
            position: absolute;
            top: 4px;
            right: calc(50% - 21px);
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 999px;
            background: #136222;
            color: #ffffff;
            border: 1.5px solid #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        html,
        body {
            margin-bottom: 0 !important;
            padding-bottom: 0 !important;
            overflow-x: clip;
        }

        body.has-float-nav {
            display: flex;
            flex-direction: column;
            min-height: 100svh;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
        }

        body.has-float-nav main.page {
            flex: 1 0 auto;
            width: 100%;
            padding-top: 84px;
            padding-bottom: 0 !important;
            margin-bottom: 0 !important;
        }

        body.has-float-nav.is-home-full main.page {
            max-width: none;
            width: 100%;
            padding-left: 0;
            padding-right: 0;
            padding-top: 0;
            padding-bottom: 0 !important;
            margin: 0 !important;
        }

        /* ================= FOOTER MENTOK BAWAH (HANYA BERANDA) ================= */
        .fm-footer {
            position: relative;
            width: 100%;
            flex-shrink: 0;
            margin-top: auto;
            margin-bottom: 0 !important;
            background:
                radial-gradient(circle at 88% 12%, rgba(247, 189, 83, 0.14), transparent 42%),
                linear-gradient(180deg, #0b3614 0%, #07260d 100%);
            color: #fbf4e4;
            border-top: 3px solid #f7bd53;
            padding: 48px 0 24px;
            box-shadow: 0 -14px 36px rgba(7, 38, 13, 0.16);
        }

        @media (max-width: 820px) {
            .fm-footer {
                padding-bottom: 84px;
            }
        }

        .fm-footer-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) repeat(2, minmax(0, 1fr));
            gap: 32px;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(251, 244, 228, 0.14);
        }

        @media (max-width: 768px) {
            .fm-footer-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 24px;
            }
        }

        .fm-footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 18px;
            font-weight: 800;
            color: #fbf4e4;
            letter-spacing: -0.02em;
        }

        .fm-footer-brand img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            background: #ffffff;
            padding: 2px;
            box-shadow: inset 0 0 0 2px #f7bd53;
        }

        .fm-footer h4 {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: #f7bd53;
            margin-bottom: 14px;
        }

        .fm-footer p {
            display: block;
            font-size: 13.5px;
            line-height: 1.65;
            color: #cbe2cf;
            max-width: 36ch;
            margin-bottom: 0;
        }

        .fm-footer-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .fm-footer a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(251, 244, 228, 0.85);
            text-decoration: none;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .fm-footer a:hover {
            color: #f7bd53;
            transform: translateX(4px);
        }

        .fm-footer-base {
            padding-top: 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.5px;
            color: rgba(203, 226, 207, 0.84);
        }

        .fm-footer-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(247, 189, 83, 0.14);
            border: 1px solid rgba(247, 189, 83, 0.32);
            color: #f7bd53;
            font-weight: 700;
            font-size: 11.5px;
        }

        /* ================= MODAL KONFIRMASI KELUAR AKUN (MERAH) ================= */
        .fm-logout-popup {
            border-radius: 26px !important;
            background: #fbf6ee !important;
            padding: 26px 24px 24px !important;
            box-shadow: 0 22px 48px rgba(15, 23, 18, 0.26) !important;
        }

        .fm-logout-icon {
            width: 68px !important;
            height: 68px !important;
            margin: 0 auto 14px !important;
            border-radius: 999px !important;
            background: #fdecec !important;
            border: none !important;
            color: #c8232c !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .fm-logout-icon .swal2-icon-content {
            font-size: 36px !important;
            font-weight: 800 !important;
            color: #c8232c !important;
        }

        .fm-logout-title {
            font-size: 20px !important;
            font-weight: 800 !important;
            color: #18221b !important;
            margin: 0 0 6px !important;
        }

        .fm-logout-text {
            font-size: 13.5px !important;
            color: #526358 !important;
            margin: 0 0 20px !important;
        }

        .fm-logout-actions {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 12px !important;
            width: 100% !important;
            margin: 0 !important;
        }

        .fm-logout-cancel {
            width: 100% !important;
            height: 44px !important;
            border-radius: 999px !important;
            background: #ffffff !important;
            color: #1e3322 !important;
            border: 1.5px solid rgba(25, 110, 45, 0.28) !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            cursor: pointer !important;
        }

        .fm-logout-confirm {
            width: 100% !important;
            height: 44px !important;
            border-radius: 999px !important;
            background: #c8232c !important;
            color: #ffffff !important;
            border: none !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            cursor: pointer !important;
            box-shadow: 0 8px 18px rgba(200, 35, 44, 0.28) !important;
        }

        .fm-logout-confirm:hover {
            background: #a91b23 !important;
        }
    </style>
    @stack('styles')
    @stack('head')

    {{-- Override paling akhir di <head> agar menang atas fitmeal.css, fitmeal-ui.css, dan @stack('head') --}}
    <style id="fmAdminMobileOverride">
        @media (max-width: 1023px) {

            /* ===== Tombol burger: hijau, mengambang ===== */
            html body.is-admin .admin > .admin-top {
                position: fixed !important;
                top: calc(14px + env(safe-area-inset-top, 0px)) !important;
                left: 14px !important;
                right: auto !important;
                bottom: auto !important;
                width: auto !important;
                height: auto !important;
                min-height: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                background: none !important;
                background-color: transparent !important;
                background-image: none !important;
                border: 0 !important;
                box-shadow: none !important;
                display: block !important;
                z-index: 90 !important;
                pointer-events: none !important;
                transition: opacity .15s ease;
            }

            html body.is-admin .admin-top .brand,
            html body.is-admin .admin-top a {
                display: none !important;
            }

            html body.is-admin .admin-top button {
                pointer-events: auto !important;
                width: 44px !important;
                height: 44px !important;
                min-width: 44px !important;
                min-height: 44px !important;
                padding: 0 !important;
                margin: 0 !important;
                border-radius: 13px !important;
                background: #136222 !important;
                background-color: #136222 !important;
                color: #fbf4e4 !important;
                border: 0 !important;
                box-shadow: 0 8px 22px rgba(7, 38, 13, 0.28) !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                transition: transform 0.16s ease, background 0.18s ease !important;
            }

            html body.is-admin .admin-top button:active {
                transform: scale(0.95) !important;
            }

            html body.is-admin .admin-top button svg {
                color: #fbf4e4 !important;
                stroke: #fbf4e4 !important;
            }

            /* Sembunyikan burger saat sidebar terbuka, supaya tidak menutupi logo */
            html body.is-admin .admin:has(#side.open) > .admin-top {
                opacity: 0 !important;
                visibility: hidden !important;
            }

            html body.is-admin .admin > .main,
            html body.is-admin .admin .main {
                padding-top: calc(68px + env(safe-area-inset-top, 0px)) !important;
            }

            /* ===== Menu aktif: tab cream seperti desktop =====
- ujung kiri bulat membungkus icon
- memanjang sampai tepi kanan panel
- sudut cekung (inverted corner) di atas & bawah tepi kanan
- icon di dalamnya lingkaran kuning */
            html body.is-admin #side nav a.on {
                position: relative !important;
                background: #fbf4e4 !important;
                background-color: #fbf4e4 !important;
                background-image: none !important;
                box-shadow: none !important;
                color: #136222 !important;
                border-radius: 999px 0 0 999px !important;
                /* tarik tab sampai tepi kanan panel (sesuaikan 18px dengan padding kanan nav) */
                margin-right: -18px !important;
                padding-right: 18px !important;
                overflow: visible !important;
            }

            /* Lengkung cekung ATAS di tepi kanan */
            html body.is-admin #side nav a.on::before {
                content: "" !important;
                display: block !important;
                position: absolute !important;
                right: 0 !important;
                top: -18px !important;
                width: 18px !important;
                height: 18px !important;
                background: radial-gradient(circle at 0 0, transparent 17.5px, #fbf4e4 18px) !important;
                pointer-events: none !important;
            }

            /* Lengkung cekung BAWAH di tepi kanan */
            html body.is-admin #side nav a.on::after {
                content: "" !important;
                display: block !important;
                position: absolute !important;
                right: 0 !important;
                top: 100% !important;
                bottom: auto !important;
                width: 18px !important;
                height: 18px !important;
                background: radial-gradient(circle at 0 100%, transparent 17.5px, #fbf4e4 18px) !important;
                pointer-events: none !important;
            }

            /* Icon: lingkaran sempurna */
            html body.is-admin #side nav a .ico {
                flex: 0 0 36px !important;
                width: 36px !important;
                height: 36px !important;
                min-width: 36px !important;
                max-width: 36px !important;
                aspect-ratio: 1 / 1 !important;
                padding: 0 !important;
                border-radius: 50% !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            /* Lingkaran kuning di dalam tab cream */
            html body.is-admin #side nav a.on .ico {
                background: #f7bd53 !important;
                background-color: #f7bd53 !important;
                color: #136222 !important;
                box-shadow: none !important;
            }

            html body.is-admin #side nav a.on .ico svg {
                color: #136222 !important;
                stroke: #136222 !important;
            }

            html body.is-admin #side nav a.on .lbl {
                color: #136222 !important;
                font-weight: 700 !important;
            }
        }
    </style>
</head>
@php
    $user        = auth()->user();
    $isAdmin     = $user && $user->isAdmin();
    $isDapur     = $user && $user->isDapur();
    $isPelanggan = $user && !$isAdmin && !$isDapur;
    $isHomeRoute = request()->routeIs('home');

    $bodyClasses = [];
    if ($isAdmin) {
        $bodyClasses[] = 'is-admin';
    } else {
        $bodyClasses[] = 'has-float-nav';
        if ($isDapur) $bodyClasses[] = 'is-dapur';
        if ($isPelanggan) $bodyClasses[] = 'is-pelanggan';
        if ($isHomeRoute) $bodyClasses[] = 'is-home-full';
    }

    $logout = 'data-confirm="Yakin ingin keluar?" data-confirm-text="Anda perlu masuk lagi untuk memakai ' . e(config('fitmeal.nama', 'FitMeal Daily')) . '." data-confirm-ok="Ya, keluar"';
@endphp
<body class="{{ implode(' ', $bodyClasses) }}">

@if($isAdmin)
    @php
        $nav = [
            'Operasional' => [
                ['admin.dashboard', 'Dashboard', 'admin.dashboard', 'home'],
                ['admin.pesanan.index', 'Pesanan', 'admin.pesanan.*', 'package'],
                ['admin.produksi', 'Produksi harian', 'admin.produksi', 'flame'],
                ['admin.pembayaran.index', 'Pembayaran', 'admin.pembayaran.*', 'wallet'],
                ['admin.pelanggan.index', 'Pelanggan', 'admin.pelanggan.*', 'users'],
            ],
            'Katalog' => [
                ['admin.paket.index', 'Paket katering', 'admin.paket.*', 'utensils'],
                ['admin.menu.index', 'Menu & resep', 'admin.menu.*', 'book'],
                ['admin.kategori.index', 'Kategori diet', 'admin.kategori.*', 'list'],
                ['admin.opsi.index', 'Opsi kustomisasi', 'admin.opsi.*', 'cog'],
                ['admin.diskon.index', 'Diskon dan promo', 'admin.diskon.*', 'tag'],
            ],
            'Keuangan' => [
                ['admin.pengeluaran.index', 'Pengeluaran', 'admin.pengeluaran.*', 'receipt'],
                ['admin.kategori-pengeluaran.index', 'Kategori biaya', 'admin.kategori-pengeluaran.*', 'list'],
                ['admin.laporan', 'Laporan keuangan', 'admin.laporan', 'chart'],
            ],
            'Pengaturan' => [
                ['admin.dapur.index', 'Akun dapur', 'admin.dapur.*', 'user'],
            ],
        ];
    @endphp
    <div class="admin">
        <div class="admin-top noprint">
            <button type="button" aria-label="Buka menu" onclick="document.getElementById('side').classList.add('open');document.getElementById('scrim').hidden=false"><x-icon name="menu" :size="22" /></button>
        </div>
        <div id="scrim" class="scrim noprint" hidden onclick="this.hidden=true;document.getElementById('side').classList.remove('open')"></div>

        <aside id="side" class="side noprint">
            <div class="panel">
                <div class="top">
                    <a href="{{ route('admin.dashboard') }}" class="brand"><img src="{{ asset('images/logo-96.png') }}" alt=""><span>{{ config('fitmeal.nama') }}</span></a>
                    <button type="button" id="side-toggle" class="tog m-only" aria-label="Tutup menu">
                        <x-icon name="x" :size="18" />
                    </button>
                </div>
                <nav>
                    @foreach($nav as $grup => $items)
                        <div class="grp">{{ $grup }}</div>
                        @foreach($items as [$rute, $label, $pola, $ikon])
                            <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'on' : '' }}" title="{{ $label }}"><span class="ico"><x-icon :name="$ikon" :size="19" /></span><span class="lbl">{{ $label }}</span></a>
                        @endforeach
                    @endforeach
                </nav>
                <div class="foot">
                    <a href="{{ route('profile.edit') }}" class="me" title="Email dan password">
                        <span class="av">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <div class="lbl" style="min-width:0">{{ \Illuminate\Support\Str::limit($user->name, 18) }}<small>Admin</small></div>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" {!! $logout !!}>
                        @csrf
                        <button title="Keluar"><span class="ico"><x-icon name="logout" :size="19" /></span><span class="lbl">Keluar</span></button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="main">
            @include('layouts.flash')
            @yield('content')
        </main>
    </div>

@elseif($isPelanggan)
    @php
        $onBeranda   = request()->routeIs('home');
        $onKatalog   = request()->routeIs('katalog.*');
        $onKeranjang = request()->routeIs('keranjang.*', 'checkout.*');
        $onProfil    = request()->routeIs('akun.*', 'profile.*', 'pesanan.*', 'struk.*');
        $jumlahKeranjang = \App\Models\KeranjangItem::where('user_id', $user->id)->count();
    @endphp
    <div class="fm-float-nav-wrap noprint">
        <header class="fm-float-nav" id="fmFloatNav">
            <a href="{{ route('home') }}" class="fm-nav-brand" aria-label="{{ config('fitmeal.nama', 'FitMeal Daily') }}">
                <img
                    src="{{ asset('images/favicon.png') }}"
                    alt="{{ config('fitmeal.nama', 'FitMeal Daily') }} Logo"
                    onerror="this.style.display='none'"
                >
                <span>FitMeal Daily</span>
            </a>

            <nav class="fm-nav-links" aria-label="Navigasi pelanggan">
                <a href="{{ route('home') }}" class="{{ $onBeranda ? 'is-current' : '' }}">Beranda</a>
                <a href="{{ route('katalog.index') }}" class="{{ $onKatalog ? 'is-current' : '' }}">Katalog</a>
                <a href="{{ route('checkout.index') }}" class="{{ $onKeranjang ? 'is-current' : '' }}">
                    <span>Keranjang</span>
                    <span class="fm-nav-badge" data-cart-badge {{ $jumlahKeranjang > 0 ? '' : 'hidden' }}>{{ $jumlahKeranjang }}</span>
                </a>
                <a href="{{ route('akun.edit') }}" class="{{ $onProfil ? 'is-current' : '' }}">Profil</a>
            </nav>

            <div class="fm-nav-auth">
                <form method="POST" action="{{ route('logout') }}" {!! $logout !!}>
                    @csrf
                    <button type="submit" class="fm-nav-btn fm-nav-btn-accent">Keluar</button>
                </form>
            </div>
        </header>
    </div>

    <main class="{{ $isHomeRoute ? 'page has-tabbar' : 'wrap page has-tabbar' }}">
        @include('layouts.flash')
        @yield('content')
    </main>

    @if($isHomeRoute)
        <footer class="fm-footer noprint">
            <div class="wrap">
                <div class="fm-footer-grid">
                    <div>
                        <div class="fm-footer-brand">
                            <img src="{{ asset('images/favicon.png') }}" alt="{{ config('fitmeal.nama', 'FitMeal Daily') }}" onerror="this.style.display='none'">
                            <span>{{ config('fitmeal.nama', 'FitMeal Daily') }}</span>
                        </div>
                        <p>Sistem katering diet harian, panduan produksi dapur, dan kustomisasi menu berbasis Mobile-First.</p>
                    </div>
                    <div>
                        <h4>Navigasi</h4>
                        <div class="fm-footer-links">
                            <a href="{{ route('home') }}">Beranda</a>
                            <a href="{{ route('katalog.index') }}">Katalog</a>
                            <a href="{{ route('checkout.index') }}">Keranjang</a>
                            <a href="{{ route('akun.edit') }}">Profil &amp; Pesanan</a>
                        </div>
                    </div>
                    <div>
                        <h4>Layanan</h4>
                        <div class="fm-footer-links">
                            <a href="{{ route('katalog.index') }}">Katalog Lengkap</a>
                            <a href="{{ route('pesanan.index') }}">Pesanan Saya</a>
                            <a href="{{ route('home') }}#lokasi">Lokasi &amp; WhatsApp</a>
                        </div>
                    </div>
                </div>
                <div class="fm-footer-base">
                    <span>© {{ date('Y') }} {{ config('fitmeal.nama', 'FitMeal Daily') }}</span>
                    <span class="fm-footer-badge">Menu Segar Harian · Gratis Ongkir Wilayah Sesuai Zona / 5 km</span>
                </div>
            </div>
        </footer>
    @endif

    <nav class="fm-floating-dock noprint" aria-label="Navigasi ponsel pelanggan">
        <a href="{{ route('home') }}" class="{{ $onBeranda ? 'is-current' : '' }}">
            <x-icon name="home" :size="18" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('katalog.index') }}" class="{{ $onKatalog ? 'is-current' : '' }}">
            <x-icon name="utensils" :size="18" />
            <span>Katalog</span>
        </a>
        <a href="{{ route('checkout.index') }}" class="{{ $onKeranjang ? 'is-current' : '' }}">
            <x-icon name="package" :size="18" />
            <span>Keranjang</span>
            <span class="fm-dock-badge" data-cart-badge {{ $jumlahKeranjang > 0 ? '' : 'hidden' }}>{{ $jumlahKeranjang }}</span>
        </a>
        <a href="{{ route('akun.edit') }}" class="{{ $onProfil ? 'is-current' : '' }}">
            <x-icon name="user" :size="18" />
            <span>Profil</span>
        </a>
    </nav>

@elseif($isDapur)
    @php
        $onBeranda = request()->routeIs('home');
        $onAntrean = request()->routeIs('dapur.dashboard');
        $onResep   = request()->routeIs('dapur.menu', 'dapur.resep');
        $onProfil  = request()->routeIs('profile.*');
    @endphp
    <div class="fm-float-nav-wrap noprint">
        <header class="fm-float-nav" id="fmFloatNav">
            <a href="{{ route('dapur.dashboard') }}" class="fm-nav-brand" aria-label="{{ config('fitmeal.nama', 'FitMeal Daily') }}">
                <img
                    src="{{ asset('images/favicon.png') }}"
                    alt="{{ config('fitmeal.nama', 'FitMeal Daily') }} Logo"
                    onerror="this.style.display='none'"
                >
                <span>FitMeal Daily</span>
            </a>

            <nav class="fm-nav-links" aria-label="Navigasi dapur">
                <a href="{{ route('home') }}" class="{{ $onBeranda ? 'is-current' : '' }}">Beranda</a>
                <a href="{{ route('dapur.dashboard') }}" class="{{ $onAntrean ? 'is-current' : '' }}">Antrean</a>
                <a href="{{ route('dapur.menu') }}" class="{{ $onResep ? 'is-current' : '' }}">Resep</a>
                <a href="{{ route('profile.edit') }}" class="{{ $onProfil ? 'is-current' : '' }}">Profil</a>
            </nav>

            <div class="fm-nav-auth">
                <form method="POST" action="{{ route('logout') }}" {!! $logout !!}>
                    @csrf
                    <button type="submit" class="fm-nav-btn fm-nav-btn-accent">Keluar</button>
                </form>
            </div>
        </header>
    </div>

    <main class="{{ $isHomeRoute ? 'page has-tabbar' : 'wrap page has-tabbar' }}">
        @include('layouts.flash')
        @yield('content')
    </main>

    @if($isHomeRoute)
        <footer class="fm-footer noprint">
            <div class="wrap">
                <div class="fm-footer-grid">
                    <div>
                        <div class="fm-footer-brand">
                            <img src="{{ asset('images/favicon.png') }}" alt="{{ config('fitmeal.nama', 'FitMeal Daily') }}" onerror="this.style.display='none'">
                            <span>{{ config('fitmeal.nama', 'FitMeal Daily') }}</span>
                        </div>
                        <p>Sistem katering diet harian, panduan produksi dapur, dan kustomisasi menu berbasis Mobile-First.</p>
                    </div>
                    <div>
                        <h4>Navigasi Dapur</h4>
                        <div class="fm-footer-links">
                            <a href="{{ route('home') }}">Beranda</a>
                            <a href="{{ route('dapur.dashboard') }}">Antrean Produksi</a>
                            <a href="{{ route('dapur.menu') }}">Resep &amp; Menu</a>
                            <a href="{{ route('profile.edit') }}">Profil</a>
                        </div>
                    </div>
                    <div>
                        <h4>Layanan</h4>
                        <div class="fm-footer-links">
                            <a href="{{ route('katalog.index') }}">Katalog Lengkap</a>
                            <a href="{{ route('home') }}#lokasi">Lokasi &amp; WhatsApp</a>
                        </div>
                    </div>
                </div>
                <div class="fm-footer-base">
                    <span>© {{ date('Y') }} {{ config('fitmeal.nama', 'FitMeal Daily') }}</span>
                    <span class="fm-footer-badge">Menu Segar Harian · Gratis Ongkir Wilayah Sesuai Zona / 5 km</span>
                </div>
            </div>
        </footer>
    @endif

    <nav class="fm-floating-dock noprint" aria-label="Navigasi ponsel dapur">
        <a href="{{ route('home') }}" class="{{ $onBeranda ? 'is-current' : '' }}">
            <x-icon name="home" :size="18" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('dapur.dashboard') }}" class="{{ $onAntrean ? 'is-current' : '' }}">
            <x-icon name="flame" :size="18" />
            <span>Antrean</span>
        </a>
        <a href="{{ route('dapur.menu') }}" class="{{ $onResep ? 'is-current' : '' }}">
            <x-icon name="book" :size="18" />
            <span>Resep</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="{{ $onProfil ? 'is-current' : '' }}">
            <x-icon name="user" :size="18" />
            <span>Profil</span>
        </a>
    </nav>

@else
    <div class="fm-float-nav-wrap noprint">
        <header class="fm-float-nav" id="fmFloatNav">
            <a href="{{ route('home') }}#heroFitmeal" class="fm-nav-brand" aria-label="{{ config('fitmeal.nama', 'FitMeal Daily') }}" data-nav-scroll>
                <img
                    src="{{ asset('images/favicon.png') }}"
                    alt="{{ config('fitmeal.nama', 'FitMeal Daily') }} Logo"
                    onerror="this.style.display='none'"
                >
                <span>FitMeal Daily</span>
            </a>

            <nav class="fm-nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#heroFitmeal" data-nav-scroll>Beranda</a>
                <a href="{{ route('home') }}#cara-pesan" data-nav-scroll>Cara Pesan</a>
                <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'is-current' : '' }}">Katalog</a>
                <a href="{{ route('home') }}#testimoni" data-nav-scroll>Testimoni</a>
                <a href="{{ route('home') }}#lokasi" data-nav-scroll>Lokasi</a>
            </nav>

            <div class="fm-nav-auth">
                <a href="{{ route('login') }}" class="fm-nav-btn fm-nav-btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="fm-nav-btn fm-nav-btn-accent">Daftar</a>
            </div>
        </header>
    </div>

    <main class="{{ $isHomeRoute ? 'page has-tabbar' : 'wrap page has-tabbar' }}">
        @include('layouts.flash')
        @yield('content')
    </main>

    @if($isHomeRoute)
        <footer class="fm-footer noprint">
            <div class="wrap">
                <div class="fm-footer-grid">
                    <div>
                        <div class="fm-footer-brand">
                            <img src="{{ asset('images/favicon.png') }}" alt="{{ config('fitmeal.nama', 'FitMeal Daily') }}" onerror="this.style.display='none'">
                            <span>{{ config('fitmeal.nama', 'FitMeal Daily') }}</span>
                        </div>
                        <p>Sistem katering diet harian, panduan produksi dapur, dan kustomisasi menu berbasis Mobile-First.</p>
                    </div>
                    <div>
                        <h4>Navigasi</h4>
                        <div class="fm-footer-links">
                            <a href="{{ route('home') }}#heroFitmeal" data-nav-scroll>Beranda</a>
                            <a href="{{ route('home') }}#cara-pesan" data-nav-scroll>Cara Pesan</a>
                            <a href="{{ route('katalog.index') }}">Katalog</a>
                            <a href="{{ route('home') }}#testimoni" data-nav-scroll>Testimoni</a>
                        </div>
                    </div>
                    <div>
                        <h4>Layanan</h4>
                        <div class="fm-footer-links">
                            <a href="{{ route('katalog.index') }}">Katalog Lengkap</a>
                            <a href="{{ route('login') }}">Masuk</a>
                            <a href="{{ route('register') }}">Daftar</a>
                            <a href="{{ route('home') }}#lokasi" data-nav-scroll>Lokasi &amp; WhatsApp</a>
                        </div>
                    </div>
                </div>
                <div class="fm-footer-base">
                    <span>© {{ date('Y') }} {{ config('fitmeal.nama', 'FitMeal Daily') }}</span>
                    <span class="fm-footer-badge">Menu Segar Harian · Gratis Ongkir Wilayah Sesuai Zona / 5 km</span>
                </div>
            </div>
        </footer>
    @endif

    <nav class="fm-floating-dock noprint" aria-label="Navigasi mengambang ponsel">
        <a href="{{ route('home') }}#heroFitmeal" data-nav-scroll>
            <x-icon name="home" :size="18" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('home') }}#cara-pesan" data-nav-scroll>
            <x-icon name="list" :size="18" />
            <span>Alur</span>
        </a>
        <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'is-current' : '' }}">
            <x-icon name="utensils" :size="18" />
            <span>Katalog</span>
        </a>
        <a href="{{ route('home') }}#testimoni" data-nav-scroll>
            <x-icon name="check" :size="18" />
            <span>Testimoni</span>
        </a>
    </nav>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    /* ================= REALTIME BADGE KERANJANG (TANPA REFRESH) ================= */
    (function () {
        var STORAGE_KEY = 'fm_cart_badge_count';

        function applyBadgeCount(count, animate) {
            var n = Math.max(0, parseInt(count, 10) || 0);
            document.querySelectorAll('[data-cart-badge]').forEach(function (el) {
                var prev = parseInt(el.textContent, 10) || 0;
                el.textContent = String(n);
                el.hidden = n <= 0;
                if (animate && prev !== n) {
                    el.classList.remove('is-pop');
                    void el.offsetWidth;
                    el.classList.add('is-pop');
                }
            });
            try {
                localStorage.setItem(STORAGE_KEY, String(n));
            } catch (e) {}
            window.dispatchEvent(new CustomEvent('fm:cart-updated', { detail: { count: n } }));
        }

        function extractCountFromPayload(data) {
            if (!data || typeof data !== 'object') return null;
            if (typeof data.jumlah === 'number') return data.jumlah;
            if (typeof data.count === 'number') return data.count;
            if (typeof data.cart_count === 'number') return data.cart_count;
            if (typeof data.total_item === 'number') return data.total_item;
            if (typeof data.total_items === 'number') return data.total_items;
            if (Array.isArray(data.items)) return data.items.length;
            if (data.ringkasan && typeof data.ringkasan === 'object') {
                if (typeof data.ringkasan.jumlah === 'number') return data.ringkasan.jumlah;
                if (typeof data.ringkasan.count === 'number') return data.ringkasan.count;
                if (Array.isArray(data.ringkasan.items)) return data.ringkasan.items.length;
            }
            if (data.data && typeof data.data === 'object') {
                return extractCountFromPayload(data.data);
            }
            return null;
        }

        function recountFromCurrentDom() {
            var cartList = document.querySelector('[data-cart-list], #cartList, .fm-cart-list');
            if (cartList) {
                var rows = cartList.querySelectorAll('[data-item-id], [data-cart-item], .fm-cart-item, .cart-item');
                applyBadgeCount(rows.length, true);
                return true;
            }
            var anyRows = document.querySelectorAll('.fm-cart-item[data-item-id], [data-cart-item]');
            if (anyRows.length > 0) {
                applyBadgeCount(anyRows.length, true);
                return true;
            }
            return false;
        }

        function fetchLatestBadgeFromServer() {
            fetch(window.location.href, {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
            })
                .then(function (r) { return r.ok ? r.text() : null; })
                .then(function (html) {
                    if (!html) return;
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var freshBadge = doc.querySelector('[data-cart-badge]');
                    if (freshBadge) {
                        var freshCount = freshBadge.hasAttribute('hidden') ? 0 : (parseInt(freshBadge.textContent, 10) || 0);
                        applyBadgeCount(freshCount, true);
                    }
                })
                .catch(function () {});
        }

        window.fmUpdateCartBadge = function (count) {
            applyBadgeCount(count, true);
        };

        window.fmSyncCartBadge = function () {
            if (!recountFromCurrentDom()) {
                fetchLatestBadgeFromServer();
            }
        };

        // Otomatis tangkap perubahan dari fetch() ke endpoint /keranjang atau /checkout
        if (window.fetch) {
            var origFetch = window.fetch;
            window.fetch = function (input, init) {
                var url = typeof input === 'string' ? input : (input && input.url ? input.url : '');
                var method = ((init && init.method) || (input && input.method) || 'GET').toUpperCase();
                var isCartMutation = method !== 'GET' && /\/(keranjang|checkout)(\/|\?|$)/i.test(url);

                return origFetch.apply(this, arguments).then(function (res) {
                    if (isCartMutation && res && res.ok) {
                        var ct = (res.headers && res.headers.get('content-type')) || '';
                        if (ct.indexOf('application/json') !== -1) {
                            res.clone().json().then(function (json) {
                                var count = extractCountFromPayload(json);
                                if (count !== null) {
                                    applyBadgeCount(count, true);
                                } else {
                                    setTimeout(function () {
                                        if (!recountFromCurrentDom()) fetchLatestBadgeFromServer();
                                    }, 120);
                                }
                            }).catch(function () {
                                setTimeout(fetchLatestBadgeFromServer, 150);
                            });
                        } else {
                            setTimeout(function () {
                                if (!recountFromCurrentDom()) fetchLatestBadgeFromServer();
                            }, 120);
                        }
                    }
                    return res;
                });
            };
        }

        // Tangkap juga XMLHttpRequest jika ada script lama yang memakainya
        if (window.XMLHttpRequest) {
            var origOpen = XMLHttpRequest.prototype.open;
            var origSend = XMLHttpRequest.prototype.send;
            XMLHttpRequest.prototype.open = function (method, url) {
                this._fmMethod = String(method || 'GET').toUpperCase();
                this._fmUrl = String(url || '');
                return origOpen.apply(this, arguments);
            };
            XMLHttpRequest.prototype.send = function () {
                if (this._fmMethod !== 'GET' && /\/(keranjang|checkout)(\/|\?|$)/i.test(this._fmUrl)) {
                    this.addEventListener('load', function () {
                        if (this.status >= 200 && this.status < 300) {
                            try {
                                var json = JSON.parse(this.responseText);
                                var count = extractCountFromPayload(json);
                                if (count !== null) {
                                    applyBadgeCount(count, true);
                                    return;
                                }
                            } catch (e) {}
                            if (!recountFromCurrentDom()) fetchLatestBadgeFromServer();
                        }
                    });
                }
                return origSend.apply(this, arguments);
            };
        }

        // Pantau penghapusan/penambahan elemen item keranjang di DOM secara langsung
        document.addEventListener('DOMContentLoaded', function () {
            var cartContainer = document.querySelector('[data-cart-list], #cartList, .fm-cart-list');
            if (cartContainer && window.MutationObserver) {
                var obs = new MutationObserver(function () {
                    recountFromCurrentDom();
                });
                obs.observe(cartContainer, { childList: true, subtree: false });
            }
        });

        // Sinkron antar-tab browser
        window.addEventListener('storage', function (e) {
            if (e.key === STORAGE_KEY && e.newValue !== null) {
                applyBadgeCount(e.newValue, true);
            }
        });
    })();

    function fmClearAllOverlays() {
        document.querySelectorAll('.swal2-container').forEach(function (c) {
            c.remove();
        });
        document.querySelectorAll('.modal-backdrop, [class*="backdrop"], [class*="overlay"]').forEach(function (el) {
            if (el.closest('#fmFloatNav, .fm-float-nav-wrap, .fm-floating-dock, .fm-footer, main.page, form')) return;
            var cs = window.getComputedStyle(el);
            var isFullScreenLayer = (cs.position === 'fixed' || cs.position === 'absolute') &&
                (parseFloat(cs.width) >= window.innerWidth * 0.7 || parseFloat(cs.height) >= window.innerHeight * 0.7);
            if (isFullScreenLayer || el.classList.contains('modal-backdrop')) {
                el.remove();
            }
        });
        document.querySelectorAll('*').forEach(function (el) {
            if (!(el instanceof HTMLElement)) return;
            if (el.closest('#fmFloatNav, .fm-float-nav-wrap, .fm-floating-dock, .fm-footer, main.page')) return;
            var cs = window.getComputedStyle(el);
            if (cs.position === 'fixed' && parseFloat(cs.zIndex) >= 900 && cs.display !== 'none') {
                el.style.setProperty('display', 'none', 'important');
                el.style.setProperty('backdrop-filter', 'none', 'important');
                el.style.setProperty('-webkit-backdrop-filter', 'none', 'important');
                el.remove();
            }
        });
        document.body.classList.remove('modal-open', 'overflow-hidden', 'swal2-shown', 'swal2-height-auto');
        document.documentElement.classList.remove('modal-open', 'overflow-hidden', 'swal2-shown', 'swal2-height-auto');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        document.body.style.filter = '';
        document.body.style.backdropFilter = '';
        document.body.style.webkitBackdropFilter = '';
        document.documentElement.style.overflow = '';
        document.documentElement.style.filter = '';
        document.documentElement.style.backdropFilter = '';
        document.documentElement.style.webkitBackdropFilter = '';
    }

    window.FitMealSwal = (function () {
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var anim = reduceMotion ? { showClass: { popup: '' }, hideClass: { popup: '' } } : {};

        function escHtml(s) {
            return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
            });
        }

        function confirmBox(opts) {
            opts = opts || {};
            var isDanger = !!opts.danger;
            if (!window.Swal) return Promise.resolve(false);
            return Swal.fire(Object.assign({
                title: opts.title || 'Lanjutkan aksi ini?',
                text: opts.text || '',
                icon: opts.icon || (isDanger ? 'warning' : 'question'),
                iconColor: isDanger ? '#B91C1C' : '#136222',
                showCancelButton: true,
                reverseButtons: true,
                focusCancel: true,
                allowOutsideClick: true,
                allowEscapeKey: true,
                returnFocus: false,
                buttonsStyling: false,
                confirmButtonText: opts.confirmText || 'Ya, lanjutkan',
                cancelButtonText: opts.cancelText || 'Batal',
                customClass: {
                    popup: 'fm-swal-popup',
                    title: 'fm-swal-title',
                    htmlContainer: 'fm-swal-text',
                    actions: 'fm-swal-actions',
                    confirmButton: 'fm-swal-confirm' + (isDanger ? ' is-danger' : ''),
                    cancelButton: 'fm-swal-cancel'
                },
                didClose: fmClearAllOverlays
            }, anim)).then(function (r) {
                fmClearAllOverlays();
                return !!r.isConfirmed;
            });
        }

        function toast(message, icon) {
            if (!window.Swal || !message) return;
            var ic = icon || 'success';
            var color = ic === 'error' ? '#B91C1C' : (ic === 'warning' ? '#C86414' : '#136222');
            return Swal.fire(Object.assign({
                toast: true,
                position: 'top-end',
                icon: ic,
                iconColor: color,
                title: message,
                showConfirmButton: false,
                backdrop: false,
                timer: 2000,
                timerProgressBar: true,
                customClass: {
                    container: 'fm-toast-container',
                    popup: 'fm-swal-toast'
                },
                didOpen: function (el) {
                    var cont = el.closest('.swal2-container');
                    if (cont) {
                        cont.style.setProperty('background', 'none', 'important');
                        cont.style.setProperty('background-color', 'transparent', 'important');
                        cont.style.setProperty('backdrop-filter', 'none', 'important');
                        cont.style.setProperty('-webkit-backdrop-filter', 'none', 'important');
                        cont.style.setProperty('box-shadow', 'none', 'important');
                    }
                    setTimeout(function () {
                        if (window.Swal && Swal.isVisible()) Swal.close();
                        setTimeout(fmClearAllOverlays, 450);
                    }, 2000);
                },
                didClose: function () {
                    var c = document.querySelector('.swal2-container.fm-toast-container');
                    if (c && c.parentNode) c.parentNode.removeChild(c);
                }
            }, anim));
        }

        function alertBox(opts) {
            opts = opts || {};
            var ic = opts.icon || 'info';
            var color = ic === 'error' ? '#B91C1C' : (ic === 'warning' ? '#C86414' : '#136222');
            if (!window.Swal) return Promise.resolve();
            return Swal.fire(Object.assign({
                title: opts.title || 'Informasi',
                text: opts.html ? undefined : (opts.text || ''),
                html: opts.html || undefined,
                icon: ic,
                iconColor: color,
                allowOutsideClick: true,
                allowEscapeKey: true,
                returnFocus: false,
                buttonsStyling: false,
                confirmButtonText: opts.confirmText || 'Mengerti',
                customClass: {
                    popup: 'fm-swal-popup',
                    title: 'fm-swal-title',
                    htmlContainer: 'fm-swal-text',
                    actions: 'fm-swal-actions',
                    confirmButton: 'fm-swal-confirm' + (ic === 'error' ? ' is-danger' : '')
                },
                didClose: fmClearAllOverlays
            }, anim)).then(function (res) {
                fmClearAllOverlays();
                return res;
            });
        }

        return { confirm: confirmBox, toast: toast, alert: alertBox, esc: escHtml };
    })();

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!(f instanceof HTMLFormElement)) return;
        if (!f.dataset || !f.dataset.confirm) return;
        if (f.dataset.confirmed === '1') {
            f.dataset.confirmed = '';
            return;
        }

        e.preventDefault();
        var isLogout = !!(f.action && f.action.indexOf('/logout') !== -1);

        if (isLogout) {
            Swal.fire({
                title: f.dataset.confirm,
                text: f.dataset.confirmText || '',
                icon: 'warning',
                iconHtml: '!',
                showCancelButton: true,
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                confirmButtonText: f.dataset.confirmOk || 'Ya, keluar',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'fm-logout-popup',
                    icon: 'fm-logout-icon',
                    title: 'fm-logout-title',
                    htmlContainer: 'fm-logout-text',
                    actions: 'fm-logout-actions',
                    confirmButton: 'fm-logout-confirm',
                    cancelButton: 'fm-logout-cancel'
                },
                didClose: fmClearAllOverlays
            }).then(function (r) {
                fmClearAllOverlays();
                if (r.isConfirmed) {
                    f.dataset.confirmed = '1';
                    f.submit();
                }
            });
            return;
        }

        var isDanger = /hapus|batal|nonaktif/i.test((f.dataset.confirm || '') + ' ' + (f.dataset.confirmOk || ''));
        window.FitMealSwal.confirm({
            title: f.dataset.confirm,
            text: f.dataset.confirmText || '',
            confirmText: f.dataset.confirmOk || 'Ya, lanjutkan',
            danger: isDanger,
            icon: isDanger ? 'warning' : 'question'
        }).then(function (ok) {
            if (ok) {
                f.dataset.confirmed = '1';
                f.submit();
            }
        });
    });

    /* Bersihkan modal & backdrop gelap saat tombol Mengerti diklik */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('button, a');
        if (!btn) return;
        if (btn.textContent.trim() !== 'Mengerti') return;

        var customModal = btn.closest('[role="dialog"], [id*="modal"], [class*="modal"]:not([class*="swal2"])');
        if (customModal) {
            customModal.style.setProperty('display', 'none', 'important');
            customModal.classList.remove('show', 'open', 'active', 'is-open');
            customModal.setAttribute('aria-hidden', 'true');
            customModal.remove();
        }
        setTimeout(fmClearAllOverlays, 0);
    }, true);

    (function () {
        var a = document.querySelector('.admin'),
            s = document.getElementById('side'),
            t = document.getElementById('side-toggle'),
            scrim = document.getElementById('scrim');
        if (!a || !s) return;

        var KEY = 'fm_side';
        var hoverTimer = null;

        function isDesktop() {
            return window.matchMedia('(min-width: 1024px)').matches;
        }

        function setCollapsed(collapsed, persist) {
            a.classList.toggle('collapsed', collapsed);
            if (persist !== false) {
                try { localStorage.setItem(KEY, collapsed ? '1' : '0'); } catch (e) {}
            }
        }

        function closeMobile() {
            s.classList.remove('open');
            if (scrim) scrim.hidden = true;
        }

        try {
            var saved = localStorage.getItem(KEY);
            setCollapsed(saved === null ? true : saved === '1', false);
        } catch (e) {
            setCollapsed(true, false);
        }

        if (t) {
            t.addEventListener('click', function () {
                if (!isDesktop()) {
                    closeMobile();
                } else {
                    setCollapsed(true, true);
                }
            });
        }

        s.addEventListener('mouseenter', function () {
            if (!isDesktop()) return;
            clearTimeout(hoverTimer);
            hoverTimer = setTimeout(function () {
                a.classList.remove('collapsed');
            }, 90);
        });

        s.addEventListener('mouseleave', function () {
            if (!isDesktop()) return;
            clearTimeout(hoverTimer);
            try {
                if (localStorage.getItem(KEY) !== '0') {
                    a.classList.add('collapsed');
                }
            } catch (e) {
                a.classList.add('collapsed');
            }
        });

        s.addEventListener('click', function (e) {
            clearTimeout(hoverTimer);
            if (!isDesktop()) {
                if (e.target.closest('a, button[type="submit"]')) {
                    closeMobile();
                }
                return;
            }
            if (e.target.closest('nav a, .foot a, .top .brand, button')) {
                setCollapsed(true, true);
            }
        });
    })();
</script>
@stack('scripts')
<script>
    (function () {
        function lockFooterBottom() {
            var footer = document.querySelector('footer.fm-footer');
            if (!footer) return;

            var mainEl = footer.previousElementSibling;
            if (mainEl && mainEl.tagName === 'MAIN') {
                mainEl.style.marginBottom = '0px';
                mainEl.style.paddingBottom = '0px';

                var lastChild = mainEl.lastElementChild;
                while (lastChild && lastChild instanceof HTMLElement && lastChild.offsetHeight === 0) {
                    lastChild = lastChild.previousElementSibling;
                }
                if (lastChild && lastChild instanceof HTMLElement) {
                    lastChild.style.marginBottom = '0px';
                    if (lastChild.classList.contains('sect')) {
                        lastChild.style.paddingBottom = '56px';
                    }
                }
            }

            document.body.style.marginBottom = '0px';
            document.body.style.paddingBottom = '0px';
            document.documentElement.style.marginBottom = '0px';
            document.documentElement.style.paddingBottom = '0px';
        }

        lockFooterBottom();
        window.addEventListener('load', lockFooterBottom);
        window.addEventListener('resize', lockFooterBottom);
    })();
</script>

<script src="{{ asset('js/fitmeal-landing.js') }}?v=2" defer></script>
</body>
</html>
