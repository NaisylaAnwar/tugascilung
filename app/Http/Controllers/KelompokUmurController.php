<?php

namespace App\Http\Controllers;

use App\Models\KelompokUmur; // Import model ini beb!
use Illuminate\Http\Request;

class KelompokUmurController extends Controller
{
    public function index()
{
    $data = \App\Models\KelompokUmur::all();
    // Sesuaikan jadi kelompok_umur.index
    return view('kelompok-umur.index', compact('data'));
}

public function create()
{
    // Sesuaikan jadi kelompok_umur.create
    return view('kelompok-umur.create');
}

    public function store(Request $request)
    {
        $request->validate([
            'kelompok_umur' => 'required',
            'laki_laki' => 'required|numeric',
            'perempuan' => 'required|numeric',
        ]);

        // Hitung otomatis sebelum simpan
        $total = $request->laki_laki + $request->perempuan;
        $rasio = ($request->perempuan > 0) ? ($request->laki_laki / $request->perempuan) * 100 : 0;

        KelompokUmur::create([
            'kelompok_umur' => $request->kelompok_umur,
            'laki_laki' => $request->laki_laki,
            'perempuan' => $request->perempuan,
            'laki_perempuan' => $total,
            'rasio_jenis_kelamin' => $rasio,
        ]);

        return redirect()->route('kelompok-umur.index')->with('success', 'Data berhasil ditambahkan!');
    }
}