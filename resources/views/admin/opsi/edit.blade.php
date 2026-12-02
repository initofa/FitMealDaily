@extends('layouts.fitmeal')
@section('title', 'Ubah Opsi Kustomisasi')

@section('content')
<x-admin.form-card title="Ubah Opsi Kustomisasi" :back="route('admin.opsi.index')" back-label="opsi kustomisasi" :action="route('admin.opsi.update', $opsi)" method="PUT">
    @include('admin.opsi._form', ['opsi' => $opsi, 'kelompok' => $kelompok])
</x-admin.form-card>
@endsection
