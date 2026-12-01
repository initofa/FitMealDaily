@unless(View::hasSection('nofooter'))
@php
    $f   = config('fitmeal', []);
    $wa  = preg_replace('/\D/', '', $f['wa'] ?? '6281234567890');
    $sos = array_filter($f['sosmed'] ?? []);
@endphp
<footer class="fm-foot noprint">
    <div class="fm-foot-inner">
        <div class="fm-foot-grid">
            <div>
                <a href="{{ route('home') }}" class="fm-foot-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $f['nama'] ?? 'FitMeal Daily' }}" loading="lazy">
                    <span>{{ $f['nama'] ?? 'FitMeal Daily' }}</span>
                </a>
                <p>Katering diet harian yang diantar segar ke rumah. Pilih paket, atur menu, bayar penuh di awal.</p>
            </div>

            <div>
                <h4>Jelajahi</h4>
                <a href="{{ route('home') }}#heroFitmeal">Beranda</a>
                <a href="{{ route('katalog.index') }}">Katalog Paket</a>
                <a href="{{ route('home') }}#cara-pesan">Cara Pesan</a>
                <a href="{{ route('home') }}#lokasi">Lokasi &amp; Kontak</a>
            </div>

            <div>
                <h4>Hubungi Kami</h4>
                <p>{{ $f['alamat'] ?? 'Jl. KH. Moh. Kholil, Kemayoran, Bangkalan' }}</p>
                <p>{{ $f['jam_buka'] ?? 'Buka Setiap Hari' }}</p>
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">+{{ $wa }}</a>
                @if(!empty($f['email']))
                    <a href="mailto:{{ $f['email'] }}">{{ $f['email'] }}</a>
                @endif
            </div>

            <div>
                <h4>Ikuti Kami</h4>
                <div class="fm-foot-sos">
                    @foreach($sos as $nama => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($nama) }}" title="{{ ucfirst($nama) }}">
                            <x-icon :name="$nama" :size="18" />
                        </a>
                    @endforeach
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">
                        <x-icon name="whatsapp" :size="18" />
                    </a>
                </div>
            </div>
        </div>

        <div class="fm-foot-base">
            <span>&copy; {{ date('Y') }} {{ $f['nama'] ?? 'FitMeal Daily' }}.</span>
            <span>Gratis ongkir wilayah sesuai zona / 5 km</span>
        </div>
    </div>
</footer>

@once
@push('styles')
<style>
  .fm-foot {
    background: #fffdf8;
    border-top: 1px solid rgba(19, 98, 34, 0.16);
    padding: 40px 18px 84px;
  }

  @media (min-width: 821px) {
    .fm-foot {
      padding: 44px 24px 32px;
    }
  }

  .fm-foot-inner {
    max-width: 1160px;
    margin: 0 auto;
  }

  .fm-foot-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 26px;
    padding-bottom: 24px;
    border-bottom: 1px solid rgba(19, 98, 34, 0.14);
  }

  .fm-foot-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: #136222;
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 10px;
  }

  .fm-foot-brand img {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    object-fit: cover;
  }

  .fm-foot h4 {
    margin: 0 0 12px;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #136222;
  }

  .fm-foot a,
  .fm-foot p {
    display: block;
    margin: 0 0 7px;
    font-size: 13px;
    line-height: 1.55;
    color: #526856;
    text-decoration: none;
  }

  .fm-foot a:hover {
    color: #136222;
  }

  .fm-foot-sos {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .fm-foot-sos a {
    width: 36px;
    height: 36px;
    margin: 0;
    border-radius: 999px;
    background: rgba(94, 163, 97, 0.16);
    color: #136222;
    display: grid;
    place-items: center;
    transition: all 0.18s ease;
  }

  .fm-foot-sos a:hover {
    background: #136222;
    color: #f7bd53;
  }

  .fm-foot-base {
    padding-top: 16px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 8px;
    font-size: 12px;
    color: #526856;
  }
</style>
@endpush
@endonce
@endunless
