<?php

namespace App\Http\Controllers;

use App\Models\TenagaMedis;
use Illuminate\Http\Request;

class TenagaMedisController extends Controller
{
    // Halaman Tabel Utama
    public function index()
    {
        $data = TenagaMedis::all();
        return view('tenaga_medis.index', compact('data'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('tenaga_medis.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja' => 'required|string',
            'dr_spesialis_l' => 'required|numeric',
            'dr_spesialis_p' => 'required|numeric',
            'dokter_l' => 'required|numeric',
            'dokter_p' => 'required|numeric',
            'drg_spesialis_l' => 'required|numeric',
            'drg_spesialis_p' => 'required|numeric',
            'dokter_gigi_l' => 'required|numeric',
            'dokter_gigi_p' => 'required|numeric',
        ]);

        TenagaMedis::create($request->all());

        return redirect()->route('tenaga_medis.index')->with('success', 'Data Tenaga Medis berhasil ditambahkan!');
    }
}