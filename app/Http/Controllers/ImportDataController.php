<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Agar tidak error 'Undefined type DB' lagi

class ImportDataController extends Controller
{
    public function index()
    {
        return view('import_data.index');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        // Logika menangkap file dan menampilkannya sebagai preview
        return view('import_data.index', [
            'preview' => true,
            'tahun' => $request->tahun,
            'program' => $request->program
        ]);
    }

    public function confirm()
    {
        // Logika memindahkan data dari temp ke tabel asli
        return redirect()->route('import_data.index')->with('success', 'Data berhasil di-import!');
    }
}
