<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OdgjBerat;

class OdgjBeratController extends Controller
{
    public function index()
    {
        $datas = OdgjBerat::all();
        return view('odgj_berat.index', compact('datas'));
    }

    public function create()
    {
        return view('odgj_berat.create');
    }

    public function store(Request $request)
    {
        $req = $request->validate([
            'kecamatan' => 'required',
            'puskesmas' => 'required',
            'sasaran_odgj_berat' => 'required|numeric',
            'skizo_0_14' => 'required|numeric',
            'skizo_15_59' => 'required|numeric',
            'skizo_60_up' => 'required|numeric',
            'psikotik_0_14' => 'required|numeric',
            'psikotik_15_59' => 'required|numeric',
            'psikotik_60_up' => 'required|numeric',
        ]);

        // Hitung Total per Kelompok Umur
        $total_0_14 = $request->skizo_0_14 + $request->psikotik_0_14;
        $total_15_59 = $request->skizo_15_59 + $request->psikotik_15_59;
        $total_60_up = $request->skizo_60_up + $request->psikotik_60_up;

        OdgjBerat::create(array_merge($req, [
            'total_0_14' => $total_0_14,
            'total_15_59' => $total_15_59,
            'total_60_up' => $total_60_up,
        ]));

        return redirect()->route('odgj-berat.index')->with('success', 'Data ODGJ berhasil disimpan!');
    }

    public function upload(Request $request)
    {
        $request->validate(['file_upload' => 'required|file|mimes:xlsx,xls,csv,pdf']);
        // Logika simpan file (sederhana)
        return back()->with('success', 'File berhasil diupload (Simulasi)!');
    }

    public function updateLock(Request $request, $id)
    {
        $item = OdgjBerat::findOrFail($id);
        $item->{$request->type} = $request->status;
        $item->save();
        return response()->json(['success' => true]);
    }
}