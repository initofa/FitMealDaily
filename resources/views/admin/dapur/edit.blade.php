@extends('layouts.fitmeal')
@section('title', 'Ubah Akun Dapur')

@section('content')
<x-admin.form-card title="Ubah Akun Dapur" :back="route('admin.dapur.index')" back-label="akun dapur" :action="route('admin.dapur.update', $dapur)" method="PUT">
    @include('admin.dapur._form', ['dapur' => $dapur])
</x-admin.form-card>
@endsection
