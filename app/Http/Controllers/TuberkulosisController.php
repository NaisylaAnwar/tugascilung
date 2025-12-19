<?php

namespace App\Http\Controllers;

use App\Models\Tuberkulosis; 
use Illuminate\Http\Request;

class TuberkulosisController extends Controller
{
    public function index()
    {
        // Mengambil data tahun 2023
        $data = Tuberkulosis::where('tahun', '2023')->get();
        
        // Hitung total untuk footer
        $total = [
            'terduga' => $data->sum('jumlah_terduga'),
            'laki' => $data->sum('kasus_laki'),
            'perempuan' => $data->sum('kasus_perempuan'),
            'keseluruhan' => $data->sum('kasus_total'),
            'anak' => $data->sum('kasus_anak'),
        ];

        return view('tuberkulosis.index', compact('data', 'total'));
    }
}