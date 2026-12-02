<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Pesanan */
class PesananResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'kode_pesanan'      => $this->kode_pesanan,
            'status_pesanan'    => $this->status_pesanan,
            'status_pembayaran' => $this->status_pembayaran,
            'tanggal_mulai'     => $this->tanggal_mulai,
            'durasi_hari'       => $this->durasi_hari,
            'total_harga'       => $this->total_harga,
            'paket'             => new PaketResource($this->whenLoaded('paket')),
        ];
    }
}
