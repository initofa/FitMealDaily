@extends('layouts.fitmeal')
@section('title', $title)
@use('App\Support\Fmt')

@push('head')
<style>
  .fp-rich-detail {
    display: grid;
    gap: 10px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed rgba(19, 98, 34, .18);
    font-size: 13px;
    text-align: left;
  }
  .fp-rich-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 14px;
  }
  @media (max-width: 540px) {
    .fp-rich-grid { grid-template-columns: 1fr; }
  }
  .fp-rich-box {
    background: #FBF4E4;
    border: 1px solid rgba(19, 98, 34, .14);
    border-radius: 12px;
    padding: 8px 11px;
  }
  .fp-rich-box.full {
    grid-column: 1 / -1;
  }
  .fp-rich-k {
    display: block;
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: #526856;
    margin-bottom: 2px;
  }
  .fp-rich-v {
    font-weight: 700;
    color: #1E3322;
    word-break: break-word;
    white-space: pre-line;
  }
  .fp-rich-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 4px;
  }
  .fp-rich-tag {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: #EDF6EE;
    border: 1px solid rgba(19, 98, 34, .2);
    color: #136222;
    font-size: 11.5px;
    font-weight: 700;
  }
  .fp-rich-tag.gold {
    background: #FFF8E7;
    color: #8A5A07;
    border-color: rgba(247, 189, 83, .7);
  }

  .fp-table th,
  .fp-table td,
  .fp-table th.r,
  .fp-table td.r {
    text-align: center !important;
    vertical-align: middle !important;
  }
  @media (max-width: 768px) {
    .fp-table th,
    .fp-table td,
    .fp-table th.r,
    .fp-table td.r {
      text-align: left !important;
    }
  }

  .fp-table td.acts-td .fp-acts {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    flex-wrap: nowrap !important;
    white-space: nowrap !important;
    width: auto;
  }
  .fp-table td.acts-td .fp-acts > form {
    display: inline-flex !important;
    margin: 0 !important;
    flex-shrink: 0;
  }
  .fp-table td.acts-td .fp-acts > * {
    flex-shrink: 0;
  }

  .fm-icon-toggle {
    width: 34px;
    height: 34px;
    padding: 0;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: background .16s ease, color .16s ease, border-color .16s ease;
    flex-shrink: 0;
  }
  .fm-icon-toggle.is-active {
    background: #FFF8E7;
    color: #9A6306;
    border-color: rgba(247, 189, 83, .75);
  }
  .fm-icon-toggle.is-active:hover {
    background: #F7BD53;
    color: #07260D;
    border-color: #F7BD53;
  }
  .fm-icon-toggle.is-inactive {
    background: #EDF6EE;
    color: #136222;
    border-color: rgba(19, 98, 34, .25);
  }
  .fm-icon-toggle.is-inactive:hover {
    background: #136222;
    color: #FFFFFF;
    border-color: #136222;
  }

  @if(in_array($route, ['admin.kategori-pengeluaran', 'admin.dapur'], true))
    [data-fp-detail],
    .fp-iconbtn.is-detail {
      display: none !important;
    }
  @endif
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $kartu = in_array($route, ['admin.menu', 'admin.paket'], true);
    $tanpaDetail = in_array($route, ['admin.kategori-pengeluaran', 'admin.dapur'], true);
@endphp
<div class="fp" id="crudPageRoot">
    <div class="fp-head fp-rise">
        <div><h1 class="fp-title">{{ $title }}</h1><p class="fp-sub"><span data-fp-count>{{ $items->count() }}</span> data</p></div>
        <x-fp-icon-btn type="add" :href="route($route . '.create')" :label="'Tambah ' . strtolower($title)" />
    </div>

    <div data-fp-scope data-per-page="10">
        @include('partials.fp-toolbar', ['placeholder' => 'Cari ' . strtolower($title) . '...', 'perPage' => true, 'default' => 10])

        @if($kartu)
            <section class="fp-grid" data-fp-items aria-label="Daftar {{ $title }}">
                @foreach($items as $item)
                    @php
                        $img = $item->foto_url ?? $item->gambar_url ?? null;
                        $harga = $item->harga ?? $item->harga_per_hari ?? 0;
                        $kalori = $item->kalori ?? $item->kalori_estimasi ?? null;
                        $kategoriNama = $item->kategori->nama ?? null;
                        $durasi = $item->durasi_default ?? null;
                        $waktuMasak = $item->estimasi_waktu_masak ?? null;
                        $menusPaket = ($route === 'admin.paket' && method_exists($item, 'menus')) ? ($item->menus ?? collect()) : collect();
                        $isActive = isset($item->is_active) ? (bool) $item->is_active : true;
                    @endphp
                    <article class="fp-food fp-lift" data-fp-item @if($tanpaDetail) data-no-detail @endif data-search="{{ $item->nama }} {{ $item->deskripsi }} {{ $kategoriNama }}">
                        <div class="fp-food-img">
                            @if($img)<img src="{{ $img }}" alt="{{ $item->nama }}" loading="lazy">@else<x-fp-i name="utensils" :size="40" />@endif
                            @if($kalori)<div class="tr"><span class="fp-kcal num">{{ $kalori }} kkal</span></div>@endif
                        </div>
                        <div class="fp-food-body">
                            <h2 class="fp-food-title">{{ $item->nama }}</h2>
                            <p class="fp-food-desc">{{ \Illuminate\Support\Str::limit($item->deskripsi ?? '', 80) }}</p>
                            <div class="fp-food-foot">
                                <div class="fp-price num">@if($harga > 0){{ Fmt::rp($harga) }}@endif</div>
                                <div class="fp-acts">
                                    <x-fp-icon-btn type="edit" :href="route($route . '.edit', $item->id)" :label="'Ubah ' . $item->nama" />
                                    <x-fp-icon-btn type="delete" :action="route($route . '.destroy', $item->id)" :label="'Hapus ' . $item->nama" :confirm="'Hapus ' . $item->nama . '?'" />
                                </div>
                            </div>
                        </div>

                        <template data-fp-full-detail>
                            <div class="fp-rich-detail">
                                <div class="fp-rich-grid">
                                    @if($kategoriNama)
                                        <div class="fp-rich-box">
                                            <span class="fp-rich-k">Kategori</span>
                                            <span class="fp-rich-v">{{ $kategoriNama }}</span>
                                        </div>
                                    @endif

                                    <div class="fp-rich-box">
                                        <span class="fp-rich-k">Status Katalog</span>
                                        <span class="fp-rich-tag {{ $isActive ? '' : 'gold' }}">
                                            {{ $isActive ? 'Tampil di katalog' : 'Disembunyikan' }}
                                        </span>
                                    </div>

                                    @if($harga > 0 || $route === 'admin.paket')
                                        <div class="fp-rich-box">
                                            <span class="fp-rich-k">Harga per Hari</span>
                                            <span class="fp-rich-v num">{{ $harga > 0 ? Fmt::rp($harga) : 'Gratis (Rp0)' }}</span>
                                        </div>
                                    @endif

                                    @if(!is_null($kalori))
                                        <div class="fp-rich-box">
                                            <span class="fp-rich-k">Kalori per Hari / Porsi</span>
                                            <span class="fp-rich-v num">{{ $kalori }} kkal</span>
                                        </div>
                                    @endif

                                    @if(!is_null($durasi))
                                        <div class="fp-rich-box">
                                            <span class="fp-rich-k">Durasi Default</span>
                                            <span class="fp-rich-v num">{{ $durasi }} hari</span>
                                        </div>
                                    @endif

                                    @if(!is_null($waktuMasak))
                                        <div class="fp-rich-box">
                                            <span class="fp-rich-k">Estimasi Waktu Masak</span>
                                            <span class="fp-rich-v num">{{ $waktuMasak }} menit</span>
                                        </div>
                                    @endif

                                    @if(!empty($item->deskripsi))
                                        <div class="fp-rich-box full">
                                            <span class="fp-rich-k">Deskripsi Lengkap</span>
                                            <span class="fp-rich-v" style="font-weight:600">{{ $item->deskripsi }}</span>
                                        </div>
                                    @endif

                                    @if($route === 'admin.paket')
                                        <div class="fp-rich-box full">
                                            <span class="fp-rich-k">Menu dalam Paket ({{ $menusPaket->count() }})</span>
                                            @if($menusPaket->isNotEmpty())
                                                <div class="fp-rich-tags">
                                                    @foreach($menusPaket as $m)
                                                        <span class="fp-rich-tag">{{ $m->nama }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="fp-rich-v" style="font-weight:600;color:#526856">Belum ada menu dipilih</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if(!empty($item->bahan_takaran))
                                        <div class="fp-rich-box full">
                                            <span class="fp-rich-k">Bahan & Gramasi per Porsi</span>
                                            <span class="fp-rich-v" style="font-weight:600">{{ $item->bahan_takaran }}</span>
                                        </div>
                                    @endif

                                    @if(!empty($item->langkah_pembuatan))
                                        <div class="fp-rich-box full">
                                            <span class="fp-rich-k">Langkah Pembuatan</span>
                                            <span class="fp-rich-v" style="font-weight:600">{{ $item->langkah_pembuatan }}</span>
                                        </div>
                                    @endif

                                    @if(!empty($item->catatan_koki))
                                        <div class="fp-rich-box full" style="border-left:4px solid #F7BD53">
                                            <span class="fp-rich-k">Catatan Koki</span>
                                            <span class="fp-rich-v" style="font-weight:600">{{ $item->catatan_koki }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </template>
                    </article>
                @endforeach
            </section>
        @else
            <div class="fp-tablewrap fp-rise">
                <table class="fp-table">
                    <thead><tr>@foreach($columns as $label => $fn)<th>{{ $label }}</th>@endforeach<th class="r">Aksi</th></tr></thead>
                    <tbody data-fp-items>
                        @foreach($items as $item)
                            @php
                                $aktifDiskon = (bool) ($item->is_active ?? false);
                                $namaPromo = $item->nama_promo ?? $item->nama ?? 'diskon ini';
                            @endphp
                            <tr data-fp-item @if($tanpaDetail) data-no-detail @endif>
                                @foreach($columns as $label => $fn)<td data-label="{{ $label }}">{{ $fn($item) }}</td>@endforeach
                                <td class="r acts-td">
                                    <div class="fp-acts">
                                        @if($route === 'admin.diskon' && \Illuminate\Support\Facades\Route::has('admin.diskon.toggle'))
                                            <form
                                                method="POST"
                                                action="{{ route('admin.diskon.toggle', $item->id) }}"
                                                data-confirm="{{ $aktifDiskon ? 'Nonaktifkan promo ' . $namaPromo . '?' : 'Aktifkan promo ' . $namaPromo . '?' }}"
                                                data-confirm-text="{{ $aktifDiskon ? 'Promo tidak akan berlaku hingga diaktifkan kembali.' : 'Promo akan langsung tersedia sesuai periode dan syarat.' }}"
                                                data-confirm-ok="{{ $aktifDiskon ? 'Nonaktifkan' : 'Aktifkan' }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="fm-icon-toggle {{ $aktifDiskon ? 'is-active' : 'is-inactive' }}"
                                                    title="{{ $aktifDiskon ? 'Nonaktifkan promo' : 'Aktifkan promo' }}"
                                                    aria-label="{{ $aktifDiskon ? 'Nonaktifkan promo ' . $namaPromo : 'Aktifkan promo ' . $namaPromo }}"
                                                >
                                                    @if($aktifDiskon)
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <circle cx="12" cy="12" r="9"/>
                                                            <path d="M9 9l6 6"/>
                                                        </svg>
                                                    @else
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <circle cx="12" cy="12" r="9"/>
                                                            <path d="M8.5 12.5l2.5 2.5 4.5-5"/>
                                                        </svg>
                                                    @endif
                                                </button>
                                            </form>
                                        @endif
                                        <x-fp-icon-btn type="edit" :href="route($route . '.edit', $item->id)" label="Ubah data" />
                                        <x-fp-icon-btn type="delete" :action="route($route . '.destroy', $item->id)" label="Hapus data" confirm="Hapus data ini?" />
                                    </div>
                                    <template data-fp-full-detail>
                                        <div class="fp-rich-detail">
                                            <div class="fp-rich-grid">
                                                @foreach($columns as $label => $fn)
                                                    <div class="fp-rich-box">
                                                        <span class="fp-rich-k">{{ $label }}</span>
                                                        <span class="fp-rich-v">{{ $fn($item) }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </template>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="fp-empty" data-fp-empty hidden><x-fp-i name="inbox" :size="34" /><b>Data tidak ditemukan</b><span>Ubah kata kunci, atau tekan tombol + untuk membuat data baru.</span></div>
        <nav data-fp-pager aria-label="Navigasi halaman"></nav>
    </div>
</div>
@endsection
