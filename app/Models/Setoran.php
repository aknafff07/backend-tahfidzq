<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- Pastikan ini ada

class Setoran extends Model
{
    use HasFactory;

    // Agar kolom ini bisa diisi data (Mass Assignment)
    protected $guarded = ['id'];

    // Relasi: Setoran milik siapa?
    public function santri()
    {
        return $this->belongsTo(User::class, 'santri_id');
    }

    // Relasi: Surah apa yang disetor?
    public function surah()
    {
        return $this->belongsTo(Surah::class);
    }


    protected $appends = ['audio_url'];

    public function getAudioUrlAttribute()
    {
        if ($this->recording_file) {
            // Ini akan menggunakan APP_URL dari .env
            return asset('storage/' . $this->recording_file);
        }
        return null;
    }
}
