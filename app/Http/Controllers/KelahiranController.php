<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelahiran;

class KelahiranController extends Controller
{
    // ... (method index sudah ada) ...
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y')); 

        $data_kelahiran = Kelahiran::where('tahun', $tahun)
                                  ->orderBy('id', 'asc')
                                  ->get();

        return view('kelahiran.index', compact('data_kelahiran', 'tahun'));
    }

    /**
     * Menampilkan form untuk membuat data kelahiran baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Akan menampilkan form input
        return view('kelahiran.create');
    }

    /**
     * Menyimpan data kelahiran yang baru dari form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'kecamatan_nama' => 'required|string|max:100',
            'puskesmas_nama' => 'required|string|max:100',
            'lk_hidup' => 'required|integer|min:0',
            'lk_mati' => 'required|integer|min:0',
            'pr_hidup' => 'required|integer|min:0',
            'pr_mati' => 'required|integer|min:0',
        ]);

        // 2. Simpan Data ke Database
        // Catatan: Kolom lokasi_upload dan file_download akan otomatis menggunakan default(false)
        Kelahiran::create([
            'tahun' => $request->tahun,
            'kecamatan_nama' => $request->kecamatan_nama,
            'puskesmas_nama' => $request->puskesmas_nama,
            'lk_hidup' => $request->lk_hidup,
            'lk_mati' => $request->lk_mati,
            'pr_hidup' => $request->pr_hidup,
            'pr_mati' => $request->pr_mati,
        ]);

        // 3. Redirect kembali ke halaman utama dengan pesan sukses
        return redirect()->route('kelahiran.index')
                         ->with('success', 'Data Kelahiran berhasil ditambahkan!');
    }
}