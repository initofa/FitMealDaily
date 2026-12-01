{{--
  Tombol aksi khusus ikon (tanpa teks), title dan aria-label wajib.
    <x-fp-icon-btn type="edit"   :href="route('admin.menu.edit', $m)" label="Ubah Nasi Ayam" />
    <x-fp-icon-btn type="delete" :action="route('admin.menu.destroy', $m)" label="Hapus Nasi Ayam" confirm="Hapus Nasi Ayam?" />
    <x-fp-icon-btn type="view|add|print|wa" :href="..." label="..." />
--}}
@props(['type' => 'edit', 'href' => null, 'action' => null, 'label' => null, 'confirm' => null, 'blank' => false])
@php
    $icon  = ['edit' => 'edit', 'delete' => 'trash', 'view' => 'eye', 'add' => 'plus', 'print' => 'printer', 'wa' => 'whatsapp'][$type] ?? 'edit';
    $label = $label ?? ['edit' => 'Ubah', 'delete' => 'Hapus', 'view' => 'Lihat detail', 'add' => 'Tambah data', 'print' => 'Cetak', 'wa' => 'Kirim WhatsApp'][$type] ?? 'Aksi';
    $cls   = 'fp-iconbtn is-' . $type;
@endphp
@if($type === 'delete' && $action)
    <form method="POST" action="{{ $action }}" class="fp-iconform" data-confirm="{{ $confirm ?? 'Hapus data ini?' }}" data-confirm-text="Data yang dihapus tidak bisa dikembalikan." data-confirm-ok="Ya, hapus">
        @csrf @method('DELETE')
        <button type="submit" class="{{ $cls }}" title="{{ $label }}" aria-label="{{ $label }}"><x-fp-i :name="$icon" :size="17" /></button>
    </form>
@else
    <a href="{{ $href }}" class="{{ $cls }}" title="{{ $label }}" aria-label="{{ $label }}" @if($blank) target="_blank" rel="noopener" @endif><x-fp-i :name="$icon" :size="$type === 'add' ? 22 : 17" /></a>
@endif
