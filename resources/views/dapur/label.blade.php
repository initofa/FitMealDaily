@use('App\Support\Fmt')
@php
    $d     = $p->details->first();
    $menus = $p->paket?->menus ?? collect();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label {{ $p->kode_pesanan }} - Hari ke-{{ $j->hari_ke }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page { size: 80mm auto; margin: 0; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 12px 8px 28px;
            background: #FBF4E4;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #000;
        }
        .bar {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .bar button {
            border: 0;
            border-radius: 10px;
            padding: 9px 18px;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            font-family: inherit;
        }
        .bar .cetak { background: #136222; color: #fff; }
        .bar .tutup { background: #F7BD53; color: #07260D; }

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
        ul { margin: 2px 0 0; padding-left: 16px; }
        li { margin-bottom: 2px; }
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
            .bar { display: none !important; }
            .label { border: 0; border-radius: 0; margin: 0; width: 80mm; }
        }
    </style>
</head>
<body>
    <div class="bar">
        <button class="cetak" type="button" onclick="window.print()">Cetak Label</button>
        <button class="tutup" type="button" onclick="window.close()">Tutup</button>
    </div>

    <div class="label">
        <div class="brand">{{ strtoupper(config('fitmeal.nama', 'FitMeal Daily')) }}</div>
        <div class="kode">{{ $p->kode_pesanan }}</div>
        <hr>

        <div class="k">Penerima</div>
        <div class="v">{{ $p->user->name }}</div>

        <div class="hari">HARI KE-{{ $j->hari_ke }} / {{ $p->durasi_hari }} &middot; {{ Fmt::tgl($j->tanggal, 'D, d M Y') }}</div>

        <div class="k">Paket</div>
        <div class="v">{{ $d->nama_item ?? '-' }}</div>

        @if($menus->isNotEmpty())
            <div class="k" style="margin-top:6px">Menu hari ini</div>
            <ul>
                @foreach($menus as $m)
                    <li>{{ $m->nama }}</li>
                @endforeach
            </ul>
        @endif

        @if($d && $d->kustomisasi->isNotEmpty())
            <div class="opsi">
                <div class="k">Kustomisasi diet</div>
                <div>
                    @foreach($d->kustomisasi as $k)
                        {{ $k->kelompok }}: {{ $k->nama }}@if(! $loop->last) &middot; @endif
                    @endforeach
                </div>
            </div>
        @endif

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
