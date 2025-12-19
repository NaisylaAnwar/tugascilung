<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranaProduksiFarmasi extends Model
{
    use HasFactory;
    protected $table = 'sarana_produksi_farmasis';
    protected $fillable = ['nama_sarana', 'jenis_izin'];
}