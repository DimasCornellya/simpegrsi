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
        Schema::create('sk_kenaikan', function (Blueprint $table) {
            $table->id('id_sk_kenaikan');
            $table->string('no_induk');
            $table->string('nama_berkas')->nullable();
            $table->date('tgl_kenaikan_berikutnya')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sk_kenaikan', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('sk_kenaikan');
    }
};
