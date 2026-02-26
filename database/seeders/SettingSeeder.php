<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'key' => 'kode_ustadz',
            'value' => 'GURU2026', // Kode Default Awal
        ]);
    }
}
