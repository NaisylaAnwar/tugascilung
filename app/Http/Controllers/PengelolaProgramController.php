<?php

namespace App\Http\Controllers;

use App\Models\PengelolaProgram;
use Illuminate\Http\Request;

class PengelolaProgramController extends Controller
{
    public function index()
    {
        $data = PengelolaProgram::all();
        return view('pengelola_program.index', compact('data'));
    }

    public function store(Request $request)
    {
        PengelolaProgram::create($request->all());
        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        PengelolaProgram::find($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

    public function create()
{
    // Mengambil data program jika nanti mau dinamis dari database
    $programs = ['Ibu Hamil Dan Bersalin', 'Kelahiran', 'Diabetes', 'Hipertensi', 'Posyandu'];
    return view('pengelola_program.create', compact('programs'));
}
}
