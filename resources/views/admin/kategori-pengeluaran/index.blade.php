@extends('layouts.fitmeal')
@section('title', 'Kategori Pengeluaran')

@section('content')
<x-admin.index-page title="Kategori Pengeluaran" :count="$items->count()" :create="route('admin.kategori-pengeluaran.create')">
    <x-admin.table :headings="['Nama']">
        @foreach($items as $item)
            <x-admin.row :edit="route('admin.kategori-pengeluaran.edit', $item)" :destroy="route('admin.kategori-pengeluaran.destroy', $item)" no-detail>
                <td data-label="Nama">{{ $item->nama }}</td>
            </x-admin.row>
        @endforeach
    </x-admin.table>
</x-admin.index-page>
@endsection
