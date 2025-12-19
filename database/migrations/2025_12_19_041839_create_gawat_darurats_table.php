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
    Schema::create('gawat_darurats', function (Blueprint $table) {
        $table->id();
        $table->string('nama_rs');
        $table->integer('jumlah_total')->default(0);
        $table->integer('jumlah_level_1')->default(0);
        $table->decimal('persentase', 5, 2)->default(0); // Buat nyimpen %
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gawat_darurats');
    }
};
