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
    Schema::create('pelayanan_diabetes', function (Blueprint $table) {
        $table->id();
        $table->string('kecamatan');
        $table->string('puskesmas');
        $table->string('tahun')->default('2023');
        $table->integer('jumlah_penderita_dm')->default(0);
        $table->integer('mendapat_pelayanan')->default(0);
        $table->boolean('lock_data')->default(false);
        $table->boolean('lock_upload')->default(false);
        $table->string('file_download')->nullable();
        $table->timestamps();
    });
}
};
