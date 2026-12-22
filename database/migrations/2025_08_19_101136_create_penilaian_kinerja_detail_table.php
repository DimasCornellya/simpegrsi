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
        Schema::create('penilaian_kinerja_detail', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel utama
            $table->foreignId('penilaian_kinerja_id')->constrained('penilaian_kinerja')->onDelete('cascade');
            
            // Relasi ke item master
            $table->foreignId('item_sasaran_kinerja_id')->constrained('item_sasaran_kinerja');
            
            // Nilai yang diinput
            $table->unsignedInteger('capaian'); // Kolom "e"
            $table->decimal('skor_akhir', 5, 2); // Kolom "f" (hasil kalkulasi)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_kinerja_detail');
    }
};
