<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailWilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $data = [
        ['Sangatta Selatan', 1, 4, 2, 0, 0],
        ['Sepaso', 1, 8, 0, 0, 0],
        ['Tepian Baru', 0, 3, 0, 0, 0],
        ['Sangatta Utara', 0, 1, 0, 0, 0],
        ['Teluk Lingga', 0, 3, 0, 0, 0],
        ['Rantau Pulung', 0, 7, 0, 0, 0],
        ['Kaliorang', 0, 0, 0, 0, 0],
        ['Sangkulirang', 0, 0, 0, 0, 0],
        ['Sandaran', 0, 0, 0, 0, 0],
        ['Muara Wahau I', 0, 0, 0, 0, 0],
        ['Muara Wahau II', 0, 0, 0, 0, 0],
        ['Kongbeng', 0, 0, 0, 0, 0],
        ['Telen', 0, 0, 0, 0, 0],
        ['Muara Bengkal', 0, 0, 0, 0, 0],
        ['Muara Ancalong', 0, 0, 0, 0, 0],
        ['Busang', 0, 0, 0, 0, 0],
        ['Teluk Pandan', 0, 0, 0, 0, 0],
        ['Kaubun', 0, 0, 0, 0, 0],
        ['Karangan', 0, 0, 0, 0, 0],
        ['Long Mesangat', 0, 0, 0, 0, 0],
        ['Batu Ampar', 0, 0, 0, 0, 0],
    ];

    foreach ($data as $d) {
        \App\Models\DetailWilayah::create([
            'unit_kerja' => $d[0],
            'luas_wilayah' => $d[1],
            'desa' => $d[2],
            'kelurahan' => $d[3],
            'jumlah_penduduk' => $d[4],
            'jumlah_rumah_tangga' => $d[5],
        ]);
    }
}
}
