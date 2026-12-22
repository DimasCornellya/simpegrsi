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
        Schema::create('pemetaan_penilai', function (Blueprint $table) {
            $table->id();

            $table->string('penilai_no_induk');
            $table->foreign('penilai_no_induk')
                  ->references('no_induk')
                  ->on('pegawai')
                  ->onDelete('cascade');

            $table->string('pegawai_no_induk');
            $table->foreign('pegawai_no_induk')
                  ->references('no_induk')
                  ->on('pegawai')
                  ->onDelete('cascade');
                  
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemetaan_penilai');
    }
};
