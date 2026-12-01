@if(isset($promos) && count($promos) > 0)
<div class="fm-promo-stack">
    @foreach($promos as $pr)
        <div class="fm-promo-ticket">
            <span class="fm-promo-icon" aria-hidden="true">
                <x-icon name="tag" :size="18" />
            </span>
            <div class="fm-promo-copy">
                <div class="fm-promo-head">
                    <b>{{ $pr->nama_promo }}</b>
                    <span class="fm-promo-pill">Hemat {{ $pr->labelNilai() }}</span>
                </div>
                <p>
                    Berlaku otomatis sampai {{ \App\Support\Fmt::tgl($pr->tanggal_selesai, 'd M Y') }}.
                    @if($pr->maksimal_diskon) Maks. potongan {{ \App\Support\Fmt::rp($pr->maksimal_diskon) }}. @endif
                    @if($pr->minimal_transaksi > 0) Min. transaksi {{ \App\Support\Fmt::rp($pr->minimal_transaksi) }}. @endif
                </p>
            </div>
        </div>
    @endforeach
</div>

@once
@push('styles')
<style>
  .fm-promo-stack {
    display: grid;
    gap: 10px;
  }

  .fm-promo-ticket {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 16px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(247, 189, 83, 0.18), rgba(94, 163, 97, 0.14));
    border: 1px solid rgba(19, 98, 34, 0.2);
  }

  .fm-promo-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #f7bd53;
    color: #1e3322;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }

  .fm-promo-head {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 3px;
  }

  .fm-promo-head b {
    font-size: 13.5px;
    font-weight: 800;
    color: #136222;
  }

  .fm-promo-pill {
    padding: 2px 9px;
    border-radius: 999px;
    background: #136222;
    color: #fbf4e4;
    font-size: 11px;
    font-weight: 700;
  }

  .fm-promo-copy p {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: #526856;
  }
</style>
@endpush
@endonce
@endif
