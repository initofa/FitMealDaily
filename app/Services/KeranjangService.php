<?php

namespace App\Services;

use App\Models\KeranjangItem;
use App\Models\Menu;
use App\Models\OpsiKustomisasi;
use App\Models\PaketDiet;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat aturan keranjang & harga dihitung (dipakai KeranjangController dan CheckoutController),
 * supaya angka di layar = angka yang disimpan ke pesanan.
 *
 * Aturan:
 *  - harga_satuan = harga dasar + tambahan_harga opsi (per porsi; paket: per hari)
 *  - Paket              : subtotal = harga_satuan x qty x durasi_hari
 *  - Makanan / Minuman  : subtotal = harga_satuan x qty
 *  - Tanpa paket di keranjang -> durasi_hari dikunci 1
 */
class KeranjangService
{
    public const MAKS_BARIS = 20;
    public const MAKS_QTY = 20;
    public const MAKS_HARI = 60;

    /** Harga & kalori selalu dibaca ulang dari database; yang tersimpan di keranjang hanya pilihan pelanggan. */
    public function barisUser(User $user): Collection
    {
        return $this->baris(
            $user->keranjangItems()->with(['paket.menus', 'menu'])->orderBy('id')->get()
        );
    }

    /** @return Collection<int, array<string, mixed>> */
    public function baris(Collection $items): Collection
    {
        $idOpsi = $items->flatMap(fn (KeranjangItem $i) => collect($i->opsi_terpilih ?? [])->pluck('id'))->filter()->unique();
        $opsiDb = OpsiKustomisasi::whereIn('id', $idOpsi)->get()->keyBy('id');

        return $items->map(function (KeranjangItem $i) use ($opsiDb) {
            $alasan = null;
            $harga = 0.0;
            $kalDasar = null;
            $nama = $i->nama_item;

            if ($i->jenis_item === KeranjangItem::PAKET) {
                $paket = $i->paket;
                if (! $paket) {
                    $alasan = 'Paket ini sudah tidak tersedia.';
                } elseif (! $paket->aktif) {
                    $alasan = 'Paket ini sedang tidak dijual.';
                } else {
                    $nama = $paket->nama;
                    $harga = (float) $paket->harga_per_hari;
                    $kalDasar = $paket->kalori;
                }
            } else {
                $menu = $i->menu;
                if (! $menu || $menu->jenis !== $i->jenis_item) {
                    $alasan = 'Menu ini sudah tidak tersedia.';
                } elseif ((float) $menu->harga <= 0) {
                    $alasan = 'Menu ini belum dijual satuan.';
                } else {
                    $nama = $menu->nama;
                    $harga = (float) $menu->harga;
                    $kalDasar = $menu->kalori;
                }
            }

            $opsi = [];
            foreach ($i->opsi_terpilih ?? [] as $snap) {
                $o = $opsiDb->get($snap['id'] ?? 0);
                if (! $o || ! $o->aktif) {
                    $alasan ??= 'Pilihan "' . ($snap['nama'] ?? 'kustomisasi') . '" sudah tidak tersedia.';
                    continue;
                }
                $opsi[] = $this->snapOpsi($o);
            }

            $tambahHarga = array_sum(array_column($opsi, 'tambahan_harga'));
            $tambahKal = array_sum(array_column($opsi, 'tambahan_kalori'));

            return [
                'id' => $i->id,
                'jenis' => $i->jenis_item,
                'ref_id' => $i->jenis_item === KeranjangItem::PAKET ? $i->paket_diet_id : $i->menu_id,
                'nama' => $nama,
                'isi_menu' => $i->jenis_item === KeranjangItem::PAKET && $i->paket
                    ? $i->paket->menus->pluck('nama')->implode(', ')
                    : null,
                'qty' => (int) $i->qty,
                'harga_dasar' => $harga,
                'harga_satuan' => $harga + $tambahHarga,
                'kalori_satuan' => ($kalDasar === null && $tambahKal === 0) ? null : max(0, (int) $kalDasar + $tambahKal),
                'opsi' => $opsi,
                'tersedia' => $alasan === null,
                'alasan' => $alasan,
            ];
        })->values();
    }

    /**
     * Tambah ke keranjang. Kombinasi (item + opsi) yang sama digabung: qty bertambah.
     *
     * @param  array<int>  $idOpsi
     * @return array{0: KeranjangItem, 1: bool}  [baris, digabung]
     */
    public function tambah(User $user, string $jenis, int $id, array $idOpsi, int $qty): array
    {
        [$nama, $kalDasar] = $this->sumber($jenis, $id);
        $opsi = $this->validasiOpsi($jenis, $idOpsi);

        $snap = $opsi->map(fn (OpsiKustomisasi $o) => $this->snapOpsi($o))->values()->all();
        $kunci = $this->kunci($jenis, $id, $opsi->pluck('id')->all());
        $kal = ($kalDasar === null && ! $snap) ? null : max(0, (int) $kalDasar + array_sum(array_column($snap, 'tambahan_kalori')));

        $coba = function () use ($user, $jenis, $id, $nama, $kunci, $qty, $kal, $snap) {
            return DB::transaction(function () use ($user, $jenis, $id, $nama, $kunci, $qty, $kal, $snap) {
                $ada = KeranjangItem::where('user_id', $user->id)->where('kunci_item', $kunci)->lockForUpdate()->first();

                if ($ada) {
                    $ada->update([
                        'qty' => min(self::MAKS_QTY, $ada->qty + $qty),
                        'nama_item' => $nama,
                        'kalori_satuan' => $kal,
                        'opsi_terpilih' => $snap,
                    ]);

                    return [$ada, true];
                }

                if (KeranjangItem::where('user_id', $user->id)->count() >= self::MAKS_BARIS) {
                    throw ValidationException::withMessages([
                        'item' => 'Keranjang penuh (maksimal ' . self::MAKS_BARIS . ' baris). Hapus beberapa item dulu.',
                    ]);
                }

                return [KeranjangItem::create([
                    'user_id' => $user->id,
                    'jenis_item' => $jenis,
                    'paket_diet_id' => $jenis === KeranjangItem::PAKET ? $id : null,
                    'menu_id' => $jenis === KeranjangItem::PAKET ? null : $id,
                    'nama_item' => $nama,
                    'kunci_item' => $kunci,
                    'qty' => min(self::MAKS_QTY, $qty),
                    'kalori_satuan' => $kal,
                    'opsi_terpilih' => $snap,
                ]), false];
            });
        };

        try {
            return $coba();
        } catch (UniqueConstraintViolationException) {
            // Dua klik bersamaan membuat baris yang sama: ulangi sekali, kali ini menjadi penambahan qty.
            return $coba();
        }
    }

    /** Subtotal satu baris. Hanya paket yang dikalikan durasi. */
    public function subtotalBaris(array $b, int $hari): float
    {
        return round($b['harga_satuan'] * $b['qty'] * ($b['jenis'] === KeranjangItem::PAKET ? $hari : 1), 2);
    }

    /** @return array{subtotal: float, subtotal_paket: float, subtotal_satuan: float} */
    public function hitung(Collection $baris, int $hari): array
    {
        $paket = 0.0;
        $satuan = 0.0;

        foreach ($baris as $b) {
            if ($b['jenis'] === KeranjangItem::PAKET) {
                $paket += $this->subtotalBaris($b, $hari);
            } else {
                $satuan += $this->subtotalBaris($b, $hari);
            }
        }

        return ['subtotal' => $paket + $satuan, 'subtotal_paket' => $paket, 'subtotal_satuan' => $satuan];
    }

    public function adaPaket(Collection $baris): bool
    {
        return $baris->contains(fn ($b) => $b['jenis'] === KeranjangItem::PAKET);
    }

    /** Tanpa paket -> 1 hari (sekali antar). Dengan paket -> pilihan pelanggan, 1..MAKS_HARI. */
    public function durasi(Collection $baris, ?int $input): int
    {
        if (! $this->adaPaket($baris)) {
            return 1;
        }

        return max(1, min(self::MAKS_HARI, (int) ($input ?: 1)));
    }

    /** Durasi awal di form: durasi_default paket pertama di keranjang, atau 7. */
    public function durasiAwal(User $user): int
    {
        $item = $user->keranjangItems()->where('jenis_item', KeranjangItem::PAKET)->with('paket')->orderBy('id')->first();

        return max(1, min(self::MAKS_HARI, (int) ($item?->paket?->durasi_default ?: 7)));
    }

    /** Data katalog yang bisa dipilih pelanggan (dipakai JS di halaman checkout). */
    public function katalog(): array
    {
        $paket = PaketDiet::aktif()->with('menus:id,nama')->orderBy('nama')->get()->map(fn (PaketDiet $p) => [
            'jenis' => 'paket',
            'id' => $p->id,
            'nama' => $p->nama,
            'deskripsi' => $p->deskripsi,
            'harga' => (float) $p->harga_per_hari,
            'kalori' => $p->kalori,
            'foto' => $p->gambar_url,
            'isi' => $p->menus->pluck('nama')->implode(', '),
            'durasi_default' => (int) ($p->durasi_default ?: 7),
        ]);

        $menu = Menu::where('harga', '>', 0)->orderBy('nama')->get()->map(fn (Menu $m) => [
            'jenis' => $m->jenis === 'minuman' ? 'minuman' : 'makanan',
            'id' => $m->id,
            'nama' => $m->nama,
            'deskripsi' => $m->deskripsi,
            'harga' => (float) $m->harga,
            'kalori' => $m->kalori,
            'foto' => $m->foto_url,
            'isi' => null,
        ]);

        return [
            'paket' => $paket->values()->all(),
            'makanan' => $menu->where('jenis', 'makanan')->values()->all(),
            'minuman' => $menu->where('jenis', 'minuman')->values()->all(),
        ];
    }

    /** Opsi aktif, dalam bentuk datar untuk JS. */
    public function daftarOpsi(): array
    {
        return OpsiKustomisasi::aktif()->orderBy('kelompok')->orderBy('nama')->get()
            ->map(fn (OpsiKustomisasi $o) => $this->snapOpsi($o))->values()->all();
    }

    public function kunci(string $jenis, int $id, array $idOpsi): string
    {
        sort($idOpsi);

        return sha1($jenis . '|' . $id . '|' . implode(',', $idOpsi));
    }

    /** @return array{0: string, 1: ?int}  [nama, kalori dasar] */
    protected function sumber(string $jenis, int $id): array
    {
        if ($jenis === KeranjangItem::PAKET) {
            $p = PaketDiet::aktif()->find($id);
            if ($p) {
                return [$p->nama, $p->kalori];
            }
        } else {
            $m = Menu::where('jenis', $jenis)->where('harga', '>', 0)->find($id);
            if ($m) {
                return [$m->nama, $m->kalori];
            }
        }

        throw ValidationException::withMessages(['item' => 'Item tidak ditemukan atau sedang tidak dijual.']);
    }

    /** Opsi harus aktif, relevan untuk jenis item, dan maksimal satu per kelompok. */
    protected function validasiOpsi(string $jenis, array $idOpsi): Collection
    {
        $idOpsi = array_values(array_unique(array_filter(array_map('intval', $idOpsi))));
        if (! $idOpsi) {
            return collect();
        }

        $opsi = OpsiKustomisasi::aktif()->whereIn('id', $idOpsi)->orderBy('kelompok')->orderBy('id')->get();
        if ($opsi->count() !== count($idOpsi)) {
            throw ValidationException::withMessages(['opsi' => 'Ada pilihan kustomisasi yang tidak tersedia.']);
        }

        $boleh = OpsiKustomisasi::kelompokUntuk($jenis);
        if ($boleh !== null && $opsi->contains(fn ($o) => ! in_array($o->kelompok, $boleh, true))) {
            throw ValidationException::withMessages(['opsi' => 'Pilihan tersebut tidak berlaku untuk jenis menu ini.']);
        }

        if ($opsi->pluck('kelompok')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['opsi' => 'Pilih maksimal satu opsi untuk setiap kelompok.']);
        }

        return $opsi;
    }

    protected function snapOpsi(OpsiKustomisasi $o): array
    {
        return [
            'id' => $o->id,
            'kelompok' => $o->kelompok,
            'nama' => $o->nama,
            'tambahan_harga' => (float) $o->tambahan_harga,
            'tambahan_kalori' => (int) $o->tambahan_kalori,
        ];
    }
}
