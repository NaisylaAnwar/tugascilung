<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengelolaProgram extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'pengelola_program';

    // Kolom yang boleh diisi (Mass Assignable)
    protected $fillable = [
        'nip',
        'nama',
        'program',
    ];
}