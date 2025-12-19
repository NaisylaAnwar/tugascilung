<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaternalDeath; // Pastikan baris ini ada agar tidak error

class MaternalDeathController extends Controller
{
    // 1. Menampilkan Halaman Utama (Tabel)
    public function index()
    {
        $deaths = MaternalDeath::all();
        return view('maternal_death.index', compact('deaths'));
    }

    // 2. Menampilkan Halaman Form Tambah Data
    public function create()
    {
        return view('maternal_death.create');
    }

    // 3. Menyimpan Data Baru dari Form Create
    public function store(Request $request)
    {
        $request->validate([
            'kecamatan' => 'required',
            'puskesmas' => 'required',
            'lahir_hidup' => 'required|numeric',
            'kematian_hamil' => 'required|numeric',
            'kematian_bersalin' => 'required|numeric',
            'kematian_nifas' => 'required|numeric',
        ]);

        $total = $request->kematian_hamil + $request->kematian_bersalin + $request->kematian_nifas;

        MaternalDeath::create([
            'kecamatan' => $request->kecamatan,
            'puskesmas' => $request->puskesmas,
            'lahir_hidup' => $request->lahir_hidup,
            'kematian_hamil' => $request->kematian_hamil,
            'kematian_bersalin' => $request->kematian_bersalin,
            'kematian_nifas' => $request->kematian_nifas,
            'total_kematian' => $total,
            'lock_data' => false,
            'lock_upload' => false,
        ]);

        return redirect()->route('maternal-death.index')->with('success', 'Data Puskesmas berhasil ditambahkan!');
    }

    // 4. Update Status Checkbox (Lock Data/Upload) via AJAX
    public function updateLock(Request $request, $id)
    {
        $item = MaternalDeath::findOrFail($id);
        $field = $request->type; // 'lock_data' atau 'lock_upload'
        
        $item->$field = $request->status;
        $item->save();

        return response()->json(['success' => true]);
    }
}