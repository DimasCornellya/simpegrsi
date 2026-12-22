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
        Schema::create('potongan_pegawai', function (Blueprint $table) {
            $table->id('id_potongan_pegawai');
            $table->string('no_induk');
            $table->unsignedBigInteger('id_potongan');
            $table->integer('jumlah');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
            $table->foreign('id_potongan')->references('id_potongan')->on('potongan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('potongan_pegawai', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
            $table->dropForeign(['id_potongan']);
        });
        Schema::dropIfExists('potongan_pegawai');
    }
};
