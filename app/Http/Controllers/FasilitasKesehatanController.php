<?php

namespace App\Http\Controllers;

use App\Models\FasilitasKesehatan;
use Illuminate\Http\Request;

class FasilitasKesehatanController extends Controller
{
    public function index()
    {
        $data = FasilitasKesehatan::all();
        return view('fasilitas-kesehatan.index', compact('data'));
    }

    public function create()
    {
        return view('fasilitas-kesehatan.create');
    }

    public function store(Request $request)
    {
        $total = $request->kemenkes + $request->pem_prov + $request->pem_kab_kota + 
                 $request->tni_polri + $request->bumn + $request->swasta + $request->ormas;

        FasilitasKesehatan::create(array_merge($request->all(), ['jumlah' => $total]));

        return redirect()->route('fasilitas-kesehatan.index')->with('success', 'Data Berhasil Ditambah!');
    }
}
