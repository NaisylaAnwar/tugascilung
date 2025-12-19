@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item">Fasilitas</li> 
        <li class="breadcrumb-item active" aria-current="page">Rumah Sakit</li>
      </ol>
    </nav>
    
    <h2>Rumah Sakit</h2>

    <div class="card mt-3">
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between">
                <a href="{{ route('rs.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Tambah Data Rumah Sakit
                </a>
                
                <div>
                    <button class="btn btn-success me-2"><i class="fas fa-upload me-1"></i> Upload</button>
                    <button class="btn btn-warning"><i class="fas fa-file-export me-1"></i> Export</button>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-info">
                        <tr>
                            <th>No</th>
                            <th>Nama Rumah Sakit</th>
                            <th>Tipe</th>
                            <th>Kepemilikan</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_rs }}</td>
                            <td>{{ $item->tipe_rs ?? '-' }}</td>
                            <td>{{ $item->kepemilikan ?? '-' }}</td>
                            <td>{{ $item->alamat ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data Rumah Sakit.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection