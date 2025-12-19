<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKelahiransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kelahirans', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->string('kecamatan_nama'); // Nama Kecamatan
            $table->string('puskesmas_nama'); // Nama Puskesmas
            
            // Laki-laki
            $table->integer('lk_hidup')->default(0);
            $table->integer('lk_mati')->default(0);

            // Perempuan
            $table->integer('pr_hidup')->default(0);
            $table->integer('pr_mati')->default(0);

            // Kolom status/aksi yang ada di tabel
            $table->boolean('lokasi_upload')->default(false);
            $table->boolean('file_download')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kelahirans');
    }
}