<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailWilayah extends Model
{
    protected $table = 'detail_wilayah';
    protected $fillable = ['unit_kerja', 'luas_wilayah', 'desa', 'kelurahan', 'jumlah_penduduk', 'jumlah_rumah_tangga'];
}
