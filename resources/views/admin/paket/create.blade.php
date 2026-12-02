@extends('layouts.fitmeal')
@section('title', 'Tambah Paket Katering')

@section('content')
<x-admin.form-card title="Tambah Paket Katering" :back="route('admin.paket.index')" back-label="paket katering" :action="route('admin.paket.store')">
    @include('admin.paket._form', ['kategoris' => $kategoris, 'menus' => $menus])
</x-admin.form-card>
@endsection
