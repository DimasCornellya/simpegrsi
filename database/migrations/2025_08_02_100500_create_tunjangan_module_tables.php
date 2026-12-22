<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Tabel Master Jenis Tunjangan
        Schema::create('tunjangan', function (Blueprint $table) {
            $table->id('id_tunjangan');
            $table->string('nama_tunjangan');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Tabel Tunjangan yang Diterapkan per Pegawai
        Schema::create('tunjangan_pegawai', function (Blueprint $table) {
            $table->id('id_tunjangan_pegawai');
            $table->foreignId('id_tunjangan')->constrained('tunjangan', 'id_tunjangan')->onDelete('cascade');
            $table->string('no_induk');
            $table->bigInteger('nominal_tunjangan')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });

        // 3. Tabel RIWAYAT / SNAPSHOT Tunjangan per Slip Gaji
        Schema::create('riwayat_tunjangan_gaji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_gaji_bulanan')->constrained('gaji_bulanan', 'id_gaji_bulanan')->onDelete('cascade');
            $table->string('nama_tunjangan');
            $table->bigInteger('jumlah_tunjangan');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('riwayat_tunjangan_gaji');
        Schema::dropIfExists('tunjangan_pegawai');
        Schema::dropIfExists('master_tunjangan');
    }
};