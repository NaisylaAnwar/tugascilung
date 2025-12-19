<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PesertaDidik;

class PesertaDidikSeeder extends Seeder
{
    public function run(): void
    {
        PesertaDidik::truncate();

        // Data yang Anda berikan (dianalisis dari input)
        // [Kecamatan, Puskesmas, SD/MI Jml, SD/MI Layanan, SMP/MTs Jml, SMP/MTs Layanan, SMA/MA Jml, SMA/MA Layanan]
        $data = [
            // S. Selatan: Jml=5, Layanan=4, Persen=80.00% untuk semua tingkatan
            ['Sangatta Selatan', 'Sangatta Selatan', 5, 4, 5, 4, 5, 4], 
            // Bengalon Sepaso: Jml=9/8/8, Layanan=8/8/8. Persen 88.89%, 100.00%, 100.00%
            // Catatan: Saya akan menggunakan data yang tercantum: 9, 8 (88.89%) dan 8, 8 (100.00%)
            ['Bengalon', 'Sepaso', 9, 8, 8, 8, 8, 8],
            // Bengalon Tepian Baru: 3, 3, 100.00% untuk semua
            ['Bengalon', 'Tepian Baru', 3, 3, 3, 3, 3, 3],
            // Sangatta Utara: 1, 1, 100.00% untuk semua
            ['Sangatta Utara', 'Sangatta Utara', 1, 1, 1, 1, 1, 1],
            // Sangatta Utara Teluk Lingga: 3, 3, 100.00% untuk semua
            ['Sangatta Utara', 'Teluk Lingga', 3, 3, 3, 3, 3, 3],
            // Rantau Pulung: 7, 7, 100.00% untuk semua
            ['Rantau Pulung', 'Rantau Pulung', 7, 7, 7, 7, 7, 7],
            // Sisanya data 0
            ['Kaliorang', 'Kaliorang', 0, 0, 0, 0, 0, 0],
            ['Sangkulirang', 'Sangkulirang', 0, 0, 0, 0, 0, 0],
            ['Sandaran', 'Sandaran', 0, 0, 0, 0, 0, 0],
            ['Muara Wahau', 'Muara Wahau I', 0, 0, 0, 0, 0, 0],
            ['Muara Wahau', 'Muara Wahau II', 0, 0, 0, 0, 0, 0],
            ['Kongbeng', 'Kongbeng', 0, 0, 0, 0, 0, 0],
            ['Telen', 'Telen', 0, 0, 0, 0, 0, 0],
            ['Muara Bengkal', 'Muara Bengkal', 0, 0, 0, 0, 0, 0],
            ['Muara Ancalong', 'Muara Ancalong', 0, 0, 0, 0, 0, 0],
            ['Busang', 'Busang', 0, 0, 0, 0, 0, 0],
            ['Teluk Pandan', 'Teluk Pandan', 0, 0, 0, 0, 0, 0],
            ['Kaubun', 'Kaubun', 0, 0, 0, 0, 0, 0],
            ['Karangan', 'Karangan', 0, 0, 0, 0, 0, 0],
            ['Long Mesangat', 'Long Mesangat', 0, 0, 0, 0, 0, 0],
            ['Batu Ampar', 'Batu Ampar', 0, 0, 0, 0, 0, 0],
        ];

        foreach ($data as $item) {
            $calculatePersen = function ($jml, $layanan) {
                return $jml > 0 ? ($layanan / $jml) * 100 : 0.00;
            };

            PesertaDidik::create([
                'tahun' => '2023',
                'kecamatan' => $item[0],
                'puskesmas' => $item[1],

                // SD/MI
                'sdmi_kelas1_jml_peserta' => $item[2],
                'sdmi_kelas1_mendapat_pelayanan' => $item[3],
                'sdmi_kelas1_persen' => $calculatePersen($item[2], $item[3]),

                // SMP/MTs
                'smpmts_kelas7_jml_peserta' => $item[4],
                'smpmts_kelas7_mendapat_pelayanan' => $item[5],
                'smpmts_kelas7_persen' => $calculatePersen($item[4], $item[5]),

                // SMA/MA
                'smama_kelas10_jml_peserta' => $item[6],
                'smama_kelas10_mendapat_pelayanan' => $item[7],
                'smama_kelas10_persen' => $calculatePersen($item[6], $item[7]),
                
                // Lock status, berdasarkan gambar, Sangatta Selatan ter-lock
                'lock_data' => ($item[0] === 'Sangatta Selatan'), 
                'lock_upload' => false,
            ]);
        }
    }
}