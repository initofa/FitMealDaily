@extends('layouts.fitmeal')
@section('title', 'Kategori Diet')

@push('head')
<style>
  #kategoriPage [data-fp-detail],
  #kategoriPage .fp-iconbtn.is-detail {
    display: none !important;
  }
</style>
@endpush

@section('content')
<div id="kategoriPage">
    <x-admin.index-page title="Kategori Diet" :count="$items->count()" :create="route('admin.kategori.create')">
        <x-admin.table :headings="['Nama', 'Deskripsi']">
            @foreach($items as $item)
                <x-admin.row :edit="route('admin.kategori.edit', $item)" :destroy="route('admin.kategori.destroy', $item)">
                    <td data-label="Nama">{{ $item->nama }}</td>
                    <td data-label="Deskripsi">{{ $item->deskripsi ?: '-' }}</td>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>
@endsection
