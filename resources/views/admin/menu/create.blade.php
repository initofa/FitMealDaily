@extends('layouts.fitmeal')
@section('title', 'Tambah Menu Makanan')

@section('content')
<x-admin.form-card title="Tambah Menu Makanan" :back="route('admin.menu.index')" back-label="menu makanan" :action="route('admin.menu.store')">
    @include('admin.menu._form')
</x-admin.form-card>
@endsection
