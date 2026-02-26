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
    Schema::create('pelapor', function (Blueprint $table) {
        $table->id();
        $table->string('nik',20)->unique();
        $table->string('nama',100);
        $table->string('email',100)->unique();
        $table->string('no_telp',15);
        $table->text('alamat');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelapor');
    }
};
