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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->string('no_induk')->primary();
            $table->string('nik')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->enum('jk', ['L', 'P'])->nullable();
            $table->string('kab_lahir')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->unsignedBigInteger('agama')->nullable();
            $table->enum('status_pernikahan', ['M', 'BM', 'JD'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('npwp')->nullable();
            $table->string('pend_terakhir')->nullable();
            $table->unsignedBigInteger('id_jabatan')->nullable();
            $table->string('pasfoto')->nullable();
            $table->date('tmt')->nullable();
            $table->unsignedBigInteger('status_pegawai')->nullable();
            $table->unsignedBigInteger('id_ruangan')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropForeign(['agama']);
            $table->dropForeign(['id_jabatan']);
            $table->dropForeign(['status_pegawai']);
            $table->dropForeign(['id_ruangan']);
        });
        Schema::dropIfExists('karyawan');
    }
};
