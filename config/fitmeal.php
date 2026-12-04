<?php

return [
    'nama'            => env('FITMEAL_NAMA', 'FitMeal Daily'),
    'alamat'          => env('FITMEAL_ALAMAT', 'SPPG Dapur Ningrat, Jl. KH. Moh. Kholil, Kemayoran, Kec. Bangkalan, Kab. Bangkalan, Jawa Timur 69116'),
    'wa'              => env('FITMEAL_WA', '6281234567890'), // Ganti di .env dengan nomor WA admin (wajib awalan 62)
    'email'           => env('FITMEAL_EMAIL', 'halo@fitmealdaily.id'),
    'jam_buka'        => env('FITMEAL_JAM_BUKA', 'Setiap hari, 06.00 - 20.00 WIB'),

    // --- Ongkir berbasis peta (Leaflet + OSRM) ---
    'dapur_lat'       => (float) env('DAPUR_LAT', -7.0355),   
    'dapur_lng'       => (float) env('DAPUR_LNG', 112.7412),  // Ganti di .env dengan koordinat asli dari Google Maps
    'gratis_km'       => (int) env('FITMEAL_GRATIS_KM', 5),   // Jarak rute <= 5 km gratis ongkir (Rp0)
    'tarif_per_km'    => (int) env('FITMEAL_TARIF_PER_KM', 2000), // Tarif Rp per km kelebihan di atas batas gratis_km
    'ongkir_per_hari' => (bool) env('FITMEAL_ONGKIR_PER_HARI', true), // true = ongkir per pengiriman x durasi hari (default); false = hanya untuk tampilan lama

    'peta'            => env('FITMEAL_PETA', ''),

    // Isi URL lengkap; kosongkan untuk menyembunyikan ikon.
    'sosmed' => [
        'instagram' => env('FITMEAL_INSTAGRAM', 'https://instagram.com/fitmealdaily'),
        'facebook'  => env('FITMEAL_FACEBOOK', 'https://facebook.com/fitmealdaily'),
        'tiktok'    => env('FITMEAL_TIKTOK', 'https://tiktok.com/@fitmealdaily'),
        'youtube'   => env('FITMEAL_YOUTUBE', ''),
    ],

    // Pesanan yang belum dibayar lebih dari N jam akan dibatalkan otomatis oleh scheduler.
    'batas_bayar_jam' => (int) env('FITMEAL_BATAS_BAYAR_JAM', 24),
];
