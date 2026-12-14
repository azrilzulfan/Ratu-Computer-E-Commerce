<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemKeranjang extends Model
{
    protected $table = 'item_keranjang';
    protected $primaryKey = 'item_keranjang_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'item_keranjang_id',
        'keranjang_id',
        'produk_id',
        'jumlah',
        'total_harga'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }
}
