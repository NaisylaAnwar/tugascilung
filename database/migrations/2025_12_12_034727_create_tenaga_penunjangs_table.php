<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenaga_penunjang', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja');
            
            // 1. Pejabat Struktural
            $table->integer('struktural_l')->default(0);
            $table->integer('struktural_p')->default(0);
            
            // 2. Tenaga Pendidik
            $table->integer('pendidik_l')->default(0);
            $table->integer('pendidik_p')->default(0);
            
            // 3. Tenaga Pendukung Manajemen
            $table->integer('manajemen_l')->default(0);
            $table->integer('manajemen_p')->default(0);
            
            // Kolom Total akan dihitung di View/Controller
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenaga_penunjang');
    }
};