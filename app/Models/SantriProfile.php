<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- PENTING: Baris ini yang tadi kurang
use Illuminate\Database\Eloquent\Model;

class SantriProfile extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function halaqoh()
    {
        return $this->belongsTo(Halaqoh::class);
    }
}
