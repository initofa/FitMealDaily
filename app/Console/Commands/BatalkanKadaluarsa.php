<?php

namespace App\Console\Commands;

use App\Models\Pesanan;
use Illuminate\Console\Command;

class BatalkanKadaluarsa extends Command
{
    protected $signature = 'fitmeal:batalkan-kadaluarsa';
    protected $description = 'Batalkan pesanan yang belum dibayar melewati batas waktu pembayaran';

    public function handle(): int
    {
        $jam = (int) config('fitmeal.batas_bayar_jam', 24);

        $daftar = Pesanan::where('status_pesanan', 'menunggu_pembayaran')
            ->where('status_pembayaran', 'belum_bayar')
            ->where('created_at', '<', now()->subHours($jam))
            ->get();

        foreach ($daftar as $p) {
            $p->update(['status_pesanan' => 'dibatalkan', 'status_pembayaran' => 'kadaluarsa']);
            $p->jadwal()->update(['status' => 'dibatalkan']);
            $p->kembalikanKuotaDiskon();
        }

        $this->info("{$daftar->count()} pesanan dibatalkan.");

        return self::SUCCESS;
    }
}
