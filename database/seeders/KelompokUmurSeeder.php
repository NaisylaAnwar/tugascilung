<?php

namespace Database\Seeders;

use App\Models\KelompokUmur;
use Illuminate\Database\Seeder;

class KelompokUmurSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['0 - 4 th', 450, 430],
            ['5 - 9 th', 510, 490],
            ['10 - 14 th', 480, 460],
            ['15 - 19 th', 520, 500],
            ['20 - 24 th', 600, 580],
            ['25 - 29 th', 550, 530],
            ['30 - 34 th', 500, 480],
            ['35 - 39 th', 450, 430],
            ['40 - 44 th', 400, 380],
            ['45 - 49 th', 350, 330],
            ['50 - 54 th', 300, 280],
            ['55 - 59 th', 250, 230],
            ['60 - 64 th', 200, 180],
            ['65 - 69 th', 150, 130],
            ['70 - 74 th', 100, 80],
            ['75+ th', 50, 40],
        ];

        foreach ($data as $row) {
            $laki = $row[1];
            $perempuan = $row[2];
            
            KelompokUmur::create([
                'kelompok_umur' => $row[0],
                'laki_laki' => $laki,
                'perempuan' => $perempuan,
                'laki_perempuan' => $laki + $perempuan,
                'rasio_jenis_kelamin' => ($perempuan > 0) ? round(($laki / $perempuan) * 100, 2) : 0,
            ]);
        }
    }
}