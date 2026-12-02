@extends('layouts.fitmeal')
@section('title', 'Ubah Kategori Pengeluaran')

@section('content')
<x-admin.form-card title="Ubah Kategori Pengeluaran" :back="route('admin.kategori-pengeluaran.index')" back-label="kategori pengeluaran" :action="route('admin.kategori-pengeluaran.update', $kategori)" method="PUT">
    @include('admin.kategori-pengeluaran._form', ['kategori' => $kategori])
</x-admin.form-card>
@endsection
