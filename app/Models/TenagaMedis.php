<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaMedis extends Model
{
    use HasFactory;

    protected $table = 'tenaga_medis';

    protected $fillable = [
        'unit_kerja',
        'dr_spesialis_l', 'dr_spesialis_p',
        'dokter_l', 'dokter_p',
        'drg_spesialis_l', 'drg_spesialis_p',
        'dokter_gigi_l', 'dokter_gigi_p',
    ];
}