@use('App\Support\Fmt')
@php
    $uk = strtolower((string) ($ukuran ?? 'a4'));
    if (! in_array($uk, ['80', 'a5', 'a4'], true)) {
        $uk = 'a4';
    }
    $pageCss = match ($uk) {
        '80' => 'size: 80mm auto; margin: 3mm;',
        'a5' => 'size: A5 portrait; margin: 10mm;',
        default => 'size: A4 portrait; margin: 12mm;',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $pesanan->kode_pesanan }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        @page {
            {!! $pageCss !!}
        }

        body {
            margin: 0;
            padding: 18px 12px 36px;
            background: #FBF4E4;
            color: #1E3322;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: {{ $uk === '80' ? '12px' : '13px' }};
            line-height: 1.45;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 8px;
            max-width: 640px;
            margin: 0 auto 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1.5px solid #136222;
            background: #FFFFFF;
            color: #136222;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn:hover { background: #EDF6EE; }
        .btn.primary {
            background: #136222;
            color: #FFFFFF;
        }
        .btn.primary:hover { background: #0D4618; }
        .btn.active-size {
            background: #F7BD53;
            border-color: #D99B26;
            color: #07260D;
            font-weight: 800;
        }

        .struk {
            position: relative;
            width: 100%;
            max-width: {{ $uk === '80' ? '80mm' : ($uk === 'a5' ? '148mm' : '620px') }};
            margin: 0 auto;
            padding: {{ $uk === '80' ? '14px 12px' : '24px' }};
            background: #FFFFFF;
            border: 1px solid rgba(19, 98, 34, 0.16);
            border-radius: {{ $uk === '80' ? '10px' : '18px' }};
            box-shadow: 0 8px 24px rgba(19, 98, 34, 0.06);
        }

        .stamp {
            position: absolute;
            top: {{ $uk === '80' ? '12px' : '20px' }};
            right: {{ $uk === '80' ? '12px' : '22px' }};
            padding: 3px 10px;
            border: 2px solid #136222;
            border-radius: 6px;
            color: #136222;
            font-size: {{ $uk === '80' ? '10px' : '11.5px' }};
            font-weight: 800;
            letter-spacing: 0.08em;
            opacity: 0.85;
            transform: rotate(-8deg);
        }

        .brand {
            text-align: center;
        }
        .brand img {
            display: block;
            margin: 0 auto 6px;
            border-radius: 50%;
            object-fit: cover;
        }
        .brand h1 {
            margin: 0 0 3px;
            font-size: {{ $uk === '80' ? '15px' : '18px' }};
            font-weight: 800;
            color: #136222;
        }
        .muted {
            font-size: {{ $uk === '80' ? '10.5px' : '12px' }};
            color: #526856;
        }

        .dash {
            border-top: 1px dashed rgba(19, 98, 34, 0.25);
            margin: 12px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 3px 0;
            vertical-align: top;
        }
        td.r {
            text-align: right;
            white-space: nowrap;
            font-weight: 600;
        }
        tr.total td {
            padding-top: 8px;
            font-size: {{ $uk === '80' ? '13.5px' : '15px' }};
            font-weight: 800;
            color: #136222;
        }

        .item-block {
            margin-bottom: 8px;
        }
        .item-block:last-child {
            margin-bottom: 0;
        }

        .foot-note {
            text-align: center;
            margin-top: 4px;
        }

        @media print {
            body {
                padding: 0;
                background: #FFFFFF;
            }
            .toolbar {
                display: none !important;
            }
            .struk {
                max-width: none !important;
                width: 100% !important;
                padding: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }
            .stamp {
                opacity: 1;
            }
        }
    </style>
</head>
<body data-ukuran="{{ $uk }}">
    <div class="toolbar">
        <button type="button" class="btn primary" id="btnCetak">Cetak / Simpan PDF ({{ strtoupper($uk) }}{{ $uk === '80' ? 'mm' : '' }})</button>
        <a class="btn {{ $uk === '80' ? 'active-size' : '' }}" href="?ukuran=80">80mm</a>
        <a class="btn {{ $uk === 'a5' ? 'active-size' : '' }}" href="?ukuran=a5">A5</a>
        <a class="btn {{ $uk === 'a4' ? 'active-size' : '' }}" href="?ukuran=a4">A4</a>
        <a class="btn" href="{{ auth()->user()->isAdmin() ? route('admin.pesanan.show', $pesanan) : route('pesanan.show', $pesanan) }}">Kembali</a>
    </div>

    <div class="struk">
        <div class="stamp">LUNAS</div>

        <div class="brand">
            <img src="{{ asset('images/logo-96.png') }}" alt="" width="44" height="44">
            <h1>{{ config('fitmeal.nama') }}</h1>
            <div class="muted">{{ config('fitmeal.alamat') }}<br>WA: {{ config('fitmeal.wa') }}</div>
        </div>

        <div class="dash"></div>

        <table>
            <tr>
                <td class="muted">No. struk</td>
                <td class="r"><b>{{ $pesanan->kode_pesanan }}</b></td>
            </tr>
            <tr>
                <td class="muted">Tanggal</td>
                <td class="r">{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <div class="dash"></div>

        <div>
            <b>{{ $pesanan->user->name }}</b>
            <div class="muted">
                WA: {{ $pesanan->user->no_wa }}<br>
                Alamat kirim: {{ $pesanan->alamat_pengiriman }}
            </div>
        </div>

        <div class="dash"></div>

        @foreach($pesanan->details as $d)
            <div class="item-block">
                <b>{{ $d->nama_item }}</b>
                <div class="muted">
                    @if($d->is_paket)Mulai {{ Fmt::tgl($pesanan->tanggal_mulai, 'd M Y') }} &middot; {{ $pesanan->durasi_hari }} hari
                    @else Diantar {{ Fmt::tgl($pesanan->tanggal_mulai, 'd M Y') }} (sekali antar)@endif
                    @if($d->kalori_satuan) &middot; {{ number_format($d->kalori_satuan, 0, ',', '.') }} kkal/porsi @endif
                </div>
                @if($d->isi_menu)
                    <div class="muted">Menu: {{ $d->isi_menu }}</div>
                @endif
                <table>
                    <tr>
                        <td>{{ $d->pengali($pesanan->durasi_hari) }} &times; {{ Fmt::rp($d->hargaDasar()) }} <span class="muted">({{ $d->labelJumlah($pesanan->durasi_hari) }})</span></td>
                        <td class="r">{{ Fmt::rp($d->hargaDasar() * $d->pengali($pesanan->durasi_hari)) }}</td>
                    </tr>
                    @foreach($d->kustomisasi as $k)
                        <tr>
                            <td class="muted">&bull; {{ $k->kelompok }}: {{ $k->nama }}</td>
                            <td class="r muted">{{ $k->tambahan_harga > 0 ? '+' . Fmt::rp($k->tambahan_harga * $d->pengali($pesanan->durasi_hari)) : '' }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endforeach

        @if($pesanan->catatan)
            <div class="muted" style="margin-top:6px">Catatan: {{ $pesanan->catatan }}</div>
        @endif

        <div class="dash"></div>

        <table>
            <tr>
                <td>Subtotal paket</td>
                <td class="r">{{ Fmt::rp($pesanan->subtotal) }}</td>
            </tr>
            <tr>
                <td>
                    Ongkir
                    @if($pesanan->jarak_km)
                        <span class="muted">({{ number_format($pesanan->jarak_km, 1, ',', '.') }} km)</span>
                    @endif
                </td>
                <td class="r">{{ $pesanan->biaya_ongkir > 0 ? Fmt::rp($pesanan->biaya_ongkir) : 'Gratis' }}</td>
            </tr>
            @if($pesanan->nominal_diskon > 0)
                <tr>
                    <td>Potongan diskon</td>
                    <td class="r">- {{ Fmt::rp($pesanan->nominal_diskon) }}</td>
                </tr>
            @endif
            <tr class="total">
                <td>Total lunas 100%</td>
                <td class="r">{{ Fmt::rp($pesanan->total_harga) }}</td>
            </tr>
            @foreach($pesanan->pembayarans as $b)
                <tr>
                    <td class="muted" colspan="2" style="padding-top:6px">
                        Metode: {{ $b->metode_label }} &middot; dibayar {{ $b->paid_at?->format('d/m/Y H:i') }}
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="dash"></div>

        <div class="muted foot-note">Terima kasih telah memesan di {{ config('fitmeal.nama') }}</div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('btnCetak');
            if (!btn) return;
            btn.addEventListener('click', function () {
                window.print();
            });
        })();
    </script>
</body>
</html>
