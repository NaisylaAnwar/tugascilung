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
    Schema::create('kunjungans', function (Blueprint $table) {
        $table->id();
        $table->string('kecamatan');
        $table->string('puskesmas');
        // Rawat Jalan
        $table->integer('rj_laki')->default(0);
        $table->integer('rj_perempuan')->default(0);
        $table->integer('rj_total')->default(0);
        // Rawat Inap
        $table->integer('ri_laki')->default(0);
        $table->integer('ri_perempuan')->default(0);
        $table->integer('ri_total')->default(0);
        // Jumlah Keseluruhan
        $table->integer('total_laki')->default(0);
        $table->integer('total_perempuan')->default(0);
        $table->integer('total_semua')->default(0);
        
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
        Schema::dropIfExists('kunjungans');
    }
};
