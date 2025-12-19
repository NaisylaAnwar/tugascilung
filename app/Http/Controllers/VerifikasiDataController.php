<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerifikasiDataController extends Controller
{
    /**
     * Menampilkan halaman indeks Verifikasi Data.
     * Route: /verifikasi-data (verifikasi-data.index)
     */
    public function index()
    {
        // View yang dipanggil sesuai dengan lokasi file Anda: 
        // resources/views/verifikasi-data/index.blade.php
        return view('verifikasi-data.index');
    }
    
    // Anda bisa menambahkan method lain seperti 'verifikasi' atau 'tolak' di sini
}