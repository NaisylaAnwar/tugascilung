<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenaga_biomedikas', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja'); // Untuk nama Puskesmas/RS (Contoh: Sangatta Selatan)
            
            // Ahli Teknologi Lab Medik
            $table->integer('lab_medik_l')->default(0);
            $table->integer('lab_medik_p')->default(0);
            
            // Teknik Biomedika Lainnya
            $table->integer('biomedika_l')->default(0);
            $table->integer('biomedika_p')->default(0);
            
            // Keterapian Fisik
            $table->integer('terapi_fisik_l')->default(0);
            $table->integer('terapi_fisik_p')->default(0);
            
            // Keteknisan Medik
            $table->integer('teknis_medik_l')->default(0);
            $table->integer('teknis_medik_p')->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenaga_biomedikas');
    }
};