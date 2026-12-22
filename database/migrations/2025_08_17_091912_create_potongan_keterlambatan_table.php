<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('potongan_keterlambatan', function (Blueprint $table) {
            $table->id();
            $table->string('no_induk');
            $table->date('periode');
            $table->bigInteger('nominal_potongan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('potongan_keterlambatan');
    }
};
