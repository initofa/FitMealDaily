{{--
  Kerangka halaman form tambah/ubah. Isi form (field) lewat slot.
    <x-admin.form-card :title="'Tambah Kategori Diet'" :back="route('admin.kategori.index')" back-label="kategori diet"
                       :action="route('admin.kategori.store')">
        <x-admin.input name="nama" label="Nama kategori" />
    </x-admin.form-card>
  method = POST (tambah) atau PUT (ubah).
--}}
@props(['title', 'back', 'backLabel', 'action', 'method' => 'POST'])
@include('partials.fp')
@push('head')
    @include('admin.partials.crud-form-style')
@endpush
@push('scripts')
    @include('admin.partials.crud-form-script')
@endpush
<div class="fp">
    <div class="fm-form-wrap">
        <a href="{{ $back }}" class="fm-crumb">
            <x-fp-i name="back" :size="16" /> Kembali ke {{ $backLabel }}
        </a>

        <form id="fmCrudForm" class="fm-card fp-rise" method="POST" enctype="multipart/form-data" action="{{ $action }}" aria-labelledby="formHeading">
            @csrf
            @if($method !== 'POST') @method($method) @endif

            <div class="fm-head">
                <h1 id="formHeading">{{ $title }}</h1>
            </div>

            <div class="fm-body">
                @if($errors->any())
                    <div class="fp-note red">Periksa kembali isian yang ditandai merah.</div>
                @endif

                {{ $slot }}

                <div class="fm-foot">
                    <a href="{{ $back }}" class="fm-btn-half fm-btn-cancel">Batal</a>
                    <button type="submit" id="fmSubmitBtn" class="fm-btn-half fm-btn-save" disabled>Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
