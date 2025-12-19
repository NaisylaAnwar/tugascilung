@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold">Tambah Unit Kerja</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">Data Master</li>
                    <li class="breadcrumb-item"><a href="{{ route('unit_kerja.index') }}" class="text-decoration-none">Unit Kerja</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('unit_kerja.index') }}" class="btn btn-secondary btn-sm px-3">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('unit_kerja.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Unit Kerja (Puskesmas)</label>
                        <input type="text" name="unit_kerja" class="form-control @error('unit_kerja') is-invalid @enderror" 
                               placeholder="Contoh: Sangatta Selatan" value="{{ old('unit_kerja') }}" required>
                        @error('unit_kerja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control @error('kecamatan') is-invalid @enderror" 
                               placeholder="Contoh: Sangatta Selatan" value="{{ old('kecamatan') }}" required>
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 border-top pt-3 text-end">
                    <button type="reset" class="btn btn-light px-4 me-2">Reset</button>
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #5E50F1; border: none;">
                        <i class="fas fa-save me-1"></i> Simpan Unit Kerja
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection