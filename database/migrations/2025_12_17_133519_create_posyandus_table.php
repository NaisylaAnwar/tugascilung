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
    Schema::create('posyandu_posbindu', function (Blueprint $table) {
        $table->id();
        $table->string('puskesmas');
        $table->integer('pratama')->default(0);
        $table->integer('madya')->default(0);
        $table->integer('purnama')->default(0);
        $table->integer('mandiri')->default(0);
        $table->integer('posyandu_aktif')->default(0);
        $table->integer('posbindu_ptm')->default(0);
        $table->string('tahun')->default('2023');
        $table->timestamps();
    });
}
};
