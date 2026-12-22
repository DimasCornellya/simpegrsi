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
        Schema::create('item_sasaran_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_sasaran_kinerja_id')->constrained('master_sasaran_kinerja')->onDelete('cascade');
            $table->string('nama_item');
            $table->unsignedInteger('target')->default(100);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_sasaran_kinerja');
    }
};
