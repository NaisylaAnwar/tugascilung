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
        Schema::create('pelayanan_produktif', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 4)->default('2023'); // Tahun data
            $table->string('kecamatan');
            $table->string('puskesmas');
            
            // Kolom "Penduduk Usia 15+ (Sasaran)"
            $table->integer('sasaran_laki')->default(0);
            $table->integer('sasaran_perempuan')->default(0);
            $table->integer('sasaran_total')->default(0); // sasaran_laki + sasaran_perempuan

            // Kolom "Mendapat Pelayanan Kesehatan Skrining sesuai standar"
            $table->integer('standar_laki')->default(0);
            $table->decimal('standar_laki_persen', 5, 2)->default(0.00);
            $table->integer('standar_perempuan')->default(0);
            $table->decimal('standar_perempuan_persen', 5, 2)->default(0.00);
            $table->integer('standar_total')->default(0); // standar_laki + standar_perempuan
            $table->decimal('standar_total_persen', 5, 2)->default(0.00);

            // Kolom "Berisiko"
            $table->integer('berisiko_laki')->default(0);
            $table->decimal('berisiko_laki_persen', 5, 2)->default(0.00);
            $table->integer('berisiko_perempuan')->default(0);
            $table->decimal('berisiko_perempuan_persen', 5, 2)->default(0.00);
            $table->integer('berisiko_total')->default(0); // berisiko_laki + berisiko_perempuan
            $table->decimal('berisiko_total_persen', 5, 2)->default(0.00);

            // Kolom Lock Data dan Lock Upload (Boolean)
            $table->boolean('lock_data')->default(false);
            $table->boolean('lock_upload')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelayanan_produktif');
    }
};