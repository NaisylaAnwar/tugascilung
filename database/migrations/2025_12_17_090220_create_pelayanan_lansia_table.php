<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelayanan_lansia', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 4)->default('2023'); 
            $table->string('kecamatan');
            $table->string('puskesmas');
            
            // Sasaran (Penduduk Usia 60+ tahun)
            $table->integer('sasaran_laki')->default(0);
            $table->integer('sasaran_perempuan')->default(0);
            $table->integer('sasaran_total')->default(0);

            // Mendapat Pelayanan Kesehatan Skrining sesuai standar
            $table->integer('layanan_laki')->default(0);
            $table->decimal('layanan_laki_persen', 5, 2)->default(0.00);
            $table->integer('layanan_perempuan')->default(0);
            $table->decimal('layanan_perempuan_persen', 5, 2)->default(0.00);
            $table->integer('layanan_total')->default(0);
            $table->decimal('layanan_total_persen', 5, 2)->default(0.00);

            // Kolom Lock Data, Lock Upload
            $table->boolean('lock_data')->default(false);
            $table->boolean('lock_upload')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelayanan_lansia');
    }
};