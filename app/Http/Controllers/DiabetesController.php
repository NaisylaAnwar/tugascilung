<?php

namespace App\Http\Controllers;

use App\Models\Diabetes; // <--- Kita panggil modelnya di sini
use Illuminate\Http\Request;

class DiabetesController extends Controller
{
    public function index()
    {
        // Jauh lebih simpel kan? Gak perlu pakai \DB::table lagi
        $data = Diabetes::where('tahun', '2023')->get();
        
        $total = [
            'penderita' => $data->sum('jumlah_penderita_dm'),
            'pelayanan' => $data->sum('mendapat_pelayanan'),
        ];

        return view('diabetes.index', compact('data', 'total'));
    }
}