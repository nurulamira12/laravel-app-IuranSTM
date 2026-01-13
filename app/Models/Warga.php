<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $table = 'tb_warga';
    protected $primaryKey = 'warga_id';

    protected $guarded = [];

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'warga_id', 'warga_id');
    }
}