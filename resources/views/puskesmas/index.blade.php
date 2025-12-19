@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item">Fasilitas</li> 
        <li class="breadcrumb-item active" aria-current="page">Puskesmas dan Jaringannya</li>
      </ol>
    </nav>
    
    <h2>Puskesmas dan Jaringannya</h2>

    <div class="card mt-3">
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('puskesmas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Tambah Data Puskesmas
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-info">
                        <tr>
                            <th>No</th>
                            <th>Unit Kerja</th>
                            <th>Jumlah Puskesmas</th>
                            <th>Jumlah Pustu (Pembantu)</th>
                            <th>Jumlah Poskesdes</th>
                            <th>Total Jaringan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        @php
                            $total_jaringan = $item->jumlah_puskesmas + $item->jumlah_pustu + $item->jumlah_poskesdes;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $item->unit_kerja }}</td>
                            <td>{{ $item->jumlah_puskesmas }}</td>
                            <td>{{ $item->jumlah_pustu }}</td>
                            <td>{{ $item->jumlah_poskesdes }}</td>
                            <td class="fw-bold">{{ $total_jaringan }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data Puskesmas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection