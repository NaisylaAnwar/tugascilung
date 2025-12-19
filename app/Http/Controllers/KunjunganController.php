<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;

class KunjunganController extends Controller
{
    // Menampilkan halaman utama tabel
    public function index()
    {
        $dataKunjungan = Kunjungan::all();
        return view('kunjungan.index', compact('dataKunjungan'));
    }

    // Menampilkan halaman form tambah data (Halaman Baru)
    public function create()
    {
        return view('kunjungan.create');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $request->validate([
            'kecamatan' => 'required|string',
            'puskesmas' => 'required|string',
            'rj_laki' => 'required|numeric|min:0',
            'rj_perempuan' => 'required|numeric|min:0',
            'ri_laki' => 'required|numeric|min:0',
            'ri_perempuan' => 'required|numeric|min:0',
        ]);

        // Hitung-hitungan otomatis
        $rj_total = $request->rj_laki + $request->rj_perempuan;
        $ri_total = $request->ri_laki + $request->ri_perempuan;
        $total_laki = $request->rj_laki + $request->ri_laki;
        $total_perempuan = $request->rj_perempuan + $request->ri_perempuan;
        $total_semua = $rj_total + $ri_total;

        Kunjungan::create([
            'kecamatan' => $request->kecamatan,
            'puskesmas' => $request->puskesmas,
            'rj_laki' => $request->rj_laki,
            'rj_perempuan' => $request->rj_perempuan,
            'rj_total' => $rj_total,
            'ri_laki' => $request->ri_laki,
            'ri_perempuan' => $request->ri_perempuan,
            'ri_total' => $ri_total,
            'total_laki' => $total_laki,
            'total_perempuan' => $total_perempuan,
            'total_semua' => $total_semua,
            'lock_data' => false,
            'lock_upload' => false,
        ]);

        return redirect()->route('kunjungan.index')->with('success', 'Data Kunjungan berhasil ditambahkan!');
    }

    // Upload file
    public function upload(Request $request) {
        if ($request->hasFile('file_kunjungan')) {
            $path = $request->file('file_kunjungan')->store('uploads/kunjungan', 'public');
            return back()->with('success', 'File berhasil diupload!');
        }
        return back()->with('error', 'Pilih file dulu beb!');
    }

    // Update Lock Checkbox
    public function updateLock(Request $request, $id) {
        $item = Kunjungan::findOrFail($id);
        $item->{$request->type} = $request->status;
        $item->save();
        return response()->json(['success' => true]);
    }
}