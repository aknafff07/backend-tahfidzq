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
    Schema::create('daily_targets', function (Blueprint $table) {
        $table->id();
        // Punya siapa target ini?
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        // Isi targetnya apa?
        $table->string('content');

        // Sudah selesai belum?
        $table->boolean('is_completed')->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_targets');
    }
};
