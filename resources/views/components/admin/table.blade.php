{{-- Tabel daftar. <x-admin.table :headings="['Nama', 'Deskripsi']"> ...baris <x-admin.row>... </x-admin.table> --}}
@props(['headings' => []])
<div class="fp-tablewrap fp-rise">
    <table class="fp-table">
        <thead><tr>@foreach($headings as $h)<th>{{ $h }}</th>@endforeach<th class="r">Aksi</th></tr></thead>
        <tbody data-fp-items>{{ $slot }}</tbody>
    </table>
</div>
