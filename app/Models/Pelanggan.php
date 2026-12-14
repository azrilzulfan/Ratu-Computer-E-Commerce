<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'pelanggan_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['pelanggan_id', 'user_id', 'email', 'no_telepon'];

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
