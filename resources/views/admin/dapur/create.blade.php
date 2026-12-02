@extends('layouts.fitmeal')
@section('title', 'Tambah Akun Dapur')

@section('content')
<x-admin.form-card title="Tambah Akun Dapur" :back="route('admin.dapur.index')" back-label="akun dapur" :action="route('admin.dapur.store')">
    @include('admin.dapur._form')
</x-admin.form-card>
@endsection
