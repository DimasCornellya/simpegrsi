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
        // 1. Tabel master (dibuat pertama)
        Schema::create('jenis_honor', function (Blueprint $table) {
            $table->id('id_jenis_honor');
            $table->string('nama_jenis_honor');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('jenis_potongan_honor', function (Blueprint $table) {
            $table->id('id_jenis_potongan_honor');
            $table->string('nama_jenis_potongan_honor');
            $table->bigInteger('default_jumlah')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Tabel untuk data mentah & tabel penghubung
        Schema::create('honor_bulanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_jenis_honor')->constrained('jenis_honor', 'id_jenis_honor');
            $table->string('no_induk');
            $table->date('periode');
            $table->bigInteger('jumlah_honor_bruto')->default(0);
            $table->string('status')->default('Draft'); // Hanya status, tanpa kolom kalkulasi
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });

        Schema::create('potongan_honor_pegawai', function (Blueprint $table) {
            $table->id('id_potongan_honor');
            $table->foreignId('id_jenis_potongan_honor')->constrained('jenis_potongan_honor', 'id_jenis_potongan_honor');
            $table->string('no_induk');
            $table->bigInteger('jumlah_potongan_honor')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });

        // 3. Tabel induk untuk transaksi final (dibuat sebelum tabel riwayat)
        Schema::create('slip_honor', function (Blueprint $table) {
            $table->id('id_slip_honor');
            $table->string('no_induk');
            $table->date('periode');
            $table->bigInteger('total_honor_bruto');
            $table->bigInteger('total_potongan_honor');
            $table->bigInteger('total_honor_netto');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });

        // 4. Tabel detail dan riwayat (dibuat terakhir)
        Schema::create('detail_slip_honor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_slip_honor')->constrained('slip_honor', 'id_slip_honor')->onDelete('cascade');
            $table->string('nama_jenis_honor');
            $table->bigInteger('jumlah_bruto');
            $table->timestamps();
        });
        
        Schema::create('riwayat_potongan_honor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_slip_honor')->constrained('slip_honor', 'id_slip_honor')->onDelete('cascade');
            $table->string('nama_potongan');
            $table->bigInteger('jumlah_potongan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_potongan_honor');
        Schema::dropIfExists('detail_slip_honor');
        Schema::dropIfExists('slip_honor');
        Schema::dropIfExists('potongan_honor_pegawai');
        Schema::dropIfExists('jenis_potongan_honor');
        Schema::dropIfExists('honor_bulanan');
        Schema::dropIfExists('jenis_honor');
    }
};