@php
    $hargaNormal = (int) ($p->harga_normal ?? 0);
    $hargaHari   = (int) ($p->harga_per_hari ?? 0);
    $hemat       = $hargaNormal > $hargaHari ? ($hargaNormal - $hargaHari) : 0;
@endphp

<article class="fm-pcard">
    <div class="fm-pcard-media">
        @if(!empty($p->gambar_url))
            <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" loading="lazy">
        @else
            <div class="fm-pcard-box">
                <x-meal-box :v="$i ?? 0" />
            </div>
        @endif

        <span class="fm-pcard-cat">{{ $p->kategori->nama ?? 'Paket Diet' }}</span>

        @if(!empty($p->kalori))
            <span class="fm-pcard-kcal num">{{ $p->kalori }} kkal</span>
        @endif

        <a href="{{ route('katalog.show', $p) }}" class="fm-pcard-cta">
            Pilih Paket
        </a>
    </div>

    <div class="fm-pcard-body">
        <div class="fm-pcard-price-row">
            <span class="fm-pcard-price num">
                {{ \App\Support\Fmt::rp($hargaHari) }} <small>/ hari</small>
            </span>
            @if($hemat > 0)
                <span class="fm-pcard-save num">Hemat {{ \App\Support\Fmt::rp($hemat) }}</span>
            @endif
        </div>

        <h3 class="fm-pcard-title">
            <a href="{{ route('katalog.show', $p) }}">{{ $p->nama }}</a>
        </h3>

        <p class="fm-pcard-desc">{{ \Illuminate\Support\Str::limit($p->deskripsi, 84) }}</p>

        <div class="fm-pcard-foot">
            <span>{{ $p->kategori->nama ?? 'Paket Diet' }}</span>
            <span>Gratis ongkir zona / 5 km</span>
        </div>
    </div>
</article>

@once
@push('styles')
<style>
  .fm-pcard {
    background: #fffdf8;
    border: 1px solid rgba(19, 98, 34, 0.16);
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
  }

  .fm-pcard:hover {
    transform: translateY(-4px);
    border-color: #5ea361;
    box-shadow: 0 16px 32px rgba(19, 98, 34, 0.11);
  }

  .fm-pcard-media {
    position: relative;
    height: 184px;
    background: linear-gradient(135deg, #136222, #07260d);
    overflow: hidden;
  }

  .fm-pcard-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.45s ease;
  }

  .fm-pcard:hover .fm-pcard-media img {
    transform: scale(1.05);
  }

  .fm-pcard-box {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .fm-pcard-cat {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(251, 244, 228, 0.94);
    color: #136222;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.04em;
  }

  .fm-pcard-kcal {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(7, 38, 13, 0.78);
    color: #f7bd53;
    font-size: 11px;
    font-weight: 700;
  }

  .fm-pcard-cta {
    position: absolute;
    right: 12px;
    bottom: 12px;
    padding: 6px 13px;
    border-radius: 999px;
    background: #f7bd53;
    color: #1e3322;
    font-size: 11.5px;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 8px 18px rgba(7, 38, 13, 0.28);
    transition: background 0.18s ease, transform 0.18s ease;
  }

  .fm-pcard-cta:hover {
    background: #e5a536;
    transform: translateY(-1px);
  }

  .fm-pcard-body {
    padding: 16px 18px 18px;
    display: flex;
    flex-direction: column;
    flex: 1;
    justify-content: space-between;
    gap: 10px;
  }

  .fm-pcard-price-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }

  .fm-pcard-price {
    font-size: 17px;
    font-weight: 800;
    color: #136222;
  }

  .fm-pcard-price small {
    font-size: 12px;
    font-weight: 600;
    color: #526856;
  }

  .fm-pcard-save {
    padding: 3px 9px;
    border-radius: 999px;
    background: rgba(247, 189, 83, 0.22);
    color: #8c5308;
    font-size: 11px;
    font-weight: 800;
  }

  .fm-pcard-title {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    line-height: 1.3;
  }

  .fm-pcard-title a {
    color: #1e3322;
    text-decoration: none;
  }

  .fm-pcard-title a:hover {
    color: #136222;
  }

  .fm-pcard-desc {
    margin: 0;
    font-size: 13px;
    line-height: 1.55;
    color: #526856;
  }

  .fm-pcard-foot {
    padding-top: 10px;
    border-top: 1px solid rgba(19, 98, 34, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 600;
    color: #526856;
  }
</style>
@endpush
@endonce
