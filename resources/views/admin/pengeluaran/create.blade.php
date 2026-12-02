@extends('layouts.fitmeal')
@section('title', 'Tambah Pengeluaran')

@section('content')
<x-admin.form-card title="Tambah Pengeluaran" :back="route('admin.pengeluaran.index')" back-label="pengeluaran" :action="route('admin.pengeluaran.store')">
    @include('admin.pengeluaran._form', ['kategoris' => $kategoris])
</x-admin.form-card>
@endsection
