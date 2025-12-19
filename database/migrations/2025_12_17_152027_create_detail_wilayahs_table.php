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
    Schema::create('detail_wilayah', function (Blueprint $table) {
        $table->id();
        $table->string('unit_kerja');
        $table->integer('luas_wilayah')->default(0);
        $table->integer('desa')->default(0);
        $table->integer('kelurahan')->default(0);
        $table->integer('jumlah_penduduk')->default(0);
        $table->integer('jumlah_rumah_tangga')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_wilayahs');
    }
};
