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
    Schema::create('halaqohs', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Halaqoh, misal: "Halaqoh Umar bin Khattab"

        // Relasi ke tabel users (khusus ustadz)
        // constrained('users') artinya nyambung ke id di tabel users
        // onDelete('cascade') artinya jika ustadz dihapus, halaqohnya ikut terhapus (opsional)
        $table->foreignId('ustadz_id')->constrained('users')->onDelete('cascade');

        $table->string('schedule')->nullable(); // Jadwal, misal: "Senin, Kamis"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halaqohs');
    }
};
