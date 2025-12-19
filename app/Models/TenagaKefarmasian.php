<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaKefarmasian extends Model
{
    use HasFactory;

    protected $table = 'tenaga_kefarmasian';

    protected $fillable = [
        'unit_kerja',
        'teknis_farmasi_l', 'teknis_farmasi_p',
        'apoteker_l', 'apoteker_p',
    ];
}