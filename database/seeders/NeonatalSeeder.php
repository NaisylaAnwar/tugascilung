<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Neonatal;

class NeonatalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data yang Anda berikan (hanya nilai Jumlah, persentase dihitung di Model)
        // [Kec, Puskesmas, Jlh_LK_Hidup, Jlh_PR_Hidup, KN1_LK, KN1_PR, KNL_LK, KNL_PR, SHK_LK, SHK_PR]
        $data_neonatal = [
            ['Sangatta Selatan', 'Sangatta Selatan', 20, 35, 10, 21, 8, 17, 10, 10], 
            ['Bengalon', 'Sepaso', 2, 2, 2, 2, 1, 1, 0, 0], 
            ['Bengalon', 'Tepian Baru', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Sangatta Utara', 'Sangatta Utara', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Sangatta Utara', 'Teluk Lingga', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Rantau Pulung', 'Rantau Pulung', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Kaliorang', 'Kaliorang', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Sangkulirang', 'Sangkulirang', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Sandaran', 'Sandaran', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Muara Wahau', 'Muara Wahau I', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Muara Wahau', 'Muara Wahau II', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Kongbeng', 'Kongbeng', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Telen', 'Telen', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Muara Bengkal', 'Muara Bengkal', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Muara Ancalong', 'Muara Ancalong', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Busang', 'Busang', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Teluk Pandan', 'Teluk Pandan', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Kaubun', 'Kaubun', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Karangan', 'Karangan', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Long Mesangat', 'Long Mesangat', 0, 0, 0, 0, 0, 0, 0, 0],
            ['Batu Ampar', 'Batu Ampar', 0, 0, 0, 0, 0, 0, 0, 0],
        ];

        foreach ($data_neonatal as $item) {
            Neonatal::create([
                'tahun' => 2023, 
                'kecamatan_nama' => $item[0],
                'puskesmas_nama' => $item[1],
                'jlh_lk_hidup' => $item[2],
                'jlh_pr_hidup' => $item[3],
                'kn1_lk_jumlah' => $item[4],
                'kn1_pr_jumlah' => $item[5],
                'knl_lk_jumlah' => $item[6],
                'knl_pr_jumlah' => $item[7],
                'shk_lk_jumlah' => $item[8],
                'shk_pr_jumlah' => $item[9],
                // Contoh data Sangatta Selatan yang terisi
                'lokasi_upload' => ($item[2] > 0 || $item[3] > 0), 
                'file_download' => ($item[2] > 0 || $item[3] > 0),
                'lock_data' => false, 
            ]);
        }
        
        // Data terakhir (total, meskipun di dunia nyata ini dihitung di Query, kita masukkan sebagai contoh baris terakhir)
        Neonatal::create([
            'tahun' => 2023, 
            'kecamatan_nama' => 'TOTAL',
            'puskesmas_nama' => 'TOTAL',
            'jlh_lk_hidup' => 22,
            'jlh_pr_hidup' => 37,
            'kn1_lk_jumlah' => 12,
            'kn1_pr_jumlah' => 23,
            'knl_lk_jumlah' => 9,
            'knl_pr_jumlah' => 18,
            'shk_lk_jumlah' => 10,
            'shk_pr_jumlah' => 20,
            'lokasi_upload' => false, 
            'file_download' => false,
            'lock_data' => false,
        ]);
    }
}