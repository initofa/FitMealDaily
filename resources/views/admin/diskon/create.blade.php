@extends('layouts.fitmeal')
@section('title', 'Tambah Diskon Harian / Custom')

@section('content')
<x-admin.form-card title="Tambah Diskon Harian / Custom" :back="route('admin.diskon.index')" back-label="diskon" :action="route('admin.diskon.store')">
    @include('admin.diskon._form', ['tipe' => $tipe])
</x-admin.form-card>
@endsection
