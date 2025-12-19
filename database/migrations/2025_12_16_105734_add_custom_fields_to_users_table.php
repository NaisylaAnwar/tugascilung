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
    Schema::table('users', function (Blueprint $table) {
        $table->string('induk_opd')->nullable();
        $table->string('unit_kerja')->nullable();
        $table->string('alamat')->nullable();
        $table->string('user_level')->nullable();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['induk_opd', 'unit_kerja', 'alamat', 'user_level']);
    });
}
};