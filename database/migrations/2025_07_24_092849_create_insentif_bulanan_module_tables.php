<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel untuk menyimpan data impor insentif bruto per periode
        Schema::create('insentif_bulanan', function (Blueprint $table) {
            $table->id();
            $table->string('no_induk');
            $table->date('periode');
            $table->integer('jumlah_insentif_bruto')->default(0);
            $table->integer('total_potongan_insentif')->default(0);
            $table->integer('jumlah_insentif_netto')->default(0);
            $table->string('status')->default('Draft'); // Status: Draft, Final
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('no_induk')->references('no_induk')->on('pegawai')->onDelete('cascade');
        });


        // Tabel RIWAYAT / SNAPSHOT Potongan Insentif
        Schema::create('riwayat_potongan_insentif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insentif_bulanan_id')->constrained('insentif_bulanan')->onDelete('cascade');
            $table->string('nama_potongan');
            $table->integer('jumlah_potongan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_potongan_insentif', function (Blueprint $table) {
            $table->dropForeign(['insentif_bulanan_id']);
        });
        Schema::dropIfExists('riwayat_potongan_insentif');

        Schema::table('insentif_bulanan', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('insentif_bulanan');
    }
};