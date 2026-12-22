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
        Schema::create('penilaian_kinerja', function (Blueprint $table) {
            $table->id();
            $table->string('periode');
            $table->date('tanggal_penilaian');

            // --- Pihak yang Terlibat ---
            $table->string('pegawai_no_induk'); // Yang dinilai
            $table->foreign('pegawai_no_induk')->references('no_induk')->on('pegawai');

            $table->string('penilai_no_induk'); // Yang menilai
            $table->foreign('penilai_no_induk')->references('no_induk')->on('pegawai');

            $table->string('mengetahui_no_induk')->nullable(); // Yang mengetahui (untuk export)
            $table->foreign('mengetahui_no_induk')->references('no_induk')->on('pegawai');

            // --- Alur Kerja & Sanggahan ---
            $table->string('status')->default('Draft'); // cth: Draft, Menunggu Sanggahan, Selesai
            $table->text('catatan_sanggahan')->nullable(); // Diisi oleh pegawai yang dinilai

            // --- Hasil Akhir ---
            $table->decimal('total_skor_akhir', 5, 2)->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_kinerja');
    }
};
