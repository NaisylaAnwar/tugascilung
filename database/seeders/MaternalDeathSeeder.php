<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaternalDeathSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $data = [
        ['Sangatta Selatan', 'Sangatta Selatan', 55],
        ['Bengalon', 'Sepaso', 4],
        ['Bengalon', 'Tepian Baru', 0],
        ['Sangatta Utara', 'Sangatta Utara', 0],
        ['Sangatta Utara', 'Teluk Lingga', 0],
        ['Rantau Pulung', 'Rantau Pulung', 0],
        ['Kaliorang', 'Kaliorang', 0],
        ['Sangkulirang', 'Sangkulirang', 0],
        ['Sandaran', 'Sandaran', 0],
        ['Muara Wahau', 'Muara Wahau I', 0],
        ['Muara Wahau', 'Muara Wahau II', 0],
        ['Kongbeng', 'Kongbeng', 0],
        ['Telen', 'Telen', 0],
        ['Muara Bengkal', 'Muara Bengkal', 0],
        ['Muara Ancalong', 'Muara Ancalong', 0],
        ['Busang', 'Busang', 0],
        ['Teluk Pandan', 'Teluk Pandan', 0],
        ['Kaubun', 'Kaubun', 0],
        ['Karangan', 'Karangan', 0],
        ['Long Mesangat', 'Long Mesangat', 0],
        ['Batu Ampar', 'Batu Ampar', 0],
    ];

    foreach ($data as $item) {
        \App\Models\MaternalDeath::create([
            'kecamatan' => $item[0],
            'puskesmas' => $item[1],
            'lahir_hidup' => $item[2],
            'kematian_hamil' => 0,
            'kematian_bersalin' => 0,
            'kematian_nifas' => 0,
            'total_kematian' => 0,
            'lock_data' => false,
            'lock_upload' => false,
        ]);
    }
}
}
