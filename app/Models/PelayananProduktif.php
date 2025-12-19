<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelayananProduktif extends Model
{
    use HasFactory;

    protected $table = 'pelayanan_produktif';

    protected $fillable = [
        'tahun',
        'kecamatan',
        'puskesmas',
        'sasaran_laki',
        'sasaran_perempuan',
        'sasaran_total',
        'standar_laki',
        'standar_laki_persen',
        'standar_perempuan',
        'standar_perempuan_persen',
        'standar_total',
        'standar_total_persen',
        'berisiko_laki',
        'berisiko_laki_persen',
        'berisiko_perempuan',
        'berisiko_perempuan_persen',
        'berisiko_total',
        'berisiko_total_persen',
        'lock_data',
        'lock_upload',
    ];

    protected $casts = [
        'lock_data' => 'boolean',
        'lock_upload' => 'boolean',
    ];
}