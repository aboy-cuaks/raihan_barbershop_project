<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_gambar', function (Blueprint $table) {
            $table->increments('gambar_id');
            $table->unsignedInteger('layanan_id');
            $table->string('path');
            $table->timestamps();

            // Layanan dihapus -> baris gambarnya ikut terhapus
            $table->foreign('layanan_id')
                ->references('layanan_id')
                ->on('layanan')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_gambar');
    }
};
