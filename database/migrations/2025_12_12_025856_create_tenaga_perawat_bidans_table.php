<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tenaga_perawat_bidans', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja');
            
            // Tenaga Keperawatan (Memiliki L, P, L+P)
            $table->integer('perawat_l')->default(0);
            $table->integer('perawat_p')->default(0);
            
            // Tenaga Kebidanan (Hanya memiliki satu kolom angka total)
            $table->integer('kebidanan_total')->default(0);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenaga_perawat_bidans');
    }
};