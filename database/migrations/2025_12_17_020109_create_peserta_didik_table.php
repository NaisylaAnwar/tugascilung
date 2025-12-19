<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_didik', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 4)->default('2023'); 
            $table->string('kecamatan');
            $table->string('puskesmas');
            
            // Kolom "Kelas 1 SD/MI"
            $table->integer('sdmi_kelas1_jml_peserta')->default(0);
            $table->integer('sdmi_kelas1_mendapat_pelayanan')->default(0);
            $table->decimal('sdmi_kelas1_persen', 5, 2)->default(0.00);

            // Kolom "Kelas 7 SMP/MTs"
            $table->integer('smpmts_kelas7_jml_peserta')->default(0);
            $table->integer('smpmts_kelas7_mendapat_pelayanan')->default(0);
            $table->decimal('smpmts_kelas7_persen', 5, 2)->default(0.00);

            // Kolom "Kelas 10 SMA/MA"
            $table->integer('smama_kelas10_jml_peserta')->default(0);
            $table->integer('smama_kelas10_mendapat_pelayanan')->default(0);
            $table->decimal('smama_kelas10_persen', 5, 2)->default(0.00);

            // Kolom Lock Data dan Lock Upload
            $table->boolean('lock_data')->default(false);
            $table->boolean('lock_upload')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_didik');
    }
};