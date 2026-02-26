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
    Schema::create('laporan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kategori_laporan_id')->constrained('kategori_laporan')->onDelete('restrict');
        $table->foreignId('pelapor_id')->constrained('pelapor')->onDelete('cascade');
        $table->string('judul', 150);
        $table->text('isi_laporan');
        $table->string('lokasi')->nullable();
        $table->string('foto')->nullable();           // simpan path foto bukti
        $table->enum('status', ['Diajukan', 'Diproses', 'Selesai', 'Ditolak'])
              ->default('Diajukan');
        $table->timestamps();

        // Indexing untuk pencarian cepat
        $table->index('status');
        $table->index('kategori_laporan_id');
        $table->index('pelapor_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
