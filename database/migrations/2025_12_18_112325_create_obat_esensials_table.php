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
    Schema::create('obat_esensials', function (Blueprint $table) {
        $table->id();
        $table->string('unit_kerja');
        $table->boolean('lebih_80')->default(false); // Untuk > 80%
        $table->boolean('kurang_80')->default(false); // Untuk < 80%
        $table->boolean('lock_data')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat_esensials');
    }
};
