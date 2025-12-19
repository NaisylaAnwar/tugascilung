<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model {
    protected $fillable = [
        'kecamatan', 'puskesmas', 
        'rj_laki', 'rj_perempuan', 'rj_total',
        'ri_laki', 'ri_perempuan', 'ri_total',
        'total_laki', 'total_perempuan', 'total_semua',
        'lock_data', 'lock_upload', 'file_path'
    ];
}