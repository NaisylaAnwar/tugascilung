<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
{
    $this->call([
        // Pastikan tidak ada koma yang tertinggal, terutama di akhir array
        KelahiranSeeder::class,
        NeonatalSeeder::class,
        KesehatanBalitaSeeder::class, // <-- Pastikan ini ditulis dengan benar
        PelayananProduktifSeeder::class,
        PelayananLansiaSeeder::class
    ]);
}
}