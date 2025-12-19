@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-bold">Jumlah Posyandu dan Posbindu</h5>
                </div>
                <div class="col-md-6 text-end">
                    {{-- Tombol + Add yang kamu minta --}}
                    <a href="{{ route('posyandu.create') }}" class="btn btn-primary btn-sm px-3">+ Add</a>
                </div>
            </div>
        </div>
        
        <form action="{{ route('posyandu.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="input-group" style="max-width: 450px;">
            <input type="file" name="file_import" class="form-control" id="inputGroupFile04" required>
            <button class="btn btn-success px-4" type="submit">Upload</button>
        </div>
        <div>
            <button type="button" class="btn btn-warning text-white px-4">
                <i class="fas fa-file-alt me-1"></i> Report
            </button>
        </div>
    </div>
</form>
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle border-light-subtle">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="3" class="align-middle">Puskesmas</th>
                            <th colspan="8">Strata Posyandu</th>
                            <th rowspan="3" class="align-middle">Total</th>
                            <th colspan="2" rowspan="2" class="align-middle">Posyandu Aktif</th>
                            <th rowspan="3" class="align-middle">Jumlah Posbindu PTM</th>
                        </tr>
                        <tr>
                            <th colspan="2">Pratama</th>
                            <th colspan="2">Madya</th>
                            <th colspan="2">Purnama</th>
                            <th colspan="2">Mandiri</th>
                        </tr>
                        <tr>
                            <th>Jumlah</th><th>%</th>
                            <th>Jumlah</th><th>%</th>
                            <th>Jumlah</th><th>%</th>
                            <th>Jumlah</th><th>%</th>
                            <th>Jumlah</th><th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        @php 
                            $total = $item->pratama + $item->madya + $item->purnama + $item->mandiri; 
                        @endphp
                        <tr>
                            <td class="text-start ps-3">{{ $item->puskesmas }}</td>
                            <td>{{ $item->pratama }}</td>
                            <td class="small text-muted">{{ $total > 0 ? number_format(($item->pratama/$total)*100, 2) : 0 }}%</td>
                            <td>{{ $item->madya }}</td>
                            <td class="small text-muted">{{ $total > 0 ? number_format(($item->madya/$total)*100, 2) : 0 }}%</td>
                            <td>{{ $item->purnama }}</td>
                            <td class="small text-muted">{{ $total > 0 ? number_format(($item->purnama/$total)*100, 2) : 0 }}%</td>
                            <td>{{ $item->mandiri }}</td>
                            <td class="small text-muted">{{ $total > 0 ? number_format(($item->mandiri/$total)*100, 2) : 0 }}%</td>
                            <td class="fw-bold">{{ $total }}</td>
                            <td>{{ $item->posyandu_aktif }}</td>
                            <td class="small text-muted">{{ $total > 0 ? number_format(($item->posyandu_aktif/$total)*100, 2) : 0 }}%</td>
                            <td>{{ $item->posbindu_ptm }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection