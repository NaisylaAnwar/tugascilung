<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataMasterController extends Controller
{
    // Halaman Resume
    public function resume()
    {
        return view('datamaster.resume');
    }

    // Halaman Jumlah Tenaga Biomedika, Keterapian Fisik, dan KeteknisanMedik
    public function biomedika()
    {
        return view('datamaster.tenaga_biomedika');
    }
}
