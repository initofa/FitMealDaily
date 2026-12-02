<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;

trait SeedsIfMissing
{
    /**
     * Cari baris berdasarkan kolom pencocok; jika belum ada, buat baru.
     * Baris yang sudah ada TIDAK ditimpa (aman dijalankan berulang),
     * lalu mengembalikan id barisnya.
     */
    protected function firstOrInsert(string $table, array $match, array $values = []): int
    {
        $id = DB::table($table)->where($match)->value('id');

        if ($id) {
            return (int) $id;
        }

        $now = now();

        return (int) DB::table($table)->insertGetId(
            array_merge($match, $values, ['created_at' => $now, 'updated_at' => $now])
        );
    }
}
