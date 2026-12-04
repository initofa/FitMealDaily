<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->string('jenis_item', 10)->default('paket')->after('pesanan_id')->index();
            $table->foreignId('menu_id')->nullable()->after('paket_diet_id')->constrained('menus')->nullOnDelete();
            $table->integer('kalori_satuan')->nullable()->after('harga_satuan');
            $table->json('opsi_terpilih')->nullable()->after('kalori_satuan');
        });

        foreach (DB::table('detail_pesanan')->orderBy('id')->get() as $d) {
            $qtyLama = max(1, (int) $d->qty);
            $opsi = DB::table('kustomisasi_menu')
                ->where('detail_pesanan_id', $d->id)
                ->get(['opsi_kustomisasi_id', 'kelompok', 'nama', 'tambahan_harga'])
                ->map(fn ($o) => [
                    'id' => $o->opsi_kustomisasi_id,
                    'kelompok' => $o->kelompok,
                    'nama' => $o->nama,
                    'tambahan_harga' => (float) $o->tambahan_harga,
                    'tambahan_kalori' => 0,
                ])->values()->all();

            DB::table('detail_pesanan')->where('id', $d->id)->update([
                'harga_satuan' => round(((float) $d->subtotal) / $qtyLama, 2),
                'qty' => 1,
                'opsi_terpilih' => json_encode($opsi),
            ]);
        }
    }

    public function down(): void
    {
        foreach (DB::table('detail_pesanan')->get() as $d) {
            $hari = (int) (DB::table('pesanan')->where('id', $d->pesanan_id)->value('durasi_hari') ?: 1);
            $opsi = (float) DB::table('kustomisasi_menu')->where('detail_pesanan_id', $d->id)->sum('tambahan_harga');
            DB::table('detail_pesanan')->where('id', $d->id)->update([
                'qty' => $hari,
                'harga_satuan' => max(0, (float) $d->harga_satuan - $opsi),
            ]);
        }

        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('menu_id');
            $table->dropIndex(['jenis_item']);
            $table->dropColumn(['jenis_item', 'kalori_satuan', 'opsi_terpilih']);
        });
    }
};
