@extends('layouts.fitmeal')
@use('App\Support\Fmt')
@section('title', 'Diskon Harian / Custom')

@section('content')
<x-admin.index-page title="Diskon Harian / Custom" :count="$items->count()" :create="route('admin.diskon.create')">
    <x-admin.table :headings="['Promo', 'Potongan', 'Mode', 'Periode', 'Minimal', 'Status']">
        @foreach($items as $item)
            @php
                $potongan = $item->labelNilai() . ($item->maksimal_diskon ? ' (maks ' . Fmt::rp($item->maksimal_diskon) . ')' : '');
                $mode     = $item->is_otomatis ? 'Otomatis' : 'Kode: ' . ($item->kode_promo ?: '-');
                $periode  = Fmt::tgl($item->tanggal_mulai, 'd M Y') . ' - ' . Fmt::tgl($item->tanggal_selesai, 'd M Y');
                $status   = ! $item->is_active ? 'Nonaktif' : ($item->berlakuSekarang() ? 'Berlaku sekarang' : 'Di luar periode');
            @endphp
            <x-admin.row :edit="route('admin.diskon.edit', $item)" :destroy="route('admin.diskon.destroy', $item)"
                         :details="['Promo' => $item->nama_promo, 'Potongan' => $potongan, 'Mode' => $mode, 'Periode' => $periode, 'Minimal' => Fmt::rp($item->minimal_transaksi), 'Status' => $status]">
                <td data-label="Promo">{{ $item->nama_promo }}</td>
                <td data-label="Potongan">{{ $potongan }}</td>
                <td data-label="Mode">{{ $mode }}</td>
                <td data-label="Periode">{{ $periode }}</td>
                <td data-label="Minimal">{{ Fmt::rp($item->minimal_transaksi) }}</td>
                <td data-label="Status">{{ $status }}</td>

                <x-slot:aksi>
                    <form method="POST" action="{{ route('admin.diskon.toggle', $item) }}"
                          data-confirm="{{ $item->is_active ? 'Nonaktifkan promo ' . $item->nama_promo . '?' : 'Aktifkan promo ' . $item->nama_promo . '?' }}"
                          data-confirm-text="{{ $item->is_active ? 'Promo tidak akan berlaku hingga diaktifkan kembali.' : 'Promo akan langsung tersedia sesuai periode dan syarat.' }}"
                          data-confirm-ok="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="fm-icon-toggle {{ $item->is_active ? 'is-active' : 'is-inactive' }}"
                                title="{{ $item->is_active ? 'Nonaktifkan promo' : 'Aktifkan promo' }}"
                                aria-label="{{ ($item->is_active ? 'Nonaktifkan promo ' : 'Aktifkan promo ') . $item->nama_promo }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="{{ $item->is_active ? 'M9 9l6 6' : 'M8.5 12.5l2.5 2.5 4.5-5' }}"/>
                            </svg>
                        </button>
                    </form>
                </x-slot:aksi>
            </x-admin.row>
        @endforeach
    </x-admin.table>
</x-admin.index-page>
@endsection
