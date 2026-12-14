<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $primaryKey = 'produk_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'produk';
    protected $fillable = [
        'produk_id',
        'nama_produk',
        'admin_id',
        'kategori_id',
        'cabang_id',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'slug',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id', 'kategori_id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id', 'cabang_id');
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'produk_id', 'produk_id');
    }
}
