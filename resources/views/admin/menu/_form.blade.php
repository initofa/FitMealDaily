@php $m = $menu ?? null; @endphp
<x-admin.pair>
    <x-admin.input name="nama" label="Nama menu" :value="$m?->nama" />
    <x-admin.select
        name="jenis"
        label="Jenis menu"
        :options="['makanan' => 'Makanan', 'minuman' => 'Minuman']"
        :value="$m?->jenis ?? 'makanan'"
    />
</x-admin.pair>

<x-admin.textarea name="deskripsi" label="Deskripsi" :value="$m?->deskripsi" />
<x-admin.textarea name="bahan_takaran" label="Bahan & takaran per porsi" :value="$m?->bahan_takaran" />
<x-admin.textarea name="langkah_pembuatan" label="Langkah memasak" :value="$m?->langkah_pembuatan" />

<x-admin.pair>
    <x-admin.input name="estimasi_waktu_masak" type="number" label="Estimasi waktu masak (menit)" suffix="menit" :value="$m?->estimasi_waktu_masak" />
    <x-admin.input name="kalori" type="number" label="Kalori (kkal)" suffix="kkal" :value="$m?->kalori" />
</x-admin.pair>

<x-admin.textarea name="catatan_koki" label="Catatan koki" :value="$m?->catatan_koki" />
<x-admin.money name="harga" label="Harga/biaya menu (opsional)" :value="$m?->harga ?? 0" />
<x-admin.upload name="foto" label="Foto" :url="$m?->foto_url" />