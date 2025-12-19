<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Puskesmas extends Model
{
    use HasFactory;

    protected $table = 'puskesmas';

    protected $fillable = [
        'unit_kerja',
        'jumlah_puskesmas',
        'jumlah_pustu',
        'jumlah_poskesdes',
    ];
}