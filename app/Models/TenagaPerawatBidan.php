<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaPerawatBidan extends Model
{
    use HasFactory;

    protected $table = 'tenaga_perawat_bidans';

    protected $fillable = [
        'unit_kerja',
        'perawat_l',
        'perawat_p',
        'kebidanan_total',
    ];
}