<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\KeranjangItem;
use App\Services\KeranjangService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KeranjangController extends Controller
{
    public function __construct(protected KeranjangService $keranjang)
    {
    }

    /** Keranjang dan checkout berada di satu halaman. */
    public function index()
    {
        return redirect()->route('checkout.index');
    }

    /** Tambah item (menu + opsi kustomisasi). Kombinasi yang sama digabung, qty bertambah. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(KeranjangItem::JENIS)],
            'id'    => ['required', 'integer', 'min:1'],
            'qty'   => ['nullable', 'integer', 'min:1', 'max:' . KeranjangService::MAKS_QTY],
            'opsi'  => ['nullable', 'array', 'max:10'],
            'opsi.*' => ['integer'],
        ]);

        [$item, $digabung] = $this->keranjang->tambah(
            $request->user(),
            $data['jenis'],
            (int) $data['id'],
            $data['opsi'] ?? [],
            (int) ($data['qty'] ?? 1),
        );

        $pesan = $digabung
            ? "{$item->nama_item}: jumlah porsi ditambah."
            : "{$item->nama_item} masuk keranjang.";

        return $this->balas($request, $pesan, $digabung, 201);
    }

    public function update(Request $request, KeranjangItem $item)
    {
        $this->pastikanMilik($request, $item);

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:' . KeranjangService::MAKS_QTY],
        ]);

        $item->update(['qty' => (int) $data['qty']]);

        return $this->balas($request, 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, KeranjangItem $item)
    {
        $this->pastikanMilik($request, $item);
        $item->delete();

        return $this->balas($request, 'Item dihapus dari keranjang.');
    }

    public function kosongkan(Request $request)
    {
        $request->user()->keranjangItems()->delete();

        return $this->balas($request, 'Keranjang dikosongkan.');
    }

    protected function pastikanMilik(Request $request, KeranjangItem $item): void
    {
        abort_unless($item->user_id === $request->user()->id, 404);
    }

    protected function balas(Request $request, string $pesan, bool $digabung = false, int $status = 200)
    {
        if (! $request->expectsJson()) {
            return redirect()->route('checkout.index')->with('success', $pesan);
        }

        $baris = $this->keranjang->barisUser($request->user());

        return new JsonResponse([
            'pesan' => $pesan,
            'digabung' => $digabung,
            'jumlah' => $baris->sum('qty'),
            'items' => $baris,
        ], $status);
    }
}
