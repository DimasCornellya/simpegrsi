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
        Schema::create('berkas', function (Blueprint $table) {
            $table->id('id_berkas');
            $table->string('no_induk');
            $table->unsignedBigInteger('id_kategori_berkas')->nullable();
            $table->string('nama_berkas')->nullable();
            $table->date('expired_at')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
            $table->foreign('id_kategori_berkas')->references('id_kategori_berkas')->on('kategori_berkas')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('berkas', function (Blueprint $table) {
            // $table->dropForeign(['no_induk']);
            $table->dropForeign(['id_kategori_berkas']);
        });
        Schema::dropIfExists('berkas');
    }
};
