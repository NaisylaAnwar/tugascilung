<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function getMenu()
    {
        // Contoh data menu statis dulu, nanti bisa ambil dari DB
        $menu = [
            [
                "title" => "Beranda",
                "icon" => "bi-house-door",
                "route" => "/"
            ],
            [
                "title" => "Data Master",
                "icon" => "bi-database",
                "children" => [
                    ["title" => "Item 1", "route" => "#"],
                    ["title" => "Item 2", "route" => "#"]
                ]
            ],
            [
                "title" => "Fasilitas",
                "icon" => "bi-building",
                "children" => [
                    ["title" => "Item A", "route" => "#"],
                    ["title" => "Item B", "route" => "#"]
                ]
            ],
            [
                "title" => "Verifikasi Data",
                "icon" => "bi-check2",
                "route" => "#"
            ],
            [
                "title" => "User Profil",
                "icon" => "bi-person",
                "route" => "#"
            ],
        ];

        return view('menu.index', compact('menu'));
    }
}
