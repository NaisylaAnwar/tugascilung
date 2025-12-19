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
    Schema::create('tuberkulosis', function (Blueprint $table) {
        $table->id();
        $table->string('kecamatan');
        $table->string('puskesmas');
        $table->integer('jumlah_terduga')->default(0);
        $table->integer('kasus_laki')->default(0);
        $table->integer('kasus_perempuan')->default(0);
        $table->integer('kasus_total')->default(0);
        $table->integer('kasus_anak')->default(0);
        $table->string('tahun')->default('2023');
        $table->timestamps();
    });
}
};
