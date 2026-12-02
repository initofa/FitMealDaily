@extends('layouts.fitmeal')
@section('title', 'Ubah Menu Makanan')

@section('content')
<x-admin.form-card title="Ubah Menu Makanan" :back="route('admin.menu.index')" back-label="menu makanan" :action="route('admin.menu.update', $menu)" method="PUT">
    @include('admin.menu._form', ['menu' => $menu])
</x-admin.form-card>
@endsection
