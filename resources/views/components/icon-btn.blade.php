{{--
    Tombol aksi khusus ikon (tanpa teks), sesuai DESIGN.md.
    Pakai:
      <x-icon-btn type="edit"   :href="route('admin.menu.edit', $m)" label="Ubah Nasi Ayam" />
      <x-icon-btn type="delete" :action="route('admin.menu.destroy', $m)" label="Hapus Nasi Ayam" confirm="Hapus Nasi Ayam?" />
      <x-icon-btn type="view"   :href="..." label="Lihat detail" />
--}}
@props(['type' => 'edit', 'href' => null, 'action' => null, 'label' => null, 'confirm' => null])
@php
    $icon  = ['edit' => 'edit', 'delete' => 'trash', 'view' => 'eye'][$type] ?? 'edit';
    $label = $label ?? ['edit' => 'Ubah', 'delete' => 'Hapus', 'view' => 'Lihat detail'][$type];
    $cls   = 'fm-icon-btn is-' . $type;
@endphp
@if($type === 'delete' && $action)
    <form method="POST" action="{{ $action }}" class="fm-icon-form" data-confirm="{{ $confirm ?? 'Hapus data ini?' }}" data-confirm-text="Data yang dihapus tidak bisa dikembalikan." data-confirm-ok="Ya, hapus">
        @csrf @method('DELETE')
        <button type="submit" class="{{ $cls }}" title="{{ $label }}" aria-label="{{ $label }}"><x-icon :name="$icon" :size="17" /></button>
    </form>
@else
    <a href="{{ $href }}" class="{{ $cls }}" title="{{ $label }}" aria-label="{{ $label }}"><x-icon :name="$icon" :size="17" /></a>
@endif
