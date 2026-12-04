@use('App\Support\Fmt')
@php
    $hariKe = max(1, (int) ($j->hari_ke ?? 1));
    $durasiPesanan = max(1, (int) ($p->durasi_hari ?? 1));

    $rawDetails = collect();
    if ($p->relationLoaded('detailPesanan') && $p->detailPesanan->isNotEmpty()) {
        $rawDetails = $p->detailPesanan;
    } elseif ($p->relationLoaded('details') && $p->details->isNotEmpty()) {
        $rawDetails = $p->details;
    } elseif (method_exists($p, 'detailPesanan')) {
        $rawDetails = $p->detailPesanan()->get();
    } elseif (method_exists($p, 'details')) {
        $rawDetails = $p->details()->get();
    }

    if ($rawDetails->isEmpty() && class_exists(\Illuminate\Support\Facades\Schema::class) && \Illuminate\Support\Facades\Schema::hasTable('detail_pesanan')) {
        try {
            $rawDetails = \Illuminate\Support\Facades\DB::table('detail_pesanan')
                ->where('pesanan_id', $p->id)
                ->get();
        } catch (\Throwable $e) {
            $rawDetails = collect();
        }
    }

    if ($rawDetails->isEmpty()) {
        $rawDetails = collect([(object) [
            'paket_diet_id' => $p->paket_diet_id ?? null,
            'nama_item'     => $p->paketDiet->nama ?? ($p->nama_item ?? 'Paket Diet'),
            'isi_menu'      => $p->paketDiet->isi_menu ?? null,
            'qty'           => $durasiPesanan,
            'kustomisasi'   => collect(),
        ]]);
    }

    // Cek per baris: paket harian hanya jika baris ini punya paket_diet_id atau qty > 1
    $isPaketBaris = function ($item) {
        $qtyBaris = max(1, (int) ($item->qty ?? 1));
        return !empty($item->paket_diet_id) || $qtyBaris > 1;
    };

    $adaPaketHarian = $rawDetails->contains(fn ($item) => $isPaketBaris($item));
    $durasiLabel = $adaPaketHarian ? $durasiPesanan : 1;

    // Filter item sesuai hari_ke:
    // - Baris paket harian tampil di hari 1..durasi
    // - Baris porsian / satuan (tanpa paket_diet_id dan qty <= 1) hanya tampil di Hari ke-1
    $allDetails = $rawDetails->filter(function ($item) use ($hariKe, $durasiPesanan, $isPaketBaris) {
        if ($isPaketBaris($item)) {
            $qtyBaris = max(1, (int) ($item->qty ?? 1));
            $batasHari = max($qtyBaris, $durasiPesanan);
            return $hariKe >= 1 && $hariKe <= $batasHari;
        }

        return $hariKe === 1;
    })->values();

    if ($allDetails->isEmpty() && $hariKe === 1) {
        $allDetails = $rawDetails->take(1)->values();
    }

    $isMultiItem = $allDetails->count() > 1;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label {{ $p->kode_pesanan }} - Hari ke-{{ $hariKe }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page { size: 80mm auto; margin: 0; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 14px 8px 20px;
            background: #FBF4E4;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #000;
        }

        .label {
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 5mm 4mm;
            font-size: 12px;
            line-height: 1.38;
            border: 1px dashed #9ca3af;
            border-radius: 6px;
        }
        .brand { text-align: center; font-weight: 800; font-size: 13px; letter-spacing: .04em; color: #136222; }
        .kode { text-align: center; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 800; font-size: 17px; margin: 3px 0; }
        hr { border: 0; border-top: 1.5px dashed #000; margin: 7px 0; }
        .k { font-size: 10px; text-transform: uppercase; letter-spacing: .05em; color: #374151; font-weight: 700; }
        .v { font-weight: 700; font-size: 13px; color: #000; }
        .hari {
            text-align: center;
            font-weight: 800;
            font-size: 13.5px;
            border: 2px solid #000;
            border-radius: 6px;
            padding: 4px 6px;
            margin: 6px 0;
            background: #FFFDF7;
        }
        .item-box {
            border: 1px solid #000;
            border-radius: 6px;
            padding: 5px 7px;
            margin-top: 5px;
            background: #fff;
        }
        .item-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 6px;
            font-weight: 800;
            font-size: 12.5px;
        }
        .item-qty {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            border: 1px solid #000;
            border-radius: 4px;
            padding: 0 5px;
            font-size: 11px;
        }
        .item-sub {
            font-size: 11px;
            font-weight: 600;
            margin-top: 2px;
        }
        .opsi {
            border: 1.5px solid #000;
            border-radius: 6px;
            padding: 5px 7px;
            margin-top: 6px;
            font-weight: 700;
            font-size: 11.5px;
        }
        .foot { text-align: center; font-size: 10px; margin-top: 8px; color: #374151; }

        @media print {
            body { padding: 0; background: #fff; }
            .label { border: 0; border-radius: 0; margin: 0; width: 80mm; }
        }
    </style>
</head>
<body>
    <div class="label">
        <div class="brand">{{ strtoupper(config('fitmeal.nama', 'FitMeal Daily')) }}</div>
        <div class="kode">{{ $p->kode_pesanan }}</div>
        <hr>

        <div class="k">Penerima</div>
        <div class="v">{{ $p->user->name }}</div>

        <div class="hari">HARI KE-{{ $hariKe }} / {{ $durasiLabel }} &middot; {{ Fmt::tgl($j->tanggal, 'D, d M Y') }}</div>

        <div class="k">{{ $isMultiItem ? 'Daftar item (' . $allDetails->count() . ')' : 'Paket / item' }}</div>

        @foreach($allDetails as $d)
            @php
                $qtyBaris = max(1, (int) ($d->qty ?? 1));
                $isPaket = $isPaketBaris($d);
                $porsiLabel = $isPaket ? 1 : $qtyBaris;
                $kustom = collect($d->kustomisasi ?? []);
                $isiMenu = $d->isi_menu ?? null;
            @endphp

            @if($isMultiItem)
                <div class="item-box">
                    <div class="item-head">
                        <span>{{ $loop->iteration }}. {{ $d->nama_item ?? '-' }}</span>
                        <span class="item-qty">{{ $porsiLabel }}×</span>
                    </div>

                    @if(!empty($isiMenu))
                        <div class="item-sub">Menu: {{ $isiMenu }}</div>
                    @endif

                    @if($kustom->isNotEmpty())
                        <div class="item-sub">
                            Ops:
                            @foreach($kustom as $k)
                                {{ $k->kelompok }}: {{ $k->nama }}@if(!$loop->last) &middot; @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="v">{{ $d->nama_item ?? '-' }}@if($porsiLabel > 1) × {{ $porsiLabel }} porsi @endif</div>

                @if(!empty($isiMenu))
                    <div class="item-sub" style="margin-top:4px">Menu: {{ $isiMenu }}</div>
                @endif

                @if($kustom->isNotEmpty())
                    <div class="opsi">
                        <div class="k">Kustomisasi diet</div>
                        <div>
                            @foreach($kustom as $k)
                                {{ $k->kelompok }}: {{ $k->nama }}@if(!$loop->last) &middot; @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        @endforeach

        @if($p->catatan)
            <div class="opsi">
                <div class="k">Catatan</div>
                <div>{{ $p->catatan }}</div>
            </div>
        @endif

        <hr>
        <div class="k">Area antar</div>
        <div class="v" style="font-weight:600;font-size:12px">{{ $p->alamat_pengiriman }}</div>

        <div class="foot">Dikemas {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <script>
        if (location.search.indexOf('auto=1') > -1) {
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 150);
            });
        }
    </script>
</body>
</html>