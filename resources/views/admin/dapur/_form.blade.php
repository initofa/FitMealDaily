@php $d = $dapur ?? null; @endphp
<x-admin.input name="name" label="Nama staf dapur" :value="$d?->name" />
<x-admin.input name="email" label="Email (untuk login)" :value="$d?->email" />
<x-admin.input name="password" type="password" label="Password (kosongkan saat ubah jika tidak diganti; min. 8 karakter)" />
<x-admin.switch name="aktif" label="Akun aktif" :value="$d?->aktif ?? true" />
