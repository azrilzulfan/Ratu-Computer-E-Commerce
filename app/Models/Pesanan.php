<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'pesanan_id';
    public $incrementing = false;
    protected $keyType = 'string';

    // created_at & updated_at ada di tabel => pakai timestamps
    public $timestamps = true;

    protected $fillable = [
        'pesanan_id',
        'pelanggan_id',
        'status_pesanan',
        'total_harga',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'pelanggan_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function itemPesanan()
    {
        return $this->hasMany(ItemPesanan::class, 'pesanan_id', 'pesanan_id');
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'pesanan_id', 'pesanan_id');
    }
}
