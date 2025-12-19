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
    Schema::create('maternal_deaths', function (Blueprint $table) {
        $table->id();
        $table->string('kecamatan');
        $table->string('puskesmas');
        $table->integer('lahir_hidup')->default(0);
        $table->integer('kematian_hamil')->default(0);
        $table->integer('kematian_bersalin')->default(0);
        $table->integer('kematian_nifas')->default(0);
        $table->integer('total_kematian')->default(0);
        $table->boolean('lock_data')->default(false); // Checkbox 1
        $table->boolean('lock_upload')->default(false); // Checkbox 2
        $table->string('file_path')->nullable();
        $table->timestamps();
    });
}
};
