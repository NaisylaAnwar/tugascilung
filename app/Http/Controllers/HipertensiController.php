<?php

namespace App\Http\Controllers;

use App\Models\Hipertensi;
use Illuminate\Http\Request;

class HipertensiController extends Controller
{
    public function index()
    {
        $data = Hipertensi::where('tahun', '2023')->get();
        
        // Perhitungan Total Kabupaten
        $total = [
            'laki' => $data->sum('penderita_laki'),
            'perempuan' => $data->sum('penderita_perempuan'),
            'total_penderita' => $data->sum('total_penderita'),
            'scr_laki' => $data->sum('skrining_laki'),
            'scr_perempuan' => $data->sum('skrining_perempuan'),
            'scr_total' => $data->sum('skrining_total'),
        ];

        return view('hipertensi.index', compact('data', 'total'));
    }

    public function create()
{
    return view('hipertensi.create');
}

public function store(Request $request)
{
    $request->validate([
        'kecamatan' => 'required',
        'puskesmas' => 'required',
        'penderita_laki' => 'required|numeric',
        'penderita_perempuan' => 'required|numeric',
        'skrining_laki' => 'required|numeric',
        'skrining_perempuan' => 'required|numeric',
    ]);

    \App\Models\Hipertensi::create([
        'kecamatan' => $request->kecamatan,
        'puskesmas' => $request->puskesmas,
        'tahun' => '2023',
        'penderita_laki' => $request->penderita_laki,
        'penderita_perempuan' => $request->penderita_perempuan,
        'total_penderita' => $request->penderita_laki + $request->penderita_perempuan,
        'skrining_laki' => $request->skrining_laki,
        'skrining_perempuan' => $request->skrining_perempuan,
        'skrining_total' => $request->skrining_laki + $request->skrining_perempuan,
    ]);

    return redirect()->route('hipertensi.index')->with('success', 'Data berhasil ditambahkan!');
}
}