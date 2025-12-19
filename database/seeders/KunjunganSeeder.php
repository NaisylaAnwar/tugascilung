<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run() {
    $data = [
        ['Sangatta Selatan', 'Sangatta Selatan', 4, 4, 8, 4, 4, 8],
        ['Bengalon', 'Sepaso', 9, 8, 17, 8, 8, 16],
        ['Bengalon', 'Tepian Baru', 3, 3, 6, 3, 3, 6],
        ['Sangatta Utara', 'Sangatta Utara', 1, 1, 2, 1, 1, 2],
        ['Sangatta Utara', 'Teluk Lingga', 3, 3, 6, 3, 3, 6],
        ['Rantau Pulung', 'Rantau Pulung', 7, 7, 14, 7, 7, 14],
        // Sisanya 0 sesuai list kamu...
    ];

    foreach ($data as $d) {
        \App\Models\Kunjungan::create([
            'kecamatan' => $d[0], 'puskesmas' => $d[1],
            'rj_laki' => $d[2], 'rj_perempuan' => $d[3], 'rj_total' => $d[4],
            'ri_laki' => $d[5], 'ri_perempuan' => $d[6], 'ri_total' => $d[7],
            'total_laki' => $d[2] + $d[5],
            'total_perempuan' => $d[3] + $d[6],
            'total_semua' => $d[4] + $d[7],
        ]);
    }
    // Tambahkan loop untuk data nomor 7-21 yang bernilai 0 jika perlu
}
}
