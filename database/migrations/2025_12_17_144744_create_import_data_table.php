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
    Schema::create('import_data_temp', function (Blueprint $table) {
        $table->id();
        $table->string('tahun');
        $table->string('program');
        $table->string('nama_file');
        $table->json('isi_data')->nullable(); // Untuk simpan preview data
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_data');
    }
};
