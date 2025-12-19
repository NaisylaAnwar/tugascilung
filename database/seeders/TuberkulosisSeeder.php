<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tuberkulosis; // Pastikan nama model Anda sesuai

class TuberkulosisSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['Sangatta Selatan', 'Sangatta Selatan', 7, 4, 4, 4],
            ['Bengalon', 'Sepaso', 9, 8, 8, 10],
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
            Tuberkulosis::create([
                'kecamatan' => $item[0],
                'puskesmas' => $item[1],
                'tahun' => '2023',
                'jumlah_terduga' => $item[2],
                'kasus_laki' => $item[3],
                'kasus_perempuan' => $item[4],
                'kasus_total' => $item[3] + $item[4],
                'kasus_anak' => $item[5],
            ]);
        }
    }
}