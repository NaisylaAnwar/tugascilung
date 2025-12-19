@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tambah Data Kelompok Umur</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('kelompok-umur.index') }}">Kelompok Umur</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('kelompok-umur.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold">Kelompok Umur</label>
                    <input type="text" name="kelompok_umur" class="form-control @error('kelompok_umur') is-invalid @enderror" placeholder="Contoh: 0 - 4 th" value="{{ old('kelompok_umur') }}" required>
                    @error('kelompok_umur')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jumlah Laki-Laki</label>
                        <input type="number" name="laki_laki" class="form-control @error('laki_laki') is-invalid @enderror" value="{{ old('laki_laki', 0) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jumlah Perempuan</label>
                        <input type="number" name="perempuan" class="form-control @error('perempuan') is-invalid @enderror" value="{{ old('perempuan', 0) }}" required>
                    </div>
                </div>

                <div class="mt-4 border-top pt-3">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #6f42c1; border-color: #6f42c1;">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('kelompok-umur.index') }}" class="btn btn-light px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection