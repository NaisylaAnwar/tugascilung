<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SasaranIbuHamilController extends Controller
{
    public function index()
    {
        // Di sini Anda bisa mengambil data sasaran ibu hamil dari database jika ada
        // Contoh: $dataSasaran = SasaranIbuHamil::latest()->get();
        
        return view('sasaran.ibu_hamil.index');
    }
    public function create()
{
    return view('sasaran.ibu_hamil.create');
}
    // Anda bisa tambahkan method lain seperti import, filter, dll. di sini.
}