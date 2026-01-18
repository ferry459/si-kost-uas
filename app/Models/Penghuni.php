<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $guarded = [];

    // Relasi: Penghuni menempati satu Kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    // Relasi: Satu Penghuni punya banyak riwayat Pembayaran
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
}
