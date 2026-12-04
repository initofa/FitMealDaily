<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey    = (string) config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        if (config('midtrans.override_notif_url')) {
            Config::$overrideNotifUrl = config('midtrans.override_notif_url');
        }
    }

    /**
     * Membuat (atau memakai ulang) transaksi Midtrans Snap untuk pembayaran LUNAS 100%.
     * Nominal selalu = total_harga pesanan, dihitung di server (tidak pernah dari browser).
     */
    public function buatPembayaran(Pesanan $pesanan): Pembayaran
    {
        $pesanan->loadMissing('user');

        if ($pesanan->status_pesanan === 'dibatalkan' || $pesanan->status_pembayaran === 'kadaluarsa') {
            throw new \DomainException('Pesanan sudah dibatalkan atau kedaluwarsa. Silakan buat pesanan baru.');
        }
        if ($pesanan->sudahLunas()) {
            throw new \DomainException('Pesanan ini sudah lunas.');
        }

        $nominal = $pesanan->nominalBayar();

        // Pakai ulang transaksi pending (mis. popup ditutup lalu pelanggan lanjut bayar).
        $pending = $pesanan->pembayarans()
            ->where('status', 'pending')
            ->whereNotNull('snap_token')
            ->where('created_at', '>', now()->subHours((int) config('fitmeal.batas_bayar_jam', 24)))
            ->latest('id')
            ->first();

        if ($pending && (int) $pending->nominal === (int) $nominal) {
            return $pending;
        }

        $orderId = $pesanan->kode_pesanan . '-LU-' . now()->format('ymdHis') . Str::upper(Str::random(3));

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $nominal,
            ],
            'item_details' => [[
                'id'       => $pesanan->kode_pesanan,
                'price'    => (int) $nominal,
                'quantity' => 1,
                'name'     => Str::limit('FitMeal Daily ' . $pesanan->kode_pesanan, 50, ''),
            ]],
            'customer_details' => [
                'first_name' => $pesanan->user->name,
                'email'      => $pesanan->user->email,
                'phone'      => $pesanan->user->no_wa,
            ],
            // Setelah batas ini Midtrans mengirim status "expire" -> pesanan otomatis kedaluwarsa.
            'expiry' => [
                'unit'     => 'hours',
                'duration' => (int) config('fitmeal.batas_bayar_jam', 24),
            ],
        ];

        $token = Snap::getSnapToken($params);

        return $pesanan->pembayarans()->create([
            'midtrans_order_id' => $orderId,
            'nominal'           => $nominal,
            'status'            => 'pending',
            'snap_token'        => $token,
        ]);
    }

    /**
     * Tanya status ke Midtrans (server-to-server) lalu proses.
     * Berguna saat webhook belum bisa masuk (mis. localhost tanpa tunnel).
     */
    public function sinkron(Pembayaran $pembayaran): Pembayaran
    {
        try {
            $res = Transaction::status($pembayaran->midtrans_order_id);
        } catch (\Throwable $e) {
            Log::info('Midtrans status belum tersedia: ' . $e->getMessage());
            return $pembayaran;
        }

        $data = json_decode(json_encode($res), true) ?: [];

        return $this->proses($data) ?? $pembayaran;
    }

    /**
     * Memproses notifikasi/status Midtrans. IDEMPOTENT: notifikasi sama berkali-kali
     * tidak akan mencatat pembayaran ganda.
     */
    public function proses(array $n): ?Pembayaran
    {
        if (empty($n['order_id']) || empty($n['transaction_status'])) {
            return null;
        }

        return DB::transaction(function () use ($n) {
            $pay = Pembayaran::where('midtrans_order_id', $n['order_id'])->lockForUpdate()->first();

            if (! $pay) {
                return null;
            }

            // Sudah berhasil sebelumnya -> abaikan (idempotent).
            if ($pay->status === 'berhasil') {
                return $pay;
            }

            // Validasi nominal: harus sama dengan tagihan yang kita buat.
            $gross = (int) round((float) ($n['gross_amount'] ?? 0));
            if ($gross !== (int) $pay->nominal) {
                Log::warning('Nominal Midtrans tidak cocok', ['order_id' => $n['order_id'], 'gross' => $gross, 'seharusnya' => $pay->nominal]);
                return null;
            }

            $ts    = $n['transaction_status'];
            $fraud = $n['fraud_status'] ?? null;

            $status = match (true) {
                $ts === 'settlement'                                    => 'berhasil',
                $ts === 'capture' && $fraud !== 'challenge'             => 'berhasil',
                $ts === 'expire'                                        => 'expire',
                in_array($ts, ['deny', 'cancel', 'failure'], true)      => 'gagal',
                default                                                 => 'pending',
            };

            $pay->update([
                'status'                   => $status,
                'metode'                   => $n['payment_type'] ?? $pay->metode,
                'midtrans_transaction_id'  => $n['transaction_id'] ?? $pay->midtrans_transaction_id,
                'paid_at'                  => $status === 'berhasil' ? now() : $pay->paid_at,
                'respons'                  => $n,
            ]);

            if ($status === 'berhasil') {
                $this->perbaruiPesanan($pay->pesanan_id);
            } elseif ($status === 'expire') {
                $this->kedaluwarsa($pay->pesanan_id);
            }

            return $pay;
        });
    }

    protected function perbaruiPesanan(int $pesananId): void
    {
        $pesanan = Pesanan::lockForUpdate()->find($pesananId);
        if (! $pesanan) {
            return;
        }

        $terbayar = (float) $pesanan->pembayarans()->where('status', 'berhasil')->sum('nominal');

        $pesanan->total_dibayar     = $terbayar;
        $pesanan->status_pembayaran = $terbayar >= $pesanan->total_harga ? 'lunas' : $pesanan->status_pembayaran;

        // Lunas -> langsung masuk antrean produksi Dapur.
        if ($pesanan->status_pembayaran === 'lunas' && $pesanan->status_pesanan === 'menunggu_pembayaran') {
            $pesanan->status_pesanan = 'menunggu_konfirmasi';
        }

        $pesanan->save();
    }

    /** Transaksi Midtrans kedaluwarsa dan belum ada pembayaran berhasil -> pesanan dibatalkan. */
    protected function kedaluwarsa(int $pesananId): void
    {
        $pesanan = Pesanan::lockForUpdate()->find($pesananId);
        if (! $pesanan || $pesanan->status_pembayaran !== 'belum_bayar' || $pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return;
        }
        if ($pesanan->pembayarans()->where('status', 'berhasil')->exists()) {
            return;
        }

        $pesanan->update(['status_pembayaran' => 'kadaluarsa', 'status_pesanan' => 'dibatalkan']);
        $pesanan->jadwal()->update(['status' => 'dibatalkan']);
        $pesanan->kembalikanKuotaDiskon();
    }
}
