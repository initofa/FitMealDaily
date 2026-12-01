@extends('layouts.fitmeal')
@section('title', $menu->nama)

@push('head')
<style>
  .rd-wrap, .rd-wrap *, .rd-wrap *::before, .rd-wrap *::after { box-sizing: border-box; }
  .rd-wrap {
    --g: #136222; --g-deep: #07260D; --gold: #F7BD53; --cream: #FBF4E4;
    --ink: #1E3322; --muted: #526856; --line: rgba(19, 98, 34, .14);
    max-width: 820px; margin: 0 auto; padding: 18px 16px 64px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif; color: var(--ink);
  }
  .rd-top {
    display: flex; justify-content: space-between; align-items: center;
    gap: 10px; flex-wrap: wrap; margin-bottom: 14px;
  }
  .rd-back {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
    border-radius: 999px; background: #fff; border: 1.5px solid var(--line);
    color: var(--g); text-decoration: none; font-size: 13px; font-weight: 700;
  }
  .rd-back:hover { background: var(--g); border-color: var(--g); color: #fff; }
  .rd-btn-print {
    display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
    border-radius: 11px; background: #fff; border: 1.5px solid rgba(19, 98, 34, .25);
    color: var(--g); font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit;
  }
  .rd-btn-print:hover { background: #EDF6EE; }

  .rd-card {
    background: #FFFDF8; border: 1px solid var(--line); border-radius: 22px;
    padding: 20px; box-shadow: 0 8px 22px rgba(19, 98, 34, .05); margin-bottom: 16px;
  }
  .rd-hero-img { width: 100%; aspect-ratio: 16 / 8; object-fit: cover; display: block; border-radius: 16px; margin-bottom: 16px; }
  .rd-title { margin: 0 0 8px; font-size: clamp(21px, 3vw, 26px); font-weight: 800; color: var(--g-deep); }
  .rd-meta { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; }
  .rd-tag {
    display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px;
    border-radius: 999px; background: #EDF6EE; color: var(--g); font-size: 12.5px; font-weight: 700;
  }
  .rd-tag.gold { background: #FFF8E7; color: #8A5A07; border: 1px solid rgba(247, 189, 83, .7); }
  .rd-sec-title {
    margin: 0 0 12px; font-size: 16px; font-weight: 800; color: var(--ink);
    display: flex; align-items: center; gap: 8px;
  }
  .rd-ing { list-style: none; margin: 0; padding: 0; }
  .rd-ing li {
    display: flex; justify-content: space-between; align-items: baseline;
    gap: 12px; padding: 9px 0; border-bottom: 1px dashed var(--line); font-size: 14px;
  }
  .rd-ing li:last-child { border-bottom: 0; }
  .rd-ing b { color: var(--g); font-weight: 800; white-space: nowrap; }

  .rd-steps { margin: 0; padding-left: 20px; }
  .rd-steps li { padding: 6px 0; font-size: 14px; line-height: 1.55; }

  .rd-note {
    padding: 14px 16px; border-radius: 16px; background: #FFF8E7;
    border: 1px solid rgba(247, 189, 83, .75); border-left: 5px solid var(--gold);
    font-size: 13.5px; color: var(--ink);
  }

  @media print {
    .rd-top { display: none !important; }
    body { background: #fff; }
    .rd-card { box-shadow: none; break-inside: avoid; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')
@php
    $baris = fn ($t) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $t))));
    $bahan = $baris($menu->bahan_takaran);
    $langkah = $baris($menu->langkah_pembuatan);
@endphp
<div class="rd-wrap">
    <div class="rd-top">
        <a href="{{ route('dapur.menu') }}" class="rd-back"><x-fp-i name="back" :size="16" /> Semua resep</a>
        <button type="button" class="rd-btn-print" onclick="window.print()"><x-fp-i name="printer" :size="16" /> Cetak</button>
    </div>

    <article>
        <section class="rd-card">
            @if($menu->foto_url)
                <img src="{{ $menu->foto_url }}" alt="{{ $menu->nama }}" class="rd-hero-img">
            @endif
            <h1 class="rd-title">{{ $menu->nama }}</h1>
            <div class="rd-meta">
                @if($menu->estimasi_waktu_masak)
                    <span class="rd-tag gold"><x-fp-i name="clock" :size="13" /> {{ $menu->estimasi_waktu_masak }} menit</span>
                @endif
                @if($menu->kalori)
                    <span class="rd-tag">{{ $menu->kalori }} kkal per porsi</span>
                @endif
            </div>
            @if($menu->deskripsi)
                <p style="margin:0;color:var(--muted);font-size:13.5px;line-height:1.55">{{ $menu->deskripsi }}</p>
            @endif
        </section>

        <section class="rd-card">
            <h2 class="rd-sec-title"><x-fp-i name="utensils" :size="19" /> Bahan dan gramasi per porsi</h2>
            @if($bahan)
                <ul class="rd-ing">
                    @foreach($bahan as $b)
                        @php
                            $pisah = preg_split('/\s*(?:-|–|:)\s*(?=\d)/u', $b, 2);
                        @endphp
                        <li>
                            <span>{{ $pisah[0] }}</span>
                            @if(isset($pisah[1]))<b>{{ $pisah[1] }}</b>@endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="margin:0;color:var(--muted);font-size:13px">Admin belum mengisi bahan.</p>
            @endif
        </section>

        <section class="rd-card">
            <h2 class="rd-sec-title"><x-fp-i name="list" :size="19" /> Langkah memasak</h2>
            @if($langkah)
                <ol class="rd-steps">
                    @foreach($langkah as $l)
                        <li>{{ $l }}</li>
                    @endforeach
                </ol>
            @else
                <p style="margin:0;color:var(--muted);font-size:13px">Admin belum mengisi langkah.</p>
            @endif
        </section>

        @if($menu->catatan_koki)
            <section class="rd-note">
                <b>Catatan koki</b><br>
                <span>{{ $menu->catatan_koki }}</span>
            </section>
        @endif
    </article>
</div>
@endsection
