<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KesehatanBalita extends Model
{
    use HasFactory;

    protected $table = 'kesehatan_balita';

    protected $fillable = [
        'kecamatan_nama',
        'puskesmas_nama',
        'sasaran_balita_0_59',
        'sasaran_anak_12_59',
        'balita_buku_kia_jumlah',
        'balita_dipantau_tumbang_jumlah',
        'balita_dilayani_sdidtk_jumlah',
        'balita_dilayani_mtbs_jumlah',
        // Kolom untuk Checkbox
        'lock_data',
        'lock_upload',
    ];

    protected $casts = [
        'lock_data' => 'boolean',
        'lock_upload' => 'boolean',
    ];
    
    // Kita hapus kolom 'tahun' karena permintaan user adalah tanpa filter tahun.

    // Accessors untuk menghitung Persentase (seperti di Neonatal/Kelahiran)
    // -----------------------------------------------------------------------

    // Persentase Balita Memiliki Buku KIA lengkap
    public function getBalitaBukuKiaPersenAttribute()
    {
        // Berdasarkan screenshot, persentase dihitung dari Sasaran Balita (0-59 bulan)
        $sasaran = $this->sasaran_balita_0_59;
        $jumlah = $this->balita_buku_kia_jumlah;
        
        if ($sasaran > 0) {
            return ($jumlah / $sasaran) * 100;
        }
        return 0;
    }

    // Persentase Balita Dipantau Pertumbuhan dan Perkembangan
    public function getBalitaDipantauTumbangPersenAttribute()
    {
        // Berdasarkan screenshot, persentase dihitung dari Sasaran Balita (0-59 bulan)
        $sasaran = $this->sasaran_balita_0_59;
        $jumlah = $this->balita_dipantau_tumbang_jumlah;
        
        if ($sasaran > 0) {
            return ($jumlah / $sasaran) * 100;
        }
        return 0;
    }

    // Persentase Balita Dilayani SDIDTK
    public function getBalitaDilayaniSdidtkPersenAttribute()
    {
        // Berdasarkan screenshot, persentase dihitung dari Sasaran Anak (12-59 bulan)
        $sasaran = $this->sasaran_anak_12_59;
        $jumlah = $this->balita_dilayani_sdidtk_jumlah;
        
        if ($sasaran > 0) {
            return ($jumlah / $sasaran) * 100;
        }
        return 0;
    }

    // Persentase Balita Dilayani MTBS
    public function getBalitaDilayaniMtbsPersenAttribute()
    {
        // Berdasarkan screenshot, persentase dihitung dari Sasaran Balita (0-59 bulan)
        $sasaran = $this->sasaran_balita_0_59;
        $jumlah = $this->balita_dilayani_mtbs_jumlah;
        
        if ($sasaran > 0) {
            return ($jumlah / $sasaran) * 100;
        }
        return 0;
    }

    // Atribut tambahan untuk ditampilkan di View
    protected $appends = [
        'balita_buku_kia_persen',
        'balita_dipantau_tumbang_persen',
        'balita_dilayani_sdidtk_persen',
        'balita_dilayani_mtbs_persen',
    ];
}