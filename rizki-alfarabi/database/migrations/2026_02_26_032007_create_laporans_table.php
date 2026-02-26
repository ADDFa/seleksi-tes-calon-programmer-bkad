<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->string('judul_laporan', 200);
            $table->text('isi_laporan');
            $table->date('tanggal_kejadian');
            $table->string('lokasi_kejadian', 255);
            $table->enum('status', ['Diajukan', 'Diproses', 'Selesai', 'Ditolak'])->default('Diajukan');

            // Foreign keys - pastikan menggunakan unsignedBigInteger
            $table->unsignedBigInteger('kategori_id');
            $table->unsignedBigInteger('pelapor_id');

            $table->timestamps();

            // Indexing
            $table->index('status');
            $table->index('tanggal_kejadian');
            $table->index(['kategori_id', 'status']);

            // Foreign key constraints
            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategori_laporans')
                ->onDelete('cascade');

            $table->foreign('pelapor_id')
                ->references('id')
                ->on('pelapors')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporans');
    }
};
