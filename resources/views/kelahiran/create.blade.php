@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    {{-- Judul Halaman dan Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-gray-800">Tambah Data Kelahiran</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="{{ route('kelahiran.index') }}">Kelahiran</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Input Data Kelahiran</h6>
        </div>
        <div class="card-body">
            
            {{-- Form akan mengirim data ke route store --}}
            <form action="{{ route('kelahiran.store') }}" method="POST">
                @csrf

                {{-- Bagian Tahun --}}
                <div class="form-group">
                    <label for="tahun">Tahun Data</label>
                    <input type="number" name="tahun" id="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', date('Y')) }}" required min="2000" max="{{ date('Y') + 1 }}">
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Bagian Lokasi --}}
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="kecamatan_nama">Nama Kecamatan</label>
                        <input type="text" name="kecamatan_nama" id="kecamatan_nama" class="form-control @error('kecamatan_nama') is-invalid @enderror" value="{{ old('kecamatan_nama') }}" required>
                        @error('kecamatan_nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="puskesmas_nama">Nama Puskesmas</label>
                        <input type="text" name="puskesmas_nama" id="puskesmas_nama" class="form-control @error('puskesmas_nama') is-invalid @enderror" value="{{ old('puskesmas_nama') }}" required>
                        @error('puskesmas_nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>
                
                {{-- Bagian Jumlah Kelahiran Laki-laki --}}
                <h5 class="mt-4 mb-3">Data Kelahiran Laki-laki</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="lk_hidup">Hidup</label>
                        <input type="number" name="lk_hidup" id="lk_hidup" class="form-control @error('lk_hidup') is-invalid @enderror" value="{{ old('lk_hidup', 0) }}" required min="0">
                        @error('lk_hidup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="lk_mati">Mati</label>
                        <input type="number" name="lk_mati" id="lk_mati" class="form-control @error('lk_mati') is-invalid @enderror" value="{{ old('lk_mati', 0) }}" required min="0">
                        @error('lk_mati')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                {{-- Bagian Jumlah Kelahiran Perempuan --}}
                <h5 class="mt-4 mb-3">Data Kelahiran Perempuan</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="pr_hidup">Hidup</label>
                        <input type="number" name="pr_hidup" id="pr_hidup" class="form-control @error('pr_hidup') is-invalid @enderror" value="{{ old('pr_hidup', 0) }}" required min="0">
                        @error('pr_hidup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="pr_mati">Mati</label>
                        <input type="number" name="pr_mati" id="pr_mati" class="form-control @error('pr_mati') is-invalid @enderror" value="{{ old('pr_mati', 0) }}" required min="0">
                        @error('pr_mati')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="mt-4">

                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('kelahiran.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection