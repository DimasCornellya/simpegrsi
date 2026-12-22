<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_gaji_potongan', function (Blueprint $table) {
            $table->id('id_detail_potongan');
            $table->foreignId('id_gaji_bulanan')->constrained('gaji_bulanan', 'id_gaji_bulanan')->onDelete('cascade');
            $table->string('nama_potongan');
            $table->integer('jumlah_potongan');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_gaji_potongan');
    }
};