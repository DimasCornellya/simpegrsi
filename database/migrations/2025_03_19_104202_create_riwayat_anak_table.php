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
        Schema::create('riwayat_anak', function (Blueprint $table) {
            $table->id('id_riwayat_anak');
            $table->string('no_induk')->nullable();
            $table->string('nama_anak')->nullable();
            $table->enum('jk_anak', ['L', 'P'])->nullable();
            $table->string('kab_lahir')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->enum('status', ['Anak Kandung', 'Anak Angkat'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_anak', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('riwayat_anak');
    }
};
