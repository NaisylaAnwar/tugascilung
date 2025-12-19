<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HipertensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    // Bersihkan data lama dulu biar ga double
    \App\Models\Hipertensi::truncate();

    $data = [
        ['Sangatta Selatan', 'Sangatta Selatan', 4, 4, 4, 4],
        ['Bengalon', 'Sepaso', 17, 17, 8, 8],
        ['Bengalon', 'Tepian Baru', 3, 3, 3, 3],
        ['Sangatta Utara', 'Sangatta Utara', 1, 1, 1, 1],
        ['Sangatta Utara', 'Teluk Lingga', 3, 3, 3, 3],
        ['Rantau Pulung', 'Rantau Pulung', 7, 7, 7, 7],
        ['Kaliorang', 'Kaliorang', 0, 0, 0, 0],
        ['Sangkulirang', 'Sangkulirang', 0, 0, 0, 0],
        ['Sandaran', 'Sandaran', 0, 0, 0, 0],
        ['Muara Wahau', 'Muara Wahau I', 0, 0, 0, 0],
        ['Muara Wahau', 'Muara Wahau II', 0, 0, 0, 0],
        ['Kongbeng', 'Kongbeng', 0, 0, 0, 0],
        ['Telen', 'Telen', 0, 0, 0, 0],
        ['Muara Bengkal', 'Muara Bengkal', 0, 0, 0, 0],
        ['Muara Ancalong', 'Muara Ancalong', 0, 0, 0, 0],
        ['Busang', 'Busang', 0, 0, 0, 0],
        ['Teluk Pandan', 'Teluk Pandan', 0, 0, 0, 0],
        ['Kaubun', 'Kaubun', 0, 0, 0, 0],
        ['Karangan', 'Karangan', 0, 0, 0, 0],
        ['Long Mesangat', 'Long Mesangat', 0, 0, 0, 0],
        ['Batu Ampar', 'Batu Ampar', 0, 0, 0, 0],
    ];

    foreach ($data as $item) {
        \App\Models\Hipertensi::create([
            'kecamatan' => $item[0],
            'puskesmas' => $item[1],
            'tahun' => '2023',
            'penderita_laki' => $item[2],
            'penderita_perempuan' => $item[3],
            'total_penderita' => $item[2] + $item[3],
            'skrining_laki' => $item[4],
            'skrining_perempuan' => $item[5],
            'skrining_total' => $item[4] + $item[5],
        ]);
    }
}
}
