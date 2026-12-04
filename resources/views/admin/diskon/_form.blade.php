@php $d = $diskon ?? null; @endphp
<x-admin.input name="nama_promo" label="Nama promo" :value="$d?->nama_promo" />
<x-admin.input name="kode_promo" label="Kode promo (kosongkan jika otomatis)" :value="$d?->kode_promo" />
<x-admin.select name="tipe_diskon" label="Tipe potongan" :options="$tipe" :value="$d?->tipe_diskon" />
<x-admin.input name="nilai_diskon" type="number" label="Nilai (angka % atau rupiah)" :value="$d?->nilai_diskon" />
<x-admin.money name="maksimal_diskon" label="Maksimal potongan Rp" :value="$d?->maksimal_diskon" />
<x-admin.money name="minimal_transaksi" label="Minimal transaksi (Rp)" :value="$d?->minimal_transaksi ?? 0" />

<x-admin.pair>
    <x-admin.input name="kuota_pesanan" type="number" min="1" label="Batas maksimal pesanan" :value="$d?->kuota_pesanan" />
    <x-admin.input name="batas_per_pelanggan" type="number" min="1" label="Batas pakai per pelanggan" :value="$d?->batas_per_pelanggan" />
</x-admin.pair>

<x-admin.switch name="is_otomatis" label="Otomatis berlaku untuk semua transaksi (tanpa kode)" :value="$d?->is_otomatis ?? true" />

<x-admin.pair>
    <x-admin.input name="tanggal_mulai" type="date" label="Tanggal mulai" :value="$d?->tanggal_mulai ?? now()" />
    <x-admin.input name="tanggal_selesai" type="date" label="Tanggal selesai" :value="$d?->tanggal_selesai ?? now()" date-end-error />
</x-admin.pair>

<x-admin.switch name="is_active" label="Aktif" :value="$d?->is_active ?? true" />
