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
    Schema::create('kelompok_umurs', function (Blueprint $table) {
        $table->id();
        $table->string('kelompok_umur');
        $table->integer('laki_laki')->default(0);
        $table->integer('perempuan')->default(0);
        // Kolom kalkulasi ini opsional di DB, tapi kita buat agar memudahkan query
        $table->integer('laki_perempuan')->default(0); 
        $table->decimal('rasio_jenis_kelamin', 8, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelompok_umurs');
    }
};
