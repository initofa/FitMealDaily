@props(['pesanan', 'bayar' => true])
<span class="flex wrapflex gap-1">
    <span class="badge st-{{ $pesanan->status_pesanan }}">{{ $pesanan->status_label }}</span>
    @if($bayar && ! auth()->user()?->isDapur())
        <span class="badge pay-{{ $pesanan->status_pembayaran }}">{{ $pesanan->bayar_label }}</span>
    @endif
</span>
