<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('laporan', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kategori_id')
              ->constrained('kategori_laporan')
              ->onDelete('cascade');

        $table->foreignId('pelapor_id')
              ->constrained('pelapor')
              ->onDelete('cascade');

        $table->string('judul',150);
        $table->text('isi_laporan');
        $table->string('foto')->nullable();

        $table->enum('status',[
            'Diajukan',
            'Diproses',
            'Selesai',
            'Ditolak'
        ])->default('Diajukan');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
