<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('thr_tahunan', function (Blueprint $table) {
            $table->id();
            $table->string('no_induk');
            $table->year('periode_tahun');
            $table->bigInteger('jumlah_thr');
            $table->string('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('thr_tahunan');
    }
};