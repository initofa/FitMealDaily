@extends('layouts.fitmeal')
@section('title', 'Akun Dapur')

@section('content')
<x-admin.index-page title="Akun Dapur" :count="$items->count()" :create="route('admin.dapur.create')">
    <x-admin.table :headings="['Nama', 'Email', 'Status']">
        @foreach($items as $item)
            <x-admin.row :edit="route('admin.dapur.edit', $item)" :destroy="route('admin.dapur.destroy', $item)" no-detail>
                <td data-label="Nama">{{ $item->name }}</td>
                <td data-label="Email">{{ $item->email }}</td>
                <td data-label="Status">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
            </x-admin.row>
        @endforeach
    </x-admin.table>
</x-admin.index-page>
@endsection
