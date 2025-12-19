<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KesehatanBalita;

class KesehatanBalitaController extends Controller
{
    /**
     * Menampilkan halaman index data Kesehatan Balita (Tanpa filter tahun).
     */
    public function index()
    {
        // Ambil semua data karena filter tahun dihilangkan
        $data_balita = KesehatanBalita::orderBy('id', 'asc')->get();

        return view('kesehatan_balita.index', compact('data_balita'));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('kesehatan_balita.create');
    }

    /**
     * Menyimpan data baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kecamatan_nama' => 'required|string|max:100',
            'puskesmas_nama' => 'required|string|max:100',
            
            'sasaran_balita_0_59' => 'required|integer|min:0',
            'sasaran_anak_12_59' => 'required|integer|min:0',
            
            'balita_buku_kia_jumlah' => 'required|integer|min:0|lte:sasaran_balita_0_59',
            'balita_dipantau_tumbang_jumlah' => 'required|integer|min:0|lte:sasaran_balita_0_59',
            'balita_dilayani_sdidtk_jumlah' => 'required|integer|min:0|lte:sasaran_anak_12_59',
            'balita_dilayani_mtbs_jumlah' => 'required|integer|min:0|lte:sasaran_balita_0_59',
        ]);

        KesehatanBalita::create($request->all());

        return redirect()->route('kesehatan_balita.index')
                         ->with('success', 'Data Kesehatan Balita berhasil ditambahkan!');
    }
    
    /**
     * Toggle status lock_data.
     */
    public function toggleLockData(KesehatanBalita $kesehatanBalita)
    {
        $kesehatanBalita->lock_data = !$kesehatanBalita->lock_data;
        $kesehatanBalita->save();

        return response()->json(['success' => true, 'lock_data' => $kesehatanBalita->lock_data]);
    }

    /**
     * Toggle status lock_upload.
     */
    public function toggleLockUpload(KesehatanBalita $kesehatanBalita)
    {
        $kesehatanBalita->lock_upload = !$kesehatanBalita->lock_upload;
        $kesehatanBalita->save();

        return response()->json(['success' => true, 'lock_upload' => $kesehatanBalita->lock_upload]);
    }
}