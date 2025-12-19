@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold">Tambah Unit Kerja</h4>
            <small class="text-muted">Masukkan data pengelola program baru</small>
        </div>
        <a href="{{ route('pengelola_program.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('pengelola_program.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">NIP</label>
                        <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" placeholder="Masukkan NIP" required>
                        @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Pegawai</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold">Program Yang Dikelola</label>
                        <select name="program" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Program --</option>
                            <option value="Ibu Hamil Dan Bersalin">Ibu Hamil Dan Bersalin</option>
                            <option value="Kelahiran">Kelahiran</option>
                            <option value="Diabetes">Diabetes</option>
                            <option value="Hipertensi">Hipertensi</option>
                            <option value="Posyandu">Posyandu</option>
                        </select>
                    </div>
                </div>

                <div class="border-top pt-3 d-flex justify-content-end">
                    <button type="reset" class="btn btn-light me-2">Reset</button>
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #5E50F1; border: none;">
                        <i class="fas fa-save me-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection