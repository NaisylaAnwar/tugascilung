<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diabetes extends Model
{
    // Kita kasih tahu model kalau nama tabelnya adalah 'pelayanan_diabetes'
    protected $table = 'pelayanan_diabetes';
    protected $guarded = []; // Agar semua kolom bisa diisi
}