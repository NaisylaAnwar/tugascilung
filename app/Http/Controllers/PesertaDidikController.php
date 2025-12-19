<?php

namespace App\Http\Controllers;

use App\Models\PesertaDidik;
use Illuminate\Http\Request;

class PesertaDidikController extends Controller
{
    /**
     * Tampilkan halaman indeks Peserta Didik.
     */
    public function index()
    {
        $dataPeserta = PesertaDidik::where('tahun', '2023')
            ->orderBy('kecamatan')
            ->orderBy('puskesmas')
            ->get();
            
        // Hitung total untuk baris terakhir
        $totals = [
            'sdmi_kelas1_jml_peserta' => $dataPeserta->sum('sdmi_kelas1_jml_peserta'),
            'sdmi_kelas1_mendapat_pelayanan' => $dataPeserta->sum('sdmi_kelas1_mendapat_pelayanan'),
            // ... total untuk kelas lain bisa ditambahkan
        ];
        
        return view('peserta-didik.index', compact('dataPeserta', 'totals'));
    }

    /**
     * Logika untuk mengupdate status Lock Data/Lock Upload (AJAX)
     */
    public function updateLockStatus(Request $request, $id)
    {
        $request->validate([
            'kolom' => 'required|in:lock_data,lock_upload',
            'status' => 'required|boolean',
        ]);

        $data = PesertaDidik::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->{$request->kolom} = $request->status;
        $data->save();

        return response()->json(['message' => 'Status berhasil diupdate'], 200);
    }

    // ... di dalam PesertaDidikController.php

    /**
     * Tampilkan form untuk membuat data Peserta Didik baru.
     */
    public function create()
    {
        return view('peserta-didik.create');
    }

    /**
     * Simpan data Peserta Didik yang baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'kecamatan' => 'required|string|max:255',
            'puskesmas' => 'required|string|max:255',
            'tahun' => 'required|digits:4',
            
            // SD/MI
            'sdmi_kelas1_jml_peserta' => 'required|integer|min:0',
            'sdmi_kelas1_mendapat_pelayanan' => 'required|integer|min:0|lte:sdmi_kelas1_jml_peserta',
            
            // SMP/MTs
            'smpmts_kelas7_jml_peserta' => 'required|integer|min:0',
            'smpmts_kelas7_mendapat_pelayanan' => 'required|integer|min:0|lte:smpmts_kelas7_jml_peserta',
            
            // SMA/MA
            'smama_kelas10_jml_peserta' => 'required|integer|min:0',
            'smama_kelas10_mendapat_pelayanan' => 'required|integer|min:0|lte:smama_kelas10_jml_peserta',
        ]);
        
        // 2. Hitung Persentase
        $calculatePersen = function ($jml, $layanan) {
            return $jml > 0 ? ($layanan / $jml) * 100 : 0.00;
        };

        // 3. Simpan Data
        PesertaDidik::create([
            'tahun' => $validatedData['tahun'],
            'kecamatan' => $validatedData['kecamatan'],
            'puskesmas' => $validatedData['puskesmas'],

            'sdmi_kelas1_jml_peserta' => $validatedData['sdmi_kelas1_jml_peserta'],
            'sdmi_kelas1_mendapat_pelayanan' => $validatedData['sdmi_kelas1_mendapat_pelayanan'],
            'sdmi_kelas1_persen' => $calculatePersen($validatedData['sdmi_kelas1_jml_peserta'], $validatedData['sdmi_kelas1_mendapat_pelayanan']),

            'smpmts_kelas7_jml_peserta' => $validatedData['smpmts_kelas7_jml_peserta'],
            'smpmts_kelas7_mendapat_pelayanan' => $validatedData['smpmts_kelas7_mendapat_pelayanan'],
            'smpmts_kelas7_persen' => $calculatePersen($validatedData['smpmts_kelas7_jml_peserta'], $validatedData['smpmts_kelas7_mendapat_pelayanan']),

            'smama_kelas10_jml_peserta' => $validatedData['smama_kelas10_jml_peserta'],
            'smama_kelas10_mendapat_pelayanan' => $validatedData['smama_kelas10_mendapat_pelayanan'],
            'smama_kelas10_persen' => $calculatePersen($validatedData['smama_kelas10_jml_peserta'], $validatedData['smama_kelas10_mendapat_pelayanan']),
            
            'lock_data' => false,
            'lock_upload' => false,
        ]);
        
        // 4. Redirect dan Notifikasi
        return redirect()->route('peserta-didik.index')
                         ->with('success', 'Data Peserta Didik baru berhasil ditambahkan.');
    }
}