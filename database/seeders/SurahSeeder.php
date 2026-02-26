<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http; // Library untuk request ke internet
use App\Models\Surah;
use Illuminate\Support\Facades\DB;

class SurahSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kosongkan tabel (biar tidak duplikat saat dijalankan ulang)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Surah::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('Sedang mendownload data 114 Surah dari EQuran.id...');

        try {
            // 2. Ambil Data dari API Publik
            $response = Http::get('https://equran.id/api/v2/surat');

            if ($response->successful()) {
                $data = $response->json()['data'];

                // 3. Looping dan Masukkan ke Database
                foreach ($data as $item) {
                    Surah::create([
                        'id' => $item['nomor'], // 1, 2, ... 114
                        'name_latin' => $item['namaLatin'], // Al-Fatihah
                        'total_ayat' => $item['jumlahAyat'],
                        // API ini tidak menyediakan info Juz dominan, kita set default 0 atau 30
                        // Nanti bisa diupdate manual jika perlu fitur filter per Juz
                        'juz_number' => 30,
                    ]);
                }
                $this->command->info('Berhasil! 114 Surah telah dimasukkan ke database.');
            } else {
                $this->command->error('Gagal mengambil data dari API.');
            }

        } catch (\Exception $e) {
            $this->command->error('Terjadi Error: Pastikan koneksi internet lancar.');
            $this->command->error($e->getMessage());
        }
    }
}
