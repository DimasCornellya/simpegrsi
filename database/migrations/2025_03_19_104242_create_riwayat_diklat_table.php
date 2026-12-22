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
        Schema::create('riwayat_diklat', function (Blueprint $table) {
            $table->id('id_diklat');
            $table->string('no_induk')->nullable();
            $table->string('nama_diklat')->nullable();
            $table->string('penyelenggara')->nullable();
            $table->year('tahun_diklat')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_diklat', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('riwayat_diklat');
    }
};
