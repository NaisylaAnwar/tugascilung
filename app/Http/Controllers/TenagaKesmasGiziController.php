<?php

namespace App\Http\Controllers;

use App\Models\TenagaKesmasGizi;
use Illuminate\Http\Request;

class TenagaKesmasGiziController extends Controller
{
    // Halaman Tabel Utama
    public function index()
    {
        $data = TenagaKesmasGizi::all();
        return view('kesmas_gizi.index', compact('data'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('kesmas_gizi.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja' => 'required|string',
            'kesmas_l' => 'required|numeric',
            'kesmas_p' => 'required|numeric',
            'kesling_l' => 'required|numeric',
            'kesling_p' => 'required|numeric',
            'gizi_l' => 'required|numeric',
            'gizi_p' => 'required|numeric',
        ]);

        TenagaKesmasGizi::create($request->all());

        return redirect()->route('kesmas_gizi.index')->with('success', 'Data berhasil ditambahkan!');
    }
}