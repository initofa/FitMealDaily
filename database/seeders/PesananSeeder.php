<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Data contoh transaksi: pesanan, detail, kustomisasi, pembayaran, dan jadwal harian.
 * Mencakup semua status (menunggu bayar, kadaluarsa, menunggu konfirmasi, diproses, selesai)
 * dengan tanggal relatif terhadap hari ini. Dilewati jika tabel pesanan sudah berisi data.
 */
class PesananSeeder extends Seeder
{
    private const JUMLAH_PESANAN = 48;
    private const DAPUR_LAT = -7.0446;
    private const DAPUR_LNG = 112.7340;

    public function run(): void
    {
        if (DB::table('pesanan')->exists()) {
            return;
        }

        $pelanggan = User::role('pelanggan')->whereNotNull('lat_alamat')->get()->all();
        $paketList = DB::table('paket_diets')->where('aktif', true)->get()->all();

        if (! $pelanggan || ! $paketList) {
            $this->command?->warn('PesananSeeder dilewati: data pelanggan/paket belum ada.');

            return;
        }

        mt_srand(20261129); // hasil acak selalu sama setiap seeding

        $opsiPerKelompok = DB::table('opsi_kustomisasi')->where('aktif', true)->get()
            ->groupBy('kelompok')->map(fn ($g) => $g->all())->all();
        $diskonList = DB::table('diskons')->where('is_active', true)->get()->all();
        $isiMenu = DB::table('detail_paket')
            ->join('menus', 'menus.id', '=', 'detail_paket.menu_id')
            ->orderBy('menus.id')
            ->get(['detail_paket.paket_diet_id', 'menus.nama'])
            ->groupBy('paket_diet_id')
            ->map(fn ($baris) => $baris->pluck('nama')->implode(', '))
            ->all();

        $hariIni = today();
        $urutanPerTanggal = [];
        $jadwal = [];

        DB::transaction(function () use ($pelanggan, $paketList, $opsiPerKelompok, $diskonList, $isiMenu, $hariIni, &$urutanPerTanggal, &$jadwal) {
            for ($i = 0; $i < self::JUMLAH_PESANAN; $i++) {
                $sisa = self::JUMLAH_PESANAN - 1 - $i;
                $hariLalu = (int) round($sisa * 60 / (self::JUMLAH_PESANAN - 1)); // 60 hari lalu sampai hari ini

                $dibuat = $hariIni->copy()->subDays($hariLalu)->setTime(mt_rand(7, 21), mt_rand(0, 59));
                if ($dibuat->gt(now()->subHour())) {
                    $dibuat = now()->subHours(mt_rand(2, 5));
                }

                $user  = $this->pick($pelanggan);
                $paket = $this->pick($paketList);
                $durasi = $this->pick([3, 5, 7, 7, 7, 10, 14, 14, 30]);
                $mulai = $dibuat->copy()->startOfDay()->addDays(mt_rand(1, 3));
                $akhir = $mulai->copy()->addDays($durasi - 1);

                // skenario status
                if ($sisa === 0) {
                    $skenario = 'menunggu_pembayaran';
                } elseif ($sisa <= 2) {
                    $skenario = 'menunggu_konfirmasi';
                } elseif (mt_rand(1, 100) <= 8) {
                    $skenario = 'kadaluarsa';
                } else {
                    $skenario = $akhir->toDateString() < $hariIni->toDateString() ? 'selesai' : 'diproses';
                }

                // kustomisasi: 0-3 opsi, maksimal satu per kelompok
                $kelompok = array_keys($opsiPerKelompok);
                shuffle($kelompok);
                $dipilih = [];
                foreach (array_slice($kelompok, 0, mt_rand(0, 3)) as $k) {
                    $dipilih[] = $this->pick($opsiPerKelompok[$k]);
                }
                $tambahan = array_sum(array_map(fn ($o) => (float) $o->tambahan_harga, $dipilih));

                $hargaSatuan = (float) $paket->harga_per_hari;
                $subtotal = ($hargaSatuan + $tambahan) * $durasi;

                // diskon yang berlaku pada tanggal pesanan
                $tglBuat = $dibuat->toDateString();
                $diskonId = null;
                $nominalDiskon = 0;
                $layak = array_values(array_filter($diskonList, fn ($d) => $d->tanggal_mulai <= $tglBuat
                    && $d->tanggal_selesai >= $tglBuat
                    && $subtotal >= (float) $d->minimal_transaksi));
                if ($layak && mt_rand(1, 100) <= 55) {
                    $d = $this->pick($layak);
                    $nominalDiskon = $d->tipe_diskon === 'persen'
                        ? $subtotal * (float) $d->nilai_diskon / 100
                        : (float) $d->nilai_diskon;
                    if ($d->maksimal_diskon) {
                        $nominalDiskon = min($nominalDiskon, (float) $d->maksimal_diskon);
                    }
                    $nominalDiskon = (int) min($nominalDiskon, $subtotal);
                    $diskonId = $d->id;
                }

                // ongkir: 5.000 untuk 3 km pertama, lalu 2.000 per km berikutnya
                $jarak = round($this->jarakKm((float) $user->lat_alamat, (float) $user->lng_alamat) * 1.3, 2);
                $biayaOngkir = (int) (5000 + max(0, ceil($jarak - 3)) * 2000);
                $total = $subtotal - $nominalDiskon + $biayaOngkir;

                [$statusPesanan, $statusBayar, $statusPembayaran] = match ($skenario) {
                    'menunggu_pembayaran' => ['menunggu_pembayaran', 'belum_bayar', 'pending'],
                    'kadaluarsa'          => ['dibatalkan', 'kadaluarsa', 'expire'],
                    'menunggu_konfirmasi' => ['menunggu_konfirmasi', 'lunas', 'berhasil'],
                    'diproses'            => ['diproses', 'lunas', 'berhasil'],
                    'selesai'             => ['selesai', 'lunas', 'berhasil'],
                };
                $lunas = $statusBayar === 'lunas';
                $dibayarPada = $lunas ? $dibuat->copy()->addMinutes(mt_rand(3, 40)) : null;
                $dikonfirmasi = in_array($skenario, ['diproses', 'selesai'], true)
                    ? $dibayarPada->copy()->addMinutes(mt_rand(20, 180)) : null;
                $selesaiPada = $skenario === 'selesai' ? $akhir->copy()->setTime(11, mt_rand(0, 59)) : null;
                $diubah = $selesaiPada ?? $dikonfirmasi ?? $dibayarPada ?? $dibuat;

                $tglKode = $dibuat->format('Ymd');
                $urutanPerTanggal[$tglKode] = ($urutanPerTanggal[$tglKode] ?? 0) + 1;
                $kode = sprintf('FM-%s-%03d', $tglKode, $urutanPerTanggal[$tglKode]);

                $pesananId = DB::table('pesanan')->insertGetId([
                    'kode_pesanan'      => $kode,
                    'user_id'           => $user->id,
                    'paket_diet_id'     => $paket->id,
                    'diskon_id'         => $diskonId,
                    'tanggal_mulai'     => $mulai->toDateString(),
                    'durasi_hari'       => $durasi,
                    'alamat_pengiriman' => $user->alamat,
                    'catatan'           => $this->pick([null, null, null, 'Tanpa bawang goreng, terima kasih.', 'Titip di satpam bila tidak ada orang.', 'Antar sebelum jam 8 pagi.', 'Hubungi lewat WA sebelum tiba.', 'Taruh di pagar depan.']),
                    'subtotal'          => $subtotal,
                    'biaya_ongkir'      => $biayaOngkir,
                    'jarak_km'          => $jarak,
                    'lat_tujuan'        => $user->lat_alamat,
                    'lng_tujuan'        => $user->lng_alamat,
                    'nominal_diskon'    => $nominalDiskon,
                    'total_harga'       => $total,
                    'total_dibayar'     => $lunas ? $total : 0,
                    'status_pesanan'    => $statusPesanan,
                    'status_pembayaran' => $statusBayar,
                    'dikonfirmasi_pada' => $dikonfirmasi,
                    'selesai_pada'      => $selesaiPada,
                    'created_at'        => $dibuat,
                    'updated_at'        => $diubah,
                ]);

                // detail pesanan (snapshot paket) + kustomisasi
                $detailId = DB::table('detail_pesanan')->insertGetId([
                    'pesanan_id'    => $pesananId,
                    'paket_diet_id' => $paket->id,
                    'nama_item'     => $paket->nama,
                    'isi_menu'      => $isiMenu[$paket->id] ?? null,
                    'jenis_item'    => 'paket',
                    'harga_satuan'  => $hargaSatuan + $tambahan,   // per porsi per hari, sudah termasuk opsi
                    'kalori_satuan' => $paket->kalori,
                    'opsi_terpilih' => json_encode(array_map(fn ($o) => [
                        'id' => $o->id, 'kelompok' => $o->kelompok, 'nama' => $o->nama,
                        'tambahan_harga' => (float) $o->tambahan_harga, 'tambahan_kalori' => (int) ($o->tambahan_kalori ?? 0),
                    ], $dipilih)),
                    'qty'           => 1,                           // porsi per hari (durasi ada di pesanan)
                    'subtotal'      => $subtotal,
                    'created_at'    => $dibuat,
                    'updated_at'    => $dibuat,
                ]);

                foreach ($dipilih as $o) {
                    DB::table('kustomisasi_menu')->insert([
                        'detail_pesanan_id'   => $detailId,
                        'opsi_kustomisasi_id' => $o->id,
                        'kelompok'            => $o->kelompok,
                        'nama'                => $o->nama,
                        'tambahan_harga'      => $o->tambahan_harga,
                        'tambahan_kalori'     => (int) ($o->tambahan_kalori ?? 0),
                        'created_at'          => $dibuat,
                        'updated_at'          => $dibuat,
                    ]);
                }

                // pembayaran (Midtrans)
                $metode = $this->pick(['bank_transfer', 'gopay', 'qris', 'shopeepay', 'credit_card', 'echannel']);
                $statusMidtrans = ['berhasil' => 'settlement', 'pending' => 'pending', 'expire' => 'expire'][$statusPembayaran];
                DB::table('pembayarans')->insert([
                    'pesanan_id'              => $pesananId,
                    'midtrans_order_id'       => $kode . '-' . $dibuat->format('His'),
                    'midtrans_transaction_id' => $lunas ? (string) Str::uuid() : null,
                    'nominal'                 => $total,
                    'metode'                  => $lunas ? $metode : null,
                    'status'                  => $statusPembayaran,
                    'snap_token'              => (string) Str::uuid(),
                    'paid_at'                 => $dibayarPada,
                    'respons'                 => json_encode(array_filter([
                        'status_code'        => $lunas ? '200' : '201',
                        'transaction_status' => $statusMidtrans,
                        'payment_type'       => $lunas ? $metode : null,
                        'gross_amount'       => number_format($total, 2, '.', ''),
                        'fraud_status'       => $lunas ? 'accept' : null,
                        'transaction_time'   => ($dibayarPada ?? $dibuat)->format('Y-m-d H:i:s'),
                    ])),
                    'created_at'              => $dibuat,
                    'updated_at'              => $dibayarPada ?? $dibuat,
                ]);

                // jadwal harian: hanya untuk pesanan yang sudah dikonfirmasi admin
                if ($dikonfirmasi) {
                    for ($h = 1; $h <= $durasi; $h++) {
                        $jadwal[] = $this->barisJadwal($pesananId, $h, $mulai->copy()->addDays($h - 1), $hariIni, $dikonfirmasi);
                    }
                }
            }

            foreach (array_chunk($jadwal, 200) as $potong) {
                DB::table('jadwal_harian')->insert($potong);
            }
        });
    }

    private function barisJadwal(int $pesananId, int $hari, CarbonInterface $tgl, CarbonInterface $hariIni, CarbonInterface $dibuat): array
    {
        $tglStr = $tgl->toDateString();
        $status = 'menunggu';

        if ($tglStr < $hariIni->toDateString()) {
            $status = 'diterima';
        } elseif ($tglStr === $hariIni->toDateString()) {
            $status = $this->pick(['dimasak', 'siap_diantar', 'diantar']);
        }

        $mulaiMasak = $siap = $diantar = $diterima = null;
        if ($status !== 'menunggu') {
            $mulaiMasak = $tgl->copy()->setTime(5, 30)->addMinutes(mt_rand(0, 30));
            if ($status !== 'dimasak') {
                $siap = $mulaiMasak->copy()->addMinutes(mt_rand(60, 100));
            }
            if (in_array($status, ['diantar', 'diterima'], true)) {
                $diantar = $siap->copy()->addMinutes(mt_rand(15, 40));
            }
            if ($status === 'diterima') {
                $diterima = $diantar->copy()->addMinutes(mt_rand(15, 45));
            }
        }

        return [
            'pesanan_id'       => $pesananId,
            'hari_ke'          => $hari,
            'tanggal'          => $tglStr,
            'status'           => $status,
            'mulai_masak_pada' => $mulaiMasak,
            'siap_pada'        => $siap,
            'diantar_pada'     => $diantar,
            'diterima_pada'    => $diterima,
            'created_at'       => $dibuat,
            'updated_at'       => $diterima ?? $diantar ?? $siap ?? $mulaiMasak ?? $dibuat,
        ];
    }

    private function pick(array $daftar): mixed
    {
        return $daftar[mt_rand(0, count($daftar) - 1)];
    }

    /** Jarak garis lurus (haversine) dari dapur ke titik tujuan, dalam km. */
    private function jarakKm(float $lat, float $lng): float
    {
        $r = 6371;
        $dLat = deg2rad($lat - self::DAPUR_LAT);
        $dLng = deg2rad($lng - self::DAPUR_LNG);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad(self::DAPUR_LAT)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;

        return $r * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
