<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaternalDeath extends Model
{
    protected $fillable = [
        'kecamatan', 'puskesmas', 'lahir_hidup', 
        'kematian_hamil', 'kematian_bersalin', 'kematian_nifas', 
        'total_kematian', 'lock_data', 'lock_upload'
    ];
}