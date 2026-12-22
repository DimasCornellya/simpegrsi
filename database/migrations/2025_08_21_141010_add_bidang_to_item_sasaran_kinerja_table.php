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
        Schema::table('item_sasaran_kinerja', function (Blueprint $table) {
            $table->string('id_bidang')->nullable()->after('master_sasaran_kinerja_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_sasaran_kinerja', function (Blueprint $table) {
            $table->dropColumn('id_bidang');
        });
    }
};
