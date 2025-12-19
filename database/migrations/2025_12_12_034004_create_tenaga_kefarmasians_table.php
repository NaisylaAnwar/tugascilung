<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenaga_kefarmasian', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja');
            
            // 1. Tenaga Teknis Farmasi
            $table->integer('teknis_farmasi_l')->default(0);
            $table->integer('teknis_farmasi_p')->default(0);
            
            // 2. Apoteker
            $table->integer('apoteker_l')->default(0);
            $table->integer('apoteker_p')->default(0);
            
            // Kolom Total tidak perlu disimpan di DB, akan dihitung di View/Controller
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenaga_kefarmasian');
    }
};