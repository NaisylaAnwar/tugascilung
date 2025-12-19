@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Kelompok Umur</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Data Master</li>
                <li class="breadcrumb-item active">Kelompok Umur</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-4">
                <div class="d-flex">
                    <input type="file" class="form-control me-2" style="width: 300px;">
                    <button class="btn btn-success me-2"><i class="fas fa-upload me-1"></i> Upload</button>
                    <button class="btn btn-warning text-white me-2"><i class="fas fa-file-alt me-1"></i> Report</button>
                    {{-- Tombol + Add pesanan kamu beb --}}
                    <a href="{{ route('kelompok-umur.create') }}" class="btn btn-primary" style="background-color: #6f42c1; border-color: #6f42c1;">
                        <i class="fas fa-plus me-1"></i> Add
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle">Kelompok Umur</th>
                            <th colspan="3">Jumlah</th>
                            <th rowspan="2" class="align-middle">Rasio Jenis Kelamin</th>
                        </tr>
                        <tr>
                            <th>Laki Laki</th>
                            <th>Perempuan</th>
                            <th>Laki Laki + Perempuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->kelompok_umur }}</td>
                            <td>{{ number_format($item->laki_laki) }}</td>
                            <td>{{ number_format($item->perempuan) }}</td>
                            <td>{{ number_format($item->laki_perempuan) }}</td>
                            <td>{{ number_format($item->rasio_jenis_kelamin, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Data masih kosong beb. Klik + Add ya!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection