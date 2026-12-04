<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Pembantu kecil untuk controller master data: unggah berkas dan hapus aman. */
trait MengelolaCrud
{
    /** Simpan gambar/berkas sebagai data URI base64 di database (aman di Vercel read-only). */
    protected function simpanBerkas(Request $request, string $field, string $folder, ?string $lama = null): string
    {
        return Fmt::simpanUnggahan($request->file($field));
    }

    protected function hapusBerkas(?string $path): void
    {
        // Tidak ada file fisik yang perlu dihapus karena gambar tersimpan di database.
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