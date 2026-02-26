<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('setorans', function (Blueprint $table) {
        $table->id();

        // Santri yang setor
        $table->foreignId('santri_id')->constrained('users')->onDelete('cascade');

        // Ustadz yang menilai (Boleh Null dulu, karena saat setor awal belum ada yang nilai)
        $table->foreignId('ustadz_id')->nullable()->constrained('users')->onDelete('set null');

        // Surah apa
        $table->foreignId('surah_id')->constrained('surahs');

        // Ayat berapa sampai berapa
        $table->integer('ayat_start');
        $table->integer('ayat_end');

        // File rekaman (jika ada fitur upload suara)
        $table->string('recording_file')->nullable();

        // Status Setoran: pending (baru kirim), approved (lancar), correction_needed (ulang)
        $table->enum('status', ['pending', 'approved', 'correction_needed'])->default('pending');

        // Nilai & Catatan
        $table->integer('score')->nullable(); // Misal: 80, 90, 100
        $table->text('notes')->nullable(); // Catatan ustadz: "Tajwid salah di ayat 5"

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};
