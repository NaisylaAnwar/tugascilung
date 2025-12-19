@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Header dan breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold">Resume</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Input Data</li>
                <li class="breadcrumb-item active" aria-current="page">Resume</li>
            </ol>
        </nav>
    </div>

    <!-- Kolom Pencarian -->
    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Search for names...">
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 5%">No</th>
                            <th style="width: 40%">Indikator</th>
                            <th style="width: 10%">L</th>
                            <th style="width: 10%">P</th>
                            <th style="width: 10%">L + P</th>
                            <th style="width: 15%">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>Luas Wilayah</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">2</td>
                            <td>Km<sup>2</sup></td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>Jumlah Desa/Kelurahan</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">30</td>
                            <td>Desa/Kelurahan</td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td>Jumlah Penduduk</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">0</td>
                            <td>Jiwa</td>
                        </tr>
                        <tr>
                            <td class="text-center">4</td>
                            <td>Rata-rata jiwa/rumah tangga</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">0</td>
                            <td>Jiwa</td>
                        </tr>
                        <tr>
                            <td class="text-center">5</td>
                            <td>Kepadatan Penduduk</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">0</td>
                            <td>Jiwa/Km<sup>2</sup></td>
                        </tr>
                        <tr>
                            <td class="text-center">6</td>
                            <td>Rasio Beban Tanggungan</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">0</td>
                            <td>Per 100 Penduduk Aktif</td>
                        </tr>
                        <tr>
                            <td class="text-center">7</td>
                            <td>Rasio Jenis Kelamin</td>
                            <td></td>
                            <td></td>
                            <td class="text-center">100</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="text-center">8</td>
                            <td>PENDUDUK BERUMUR 15 TAHUN KE ATAS YANG MELEK HURUF</td>
                            <td class="text-center">25</td>
                            <td class="text-center">25</td>
                            <td class="text-center">25</td>
                            <td>%</td>
                        </tr>
                        <tr>
    <td class="text-center">8</td>
    <td>PENDUDUK BERUMUR 15 TAHUN KE ATAS YANG MEMILIKI IJAZAH TERTINGGI</td>
    <td colspan="4"></td>
</tr>
<tr>
    <td></td>
    <td>A. SMP/MTs</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td></td>
    <td>B. SMA/MA</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td></td>
    <td>C. SEKOLAH MENENGAH KEJURUAN</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td></td>
    <td>D. Diploma I/Diploma II</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td></td>
    <td>E. Akademi/Diploma III</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td></td>
    <td>F. S1/Diploma IV</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td></td>
    <td>G. S2/S3 (Master/Doktor)</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td class="text-center">9</td>
    <td>Jumlah Rumah Sakit Umum</td>
    <td></td>
    <td></td>
    <td class="text-center">4</td>
    <td>RS</td>
</tr>
<tr>
    <td class="text-center">10</td>
    <td>Jumlah Rumah Sakit Khusus</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>RS</td>
</tr>
<tr>
    <td class="text-center">11</td>
    <td>Jumlah Puskesmas Rawat Inap</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Puskesmas</td>
</tr>
<tr>
    <td class="text-center">12</td>
    <td>Jumlah Puskesmas Non Rawat Inap</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Puskesmas</td>
</tr>
<tr>
    <td class="text-center">13</td>
    <td>Jumlah Puskesmas Non Rawat Inap</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Puskesmas</td>
</tr>
<tr>
    <td class="text-center">14</td>
    <td>Jumlah Puskesmas Keliling</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Puskesmas Keliling</td>
</tr>
<tr>
    <td class="text-center">15</td>
    <td>Jumlah Puskesmas Pembantu</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Pustu</td>
</tr>
<tr>
    <td class="text-center">16</td>
    <td>Jumlah Apotek</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Apotek</td>
</tr>
<tr>
    <td class="text-center">17</td>
    <td>Jumlah Klinik Pratama</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Klinik Pratama</td>
</tr>
<tr>
    <td class="text-center">18</td>
    <td>Jumlah Klinik Utama</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>Klinik Utama</td>
</tr>
<tr>
    <td class="text-center">19</td>
    <td>RS Dengan Kemampuan Pelayanan Gadar Level 1</td>
    <td></td>
    <td></td>
    <td class="text-center">25</td>
    <td>%</td>
</tr>
<tr>
    <td class="text-center">20</td>
    <td>Angka kematian kasar/Gross Death Rate (GDR) di RS</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td class="text-center">21</td>
    <td>Angka kematian murni/Nett Death Rate (NDR) di RS</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td class="text-center">22</td>
    <td>Bed Occupation Rate (BOR) di RS</td>
    <td></td>
    <td></td>
    <td class="text-center">0</td>
    <td>%</td>
</tr>
<tr>
    <td class="text-center">23</td>
    <td>Bed Turn Over (BTO) di RS</td>
    <td></td>
    <td></td>
    <td class="text-center">100</td>
    <td>Kali</td>
</tr>
<tr>
    <td class="text-center">24</td>
    <td>Turn of Interval (TOI) di RS</td>
    <td></td>
    <td></td>
    <td class="text-center">365.00</td>
    <td>Hari</td>
</tr>
<tr>
    <td class="text-center">25</td>
    <td>Average Length of Stay (ALOS) di RS</td>
    <td></td>
    <td></td>
    <td class="text-center">0.00</td>
    <td>Hari</td>
</tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
