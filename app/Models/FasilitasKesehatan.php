<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasKesehatan extends Model
{
    protected $fillable = [
        'fasilitas_kesehatan', 'kemenkes', 'pem_prov', 'pem_kab_kota', 
        'tni_polri', 'bumn', 'swasta', 'ormas', 'jumlah'
    ];
}