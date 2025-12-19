<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokUmur extends Model
{
    use HasFactory;

    protected $table = 'kelompok_umurs';

    protected $fillable = [
        'kelompok_umur',
        'laki_laki',
        'perempuan',
        'laki_perempuan',
        'rasio_jenis_kelamin',
    ];
}