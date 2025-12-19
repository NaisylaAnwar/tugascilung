<?php

namespace App\Http\Controllers;

use App\Models\PelayananLansia;
use Illuminate\Http\Request;

class PelayananLansiaController extends Controller
{
    /**
     * Tampilkan halaman indeks Pelayanan Lansia.
     */
    public function index()
    {
        $dataLansia = PelayananLansia::where('tahun', '2023')
            ->orderBy('kecamatan')
            ->orderBy('puskesmas')
            ->get();
            
        // Hitung total untuk baris terakhir
        $totals = [
            'sasaran_laki' => $dataLansia->sum('sasaran_laki'),
            'sasaran_perempuan' => $dataLansia->sum('sasaran_perempuan'),
            'layanan_laki' => $dataLansia->sum('layanan_laki'),
            'layanan_perempuan' => $dataLansia->sum('layanan_perempuan'),
            // ... total lainnya
        ];
        
        return view('pelayanan-lansia.index', compact('dataLansia', 'totals'));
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

        $data = PelayananLansia::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $data->{$request->kolom} = $request->status;
        $data->save();

        return response()->json(['message' => 'Status berhasil diupdate'], 200);
    }

    /**
     * Tampilkan form tambah data lansia.
     */
    public function create()
    {
        return view('pelayanan-lansia.create');
    }

    /**
     * Simpan data lansia baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kecamatan' => 'required|string',
            'puskesmas' => 'required|string',
            'tahun' => 'required|digits:4',
            'sasaran_laki' => 'required|integer|min:0',
            'sasaran_perempuan' => 'required|integer|min:0',
            'layanan_laki' => 'required|integer|min:0|lte:sasaran_laki',
            'layanan_perempuan' => 'required|integer|min:0|lte:sasaran_perempuan',
        ]);

        $sasaran_total = $validated['sasaran_laki'] + $validated['sasaran_perempuan'];
        $layanan_total = $validated['layanan_laki'] + $validated['layanan_perempuan'];

        PelayananLansia::create([
            'kecamatan' => $validated['kecamatan'],
            'puskesmas' => $validated['puskesmas'],
            'tahun' => $validated['tahun'],
            'sasaran_laki' => $validated['sasaran_laki'],
            'sasaran_perempuan' => $validated['sasaran_perempuan'],
            'sasaran_total' => $sasaran_total,
            'layanan_laki' => $validated['layanan_laki'],
            'layanan_laki_persen' => $validated['sasaran_laki'] > 0 ? ($validated['layanan_laki'] / $validated['sasaran_laki']) * 100 : 0,
            'layanan_perempuan' => $validated['layanan_perempuan'],
            'layanan_perempuan_persen' => $validated['sasaran_perempuan'] > 0 ? ($validated['layanan_perempuan'] / $validated['sasaran_perempuan']) * 100 : 0,
            'layanan_total' => $layanan_total,
            'layanan_total_persen' => $sasaran_total > 0 ? ($layanan_total / $sasaran_total) * 100 : 0,
            'lock_data' => false,
            'lock_upload' => false,
        ]);

        return redirect()->route('pelayanan-lansia.index')->with('success', 'Data berhasil ditambahkan!');
    }
}