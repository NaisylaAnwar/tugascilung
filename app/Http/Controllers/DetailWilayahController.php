<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailWilayah;

class DetailWilayahController extends Controller
{
    public function index() {
    $data = DetailWilayah::all();
    return view('detail_wilayah.index', compact('data'));
}
public function create() {
    return view('detail_wilayah.create');
}
public function store(Request $request) {
    DetailWilayah::create($request->all());
    return redirect()->route('detail_wilayah.index');
}
}
