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
    Schema::create('ayats', function (Blueprint $table) {
        $table->id();
        $table->foreignId('surah_id')->constrained('surahs')->onDelete('cascade');
        $table->integer('nomor_ayat'); // Ayat ke-1, 2, dst
        $table->text('text_arab');     // Teks Arab
        $table->text('text_latin')->nullable(); // Bacaan Latin
        $table->text('text_indo')->nullable();  // Terjemahan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ayats');
    }
};
