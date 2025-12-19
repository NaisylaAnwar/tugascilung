@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    {{-- Judul Halaman dan Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-gray-800">Tambah Data Neonatal</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="{{ route('neonatal.index') }}">Neonatal</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Input Data Neonatal</h6>
        </div>
        <div class="card-body">
            
            <form action="{{ route('neonatal.store') }}" method="POST">
                @csrf

                {{-- Bagian Tahun dan Lokasi --}}
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="tahun">Tahun Data</label>
                        <input type="number" name="tahun" id="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', date('Y')) }}" required min="2000" max="{{ date('Y') + 1 }}">
                        @error('tahun')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="kecamatan_nama">Nama Kecamatan</label>
                        <input type="text" name="kecamatan_nama" id="kecamatan_nama" class="form-control @error('kecamatan_nama') is-invalid @enderror" value="{{ old('kecamatan_nama') }}" required>
                        @error('kecamatan_nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-4">
                        <label for="puskesmas_nama">Nama Puskesmas</label>
                        <input type="text" name="puskesmas_nama" id="puskesmas_nama" class="form-control @error('puskesmas_nama') is-invalid @enderror" value="{{ old('puskesmas_nama') }}" required>
                        @error('puskesmas_nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                {{-- Blok 1: Jumlah Lahir Hidup --}}
                <h5 class="mt-4 mb-3">1. Jumlah Lahir Hidup (Dasar Perhitungan Persentase)</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="jlh_lk_hidup">Laki-laki</label>
                        <input type="number" name="jlh_lk_hidup" id="jlh_lk_hidup" class="form-control @error('jlh_lk_hidup') is-invalid @enderror" value="{{ old('jlh_lk_hidup', 0) }}" required min="0">
                        @error('jlh_lk_hidup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="jlh_pr_hidup">Perempuan</label>
                        <input type="number" name="jlh_pr_hidup" id="jlh_pr_hidup" class="form-control @error('jlh_pr_hidup') is-invalid @enderror" value="{{ old('jlh_pr_hidup', 0) }}" required min="0">
                        @error('jlh_pr_hidup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>
                
                {{-- Blok 2: Kunjungan Neonatal 1 kali (KN1) --}}
                <h5 class="mt-4 mb-3">2. Kunjungan Neonatal 1 kali (KN1)</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="kn1_lk_jumlah">Laki-laki (Jumlah KN1)</label>
                        <input type="number" name="kn1_lk_jumlah" id="kn1_lk_jumlah" class="form-control @error('kn1_lk_jumlah') is-invalid @enderror" value="{{ old('kn1_lk_jumlah', 0) }}" required min="0">
                        <small class="form-text text-muted">Angka ini tidak boleh melebihi jumlah Lahir Hidup Laki-laki.</small>
                        @error('kn1_lk_jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="kn1_pr_jumlah">Perempuan (Jumlah KN1)</label>
                        <input type="number" name="kn1_pr_jumlah" id="kn1_pr_jumlah" class="form-control @error('kn1_pr_jumlah') is-invalid @enderror" value="{{ old('kn1_pr_jumlah', 0) }}" required min="0">
                        <small class="form-text text-muted">Angka ini tidak boleh melebihi jumlah Lahir Hidup Perempuan.</small>
                        @error('kn1_pr_jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                {{-- Blok 3: Kunjungan Neonatal Lengkap (KNL) --}}
                <h5 class="mt-4 mb-3">3. Kunjungan Neonatal Lengkap (KNL)</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="knl_lk_jumlah">Laki-laki (Jumlah KNL)</label>
                        <input type="number" name="knl_lk_jumlah" id="knl_lk_jumlah" class="form-control @error('knl_lk_jumlah') is-invalid @enderror" value="{{ old('knl_lk_jumlah', 0) }}" required min="0">
                        @error('knl_lk_jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="knl_pr_jumlah">Perempuan (Jumlah KNL)</label>
                        <input type="number" name="knl_pr_jumlah" id="knl_pr_jumlah" class="form-control @error('knl_pr_jumlah') is-invalid @enderror" value="{{ old('knl_pr_jumlah', 0) }}" required min="0">
                        @error('knl_pr_jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                {{-- Blok 4: Screening Hipotiroid Kongenital (SHK) --}}
                <h5 class="mt-4 mb-3">4. Screening Hipotiroid Kongenital (SHK)</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="shk_lk_jumlah">Laki-laki (Jumlah SHK)</label>
                        <input type="number" name="shk_lk_jumlah" id="shk_lk_jumlah" class="form-control @error('shk_lk_jumlah') is-invalid @enderror" value="{{ old('shk_lk_jumlah', 0) }}" required min="0">
                        @error('shk_lk_jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="shk_pr_jumlah">Perempuan (Jumlah SHK)</label>
                        <input type="number" name="shk_pr_jumlah" id="shk_pr_jumlah" class="form-control @error('shk_pr_jumlah') is-invalid @enderror" value="{{ old('shk_pr_jumlah', 0) }}" required min="0">
                        @error('shk_pr_jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="mt-4">

                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('neonatal.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection