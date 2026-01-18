<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $guarded = [];

    // Relasi: Satu Kamar punya Satu Penghuni (aktif)
    public function penghuni()
    {
        return $this->hasOne(Penghuni::class);
    }
}
