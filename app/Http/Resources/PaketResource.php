<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\PaketDiet */
class PaketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'nama'           => $this->nama,
            'deskripsi'      => $this->deskripsi,
            'harga_per_hari' => $this->harga_per_hari,
            'kalori'         => $this->kalori,
            'durasi_default' => $this->durasi_default,
            'gambar'         => $this->gambar_url,
            'kategori'       => new KategoriResource($this->whenLoaded('kategori')),
            'menus'          => $this->whenLoaded('menus', fn () => $this->menus->map(fn ($m) => [
                'id' => $m->id, 'nama' => $m->nama, 'kalori' => $m->kalori,
            ])),
        ];
    }
}
