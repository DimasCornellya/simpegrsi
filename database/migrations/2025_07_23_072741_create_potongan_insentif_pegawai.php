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
        Schema::create('potongan_insentif_pegawai', function (Blueprint $table) {
            $table->id('id_potongan_insentif_pegawai');
            $table->unsignedBigInteger('id_potongan_insentif');
            $table->string('no_induk');
            $table->integer('jumlah_potongan_insentif')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_potongan_insentif')
                ->references('id_potongan_insentif')
                ->on('potongan_insentif')
                ->onDelete('cascade');
            $table->foreign('no_induk')
                ->references('no_induk')
                ->on('pegawai')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('potongan_insentif_pegawai', function (Blueprint $table) {
            $table->dropForeign(['id_potongan_insentif']);
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('potongan_insentif_pegawai');
    }
};
