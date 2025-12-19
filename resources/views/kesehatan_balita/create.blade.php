@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-gray-800">Tambah Data Kesehatan Balita</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="{{ route('kesehatan_balita.index') }}">Kesehatan Balita</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Input Data Kesehatan Balita</h6>
        </div>
        <div class="card-body">
            
            <form action="{{ route('kesehatan_balita.store') }}" method="POST">
                @csrf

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

                {{-- Blok 1: Sasaran --}}
                <h5 class="mt-4 mb-3">1. Data Sasaran</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="sasaran_balita_0_59">Sasaran Balita (usia 0-59 bulan)</label>
                        <input type="number" name="sasaran_balita_0_59" id="sasaran_balita_0_59" class="form-control @error('sasaran_balita_0_59') is-invalid @enderror" value="{{ old('sasaran_balita_0_59', 0) }}" required min="0">
                        @error('sasaran_balita_0_59')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="sasaran_anak_12_59">Sasaran Anak (usia 12-59 bulan)</label>
                        <input type="number" name="sasaran_anak_12_59" id="sasaran_anak_12_59" class="form-control @error('sasaran_anak_12_59') is-invalid @enderror" value="{{ old('sasaran_anak_12_59', 0) }}" required min="0">
                        @error('sasaran_anak_12_59')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>
                
                {{-- Blok 2: Indikator Kesehatan Balita --}}
                <h5 class="mt-4 mb-3">2. Indikator Pelayanan</h5>
                
                <div class="form-group">
                    <label for="balita_buku_kia_jumlah">Balita Memiliki Buku KIA lengkap (Jumlah)</label>
                    <input type="number" name="balita_buku_kia_jumlah" id="balita_buku_kia_jumlah" class="form-control @error('balita_buku_kia_jumlah') is-invalid @enderror" value="{{ old('balita_buku_kia_jumlah', 0) }}" required min="0">
                    <small class="form-text text-muted">Tidak boleh melebihi Sasaran Balita (0-59 bulan).</small>
                    @error('balita_buku_kia_jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="balita_dipantau_tumbang_jumlah">Balita Dipantau Pertumbuhan dan Perkembangan (Jumlah)</label>
                    <input type="number" name="balita_dipantau_tumbang_jumlah" id="balita_dipantau_tumbang_jumlah" class="form-control @error('balita_dipantau_tumbang_jumlah') is-invalid @enderror" value="{{ old('balita_dipantau_tumbang_jumlah', 0) }}" required min="0">
                    <small class="form-text text-muted">Tidak boleh melebihi Sasaran Balita (0-59 bulan).</small>
                    @error('balita_dipantau_tumbang_jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="balita_dilayani_sdidtk_jumlah">Balita Dilayani SDIDTK (Jumlah)</label>
                    <input type="number" name="balita_dilayani_sdidtk_jumlah" id="balita_dilayani_sdidtk_jumlah" class="form-control @error('balita_dilayani_sdidtk_jumlah') is-invalid @enderror" value="{{ old('balita_dilayani_sdidtk_jumlah', 0) }}" required min="0">
                    <small class="form-text text-muted">Tidak boleh melebihi Sasaran Anak (12-59 bulan).</small>
                    @error('balita_dilayani_sdidtk_jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="balita_dilayani_mtbs_jumlah">Balita Dilayani MTBS (Jumlah)</label>
                    <input type="number" name="balita_dilayani_mtbs_jumlah" id="balita_dilayani_mtbs_jumlah" class="form-control @error('balita_dilayani_mtbs_jumlah') is-invalid @enderror" value="{{ old('balita_dilayani_mtbs_jumlah', 0) }}" required min="0">
                    <small class="form-text text-muted">Tidak boleh melebihi Sasaran Balita (0-59 bulan).</small>
                    @error('balita_dilayani_mtbs_jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="mt-4">

                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('kesehatan_balita.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection