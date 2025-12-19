<?php

namespace App\Http\Controllers;

use App\Models\TenagaBiomedika;
use Illuminate\Http\Request;

class TenagaBiomedikaController extends Controller
{
    // Halaman Utama (Tabel sesuai gambar kamu)
    public function index()
    {
        $data = TenagaBiomedika::all();
        return view('biomedika.index', compact('data'));
    }

    // Halaman Form Tambah Data
    public function create()
    {
        return view('biomedika.create');
    }

    // Proses Simpan Data ke Database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'unit_kerja' => 'required|string',
            'lab_medik_l' => 'required|numeric',
            'lab_medik_p' => 'required|numeric',
            'biomedika_l' => 'required|numeric',
            'biomedika_p' => 'required|numeric',
            'terapi_fisik_l' => 'required|numeric',
            'terapi_fisik_p' => 'required|numeric',
            'teknis_medik_l' => 'required|numeric',
            'teknis_medik_p' => 'required|numeric',
        ]);

        // Simpan data
        TenagaBiomedika::create($request->all());

        // Kembali ke halaman tabel dengan pesan sukses
        return redirect()->route('biomedika.index')->with('success', 'Data berhasil ditambahkan!');
    }
}