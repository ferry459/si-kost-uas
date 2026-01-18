<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $guarded = [];

    // Relasi: Pembayaran milik satu Penghuni
    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
}
