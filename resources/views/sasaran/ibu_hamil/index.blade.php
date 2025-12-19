@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item">Sasaran</li> 
        <li class="breadcrumb-item active" aria-current="page">Ibu Hamil</li>
      </ol>
    </nav>
    
    {{-- Header Halaman --}}
    <h2>Sasaran Ibu Hamil</h2>
    
    <div class="card mt-3">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">Data Sasaran Tahunan</h5>
        </div>
        <div class="card-body">
            
            {{-- Form Upload dan Filter --}}
            <div class="d-flex align-items-center mb-4">
                <input type="number" class="form-control me-3" style="width: 100px;" value="2024">
                <input type="file" class="form-control me-3" style="width: 250px;">
                <button class="btn btn-success me-3">Import</button>
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('sasaran.ibu_hamil.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add
    </a>
                <!-- <a href="{{ route('tenaga_medis.create') }}" class="btn btn-primary text-white">Tambah Data</a> -->
            </div>
            
            {{-- Tabel Data --}}
            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-bordered table-striped" style="min-width: 1500px;">
                    <thead class="bg-light sticky-top">
                        <tr>
                            <th rowspan="2" class="text-center">No</th>
                            <th rowspan="2" class="text-center">Desa</th>
                            <th rowspan="2" class="text-center">Sasaran Tahunan Ibu Hamil</th>
                            {{-- Kolom Bulan --}}
                            @php
                                $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            @foreach($months as $month)
                                <th colspan="3" class="text-center">{{ $month }}</th>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($months as $month)
                                <th class="text-center">Sasaran</th>
                                <th class="text-center">Capaian</th>
                                <th class="text-center">%</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Contoh Baris Data (Looping data dari controller) --}}
                        <tr>
                            <td>1</td>
                            <td>Desa A</td>
                            <td>150</td>
                            @foreach($months as $month)
                                <td>15</td>
                                <td>10</td>
                                <td>66%</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Desa B</td>
                            <td>120</td>
                            @foreach($months as $month)
                                <td>12</td>
                                <td>12</td>
                                <td>100%</td>
                            @endforeach
                        </tr>
                        {{-- ... Baris data lainnya ... --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection