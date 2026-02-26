<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Halaqoh extends Model
{
    use HasFactory;

    // IZINKAN PENGISIAN DATA (Solusi Error Mass Assignment)
    // Artinya: Semua kolom boleh diisi, KECUALI kolom 'id'
    protected $guarded = ['id'];

    // RELASI: Satu Halaqoh dimiliki oleh satu Ustadz
    public function ustadz()
    {
        return $this->belongsTo(User::class, 'ustadz_id');
    }

    // RELASI: Satu Halaqoh punya banyak Santri (via profil santri)
    public function santris()
    {
        return $this->hasMany(SantriProfile::class);
    }
}
