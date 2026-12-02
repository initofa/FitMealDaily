@extends('layouts.fitmeal')
@section('title', 'Tambah Kategori Pengeluaran')

@section('content')
<x-admin.form-card title="Tambah Kategori Pengeluaran" :back="route('admin.kategori-pengeluaran.index')" back-label="kategori pengeluaran" :action="route('admin.kategori-pengeluaran.store')">
    @include('admin.kategori-pengeluaran._form')
</x-admin.form-card>
@endsection
