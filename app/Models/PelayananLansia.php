<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelayananLansia extends Model
{
    use HasFactory;

    protected $table = 'pelayanan_lansia';

    protected $fillable = [
        'tahun', 'kecamatan', 'puskesmas',
        'sasaran_laki', 'sasaran_perempuan', 'sasaran_total',
        'layanan_laki', 'layanan_laki_persen', 
        'layanan_perempuan', 'layanan_perempuan_persen',
        'layanan_total', 'layanan_total_persen',
        'lock_data', 'lock_upload',
    ];

    protected $casts = [
        'lock_data' => 'boolean',
        'lock_upload' => 'boolean',
    ];
}