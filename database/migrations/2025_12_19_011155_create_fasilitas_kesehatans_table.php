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
    Schema::create('fasilitas_kesehatans', function (Blueprint $table) {
        $table->id();
        $table->string('fasilitas_kesehatan'); 
        $table->integer('kemenkes')->default(0);
        $table->integer('pem_prov')->default(0);
        $table->integer('pem_kab_kota')->default(0);
        $table->integer('tni_polri')->default(0);
        $table->integer('bumn')->default(0);
        $table->integer('swasta')->default(0);
        $table->integer('ormas')->default(0);
        $table->integer('jumlah')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas_kesehatans');
    }
};
