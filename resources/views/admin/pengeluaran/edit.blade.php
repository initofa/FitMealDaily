@extends('layouts.fitmeal')
@section('title', 'Ubah Pengeluaran')

@section('content')
<x-admin.form-card title="Ubah Pengeluaran" :back="route('admin.pengeluaran.index')" back-label="pengeluaran" :action="route('admin.pengeluaran.update', $pengeluaran)" method="PUT">
    @include('admin.pengeluaran._form', ['pengeluaran' => $pengeluaran, 'kategoris' => $kategoris])
</x-admin.form-card>
@endsection
