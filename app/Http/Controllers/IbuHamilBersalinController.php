<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IbuHamilBersalinController extends Controller
{
    /**
     * Menampilkan halaman daftar data Ibu Hamil dan Bersalin.
     */
    public function index()
    {
        // Data dummy untuk contoh di tabel
        $dataCakupan = [
            // Data lama (Contoh dari sesi sebelumnya)
            [
                'no' => 1, 'kecamatan' => 'Sangatta Selatan', 'puskesmas' => 'Sangatta Selatan', 
                'sasaran_ibu' => 598,
                'k1_jml' => 3, 'k1_persen' => 0.50, 
                'k4_jml' => 3, 'k4_persen' => 0.50,
                'k6_jml' => 3, 'k6_persen' => 0.50,
                'persal_fas_jml' => 570, 'persal_fas_persen' => 95.32,
                'kf1_jml' => 2, 'kf1_persen' => 0.35,
                'kf_lengkap_jml' => 4, 'kf_lengkap_persen' => 0.70,
                'vit_a_jml' => 2, 'vit_a_persen' => 0.35,
                'is_locked' => false,
            ],
            [
                'no' => 2, 'kecamatan' => 'Bengalon', 'puskesmas' => 'Sepaso', 
                'sasaran_ibu' => 586,
                'k1_jml' => 28, 'k1_persen' => 4.78, 
                'k4_jml' => 9, 'k4_persen' => 1.54,
                'k6_jml' => 9, 'k6_persen' => 1.54,
                'persal_fas_jml' => 569, 'persal_fas_persen' => 97.10,
                'kf1_jml' => 7, 'kf1_persen' => 1.23,
                'kf_lengkap_jml' => 7, 'kf_lengkap_persen' => 1.23,
                'vit_a_jml' => 6, 'vit_a_persen' => 1.05,
                'is_locked' => true,
            ],

            // --- DATA BARU DARI USER DIMASUKKAN DI SINI (Baris 3 hingga 7) ---
            [
                'no' => 3, 'kecamatan' => 'Bengalon', 'puskesmas' => 'Tepian Baru', 
                'sasaran_ibu' => 243,
                'k1_jml' => 0, 'k1_persen' => 0.00, 
                'k4_jml' => 0, 'k4_persen' => 0.00,
                'k6_jml' => 0, 'k6_persen' => 0.00,
                'persal_fas_jml' => 232, 'persal_fas_persen' => 0.00,
                'kf1_jml' => 0, 'kf1_persen' => 0.00,
                'kf_lengkap_jml' => 0, 'kf_lengkap_persen' => 0.00,
                'vit_a_jml' => 0, 'vit_a_persen' => 0.00,
                'is_locked' => false,
            ],
            [
                'no' => 4, 'kecamatan' => 'Sangatta Utara', 'puskesmas' => 'Sangatta Utara', 
                'sasaran_ibu' => 1,
                'k1_jml' => 0, 'k1_persen' => 0.00, 
                'k4_jml' => 0, 'k4_persen' => 0.00,
                'k6_jml' => 0, 'k6_persen' => 0.00,
                'persal_fas_jml' => 1, 'persal_fas_persen' => 100.00,
                'kf1_jml' => 0, 'kf1_persen' => 0.00,
                'kf_lengkap_jml' => 0, 'kf_lengkap_persen' => 0.00,
                'vit_a_jml' => 0, 'vit_a_persen' => 0.00,
                'is_locked' => false,
            ],
            [
                'no' => 5, 'kecamatan' => 'Sangatta Utara', 'puskesmas' => 'Teluk Lingga', 
                'sasaran_ibu' => 1281,
                'k1_jml' => 0, 'k1_persen' => 0.00, 
                'k4_jml' => 0, 'k4_persen' => 0.00,
                'k6_jml' => 0, 'k6_persen' => 0.00,
                'persal_fas_jml' => 1223, 'persal_fas_persen' => 0.00,
                'kf1_jml' => 0, 'kf1_persen' => 0.00,
                'kf_lengkap_jml' => 0, 'kf_lengkap_persen' => 0.00,
                'vit_a_jml' => 0, 'vit_a_persen' => 0.00,
                'is_locked' => false,
            ],
            [
                'no' => 6, 'kecamatan' => 'Rantau Pulung', 'puskesmas' => 'Rantau Pulung', 
                'sasaran_ibu' => 214,
                'k1_jml' => 0, 'k1_persen' => 0.00, 
                'k4_jml' => 0, 'k4_persen' => 0.00,
                'k6_jml' => 0, 'k6_persen' => 0.00,
                'persal_fas_jml' => 204, 'persal_fas_persen' => 0.00,
                'kf1_jml' => 0, 'kf1_persen' => 0.00,
                'kf_lengkap_jml' => 0, 'kf_lengkap_persen' => 0.00,
                'vit_a_jml' => 0, 'vit_a_persen' => 0.00,
                'is_locked' => false,
            ],
            [
                'no' => 7, 'kecamatan' => 'Kaliorang', 'puskesmas' => 'Kaliorang', 
                'sasaran_ibu' => 0,
                'k1_jml' => 0, 'k1_persen' => 0.00, 
                'k4_jml' => 0, 'k4_persen' => 0.00,
                'k6_jml' => 0, 'k6_persen' => 0.00,
                'persal_fas_jml' => 0, 'persal_fas_persen' => 0.00,
                'kf1_jml' => 0, 'kf1_persen' => 0.00,
                'kf_lengkap_jml' => 0, 'kf_lengkap_persen' => 0.00,
                'vit_a_jml' => 0, 'vit_a_persen' => 0.00,
                'is_locked' => false,
            ],
            // ... (lanjutkan memasukkan baris 8 hingga 21) ...
            
            [
                'no' => 21, 'kecamatan' => 'Batu Ampar', 'puskesmas' => 'Batu Ampar', 
                'sasaran_ibu' => 0,
                'k1_jml' => 0, 'k1_persen' => 0.00, 
                'k4_jml' => 0, 'k4_persen' => 0.00,
                'k6_jml' => 0, 'k6_persen' => 0.00,
                'persal_fas_jml' => 0, 'persal_fas_persen' => 0.00,
                'kf1_jml' => 0, 'kf1_persen' => 0.00,
                'kf_lengkap_jml' => 0, 'kf_lengkap_persen' => 0.00,
                'vit_a_jml' => 0, 'vit_a_persen' => 0.00,
                'is_locked' => false,
            ],
        ];
        
        return view('input_data.ibu_hamil_bersalin.index', compact('dataCakupan'));
    }

    /**
     * Menampilkan form untuk menambah data baru.
     * DITAMBAHKAN KEMBALI UNTUK MENGATASI ERROR UNDEFINED METHOD.
     */
    public function create()
    {
        // Data dummy untuk dropdown Puskesmas (seharusnya diambil dari tabel Data Master)
        $puskesmasList = [
            'Sangatta Selatan', 'Sepaso', 'Tepian Baru', 'Sangatta Utara', 'Teluk Lingga', 'Rantau Pulung', 'Kaliurang'
        ];
        
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return view('input_data.ibu_hamil_bersalin.create', compact('puskesmasList', 'months'));
    }

    /**
     * Menyimpan data baru yang di-submit dari form.
     * DITAMBAHKAN KEMBALI UNTUK KELENGKAPAN MODUL.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer',
            'bulan' => 'required|string',
            'puskesmas_id' => 'required',
            'sasaran_ibu' => 'required|integer|min:0',
            // ... Tambahkan validasi untuk semua field lainnya
        ]);
        
        // --- SIMULASI PROSES PENYIMPANAN DATA KE DATABASE ---
        // Contoh: IbuHamilBersalin::create($request->all());

        return redirect()->route('input_data.ibu_hamil_bersalin.index')->with('success', 'Data Ibu Hamil dan Bersalin berhasil ditambahkan.');
    }
}   