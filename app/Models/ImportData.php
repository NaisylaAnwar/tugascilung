<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportData extends Model
{
    use HasFactory;

    // Nama tabel yang tadi kita buat di migration
    protected $table = 'import_data_temp';

    // Kolom-kolom yang boleh diisi secara massal
    protected $fillable = [
        'tahun',
        'program',
        'nama_file',
        'isi_data', // Ini untuk menyimpan data preview dalam bentuk JSON
    ];

    // Karena isi_data berbentuk JSON, kita beri tahu Laravel 
    // agar otomatis mengubahnya menjadi Array saat dipanggil
    protected $casts = [
        'isi_data' => 'array',
    ];
}