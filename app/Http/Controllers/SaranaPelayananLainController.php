<?php

namespace App\Http\Controllers;

use App\Models\SaranaPelayananLain;
use Illuminate\Http\Request;

class SaranaPelayananLainController extends Controller
{
    public function index()
    {
        // Sesuaikan jika Anda menggunakan data, saat ini kosong
        $data = SaranaPelayananLain::all(); 
        return view('pelayanan_lain.index', compact('data')); 
    }
}