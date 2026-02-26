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
    Schema::create('surahs', function (Blueprint $table) {
        $table->id(); // ID Surah (1, 2, 3...)
        $table->string('name_latin'); // Nama latin, misal: Al-Fatihah
        $table->integer('total_ayat'); // Jumlah ayat
        $table->integer('juz_number'); // Juz ke berapa (dominan)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surahs');
    }
};
