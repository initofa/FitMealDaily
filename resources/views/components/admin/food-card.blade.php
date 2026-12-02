{{--
  Kartu makanan/paket di halaman daftar. Slot bawaan = kotak detail (<x-admin.detail-box>) untuk popup.
--}}
@props(['nama', 'deskripsi' => null, 'gambar' => null, 'kalori' => null, 'harga' => 0, 'edit', 'destroy', 'cari' => ''])
@use('App\Support\Fmt')

@once
@push('head')
<style>
  /* Gambar pada kartu daftar: rasio 1:1 utuh tanpa terpotong */
  .fp-food-img {
    position: relative;
    width: 100%;
    height: auto !important;
    aspect-ratio: 1 / 1;
    background: #FBF4E4;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    cursor: pointer;
  }

  .fp-food-img img {
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important;
    object-position: center !important;
    padding: 8px;
    box-sizing: border-box;
    display: block;
    transition: transform .22s ease;
  }

  .fp-food-img:hover img {
    transform: scale(1.03);
  }

  /* Wadah pembungkus gambar khusus di dalam modal (jika ada) */
  :is([role="dialog"], [aria-modal="true"], .fp-pop, .fp-dialog, .fp-modal, .fp-sheet) :has(> img):not(:has(h1, h2, h3, h4, p, .fp-rich-detail, .fp-rich-grid)) {
    width: 100% !important;
    max-width: 340px !important;
    height: auto !important;
    aspect-ratio: 1 / 1 !important;
    margin: 0 auto 14px !important;
    background: #FBF4E4 !important;
    border-radius: 14px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow: hidden !important;
  }

  /* Gambar di dalam modal detail produk: rasio 1:1 utuh di tengah */
  :is([role="dialog"], [aria-modal="true"], .fp-pop, .fp-dialog, .fp-modal, .fp-sheet) img {
    width: 100% !important;
    max-width: 340px !important;
    height: auto !important;
    aspect-ratio: 1 / 1 !important;
    margin: 0 auto 14px !important;
    object-fit: contain !important;
    object-position: center !important;
    background: #FBF4E4 !important;
    border-radius: 14px !important;
    padding: 8px !important;
    box-sizing: border-box !important;
    display: block !important;
  }
</style>
@endpush
@endonce

<article class="fp-food fp-lift" data-fp-item data-search="{{ $cari }}">
    <div class="fp-food-img" role="button" tabindex="0" aria-label="Lihat detail {{ $nama }}" data-fp-img-trigger>
        @if($gambar)<img src="{{ $gambar }}" alt="{{ $nama }}" loading="lazy">@else<x-fp-i name="utensils" :size="40" />@endif
        @if($kalori)<div class="tr"><span class="fp-kcal num">{{ $kalori }} kkal</span></div>@endif
    </div>
    <div class="fp-food-body">
        <h2 class="fp-food-title">{{ $nama }}</h2>
        <p class="fp-food-desc">{{ \Illuminate\Support\Str::limit($deskripsi ?? '', 80) }}</p>
        <div class="fp-food-foot">
            <div class="fp-price num">@if($harga > 0){{ Fmt::rp($harga) }}@endif</div>
            <div class="fp-acts">
                <x-fp-icon-btn type="edit" :href="$edit" :label="'Ubah ' . $nama" />
                <x-fp-icon-btn type="delete" :action="$destroy" :label="'Hapus ' . $nama" :confirm="'Hapus ' . $nama . '?'" />
            </div>
        </div>
    </div>

    <template data-fp-full-detail>
        <div class="fp-rich-detail">
            <div class="fp-rich-grid">{{ $slot }}</div>
        </div>
    </template>
</article>

@once
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (e) {
      const trigger = e.target.closest('[data-fp-img-trigger]');
      if (!trigger) return;

      const card = trigger.closest('[data-fp-item]');
      const detailBtn = card ? card.querySelector('[data-fp-detail], .fp-iconbtn.is-detail') : null;

      if (detailBtn) {
        e.preventDefault();
        e.stopPropagation();
        detailBtn.click();
      }
    });

    document.addEventListener('keydown', function (e) {
      if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('[data-fp-img-trigger]')) {
        e.preventDefault();
        e.stopPropagation();
        const card = e.target.closest('[data-fp-item]');
        if (!card) return;

        const detailBtn = card.querySelector('[data-fp-detail], .fp-iconbtn.is-detail');
        if (detailBtn) {
          detailBtn.click();
        } else {
          card.click();
        }
      }
    });
  });
</script>
@endonce
