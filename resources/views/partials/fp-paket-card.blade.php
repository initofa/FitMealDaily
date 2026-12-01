@php
    $normal = (int) ($p->harga_normal ?? 0);
    $hari   = (int) ($p->harga_per_hari ?? 0);
    $hemat  = $normal > $hari ? $normal - $hari : 0;
@endphp
<a href="{{ route('katalog.show', $p) }}" class="fp-food fp-lift" data-fp-item data-f="k{{ $p->kategori_id }}" data-search="{{ $p->nama }} {{ $p->kategori->nama ?? '' }} {{ $p->kalori }} kkal">
    <div class="fp-food-img">
        @if(!empty($p->gambar_url))
            <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" loading="lazy">
        @else
            <x-fp-i name="utensils" :size="44" />
        @endif
        <div class="tl">
            <span class="fp-tag">{{ $p->kategori->nama ?? 'Paket Diet' }}</span>
            @if($hemat > 0)<span class="fp-tag gold">Promo</span>@endif
        </div>
        @if(!empty($p->kalori))<div class="tr"><span class="fp-kcal num">{{ $p->kalori }} kkal</span></div>@endif
    </div>
    <div class="fp-food-body">
        <h3 class="fp-food-title">{{ $p->nama }}</h3>
        <p class="fp-food-desc">{{ \Illuminate\Support\Str::limit($p->deskripsi, 90) }}</p>
        <div class="fp-food-foot">
            <div>
                <div class="fp-price num">{{ \App\Support\Fmt::rp($hari) }} <small>/ hari</small></div>
                @if($hemat > 0)<div class="xs b" style="color:#8A5A07">Hemat {{ \App\Support\Fmt::rp($hemat) }}</div>@endif
            </div>
            <span class="fp-btn sm g" aria-hidden="true">Pilih <x-fp-i name="arrow" :size="16" /></span>
        </div>
    </div>
</a>
