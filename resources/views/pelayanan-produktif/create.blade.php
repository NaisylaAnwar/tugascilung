@extends('layouts.app') 
{{-- Ganti 'layouts.app' sesuai layout yang Anda gunakan --}}

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb dan Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Tambah Data Pelayanan Produktif</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('pelayanan-produktif.index') }}">Pelayanan Produktif</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
            </ol>
        </nav>
    </div>

    {{-- Form Tambah Data --}}
    <div class="card">
        <div class="card-body">
            <form action="{{ route('pelayanan-produktif.store') }}" method="POST">
                @csrf

                {{-- Notifikasi Error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="tahun">Tahun</label>
                        <input type="number" name="tahun" id="tahun" class="form-control" value="2023" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="kecamatan">Kecamatan</label>
                        <input type="text" name="kecamatan" id="kecamatan" class="form-control" value="{{ old('kecamatan') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="puskesmas">Puskesmas</label>
                        <input type="text" name="puskesmas" id="puskesmas" class="form-control" value="{{ old('puskesmas') }}" required>
                    </div>
                </div>

                <hr>
                
                <h4>Data Sasaran (Penduduk Usia 15+)</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="sasaran_laki">Sasaran Laki-laki</label>
                        <input type="number" name="sasaran_laki" id="sasaran_laki" class="form-control" value="{{ old('sasaran_laki', 0) }}" required min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sasaran_perempuan">Sasaran Perempuan</label>
                        <input type="number" name="sasaran_perempuan" id="sasaran_perempuan" class="form-control" value="{{ old('sasaran_perempuan', 0) }}" required min="0">
                    </div>
                </div>

                <hr>

                <h4>Mendapat Pelayanan Skrining Sesuai Standar</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="standar_laki">Laki-laki (Jumlah)</label>
                        <input type="number" name="standar_laki" id="standar_laki" class="form-control" value="{{ old('standar_laki', 0) }}" required min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="standar_perempuan">Perempuan (Jumlah)</label>
                        <input type="number" name="standar_perempuan" id="standar_perempuan" class="form-control" value="{{ old('standar_perempuan', 0) }}" required min="0">
                    </div>
                </div>
                
                <hr>

                <h4>Berisiko</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="berisiko_laki">Laki-laki (Jumlah)</label>
                        <input type="number" name="berisiko_laki" id="berisiko_laki" class="form-control" value="{{ old('berisiko_laki', 0) }}" required min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="berisiko_perempuan">Perempuan (Jumlah)</label>
                        <input type="number" name="berisiko_perempuan" id="berisiko_perempuan" class="form-control" value="{{ old('berisiko_perempuan', 0) }}" required min="0">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                    <a href="{{ route('pelayanan-produktif.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection