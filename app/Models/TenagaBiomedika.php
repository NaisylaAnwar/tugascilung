<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaBiomedika extends Model
{
    use HasFactory;

    protected $table = 'tenaga_biomedikas';

    protected $fillable = [
        'unit_kerja',
        'lab_medik_l', 'lab_medik_p',
        'biomedika_l', 'biomedika_p',
        'terapi_fisik_l', 'terapi_fisik_p',
        'teknis_medik_l', 'teknis_medik_p',
    ];
}