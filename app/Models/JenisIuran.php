<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisIuran extends Model
{
    protected $table = 'tb_jenis_iuran';
    protected $primaryKey = 'jenis_iuran_id';

    protected $guarded = [];

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'jenis_iuran_id', 'jenis_iuran_id');
    }
}