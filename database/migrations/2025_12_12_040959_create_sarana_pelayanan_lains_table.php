<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sarana_pelayanan_lains', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sarana')->nullable();
            $table->string('jenis_pelayanan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sarana_pelayanan_lains');
    }
};