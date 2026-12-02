@php $k = $kategori ?? null; @endphp
<x-admin.input name="nama" label="Nama kategori biaya" :value="$k?->nama" />
