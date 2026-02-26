<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surah extends Model
{
    use HasFactory;

    // Pastikan guarded/fillable aman
    protected $guarded = ['id'];

    // RELASI: Satu Surah punya banyak Ayat
    public function ayats()
    {
        return $this->hasMany(Ayat::class);
    }
}
