<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pelapors', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('no_telepon', 20)->nullable();
            $table->text('alamat');
            $table->string('nik', 16)->unique();
            $table->timestamps();

            // Indexing
            $table->index('nama');
            $table->index('nik');
            $table->index('email');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelapors');
    }
};
