<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PelayananProduktif;

class PelayananProduktifSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['Sangatta Selatan', 'Sangatta Selatan', 4, 4],
            ['Bengalon', 'Sepaso', 8, 9],
            ['Bengalon', 'Tepian Baru', 3, 3],
            ['Sangatta Utara', 'Sangatta Utara', 1, 1],
            ['Sangatta Utara', 'Teluk Lingga', 3, 3],
            ['Rantau Pulung', 'Rantau Pulung', 7, 7],
            ['Kaliorang', 'Kaliorang', 0, 0],
            ['Sangkulirang', 'Sangkulirang', 0, 0],
            ['Sandaran', 'Sandaran', 0, 0],
            ['Muara Wahau', 'Muara Wahau I', 0, 0],
            ['Muara Wahau', 'Muara Wahau II', 0, 0],
            ['Kongbeng', 'Kongbeng', 0, 0],
            ['Telen', 'Telen', 0, 0],
            ['Muara Bengkal', 'Muara Bengkal', 0, 0],
            ['Muara Ancalong', 'Muara Ancalong', 0, 0],
            ['Busang', 'Busang', 0, 0],
            ['Teluk Pandan', 'Teluk Pandan', 0, 0],
            ['Kaubun', 'Kaubun', 0, 0],
            ['Karangan', 'Karangan', 0, 0],
            ['Long Mesangat', 'Long Mesangat', 0, 0],
            ['Batu Ampar', 'Batu Ampar', 0, 0],
        ];

        foreach ($data as $item) {
            $sasaran_l = $item[2];
            $sasaran_p = $item[3];
            $total = $sasaran_l + $sasaran_p;

            PelayananProduktif::create([
                'kecamatan' => $item[0],
                'puskesmas' => $item[1],
                'tahun' => '2023',
                'sasaran_laki' => $sasaran_l,
                'sasaran_perempuan' => $sasaran_p,
                'sasaran_total' => $total,
                // Karena data Anda 100%, maka nilai standar & berisiko sama dengan sasaran
                'standar_laki' => $sasaran_l,
                'standar_perempuan' => $sasaran_p,
                'standar_total' => $total,
                'berisiko_laki' => $sasaran_l,
                'berisiko_perempuan' => $sasaran_p,
                'berisiko_total' => $total,
            ]);
        }
    }
}