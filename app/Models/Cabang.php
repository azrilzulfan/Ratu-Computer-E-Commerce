<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $primaryKey = 'cabang_id';
    public $incrementing = false;
    public $timestamps = true;
    protected $keyType = 'string';
    protected $table = 'cabang';
    protected $fillable = [
        'cabang_id',
        'nama_cabang',
        'alamat',
        'telepon',
    ];
}
