<?php

namespace App\Http\Controllers;

use App\Models\Puskesmas;
use Illuminate\Http\Request;

class PuskesmasController extends Controller
{
    // Halaman Tabel Utama
    public function index()
    {
        $data = Puskesmas::all();
        // View Path: resources/views/puskesmas/index.blade.php
        return view('puskesmas.index', compact('data')); 
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('puskesmas.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja' => 'required|string',
            'jumlah_puskesmas' => 'required|numeric',
            'jumlah_pustu' => 'required|numeric',
            'jumlah_poskesdes' => 'required|numeric',
        ]);

        Puskesmas::create($request->all());

        return redirect()->route('puskesmas.index')->with('success', 'Data Puskesmas dan Jaringannya berhasil ditambahkan!');
    }
}