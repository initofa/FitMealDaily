<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeranjangItem extends Model
{
    public const PAKET = 'paket';
    public const MAKANAN = 'makanan';
    public const MINUMAN = 'minuman';
    public const JENIS = [self::PAKET, self::MAKANAN, self::MINUMAN];

    protected $table = 'keranjang_items';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'kalori_satuan' => 'integer',
            'opsi_terpilih' => 'array',
        ];
    }

    public function user()  { return $this->belongsTo(User::class); }
    public function paket() { return $this->belongsTo(PaketDiet::class, 'paket_diet_id'); }
    public function menu()  { return $this->belongsTo(Menu::class, 'menu_id'); }
}
