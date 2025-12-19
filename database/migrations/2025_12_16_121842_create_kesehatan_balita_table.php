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
        Schema::create('kesehatan_balita', function (Blueprint $table) {
            $table->id();

            // Kolom Lokasi
            $table->string('kecamatan_nama', 100);
            $table->string('puskesmas_nama', 100);

            // Kolom Sasaran
            $table->integer('sasaran_balita_0_59')->default(0)->comment('Usia 0-59 bulan');
            $table->integer('sasaran_anak_12_59')->default(0)->comment('Usia 12-59 bulan');

            // Kolom Indikator Pelayanan (Jumlah)
            $table->integer('balita_buku_kia_jumlah')->default(0);
            $table->integer('balita_dipantau_tumbang_jumlah')->default(0);
            $table->integer('balita_dilayani_sdidtk_jumlah')->default(0);
            $table->integer('balita_dilayani_mtbs_jumlah')->default(0);

            // Kolom Toggle Checkbox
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
        Schema::dropIfExists('kesehatan_balita');
    }
};