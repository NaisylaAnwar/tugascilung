<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Neonatal;

class NeonatalController extends Controller
{
    /**
     * Menampilkan halaman index data neonatal.
     * * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request) // <-- PASTIKAN METHOD INI ADA!
    {
        $tahun = $request->input('tahun', date('Y')); 

        $data_neonatal = Neonatal::where('tahun', $tahun)
                                  ->orderBy('id', 'asc')
                                  ->get();

        return view('neonatal.index', compact('data_neonatal', 'tahun'));
    }

    // Method create
    public function create()
    {
        return view('neonatal.create');
    }
    
    // Method store
    public function store(Request $request)
    {
        // ... (Logika validasi dan simpan data) ...
        return redirect()->route('neonatal.index')
                         ->with('success', 'Data Neonatal berhasil ditambahkan!');
    }

    // Method toggleLockData (sebelumnya sudah dibuat)
    public function toggleLockData(Neonatal $neonatal)
    {
        $neonatal->lock_data = !$neonatal->lock_data;
        $neonatal->save();

        return response()->json(['success' => true, 'lock_data' => $neonatal->lock_data]);
    }

    // Method toggleLockUpload (sebelumnya sudah dibuat)
    public function toggleLockUpload(Neonatal $neonatal)
    {
        $neonatal->lokasi_upload = !$neonatal->lokasi_upload;
        $neonatal->save();

        return response()->json(['success' => true, 'lokasi_upload' => $neonatal->lokasi_upload]);
    }
}