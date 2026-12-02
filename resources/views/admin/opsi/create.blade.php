@extends('layouts.fitmeal')
@section('title', 'Tambah Opsi Kustomisasi')

@section('content')
<x-admin.form-card title="Tambah Opsi Kustomisasi" :back="route('admin.opsi.index')" back-label="opsi kustomisasi" :action="route('admin.opsi.store')">
    @include('admin.opsi._form', ['kelompok' => $kelompok])
</x-admin.form-card>
@endsection
