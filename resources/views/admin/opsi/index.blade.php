@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Opsi Kustomisasi')

@push('head')
<style>
  #opsiPage [data-fp-detail],
  #opsiPage .fp-iconbtn.is-detail {
    display: none !important;
  }
</style>
@endpush

@section('content')
<div id="opsiPage">
    <x-admin.index-page title="Opsi Kustomisasi" :count="$items->count()" :create="route('admin.opsi.create')">
        <x-admin.table :headings="['Kelompok', 'Nama', 'Tambahan/hari', 'Status']">
            @foreach($items as $item)
                <x-admin.row :edit="route('admin.opsi.edit', $item)" :destroy="route('admin.opsi.destroy', $item)">
                    <td data-label="Kelompok">{{ $item->kelompok }}</td>
                    <td data-label="Nama">{{ $item->nama }}</td>
                    <td data-label="Tambahan/hari">{{ Fmt::rp($item->tambahan_harga) }}</td>
                    <td data-label="Status">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                </x-admin.row>
            @endforeach
        </x-admin.table>
    </x-admin.index-page>
</div>
@endsection
