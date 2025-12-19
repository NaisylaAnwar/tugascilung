<?php

namespace App\Http\Controllers;

use App\Models\TenagaPenunjang;
use Illuminate\Http\Request;

class TenagaPenunjangController extends Controller
{
    // Halaman Tabel Utama
    public function index()
    {
        $data = TenagaPenunjang::all();
        return view('penunjang.index', compact('data'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('penunjang.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja' => 'required|string',
            'struktural_l' => 'required|numeric',
            'struktural_p' => 'required|numeric',
            'pendidik_l' => 'required|numeric',
            'pendidik_p' => 'required|numeric',
            'manajemen_l' => 'required|numeric',
            'manajemen_p' => 'required|numeric',
        ]);

        TenagaPenunjang::create($request->all());

        return redirect()->route('penunjang.index')->with('success', 'Data Tenaga Penunjang berhasil ditambahkan!');
    }
}