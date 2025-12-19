<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PelayananLansia;

class PelayananLansiaSeeder extends Seeder
{
    public function run(): void
    {
        PelayananLansia::truncate();

        // Data yang Anda berikan (dianalisis dari input): 
        // [Kecamatan, Puskesmas, Sasaran L, Sasaran P, Layanan L, Layanan P]
        $data = [
            // S. Selatan: Sasaran L=2, P=1. Layanan L=1, P=1. Total S=3, Total Layanan=2.
            ['Sangatta Selatan', 'Sangatta Selatan', 2, 1, 1, 1], 
            ['Bengalon', 'Sepaso', 1, 1, 1, 1],
            ['Bengalon', 'Tepian Baru', 0, 0, 0, 0],
            ['Sangatta Utara', 'Sangatta Utara', 0, 0, 0, 0],
            ['Sangatta Utara', 'Teluk Lingga', 0, 0, 0, 0],
            ['Rantau Pulung', 'Rantau Pulung', 0, 0, 0, 0],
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
            $sasaran_laki = $item[2];
            $sasaran_perempuan = $item[3];
            $layanan_laki = $item[4];
            $layanan_perempuan = $item[5];
            
            $sasaran_total = $sasaran_laki + $sasaran_perempuan;
            $layanan_total = $layanan_laki + $layanan_perempuan;

            $calculatePersen = function ($layanan, $sasaran) {
                return $sasaran > 0 ? ($layanan / $sasaran) * 100 : 0.00;
            };

            PelayananLansia::create([
                'tahun' => '2023',
                'kecamatan' => $item[0],
                'puskesmas' => $item[1],

                'sasaran_laki' => $sasaran_laki,
                'sasaran_perempuan' => $sasaran_perempuan,
                'sasaran_total' => $sasaran_total,

                'layanan_laki' => $layanan_laki,
                'layanan_laki_persen' => $calculatePersen($layanan_laki, $sasaran_laki),
                
                'layanan_perempuan' => $layanan_perempuan,
                'layanan_perempuan_persen' => $calculatePersen($layanan_perempuan, $sasaran_perempuan),
                
                'layanan_total' => $layanan_total,
                'layanan_total_persen' => $calculatePersen($layanan_total, $sasaran_total),
                
                // Lock status, berdasarkan gambar, Sangatta Selatan ter-lock
                'lock_data' => ($item[0] === 'Sangatta Selatan'), 
                'lock_upload' => false,
            ]);
        }
    }
}