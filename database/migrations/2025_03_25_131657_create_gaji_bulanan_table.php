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
        Schema::create('gaji_bulanan', function (Blueprint $table) {
            $table->id('id_gaji_bulanan');
            $table->string('no_induk');
            $table->date('periode');
            $table->integer('gaji_pokok');
            $table->integer('total_potongan')->default(0);
            $table->integer('sisa_gaji')->default(0);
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
        Schema::table('gaji_bulanan', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('gaji_bulanan');
    }
};
