<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ObatEsensial extends Model
{
    protected $fillable = ['unit_kerja', 'lebih_80', 'kurang_80', 'lock_data'];
}