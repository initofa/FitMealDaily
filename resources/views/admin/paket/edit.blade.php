@extends('layouts.fitmeal')
@section('title', 'Ubah Paket Katering')

@section('content')
<x-admin.form-card title="Ubah Paket Katering" :back="route('admin.paket.index')" back-label="paket katering" :action="route('admin.paket.update', $paket)" method="PUT">
    @include('admin.paket._form', ['paket' => $paket, 'kategoris' => $kategoris, 'menus' => $menus, 'menuDipilih' => $menuDipilih])
</x-admin.form-card>
@endsection
