<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $data = UnitKerja::all();
        return view('unit_kerja.index', compact('data'));
    }

    public function create()
{
    return view('unit_kerja.create');
}

public function store(Request $request)
{
    $request->validate([
        'unit_kerja' => 'required',
        'kecamatan' => 'required',
    ]);

    \App\Models\UnitKerja::create($request->all());

    return redirect()->route('unit_kerja.index')->with('success', 'Data Unit Kerja berhasil ditambahkan!');
}

    public function update(Request $request, $id)
{
    $request->validate([
        'unit_kerja' => 'required',
        'kecamatan' => 'required',
    ]);

    $unit = UnitKerja::findOrFail($id);
    $unit->update($request->all());

    return redirect()->back()->with('success', 'Data berhasil diperbarui!');
}

public function destroy($id)
{
    $unit = UnitKerja::findOrFail($id);
    $unit->delete();

    return redirect()->back()->with('success', 'Data berhasil dihapus!');
}
}