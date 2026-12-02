@extends('layouts.fitmeal')
@section('title', 'Tambah Kategori Diet')

@section('content')
<x-admin.form-card title="Tambah Kategori Diet" :back="route('admin.kategori.index')" back-label="kategori diet" :action="route('admin.kategori.store')">
    @include('admin.kategori._form')
</x-admin.form-card>
@endsection
