<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tanggapans', function (Blueprint $table) {
            $table->id();
            $table->text('isi_tanggapan');

            // Foreign keys
            $table->unsignedBigInteger('laporan_id');
            $table->unsignedBigInteger('user_id');

            $table->timestamps();

            // Indexing
            $table->index(['laporan_id', 'user_id']);
            $table->index('created_at');

            // Foreign key constraints
            $table->foreign('laporan_id')
                ->references('id')
                ->on('laporans')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tanggapans');
    }
};
