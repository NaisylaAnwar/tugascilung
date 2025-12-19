<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranaPelayananLain extends Model
{
    use HasFactory;
    protected $table = 'sarana_pelayanan_lains';
    protected $fillable = ['nama_sarana', 'jenis_pelayanan'];
}