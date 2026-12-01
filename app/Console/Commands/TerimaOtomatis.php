<?php

namespace App\Console\Commands;

use App\Models\JadwalHarian;
use Illuminate\Console\Command;

class TerimaOtomatis extends Command
{
    protected $signature = 'fitmeal:terima-otomatis';
    protected $description = 'Tandai Diterima otomatis untuk pesanan harian yang sudah Sedang Diantar lebih dari 24 jam';

    public function handle(): int
    {
        $daftar = JadwalHarian::with('pesanan')
            ->where('status', 'diantar')
            ->where('diantar_pada', '<', now()->subHours(24))
            ->get();

        foreach ($daftar as $j) {
            $j->update(['status' => 'diterima', 'diterima_pada' => now()]);
            $j->pesanan->selesaikanBilaSemuaHari();
        }

        $this->info("{$daftar->count()} pesanan harian ditandai diterima.");

        return self::SUCCESS;
    }
}
