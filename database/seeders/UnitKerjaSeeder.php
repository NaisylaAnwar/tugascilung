<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $data = [
        ['Sangatta Selatan', 'Sangatta Selatan'],
        ['Sepaso', 'Bengalon'],
        ['Tepian Baru', 'Bengalon'],
        ['Sangatta Utara', 'Sangatta Utara'],
        ['Teluk Lingga', 'Sangatta Utara'],
        ['Rantau Pulung', 'Rantau Pulung'],
        ['Kaliorang', 'Kaliorang'],
        ['Sangkulirang', 'Sangkulirang'],
        ['Sandaran', 'Sandaran'],
        ['Muara Wahau I', 'Muara Wahau'],
        ['Muara Wahau II', 'Muara Wahau'],
        ['Kongbeng', 'Kongbeng'],
        ['Telen', 'Telen'],
        ['Muara Bengkal', 'Muara Bengkal'],
        ['Muara Ancalong', 'Muara Ancalong'],
        ['Busang', 'Busang'],
        ['Teluk Pandan', 'Teluk Pandan'],
        ['Kaubun', 'Kaubun'],
        ['Karangan', 'Karangan'],
        ['Long Mesangat', 'Long Mesangat'],
        ['Batu Ampar', 'Batu Ampar'],
    ];

    foreach ($data as $d) {
        \App\Models\UnitKerja::create([
            'unit_kerja' => $d[0],
            'kecamatan' => $d[1],
        ]);
    }
}
}
