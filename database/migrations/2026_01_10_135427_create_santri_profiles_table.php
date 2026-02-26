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
    Schema::create('santri_profiles', function (Blueprint $table) {
        $table->id();

        // Relasi ke User (Akun login)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // Relasi ke Halaqoh (Kelompok)
        // Kita buat nullable, karena mungkin santri baru daftar belum masuk kelompok
        $table->foreignId('halaqoh_id')->nullable()->constrained('halaqohs')->onDelete('set null');

        $table->string('nis')->unique()->nullable(); // Nomor Induk
        $table->string('guardian_name'); // Nama Wali/Ortu
        $table->string('guardian_phone'); // No WA Wali
        $table->date('birth_date')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santri_profiles');
    }
};
