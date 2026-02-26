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
    Schema::create('tanggapan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('laporan_id')->constrained('laporan')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // petugas yang menanggapi
        $table->text('isi_tanggapan');
        $table->timestamps();

        // Indexing
        $table->index('laporan_id');
        $table->index('user_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanggapans');
    }
};
