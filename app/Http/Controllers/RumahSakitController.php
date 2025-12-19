<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    // Halaman Tabel Utama (sesuai gambar: Rumah Sakit)
    public function index()
    {
        $data = RumahSakit::all();
        // Ubah view path dari 'fasilitas.rumahsakit.index' menjadi 'rumahsakit.index'
        return view('rumahsakit.index', compact('data')); 
    }

    // Halaman Form Tambah Data (Opsional)
    public function create()
    {
        // Ubah view path dari 'fasilitas.rumahsakit.create' menjadi 'rumahsakit.create'
        return view('rumahsakit.create');
    }

    // Proses Simpan (Route Name akan diubah di Langkah 3)
    public function store(Request $request)
    {
        $request->validate([
            'nama_rs' => 'required|string|max:255',
            'tipe_rs' => 'nullable|string',
            'kepemilikan' => 'nullable|string',
            'alamat' => 'nullable|string',
        ]);

        RumahSakit::create($request->all());

        // Ubah route redirect ke nama route yang lebih sederhana
        return redirect()->route('rs.index')->with('success', 'Data Rumah Sakit berhasil ditambahkan!');
    }
}