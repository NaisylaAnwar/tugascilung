<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaKesmasGizi extends Model
{
    use HasFactory;

    protected $table = 'tenaga_kesmas_gizis';

    protected $fillable = [
        'unit_kerja',
        'kesmas_l', 'kesmas_p',
        'kesling_l', 'kesling_p',
        'gizi_l', 'gizi_p',
    ];
}