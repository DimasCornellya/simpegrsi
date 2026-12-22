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
        Schema::create('gaji_pokok', function (Blueprint $table) {
            $table->id('id_gaji_pokok');
            $table->string('no_induk');
            $table->integer('gaji_pokok');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gaji_pokok', function (Blueprint $table) {
            $table->dropForeign(['no_induk']);
        });
        Schema::dropIfExists('gaji_pokok');
    }
};
