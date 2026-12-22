<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('pph21_bulanan', function (Blueprint $table) {
            $table->id();
            $table->string('no_induk');
            $table->date('periode');
            $table->bigInteger('jumlah_pph21');
            $table->timestamps();
            // $table->unique(['no_induk', 'periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('pph21_bulanan');
    }
};
