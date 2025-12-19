<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNeonatalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('neonatals', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->string('kecamatan_nama');
            $table->string('puskesmas_nama');
            
            // Kolom Jumlah Lahir Hidup
            $table->integer('jlh_lk_hidup')->default(0);
            $table->integer('jlh_pr_hidup')->default(0);

            // Kolom Kunjungan Neonatal 1 kali (KN1) - Jumlah
            $table->integer('kn1_lk_jumlah')->default(0);
            $table->integer('kn1_pr_jumlah')->default(0);
            // KN1 Persentase (akan dihitung di Model)

            // Kolom Kunjungan Neonatal 3 kali (KN lengkap) - Jumlah
            $table->integer('knl_lk_jumlah')->default(0);
            $table->integer('knl_pr_jumlah')->default(0);
            
            // Kolom Screening Hipotiroid Kongenital (SHK) - Jumlah
            $table->integer('shk_lk_jumlah')->default(0);
            $table->integer('shk_pr_jumlah')->default(0);

            // Kolom Status Aksi (Lock/File)
            $table->boolean('lock_data')->default(false); // Untuk tombol Lock Data (checkbox)
            $table->boolean('lokasi_upload')->default(false); // Untuk tombol Lock Upload (checkbox)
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
        Schema::dropIfExists('neonatals');
    }
}