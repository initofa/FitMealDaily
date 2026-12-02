<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Pembantu kecil untuk controller master data: unggah berkas dan hapus aman. */
trait MengelolaCrud
{
    /** Simpan berkas unggahan ke disk public dan hapus berkas lama. Mengembalikan path baru. */
    protected function simpanBerkas(Request $request, string $field, string $folder, ?string $lama = null): string
    {
        $path = $request->file($field)->store($folder, 'public');
        $this->hapusBerkas($lama);

        return $path;
    }

    protected function hapusBerkas(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    /** Hapus data; bila masih dipakai tabel lain (foreign key) tampilkan pesan, bukan error. */
    protected function hapusAman(Model $item, array $kolomBerkas = []): RedirectResponse
    {
        try {
            $item->delete();
        } catch (QueryException) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih dipakai data lain.');
        }

        foreach ($kolomBerkas as $kolom) {
            $this->hapusBerkas($item->{$kolom});
        }

        return back()->with('success', 'Data berhasil dihapus.');
    }
}
