@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Fasilitas Kesehatan</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex mb-4">
                <input type="file" class="form-control me-2" style="width: 250px;">
                <button class="btn btn-success me-2 px-3"><i class="fas fa-upload me-1"></i> Upload</button>
                
                <a href="{{ route('fasilitas-kesehatan.create') }}" class="btn btn-primary px-3" style="background-color: #6f42c1; border-color: #6f42c1;">
                    <i class="fas fa-plus me-1"></i> Add
                </a>
                
                <button class="btn btn-warning text-white ms-2 px-3"><i class="fas fa-file-alt me-1"></i> Report</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Fasilitas Kesehatan</th>
                            <th>Kemenkes</th>
                            <th>Pem.Prov</th>
                            <th>Pem.Kab/Kota</th>
                            <th>TNI/POLRI</th>
                            <th>BUMN</th>
                            <th>Swasta</th>
                            <th>Ormas</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->fasilitas_kesehatan }}</td>
                            <td>{{ $item->kemenkes }}</td>
                            <td>{{ $item->pem_prov }}</td>
                            <td>{{ $item->pem_kab_kota }}</td>
                            <td>{{ $item->tni_polri }}</td>
                            <td>{{ $item->bumn }}</td>
                            <td>{{ $item->swasta }}</td>
                            <td>{{ $item->ormas }}</td>
                            <td class="fw-bold">{{ $item->jumlah }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection