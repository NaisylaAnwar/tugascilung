<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\KesehatanBalita; // Pastikan menggunakan Model yang sudah kita buat

class KesehatanBalitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data yang Anda berikan (21 baris)
        $data = [
            [
                'kecamatan_nama' => 'Sangatta Selatan',
                'puskesmas_nama' => 'Sangatta Selatan',
                'sasaran_balita_0_59' => 100,
                'sasaran_anak_12_59' => 70,
                'balita_buku_kia_jumlah' => 48, // 48.00%
                'balita_dipantau_tumbang_jumlah' => 51, // 51.00%
                'balita_dilayani_sdidtk_jumlah' => 56, // 80.00% (56/70)
                'balita_dilayani_mtbs_jumlah' => 9, // 9.00% (9/100)
            ],
            [
                'kecamatan_nama' => 'Bengalon',
                'puskesmas_nama' => 'Sepaso',
                'sasaran_balita_0_59' => 30,
                'sasaran_anak_12_59' => 10,
                'balita_buku_kia_jumlah' => 15, // 50.00%
                'balita_dipantau_tumbang_jumlah' => 15, // 50.00%
                'balita_dilayani_sdidtk_jumlah' => 15, // 150.00% (15/10, ini mungkin anomali data, tapi kita input sesuai)
                'balita_dilayani_mtbs_jumlah' => 4, // 13.33% (4/30)
            ],
            [
                'kecamatan_nama' => 'Bengalon',
                'puskesmas_nama' => 'Tepian Baru',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Sangatta Utara',
                'puskesmas_nama' => 'Sangatta Utara',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Sangatta Utara',
                'puskesmas_nama' => 'Teluk Lingga',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Rantau Pulung',
                'puskesmas_nama' => 'Rantau Pulung',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Kaliorang',
                'puskesmas_nama' => 'Kaliorang',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Sangkulirang',
                'puskesmas_nama' => 'Sangkulirang',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Sandaran',
                'puskesmas_nama' => 'Sandaran',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Muara Wahau',
                'puskesmas_nama' => 'Muara Wahau I',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Muara Wahau',
                'puskesmas_nama' => 'Muara Wahau II',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Kongbeng',
                'puskesmas_nama' => 'Kongbeng',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Telen',
                'puskesmas_nama' => 'Telen',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Muara Bengkal',
                'puskesmas_nama' => 'Muara Bengkal',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Muara Ancalong',
                'puskesmas_nama' => 'Muara Ancalong',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Busang',
                'puskesmas_nama' => 'Busang',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Teluk Pandan',
                'puskesmas_nama' => 'Teluk Pandan',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Kaubun',
                'puskesmas_nama' => 'Kaubun',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Karangan',
                'puskesmas_nama' => 'Karangan',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Long Mesangat',
                'puskesmas_nama' => 'Long Mesangat',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
            [
                'kecamatan_nama' => 'Batu Ampar',
                'puskesmas_nama' => 'Batu Ampar',
                'sasaran_balita_0_59' => 0,
                'sasaran_anak_12_59' => 0,
                'balita_buku_kia_jumlah' => 0,
                'balita_dipantau_tumbang_jumlah' => 0,
                'balita_dilayani_sdidtk_jumlah' => 0,
                'balita_dilayani_mtbs_jumlah' => 0,
            ],
        ];

        // Masukkan data ke database
        foreach ($data as $item) {
            KesehatanBalita::create($item);
        }
    }
}