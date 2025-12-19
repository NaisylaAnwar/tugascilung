<?php

namespace App\Http\Controllers;

use App\Models\SaranaProduksiFarmasi;
use Illuminate\Http\Request;

class SaranaProduksiFarmasiController extends Controller
{
    // Halaman Tabel Utama (sesuai gambar: Sarana Produksi)
    public function index()
    {
        // View Path: resources/views/produksi_farmasi/index.blade.php
        $data = SaranaProduksiFarmasi::all();
        return view('produksi_farmasi.index', compact('data')); 
    }
    // Karena Anda minta kosong, fungsi store/create/edit/update dihilangkan
}