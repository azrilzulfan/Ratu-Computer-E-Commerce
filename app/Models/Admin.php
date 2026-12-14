<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'admin_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['admin_id', 'user_id'];

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
