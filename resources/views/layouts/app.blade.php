@extends('layouts.fitmeal')
@section('title', 'Akun')
@section('content')
    @isset($header)<div class="mb-4">{{ $header }}</div>@endisset
    {{ $slot }}
@endsection
