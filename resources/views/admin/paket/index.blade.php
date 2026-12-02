@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Paket Katering')

@section('content')
<x-admin.index-page title="Paket Katering" :count="$items->count()" :create="route('admin.paket.create')">
    <section class="fp-grid" data-fp-items aria-label="Daftar Paket Katering">
        @foreach($items as $item)
            <x-admin.food-card :nama="$item->nama" :deskripsi="$item->deskripsi" :gambar="$item->gambar_url"
                               :kalori="$item->kalori" :harga="$item->harga_per_hari"
                               :edit="route('admin.paket.edit', $item)" :destroy="route('admin.paket.destroy', $item)"
                               :cari="$item->nama . ' ' . $item->deskripsi . ' ' . ($item->kategori->nama ?? '')">
                @if($item->kategori)
                    <x-admin.detail-box label="Kategori">{{ $item->kategori->nama }}</x-admin.detail-box>
                @endif
                <x-admin.detail-box label="Status Katalog" tag :gold="! $item->aktif">{{ $item->aktif ? 'Tampil di katalog' : 'Disembunyikan' }}</x-admin.detail-box>
                <x-admin.detail-box label="Harga per Hari" num>{{ Fmt::rp($item->harga_per_hari) }}</x-admin.detail-box>
                @if(! is_null($item->kalori))
                    <x-admin.detail-box label="Kalori per Hari" num>{{ $item->kalori }} kkal</x-admin.detail-box>
                @endif
                <x-admin.detail-box label="Durasi Default" num>{{ $item->durasi_default }} hari</x-admin.detail-box>
                @if($item->deskripsi)
                    <x-admin.detail-box label="Deskripsi Lengkap" full>{{ $item->deskripsi }}</x-admin.detail-box>
                @endif
                <x-admin.detail-box :label="'Menu dalam Paket (' . $item->menus->count() . ')'" full bare>
                    @if($item->menus->isNotEmpty())
                        <div class="fp-rich-tags">
                            @foreach($item->menus as $menu)
                                <span class="fp-rich-tag">{{ $menu->nama }}</span>
                            @endforeach
                        </div>
                    @else
                        <span class="fp-rich-v" style="font-weight:600;color:#526856">Belum ada menu dipilih</span>
                    @endif
                </x-admin.detail-box>
            </x-admin.food-card>
        @endforeach
    </section>
</x-admin.index-page>
@endsection
