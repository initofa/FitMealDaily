@php $p = $paket ?? null; @endphp
<x-admin.select name="kategori_id" label="Kategori" :options="$kategoris" :value="$p?->kategori_id" />
<x-admin.input name="nama" label="Nama paket" :value="$p?->nama" />
<x-admin.textarea name="deskripsi" label="Deskripsi" :value="$p?->deskripsi" />
<x-admin.money name="harga_per_hari" label="Harga per hari (Rp)" :value="$p?->harga_per_hari" />
<x-admin.input name="kalori" type="number" label="Kalori per hari (kkal)" :value="$p?->kalori" />
<x-admin.input name="durasi_default" type="number" label="Durasi default (hari)" :value="$p?->durasi_default ?? 7" />
<x-admin.checks name="menu_ids" label="Menu dalam paket" :options="$menus" :selected="$menuDipilih ?? []" />
<x-admin.upload name="gambar" label="Gambar" :url="$p?->gambar_url" />
<x-admin.switch name="aktif" label="Tampilkan di katalog" :value="$p?->aktif ?? true" />
