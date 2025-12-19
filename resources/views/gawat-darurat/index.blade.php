@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Rumah Sakit Gawat Darurat</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Input Data</li>
                <li class="breadcrumb-item active">RS Gawat Darurat</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex mb-4">
                <input type="file" class="form-control me-2" style="width: 250px;">
                <button class="btn btn-success me-2 px-3"><i class="fas fa-upload me-1"></i> Upload</button>
                
                <a href="{{ route('gawat-darurat.create') }}" class="btn btn-primary px-3" style="background-color: #6f42c1; border-color: #6f42c1;">
                    <i class="fas fa-plus me-1"></i> Add
                </a>
                
                <button class="btn btn-warning text-white ms-2 px-3"><i class="fas fa-file-alt me-1"></i> Report</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Rumah Sakit</th>
                            <th rowspan="2">Jumlah</th>
                            <th colspan="2">MEMPUNYAI KEMAMPUAN PELAYANAN GAWAT DARURAT LEVEL I</th>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="text-start">{{ $item->nama_rs }}</td>
                            <td>{{ $item->jumlah_total }}</td>
                            <td>{{ $item->jumlah_level_1 }}</td>
                            <td class="fw-bold">{{ number_format($item->persentase, 2) }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection