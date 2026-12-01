{{-- Badge status. @include('partials.fp-badge', ['s' => 'diproses', 'tipe' => 'pesanan|bayar|hari', 'label' => '...']) --}}
@php
    $kelas = [
        'menunggu_pembayaran' => 'pay', 'belum_bayar' => 'pay', 'pending' => 'pay',
        'menunggu_konfirmasi' => 'wait', 'diproses' => 'wait', 'menunggu' => 'wait', 'dimasak' => 'wait',
        'siap_diantar' => 'ready',
        'diantar' => 'ship',
        'selesai' => 'done', 'diterima' => 'done', 'lunas' => 'done', 'berhasil' => 'done',
        'dibatalkan' => 'cancel', 'kadaluarsa' => 'cancel', 'gagal' => 'cancel', 'expire' => 'cancel', 'deny' => 'cancel',
    ][$s] ?? '';
@endphp
<span class="fp-b {{ $kelas }}">{{ $label ?? ucwords(str_replace('_', ' ', $s)) }}</span>
