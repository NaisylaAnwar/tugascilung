<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // HALAMAN INDEX - Dipanggil oleh route('user.index')
    public function index()
    {
        // Pastikan Anda memiliki view di 'resources/views/user/index.blade.php'
        $users = User::latest()->get();
        return view('user.index', compact('users'));
    }

    // HALAMAN TAMBAH - Dipanggil oleh route('user.create')
    public function create()
    {
        // Pastikan Anda memiliki view di 'resources/views/user/create.blade.php'
        return view('user.create');
    }

    // SIMPAN DATA - Dipanggil oleh route('user.store')
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|confirmed',
            // Tambahkan validasi untuk bidang lain jika perlu
        ]);

        User::create([
            'name'       => $request->name,
            'username'   => $request->username,
            'password'   => Hash::make($request->password),
            'induk_opd'  => $request->induk_opd,
            'unit_kerja' => $request->unit_kerja,
            'alamat'     => $request->alamat,
            'user_level' => $request->user_level,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }
}