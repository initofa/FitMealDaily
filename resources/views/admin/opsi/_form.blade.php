@php $o = $opsi ?? null; @endphp
<x-admin.select name="kelompok" label="Kelompok pilihan" :options="array_combine($kelompok, $kelompok)" :value="$o?->kelompok" />
<x-admin.input name="nama" label="Nama pilihan" :value="$o?->nama" />
<x-admin.money name="tambahan_harga" label="Tambahan harga per porsi (Rp)" :value="$o?->tambahan_harga ?? 0" />
<x-admin.input name="tambahan_kalori" label="Tambahan kalori per porsi (kkal, boleh minus)" type="number" :value="$o?->tambahan_kalori ?? 0" />
<x-admin.switch name="aktif" label="Aktif" :value="$o?->aktif ?? true" />
