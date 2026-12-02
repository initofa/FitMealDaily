@extends('layouts.fitmeal')
@section('title', 'Ubah Kategori Diet')

@section('content')
<x-admin.form-card title="Ubah Kategori Diet" :back="route('admin.kategori.index')" back-label="kategori diet" :action="route('admin.kategori.update', $kategori)" method="PUT">
    @include('admin.kategori._form', ['kategori' => $kategori])
</x-admin.form-card>
@endsection
