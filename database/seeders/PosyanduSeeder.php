<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PosyanduSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\Posyandu::truncate();

    $data = [
        ['Sangatta Selatan', 11, 9, 3, 5, 7, 10],
        ['Sepaso', 0, 0, 0, 0, 0, 0],
        ['Tepian Baru', 0, 0, 0, 0, 0, 0],
        ['Sangatta Utara', 0, 0, 0, 0, 0, 0],
        ['Teluk Lingga', 0, 0, 0, 0, 0, 0],
        ['Rantau Pulung', 0, 0, 0, 0, 0, 0],
        ['Kaliorang', 0, 0, 0, 0, 0, 0],
        ['Sangkulirang', 0, 0, 0, 0, 0, 0],
        ['Sandaran', 0, 0, 0, 0, 0, 0],
        ['Muara Wahau I', 0, 0, 0, 0, 0, 0],
        ['Muara Wahau II', 0, 0, 0, 0, 0, 0],
        ['Kongbeng', 0, 0, 0, 0, 0, 0],
        ['Telen', 0, 0, 0, 0, 0, 0],
        ['Muara Bengkal', 0, 0, 0, 0, 0, 0],
        ['Muara Ancalong', 0, 0, 0, 0, 0, 0],
        ['Busang', 0, 0, 0, 0, 0, 0],
        ['Teluk Pandan', 0, 0, 0, 0, 0, 0],
        ['Kaubun', 0, 0, 0, 0, 0, 0],
        ['Karangan', 0, 0, 0, 0, 0, 0],
        ['Long Mesangat', 0, 0, 0, 0, 0, 0],
        ['Batu Ampar', 0, 0, 0, 0, 0, 0],
    ];

    foreach ($data as $d) {
        \App\Models\Posyandu::create([
            'puskesmas' => $d[0],
            'pratama' => $d[1],
            'madya' => $d[2],
            'purnama' => $d[3],
            'mandiri' => $d[4],
            'posyandu_aktif' => $d[5],
            'posbindu_ptm' => $d[6],
            'tahun' => '2023'
        ]);
    }
}
}
