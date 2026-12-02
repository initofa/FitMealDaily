@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Menu Makanan')

@section('content')
<x-admin.index-page title="Menu Makanan" :count="$items->count()" :create="route('admin.menu.create')">
    <section class="fp-grid" data-fp-items aria-label="Daftar Menu Makanan">
        @foreach($items as $item)
            <x-admin.food-card :nama="$item->nama" :deskripsi="$item->deskripsi" :gambar="$item->foto_url"
                               :kalori="$item->kalori" :harga="$item->harga"
                               :edit="route('admin.menu.edit', $item)" :destroy="route('admin.menu.destroy', $item)"
                               :cari="$item->nama . ' ' . $item->deskripsi">
                @if($item->harga > 0)
                    <x-admin.detail-box label="Harga" num>{{ Fmt::rp($item->harga) }}</x-admin.detail-box>
                @endif
                @if(! is_null($item->kalori))
                    <x-admin.detail-box label="Kalori per Porsi" num>{{ $item->kalori }} kkal</x-admin.detail-box>
                @endif
                @if(! is_null($item->estimasi_waktu_masak))
                    <x-admin.detail-box label="Estimasi Waktu Masak" num>{{ $item->estimasi_waktu_masak }} menit</x-admin.detail-box>
                @endif
                @if($item->deskripsi)
                    <x-admin.detail-box label="Deskripsi Lengkap" full>{{ $item->deskripsi }}</x-admin.detail-box>
                @endif
                @if($item->bahan_takaran)
                    <x-admin.detail-box label="Bahan & Gramasi per Porsi" full>{{ $item->bahan_takaran }}</x-admin.detail-box>
                @endif
                @if($item->langkah_pembuatan)
                    <x-admin.detail-box label="Langkah Pembuatan" full>{{ $item->langkah_pembuatan }}</x-admin.detail-box>
                @endif
                @if($item->catatan_koki)
                    <x-admin.detail-box label="Catatan Koki" full border>{{ $item->catatan_koki }}</x-admin.detail-box>
                @endif
            </x-admin.food-card>
        @endforeach
    </section>
</x-admin.index-page>
@endsection
