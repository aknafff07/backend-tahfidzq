<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Surah;
use App\Models\Ayat;

class QuranImportSeeder extends Seeder
{
    public function run()
    {
        // 1. Bersihkan Tabel Dulu
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Ayat::truncate();
        Surah::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $path = database_path('json/quran.json');

        // 2. Cek File
        if (!File::exists($path)) {
            $this->command->error("File tidak ditemukan di: $path");
            return;
        }

        $this->command->info('Membaca file JSON...');
        $jsonContent = File::get($path);
        $jsonData = json_decode($jsonContent, true);

        // 3. Validasi Struktur JSON (Ini perbaikan utamanya)
        // Kita ambil array yang ada di dalam key "data"
        if (!isset($jsonData['data'])) {
            $this->command->error("Format JSON salah! Tidak ditemukan key 'data'.");
            return;
        }

        $listSurah = $jsonData['data']; // <-- Masuk ke dalam key 'data'

        $this->command->info('Mulai Import Data ke Database...');

        DB::beginTransaction();

        try {
            foreach ($listSurah as $s) {
                // A. Simpan Surah
                $surah = Surah::create([
                    'id' => $s['number'],
                    'name_latin' => $s['name']['transliteration']['id'], // Ambil nama latin Indo
                    'total_ayat' => $s['numberOfVerses'],
                    'juz_number' => 0, // Default 0 dulu
                ]);

                $this->command->info("Input Surah: " . $surah->name_latin);

                // B. Simpan Ayat
                foreach ($s['verses'] as $v) {
                    Ayat::create([
                        'surah_id' => $surah->id,
                        'nomor_ayat' => $v['number']['inSurah'],
                        'text_arab' => $v['text']['arab'],
                        // Ambil transliterasi 'en' (karena di JSON Anda tidak ada 'id' untuk transliterasi ayat)
                        'text_latin' => $v['text']['transliteration']['en'] ?? '',
                        // Ambil terjemahan 'id'
                        'text_indo' => $v['translation']['id'] ?? '',
                    ]);
                }
            }

            DB::commit();
            $this->command->info('ALHAMDULILLAH! Berhasil Import Data Offline (Sesuai JSON Anda).');

        } catch (\Exception $e) {
            DB::rollback();
            $this->command->error('Gagal: ' . $e->getMessage());
            $this->command->error('Baris: ' . $e->getLine());
        }
    }
}
