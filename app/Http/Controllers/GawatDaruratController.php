<?php

namespace App\Http\Controllers;

use App\Models\GawatDarurat; // Pastikan model ini sudah di-import
use Illuminate\Http\Request;

class GawatDaruratController extends Controller
{
    /**
     * Menampilkan halaman utama (Daftar RS)
     */
    public function index()
    {
        // Mengambil semua data dari database
        $data = GawatDarurat::all();
        
        // Mengirim data ke view index
        return view('gawat-darurat.index', compact('data'));
    }

    /**
     * Menampilkan form tambah data
     */
    public function create()
    {
        return view('gawat-darurat.create');
    }

    /**
     * Logika menyimpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_rs' => 'required',
            'jumlah_total' => 'required|numeric',
            'jumlah_level_1' => 'required|numeric',
        ]);

        // Hitung persentase otomatis
        $persentase = ($request->jumlah_total > 0) 
            ? ($request->jumlah_level_1 / $request->jumlah_total) * 100 
            : 0;

        GawatDarurat::create([
            'nama_rs' => $request->nama_rs,
            'jumlah_total' => $request->jumlah_total,
            'jumlah_level_1' => $request->jumlah_level_1,
            'persentase' => $persentase
        ]);

        return redirect()->route('gawat-darurat.index')->with('success', 'Data RS Berhasil Ditambah!');
    }
}