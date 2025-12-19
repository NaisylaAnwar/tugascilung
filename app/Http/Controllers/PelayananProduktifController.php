<?php

namespace App\Http\Controllers;

use App\Models\PelayananProduktif;
use Illuminate\Http\Request;

class PelayananProduktifController extends Controller
{
    public function index()
{
    // Ambil data tahun 2023
    $dataProduktif = PelayananProduktif::where('tahun', '2023')
        ->orderBy('kecamatan', 'asc')
        ->get();

    $totals = [
        'sasaran_laki' => $dataProduktif->sum('sasaran_laki'),
        'sasaran_perempuan' => $dataProduktif->sum('sasaran_perempuan'),
        'sasaran_total' => $dataProduktif->sum('sasaran_total'),
        'standar_laki' => $dataProduktif->sum('standar_laki'),
        'standar_perempuan' => $dataProduktif->sum('standar_perempuan'),
        'standar_total' => $dataProduktif->sum('standar_total'),
        'berisiko_laki' => $dataProduktif->sum('berisiko_laki'),
        'berisiko_perempuan' => $dataProduktif->sum('berisiko_perempuan'),
        'berisiko_total' => $dataProduktif->sum('berisiko_total'),
    ];

    return view('pelayanan-produktif.index', compact('dataProduktif', 'totals'));
}

    /**
     * Tampilkan form untuk membuat data Pelayanan Produktif baru.
     */
    public function create()
    {
        // Anda bisa mengambil daftar Kecamatan/Puskesmas jika perlu untuk dropdown
        // Saat ini, kita asumsikan input manual.
        return view('pelayanan-produktif.create');
    }

    /**
     * Simpan data Pelayanan Produktif yang baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'kecamatan' => 'required|string|max:255',
            'puskesmas' => 'required|string|max:255',
            'tahun' => 'required|digits:4',
            
            // Sasaran
            'sasaran_laki' => 'required|integer|min:0',
            'sasaran_perempuan' => 'required|integer|min:0',
            
            // Standar
            'standar_laki' => 'required|integer|min:0',
            'standar_perempuan' => 'required|integer|min:0',
            
            // Berisiko
            'berisiko_laki' => 'required|integer|min:0',
            'berisiko_perempuan' => 'required|integer|min:0',
        ]);

        // 2. Hitung Total dan Persentase
        $sasaran_total = $validatedData['sasaran_laki'] + $validatedData['sasaran_perempuan'];
        $standar_total = $validatedData['standar_laki'] + $validatedData['standar_perempuan'];
        $berisiko_total = $validatedData['berisiko_laki'] + $validatedData['berisiko_perempuan'];
        
        // Perhitungan Persentase
        $persen = $this->calculatePercentages($validatedData, $sasaran_total, $standar_total, $berisiko_total);

        // 3. Gabungkan dan Simpan Data
        PelayananProduktif::create(array_merge($validatedData, [
            'sasaran_total' => $sasaran_total,
            'standar_total' => $standar_total,
            'berisiko_total' => $berisiko_total,
            
            // Persentase
            'standar_laki_persen' => $persen['standar_laki_persen'],
            'standar_perempuan_persen' => $persen['standar_perempuan_persen'],
            'standar_total_persen' => $persen['standar_total_persen'],
            'berisiko_laki_persen' => $persen['berisiko_laki_persen'],
            'berisiko_perempuan_persen' => $persen['berisiko_perempuan_persen'],
            'berisiko_total_persen' => $persen['berisiko_total_persen'],
            
            // Set default lock status ke false
            'lock_data' => false,
            'lock_upload' => false,
        ]));
        
        // 4. Redirect dan Notifikasi
        return redirect()->route('pelayanan-produktif.index')
                         ->with('success', 'Data Pelayanan Produktif baru berhasil ditambahkan.');
    }

    /**
     * Fungsi Helper untuk menghitung semua persentase
     */
    protected function calculatePercentages(array $data, $sasaran_total, $standar_total, $berisiko_total)
    {
        return [
            // Persentase Standar (dihitung dari Sasaran)
            'standar_laki_persen' => $data['sasaran_laki'] > 0 ? ($data['standar_laki'] / $data['sasaran_laki']) * 100 : 0.00,
            'standar_perempuan_persen' => $data['sasaran_perempuan'] > 0 ? ($data['standar_perempuan'] / $data['sasaran_perempuan']) * 100 : 0.00,
            'standar_total_persen' => $sasaran_total > 0 ? ($standar_total / $sasaran_total) * 100 : 0.00,

            // Persentase Berisiko (dihitung dari Standar)
            'berisiko_laki_persen' => $data['standar_laki'] > 0 ? ($data['berisiko_laki'] / $data['standar_laki']) * 100 : 0.00,
            'berisiko_perempuan_persen' => $data['standar_perempuan'] > 0 ? ($data['berisiko_perempuan'] / $data['standar_perempuan']) * 100 : 0.00,
            'berisiko_total_persen' => $standar_total > 0 ? ($berisiko_total / $standar_total) * 100 : 0.00,
        ];
    }
}