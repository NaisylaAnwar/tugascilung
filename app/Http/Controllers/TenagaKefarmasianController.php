<?php

namespace App\Http\Controllers;

use App\Models\TenagaKefarmasian;
use Illuminate\Http\Request;

class TenagaKefarmasianController extends Controller
{
    // Halaman Tabel Utama
    public function index()
    {
        $data = TenagaKefarmasian::all();
        return view('kefarmasian.index', compact('data'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('kefarmasian.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja' => 'required|string',
            'teknis_farmasi_l' => 'required|numeric',
            'teknis_farmasi_p' => 'required|numeric',
            'apoteker_l' => 'required|numeric',
            'apoteker_p' => 'required|numeric',
        ]);

        TenagaKefarmasian::create($request->all());

        return redirect()->route('kefarmasian.index')->with('success', 'Data Tenaga Kefarmasian berhasil ditambahkan!');
    }
}