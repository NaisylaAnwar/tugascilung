<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaDidik extends Model
{
    use HasFactory;

    protected $table = 'peserta_didik';

    protected $fillable = [
        'tahun',
        'kecamatan',
        'puskesmas',
        'sdmi_kelas1_jml_peserta',
        'sdmi_kelas1_mendapat_pelayanan',
        'sdmi_kelas1_persen',
        'smpmts_kelas7_jml_peserta',
        'smpmts_kelas7_mendapat_pelayanan',
        'smpmts_kelas7_persen',
        'smama_kelas10_jml_peserta',
        'smama_kelas10_mendapat_pelayanan',
        'smama_kelas10_persen',
        'lock_data',
        'lock_upload',
    ];

    protected $casts = [
        'lock_data' => 'boolean',
        'lock_upload' => 'boolean',
    ];
    
    // Asumsi: Jika nanti ada detail desa, tambahkan relasi HasMany di sini.
}