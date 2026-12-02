@php $p = $pengeluaran ?? null; @endphp
<x-admin.select name="kategori_pengeluaran_id" label="Kategori" :options="$kategoris" :value="$p?->kategori_pengeluaran_id" />
<x-admin.input name="nama_biaya" label="Nama biaya" :value="$p?->nama_biaya" />
<x-admin.money name="nominal" label="Nominal (Rp)" :value="$p?->nominal" />
<x-admin.input name="tanggal" type="date" label="Tanggal" :value="$p?->tanggal ?? now()" />
<x-admin.textarea name="deskripsi" label="Deskripsi" :value="$p?->deskripsi" />
<x-admin.upload name="bukti" label="Bukti nota (jpg/png/pdf, opsional)" :url="$p?->bukti_url" :image="false" />
