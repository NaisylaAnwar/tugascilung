<?php

namespace App\Http\Controllers;

use App\Models\Posyandu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PosyanduController extends Controller
{
    public function index()
    {
        $data = Posyandu::all();
        return view('posyandu.index', compact('data'));
    }

    public function create()
    {
        return view('posyandu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'puskesmas' => 'required',
        ]);

        Posyandu::create($request->all());

        return redirect()->route('posyandu.index')->with('success', 'Data Posyandu berhasil ditambah!');
    }

    public function upload(Request $request)
{
    // 1. Validasi file harus ada dan formatnya benar
    $request->validate([
        'file_import' => 'required|mimes:xlsx,xls,csv|max:2048',
    ]);

    if ($request->hasFile('file_import')) {
        $file = $request->file('file_import');
        
        // 2. Simpan file ke folder storage/app/public/uploads
        $path = $file->store('uploads', 'public');

        // Di sini nanti kamu bisa pasang logika Excel::import(...) 
        // kalau sudah install library-nya.

        return redirect()->back()->with('success', 'File berhasil diunggah ke: ' . $path);
    }

    return redirect()->back()->with('error', 'Gagal mengunggah file.');
}
}