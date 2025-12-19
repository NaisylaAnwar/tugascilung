<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelahiran extends Model
{
    use HasFactory;

    // Tentukan kolom yang bisa diisi
    protected $fillable = [
        'tahun', 
        'kecamatan_nama', 
        'puskesmas_nama',
        'lk_hidup', 
        'lk_mati', 
        'pr_hidup', 
        'pr_mati',
        'lokasi_upload',
        'file_download'
    ];
    
    // Hitungan total bisa dijadikan Accessor
    public function getLkTpAttribute() {
        return $this->lk_hidup + $this->lk_mati;
    }
    
    public function getPrTpAttribute() {
        return $this->pr_hidup + $this->pr_mati;
    }
    
    public function getTpHidupAttribute() {
        return $this->lk_hidup + $this->pr_hidup;
    }

    public function getTpMatiAttribute() {
        return $this->lk_mati + $this->pr_mati;
    }

    public function getTpTotalAttribute() {
        return $this->lk_hidup + $this->lk_mati + $this->pr_hidup + $this->pr_mati;
    }
}