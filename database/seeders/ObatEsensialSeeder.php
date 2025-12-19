<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ObatEsensialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $data = [
        ['Sangatta Selatan', 'Sangatta Selatan', 4, 4, 4, 4, 4, 4, 4],
        ['Bengalon', 'Sepaso', 17, 8, 8, 8, 8, 8, 8],
        ['Bengalon', 'Tepian Baru', 3, 3, 3, 3, 3, 3, 3],
        ['Sangatta Utara', 'Sangatta Utara', 1, 1, 1, 1, 1, 1, 1],
        ['Sangatta Utara', 'Teluk Lingga', 3, 3, 3, 3, 3, 3, 3],
        ['Rantau Pulung', 'Rantau Pulung', 7, 7, 7, 7, 7, 7, 7],
        ['Kaliorang', 'Kaliorang', 0, 0, 0, 0, 0, 0, 0],
        ['Sangkulirang', 'Sangkulirang', 0, 0, 0, 0, 0, 0, 0],
        ['Sandaran', 'Sandaran', 0, 0, 0, 0, 0, 0, 0],
        ['Muara Wahau', 'Muara Wahau I', 0, 0, 0, 0, 0, 0, 0],
        ['Muara Wahau', 'Muara Wahau II', 0, 0, 0, 0, 0, 0, 0],
        ['Kongbeng', 'Kongbeng', 0, 0, 0, 0, 0, 0, 0],
        ['Telen', 'Telen', 0, 0, 0, 0, 0, 0, 0],
        ['Muara Bengkal', 'Muara Bengkal', 0, 0, 0, 0, 0, 0, 0],
        ['Muara Ancalong', 'Muara Ancalong', 0, 0, 0, 0, 0, 0, 0],
        ['Busang', 'Busang', 0, 0, 0, 0, 0, 0, 0],
        ['Teluk Pandan', 'Teluk Pandan', 0, 0, 0, 0, 0, 0, 0],
        ['Kaubun', 'Kaubun', 0, 0, 0, 0, 0, 0, 0],
        ['Karangan', 'Karangan', 0, 0, 0, 0, 0, 0, 0],
        ['Long Mesangat', 'Long Mesangat', 0, 0, 0, 0, 0, 0, 0],
        ['Batu Ampar', 'Batu Ampar', 0, 0, 0, 0, 0, 0, 0],
    ];

    foreach ($data as $row) {
        \App\Models\OdgjBerat::create([
            'kecamatan' => $row[0],
            'puskesmas' => $row[1],
            'sasaran_odgj' => $row[2],
            'skizo_0_14' => $row[3],
            'skizo_15_59' => $row[4],
            'skizo_60' => $row[5],
            'psikotik_0_14' => $row[6],
            'psikotik_15_59' => $row[7],
            'psikotik_60' => $row[8],
        ]);
    }
}
}
