<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    // Mengizinkan semua kolom diisi secara massal
    protected $guarded = [];

    // Relasi: Satu Tempat (Place) memiliki banyak Ulasan (Reviews)
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}