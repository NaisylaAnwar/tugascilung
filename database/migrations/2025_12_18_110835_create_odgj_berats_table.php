<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('odgj_berats', function (Blueprint $table) {
        $table->id();
        $table->string('kecamatan');
        $table->string('puskesmas');
        $table->integer('sasaran_odgj_berat')->default(0);
        
        // Skizofrenia
        $table->integer('skizo_0_14')->default(0);
        $table->integer('skizo_15_59')->default(0);
        $table->integer('skizo_60_up')->default(0);
        
        // Psikotik Akut
        $table->integer('psikotik_0_14')->default(0);
        $table->integer('psikotik_15_59')->default(0);
        $table->integer('psikotik_60_up')->default(0);
        
        // Totals (Disimpan agar query lebih cepat)
        $table->integer('total_0_14')->default(0);
        $table->integer('total_15_59')->default(0); // Ini yang jadi acuan "Jumlah" pelayanan
        $table->integer('total_60_up')->default(0);
        
        $table->boolean('lock_data')->default(false);
        $table->boolean('lock_upload')->default(false);
        $table->string('file_path')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('odgj_berats');
    }
};
