<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenaga_medis', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja');
            
            // 1. Dr. Spesialis
            $table->integer('dr_spesialis_l')->default(0);
            $table->integer('dr_spesialis_p')->default(0);
            
            // 2. Dokter (Umum)
            $table->integer('dokter_l')->default(0);
            $table->integer('dokter_p')->default(0);
            
            // 3. Dokter Gigi Spesialis
            $table->integer('drg_spesialis_l')->default(0);
            $table->integer('drg_spesialis_p')->default(0);
            
            // 4. Dokter Gigi (Umum)
            $table->integer('dokter_gigi_l')->default(0);
            $table->integer('dokter_gigi_p')->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenaga_medis');
    }
};