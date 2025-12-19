<?php

namespace App\Http\Controllers;

use App\Models\TenagaPerawatBidan;
use Illuminate\Http\Request;

class TenagaPerawatBidanController extends Controller
{
    // Halaman Tabel Utama
    public function index()
    {
        $data = TenagaPerawatBidan::all();
        return view('perawat_bidan.index', compact('data'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('perawat_bidan.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja' => 'required|string',
            'perawat_l' => 'required|numeric',
            'perawat_p' => 'required|numeric',
            'kebidanan_total' => 'required|numeric',
        ]);

        TenagaPerawatBidan::create($request->all());

        return redirect()->route('perawat_bidan.index')->with('success', 'Data Keperawatan dan Kebidanan berhasil ditambahkan!');
    }
}