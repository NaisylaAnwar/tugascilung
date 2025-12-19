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
    Schema::create('pelayanan_hipertensi', function (Blueprint $table) {
        $table->id();
        $table->string('kecamatan');
        $table->string('puskesmas');
        $table->string('tahun')->default('2023');
        
        // Data Penderita (Sasaran)
        $table->integer('penderita_laki')->default(0);
        $table->integer('penderita_perempuan')->default(0);
        $table->integer('total_penderita')->default(0);
        
        // Data yang Mendapat Pelayanan Kesehatan
        $table->integer('skrining_laki')->default(0);
        $table->integer('skrining_perempuan')->default(0);
        $table->integer('skrining_total')->default(0);
        
        // Kolom Aksi & Status
        $table->boolean('lock_data')->default(false);
        $table->boolean('lock_upload')->default(false);
        $table->string('file_download')->nullable();
        
        $table->timestamps();
    });
}
};
