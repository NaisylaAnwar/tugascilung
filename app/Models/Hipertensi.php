<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hipertensi extends Model
{
    // Menggunakan nama tabel yang sudah ada di database kamu
    protected $table = 'pelayanan_hipertensi'; 
    protected $guarded = [];
}