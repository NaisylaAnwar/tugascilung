<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Neonatal extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun', 'kecamatan_nama', 'puskesmas_nama',
        'jlh_lk_hidup', 'jlh_pr_hidup', 
        'kn1_lk_jumlah', 'kn1_pr_jumlah',
        'knl_lk_jumlah', 'knl_pr_jumlah',
        'shk_lk_jumlah', 'shk_pr_jumlah',
        'lock_data', 'lokasi_upload', 'file_download',
    ];
    
    // --- Accessor untuk KN1 ---
    
    // Total KN1 Laki-laki + Perempuan
    public function getKn1LpJumlahAttribute() {
        return $this->kn1_lk_jumlah + $this->kn1_pr_jumlah;
    }
    
    // Persentase KN1 Laki-laki
    public function getKn1LkPersenAttribute() {
        if ($this->jlh_lk_hidup == 0) return 0.00;
        return round(($this->kn1_lk_jumlah / $this->jlh_lk_hidup) * 100, 2);
    }
    
    // Persentase KN1 Perempuan
    public function getKn1PrPersenAttribute() {
        if ($this->jlh_pr_hidup == 0) return 0.00;
        return round(($this->kn1_pr_jumlah / $this->jlh_pr_hidup) * 100, 2);
    }
    
    // Persentase KN1 Total
    public function getKn1LpPersenAttribute() {
        $total_hidup = $this->jlh_lk_hidup + $this->jlh_pr_hidup;
        if ($total_hidup == 0) return 0.00;
        return round(($this->kn1_lp_jumlah / $total_hidup) * 100, 2);
    }

    // --- Accessor untuk KN Lengkap ---

    // Total KN Lengkap Laki-laki + Perempuan
    public function getKnlLpJumlahAttribute() {
        return $this->knl_lk_jumlah + $this->knl_pr_jumlah;
    }
    
    // Persentase KN Lengkap Laki-laki
    public function getKnlLkPersenAttribute() {
        if ($this->jlh_lk_hidup == 0) return 0.00;
        return round(($this->knl_lk_jumlah / $this->jlh_lk_hidup) * 100, 2);
    }
    
    // Persentase KN Lengkap Perempuan
    public function getKnlPrPersenAttribute() {
        if ($this->jlh_pr_hidup == 0) return 0.00;
        return round(($this->knl_pr_jumlah / $this->jlh_pr_hidup) * 100, 2);
    }
    
    // Persentase KN Lengkap Total
    public function getKnlLpPersenAttribute() {
        $total_hidup = $this->jlh_lk_hidup + $this->jlh_pr_hidup;
        if ($total_hidup == 0) return 0.00;
        return round(($this->knl_lp_jumlah / $total_hidup) * 100, 2);
    }

    // --- Accessor untuk SHK ---

    // Total SHK Laki-laki + Perempuan
    public function getShkLpJumlahAttribute() {
        return $this->shk_lk_jumlah + $this->shk_pr_jumlah;
    }

    // Persentase SHK Laki-laki
    public function getShkLkPersenAttribute() {
        if ($this->jlh_lk_hidup == 0) return 0.00;
        return round(($this->shk_lk_jumlah / $this->jlh_lk_hidup) * 100, 2);
    }

    // Persentase SHK Perempuan
    public function getShkPrPersenAttribute() {
        if ($this->jlh_pr_hidup == 0) return 0.00;
        return round(($this->shk_pr_jumlah / $this->jlh_pr_hidup) * 100, 2);
    }

    // Persentase SHK Total
    public function getShkLpPersenAttribute() {
        $total_hidup = $this->jlh_lk_hidup + $this->jlh_pr_hidup;
        if ($total_hidup == 0) return 0.00;
        return round(($this->shk_lp_jumlah / $total_hidup) * 100, 2);
    }
}