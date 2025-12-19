<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\OdgjBerat;

class OdgjBeratSeeder extends Seeder
{
    public function run()
    {
        // Data urut sesuai request kamu
        // Format: [Kec, Pusk, Sasaran, Ski_0-14, Ski_15-59, Ski_>60, Psi_0-14, Psi_15-59, Psi_>60]
        $data = [
            ['Sangatta Selatan', 'Sangatta Selatan', 4, 4, 4, 4, 4, 4, 4],
            ['Bengalon', 'Sepaso', 17, 8, 8, 8, 8, 8, 8],
            ['Bengalon', 'Tepian Baru', 3, 3, 3, 3, 3, 3, 3],
            ['Sangatta Utara', 'Sangatta Utara', 1, 1, 1, 1, 1, 1, 1],
            ['Sangatta Utara', 'Teluk Lingga', 3, 3, 3, 3, 3, 3, 3],
            ['Rantau Pulung', 'Rantau Pulung', 7, 7, 7, 7, 7, 7, 7],
            // Data 7-21 (Nilainya 0 semua)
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

        foreach ($data as $d) {
            // Hitung total otomatis
            $t0_14 = $d[3] + $d[6];
            $t15_59 = $d[4] + $d[7];
            $t60_up = $d[5] + $d[8];

            OdgjBerat::create([
                'kecamatan' => $d[0],
                'puskesmas' => $d[1],
                'sasaran_odgj_berat' => $d[2],
                'skizo_0_14' => $d[3],
                'skizo_15_59' => $d[4],
                'skizo_60_up' => $d[5],
                'psikotik_0_14' => $d[6],
                'psikotik_15_59' => $d[7],
                'psikotik_60_up' => $d[8],
                'total_0_14' => $t0_14,
                'total_15_59' => $t15_59,
                'total_60_up' => $t60_up,
            ]);
        }
    }
}