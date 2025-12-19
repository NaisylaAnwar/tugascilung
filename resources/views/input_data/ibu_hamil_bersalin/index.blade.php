@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item">Input Data</li> 
        <li class="breadcrumb-item active" aria-current="page">Ibu Hamil dan Bersalin</li>
      </ol>
    </nav>
    
    <h2>Ibu Hamil dan Bersalin</h2>
    
    <div class="card mt-3">
        <div class="card-body">
            
            {{-- Tambahkan notifikasi success jika ada --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Form Upload dan Aksi --}}
            <div class="d-flex align-items-center mb-4">
                <div class="input-group" style="width: auto;">
                    <label class="input-group-text">Choose File</label>
                    <input type="file" class="form-control" style="width: 200px;">
                </div>
                
                <button class="btn btn-success ms-3 me-2">Upload</button>
                <button class="btn btn-warning me-2">Download .pdf file</button>
                <button class="btn btn-secondary me-2">Report</button>
                
                {{-- Tombol Add mengarah ke halaman CREATE yang sebenarnya --}}
                <a href="{{ route('input_data.ibu_hamil_bersalin.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add
                </a>
            </div>
            
            {{-- Tabel Data --}}
            <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
                <table class="table table-bordered table-striped text-center" style="min-width: 2000px;">
                    <thead class="bg-light sticky-top">
                        <tr>
                            <th rowspan="3" style="width: 50px;">No</th>
                            <th rowspan="3" style="width: 150px;">Kecamatan</th>
                            <th rowspan="3" style="width: 150px;">Puskesmas</th>
                            <th rowspan="3" style="width: 80px;">Sasaran Ibu Hamil</th> {{-- Header Sederhana --}}
                            
                            {{-- Header Ibu Hamil --}}
                            <th colspan="6">Ibu Hamil (Kunjungan)</th>
                            
                            {{-- Header Ibu Bersalin/Nifas --}}
                            <th colspan="8">Ibu Bersalin/Nifas</th>
                            
                            <th rowspan="3">Lock Upload</th>
                            <th rowspan="3">File Download</th>
                            <th rowspan="3">Aksi</th>
                        </tr>
                        <tr>
                            <th colspan="2">K1</th>
                            <th colspan="2">K4</th>
                            <th colspan="2">K6</th>
                            
                            <th colspan="2">Persalinan Di Fasyankes</th>
                            <th colspan="2">Kf1</th>
                            <th colspan="2">Kf Lengkap</th>
                            <th colspan="2">Ibu Bersalin yang diberi Vit A</th>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                            
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataCakupan as $data)
                        <tr>
                            <td>{{ $data['no'] }}</td>
                            <td class="text-start">{{ $data['kecamatan'] }}</td>
                            <td class="text-start">{{ $data['puskesmas'] }}</td>
                            
                            {{-- *** PERBAIKAN PENTING DI SINI: sasaran_ibu *** --}}
                            <td>{{ $data['sasaran_ibu'] }}</td> 
                            
                            {{-- K1 --}}
                            <td>{{ $data['k1_jml'] }}</td>
                            <td>{{ number_format($data['k1_persen'], 2) }}%</td>
                            
                            {{-- K4 --}}
                            <td>{{ $data['k4_jml'] }}</td>
                            <td>{{ number_format($data['k4_persen'], 2) }}%</td>
                            
                            {{-- K6 --}}
                            <td>{{ $data['k6_jml'] }}</td>
                            <td>{{ number_format($data['k6_persen'], 2) }}%</td>
                            
                            {{-- Persalinan di Fasyankes --}}
                            <td>{{ $data['persal_fas_jml'] }}</td>
                            <td>{{ number_format($data['persal_fas_persen'], 2) }}%</td>
                            
                            {{-- Kf1 --}}
                            <td>{{ $data['kf1_jml'] }}</td>
                            <td>{{ number_format($data['kf1_persen'], 2) }}%</td>
                            
                            {{-- Kf Lengkap --}}
                            <td>{{ $data['kf_lengkap_jml'] }}</td>
                            <td>{{ number_format($data['kf_lengkap_persen'], 2) }}%</td>
                            
                            {{-- Vit A --}}
                            <td>{{ $data['vit_a_jml'] }}</td>
                            <td>{{ number_format($data['vit_a_persen'], 2) }}%</td>
                            
                            {{-- Lock Upload --}}
                            <td>
                                @if ($data['is_locked'])
                                    <i class="fas fa-lock text-danger"></i>
                                @else
                                    <i class="fas fa-unlock-alt text-success"></i>
                                @endif
                            </td>
                            
                            {{-- File Download --}}
                            <td>
                                <button class="btn btn-sm btn-warning">Download pdf file</button>
                            </td>
                            
                            {{-- Aksi --}}
                            <td>
                                <button class="btn btn-sm btn-info text-white"><i class="fas fa-edit"></i></button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>
@endsection

{{-- ** CATATAN: Modal Tambah Data dihapus karena kita menggunakan file create.blade.php ** --}}