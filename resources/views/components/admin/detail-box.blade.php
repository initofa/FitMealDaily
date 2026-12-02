{{--
  Satu kotak informasi di popup detail.
    full   : selebar baris        num : tampil sebagai angka
    tag    : tampil sebagai label (gold = warna emas)
    border : garis emas di kiri   bare : slot ditampilkan apa adanya (tanpa pembungkus teks)
--}}
@props(['label', 'full' => false, 'num' => false, 'tag' => false, 'gold' => false, 'border' => false, 'bare' => false])
<div class="fp-rich-box {{ $full ? 'full' : '' }}" @if($border) style="border-left:4px solid #F7BD53" @endif>
    <span class="fp-rich-k">{{ $label }}</span>
    @if($bare)
        {{ $slot }}
    @elseif($tag)
        <span class="fp-rich-tag {{ $gold ? 'gold' : '' }}">{{ $slot }}</span>
    @else
        <span class="fp-rich-v {{ $num ? 'num' : '' }}" @if($full) style="font-weight:600" @endif>{{ $slot }}</span>
    @endif
</div>
