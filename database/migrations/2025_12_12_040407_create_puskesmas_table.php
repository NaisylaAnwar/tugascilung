<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('puskesmas', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kerja'); // Kecamatan atau Wilayah
            $table->integer('jumlah_puskesmas')->default(0);
            $table->integer('jumlah_pustu')->default(0);
            $table->integer('jumlah_poskesdes')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('puskesmas');
    }
};