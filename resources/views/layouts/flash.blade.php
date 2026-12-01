@if(session('success'))
    <div class="alert alert-ok noprint" role="status">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-err noprint" role="alert">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-err noprint" role="alert">
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
