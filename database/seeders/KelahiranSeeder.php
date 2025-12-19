<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Pastikan menggunakan Facade DB
use App\Models\Kelahiran; // Atau panggil Model Kelahiran

class KelahiranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data yang Anda berikan
        $data_kelahiran = [
            // No | Kec | Puskesmas | LH | LM | PH | PM
            ['Sangatta Selatan', 'Sangatta Selatan', 200, 2, 203, 5], 
            ['Bengalon', 'Sepaso', 28, 1, 35, 4], 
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

        // Memproses dan menyimpan data
        foreach ($data_kelahiran as $item) {
            Kelahiran::create([
                'tahun' => 2023, // Asumsi tahun 2023
                'kecamatan_nama' => $item[0],
                'puskesmas_nama' => $item[1],
                'lk_hidup' => $item[2],
                'lk_mati' => $item[3],
                'pr_hidup' => $item[4],
                'pr_mati' => $item[5],
                // Untuk contoh 2 data awal yang terisi, kita asumsikan 'Upload' dan 'Download' tercentang.
                'lokasi_upload' => ($item[2] > 0 || $item[4] > 0), // Jika ada data, asumsikan sudah diupload
                'file_download' => ($item[2] > 0 || $item[4] > 0), // Jika ada data, asumsikan ada file
            ]);
        }
    }
}