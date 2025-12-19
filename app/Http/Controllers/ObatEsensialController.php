<?php

namespace App\Http\Controllers;

use App\Models\ObatEsensial;
use Illuminate\Http\Request;

class ObatEsensialController extends Controller
{
    public function index()
    {
        $data = ObatEsensial::all();
        
        // Logika hitung total seperti permintaanmu
        $jml_memiliki_80 = ObatEsensial::where('lebih_80', true)->count();
        $jml_melapor = ObatEsensial::where('lebih_80', true)->orWhere('kurang_80', true)->count();
        $persentase = $jml_melapor > 0 ? ($jml_memiliki_80 / $jml_melapor) * 100 : 0;

        return view('obat-esensial.index', compact('data', 'jml_memiliki_80', 'jml_melapor', 'persentase'));
    }

    public function updateCheckbox(Request $request)
    {
        $item = ObatEsensial::findOrFail($request->id);
        $field = $request->field; // 'lebih_80', 'kurang_80', atau 'lock_data'
        
        // Jika pilih > 80, maka < 80 harus otomatis false (dan sebaliknya)
        if ($field == 'lebih_80' && $request->value == 1) {
            $item->kurang_80 = 0;
        } elseif ($field == 'kurang_80' && $request->value == 1) {
            $item->lebih_80 = 0;
        }

        $item->$field = $request->value;
        $item->save();

        return response()->json(['success' => true]);
    }
}
