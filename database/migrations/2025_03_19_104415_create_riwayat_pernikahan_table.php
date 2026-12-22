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
        Schema::create('riwayat_pernikahan', function (Blueprint $table) {
            $table->id('id_riwayat_pernikahan');
            $table->string('no_induk')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->string('kab_lahir')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->date('tgl_menikah')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_pernikahan', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('riwayat_pernikahan');
    }
};
