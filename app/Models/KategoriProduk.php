<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriProduk extends Model
{
    protected $primaryKey = 'kategori_id';
    public $incrementing = false;
    public $timestamps = true;
    protected $keyType = 'string';
    protected $table = 'kategori_produk';
    protected $fillable = [
        'kategori_id',
        'nama_kategori',
        'deskripsi',
        'slug',
    ];
}
