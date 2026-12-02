@extends('layouts.fitmeal')
@section('title', 'Ubah Diskon Harian / Custom')

@section('content')
<x-admin.form-card title="Ubah Diskon Harian / Custom" :back="route('admin.diskon.index')" back-label="diskon" :action="route('admin.diskon.update', $diskon)" method="PUT">
    @include('admin.diskon._form', ['diskon' => $diskon, 'tipe' => $tipe])
</x-admin.form-card>
@endsection
