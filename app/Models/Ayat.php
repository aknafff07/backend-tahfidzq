<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ayat extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Izinkan semua kolom diisi

    // RELASI: Ayat milik satu Surah
    public function surah()
    {
        return $this->belongsTo(Surah::class);
    }
}
