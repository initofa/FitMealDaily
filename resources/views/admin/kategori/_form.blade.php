@php $k = $kategori ?? null; @endphp
<x-admin.input name="nama" label="Nama kategori" :value="$k?->nama" />
<x-admin.textarea name="deskripsi" label="Deskripsi" :value="$k?->deskripsi" />
