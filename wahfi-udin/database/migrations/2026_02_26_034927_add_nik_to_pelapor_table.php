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
    Schema::table('pelapor', function (Blueprint $table) {
        $table->string('nik', 16)->unique()->nullable()->after('no_telepon');
        // unique supaya NIK tidak boleh duplikat, nullable kalau tidak wajib
    });
}

public function down(): void
{
    Schema::table('pelapor', function (Blueprint $table) {
        $table->dropColumn('nik');
    });
}
};
