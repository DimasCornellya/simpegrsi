<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->char('province', 2)->nullable()->after('status_pernikahan');
            $table->char('regency', 4)->nullable()->after('province');
            $table->char('district', 6)->nullable()->after('regency');
            $table->char('village', 10)->nullable()->after('district');

            // $table->foreign('province')->references('id')->on('reg_provinces')->onDelete('set null');
            // $table->foreign('regency')->references('id')->on('reg_regencies')->onDelete('set null');
            // $table->foreign('district')->references('id')->on('reg_districts')->onDelete('set null');
            // $table->foreign('village')->references('id')->on('reg_villages')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('pegawai', function (Blueprint $table) {
            // $table->dropForeign(['province']);
            // $table->dropForeign(['regency']);
            // $table->dropForeign(['district']);
            // $table->dropForeign(['village']);

            $table->dropColumn(['province', 'regency', 'district', 'village']);
        });
    }
};
