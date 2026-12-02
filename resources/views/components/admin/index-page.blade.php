{{--
  Kerangka halaman daftar master data (judul, tombol tambah, pencarian, penomoran halaman).
  Pemakaian:
    <x-admin.index-page title="Kategori Diet" :count="$items->count()" :create="route('admin.kategori.create')">
        ...isi daftar (tabel atau kartu)...
    </x-admin.index-page>
--}}
@props(['title', 'count' => 0, 'create'])
@include('partials.fp')
@push('head')
    @include('admin.partials.crud-index-style')
@endpush
<div class="fp" id="crudPageRoot">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">{{ $title }}</h1><p class="fp-sub"><span data-fp-count>{{ $count }}</span> data</p></div>
        <x-fp-icon-btn type="add" :href="$create" :label="'Tambah ' . strtolower($title)" />
    </div>

    <div data-fp-scope data-per-page="10">
        @include('partials.fp-toolbar', ['placeholder' => 'Cari ' . strtolower($title) . '...', 'perPage' => true, 'default' => 10])

        {{ $slot }}

        <div class="fp-empty" data-fp-empty hidden>
            <x-fp-i name="inbox" :size="34" />
            <b>Data tidak ditemukan</b>
            <span>Ubah kata kunci, atau tekan tombol + untuk membuat data baru.</span>
            <button type="button" class="fp-btn line sm" data-fp-clear-all style="margin-top:8px">Reset pencarian</button>
        </div>
        <nav data-fp-pager aria-label="Navigasi halaman"></nav>
    </div>
</div>
