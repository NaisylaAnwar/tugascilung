<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaPenunjang extends Model
{
    use HasFactory;

    protected $table = 'tenaga_penunjang';

    protected $fillable = [
        'unit_kerja',
        'struktural_l', 'struktural_p',
        'pendidik_l', 'pendidik_p',
        'manajemen_l', 'manajemen_p',
    ];
}