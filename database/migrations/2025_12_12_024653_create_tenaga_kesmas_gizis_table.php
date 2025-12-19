<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenaga_kesmas_gizis', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja'); // Contoh: Sangatta Selatan
            
            // Tenaga Kesehatan Masyarakat
            $table->integer('kesmas_l')->default(0);
            $table->integer('kesmas_p')->default(0);
            
            // Tenaga Kesehatan Lingkungan
            $table->integer('kesling_l')->default(0);
            $table->integer('kesling_p')->default(0);
            
            // Tenaga Gizi
            $table->integer('gizi_l')->default(0);
            $table->integer('gizi_p')->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenaga_kesmas_gizis');
    }
};