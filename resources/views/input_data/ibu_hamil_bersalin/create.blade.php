@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item"><a href="{{ route('input_data.ibu_hamil_bersalin.index') }}">Input Data Ibu Hamil dan Bersalin</a></li> 
        <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
      </ol>
    </nav>
    
    <h2>Tambah Data Ibu Hamil dan Bersalin</h2>
    
    <div class="card mt-3">
        <div class="card-body">
            
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Form Tambah Data --}}
            <form action="{{ route('input_data.ibu_hamil_bersalin.store') }}" method="POST">
                @csrf
                
                <div class="row g-3">
                    {{-- Bagian Metadata --}}
                    <h5 class="mt-4 pb-2 border-bottom">Informasi Dasar</h5>
                    
                    <div class="col-md-3">
                        <label for="tahun" class="form-label">Tahun Data</label>
                        <input type="number" class="form-control" id="tahun" name="tahun" value="{{ date('Y') }}" required>
                    </div>
                    
                    <div class="col-md-3">
                        <label for="bulan" class="form-label">Bulan Data</label>
                        <select id="bulan" name="bulan" class="form-select" required>
                            <option value="">Pilih Bulan</option>
                            @foreach ($months as $month)
                                <option value="{{ $month }}">{{ $month }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="puskesmas" class="form-label">Puskesmas / Unit Kerja</label>
                        <select id="puskesmas" name="puskesmas_id" class="form-select" required>
                            <option value="">Pilih Puskesmas</option>
                            @foreach ($puskesmasList as $puskesmas)
                                {{-- Jika menggunakan ID Puskesmas di DB, gunakan <option value="{{ $puskesmas->id }}">{{ $puskesmas->nama }}</option> --}}
                                <option value="{{ $puskesmas }}">{{ $puskesmas }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Bagian Ibu Hamil --}}
                    <h5 class="mt-5 pb-2 border-bottom">Cakupan Pelayanan Ibu Hamil</h5>

                    <div class="col-md-4">
                        <label for="jumlah_ibu_hamil" class="form-label">Jumlah Ibu Hamil (Sasaran)</label>
                        <input type="number" class="form-control" id="jumlah_ibu_hamil" name="jumlah_ibu_hamil" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label for="k1_jml" class="form-label">K1 (Jumlah Capaian)</label>
                        <input type="number" class="form-control" id="k1_jml" name="k1_jml" min="0">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="k4_jml" class="form-label">K4 (Jumlah Capaian)</label>
                        <input type="number" class="form-control" id="k4_jml" name="k4_jml" min="0">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="k6_jml" class="form-label">K6 (Jumlah Capaian)</label>
                        <input type="number" class="form-control" id="k6_jml" name="k6_jml" min="0">
                    </div>

                    {{-- Bagian Ibu Bersalin/Nifas --}}
                    <h5 class="mt-5 pb-2 border-bottom">Cakupan Ibu Bersalin dan Nifas</h5>
                    
                    <div class="col-md-4">
                        <label for="persal_fasyankes_jml" class="form-label">Persalinan di Fasyankes (Jumlah)</label>
                        <input type="number" class="form-control" id="persal_fasyankes_jml" name="persal_fasyankes_jml" min="0">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="kf1_jml" class="form-label">Kf1 (Jumlah Capaian)</label>
                        <input type="number" class="form-control" id="kf1_jml" name="kf1_jml" min="0">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="kf_lengkap_jml" class="form-label">Kf Lengkap (Jumlah Capaian)</label>
                        <input type="number" class="form-control" id="kf_lengkap_jml" name="kf_lengkap_jml" min="0">
                    </div>
                    
                    <div class="col-md-4">
                        <label for="vit_a_jml" class="form-label">Ibu Bersalin diberi Vit A (Jumlah)</label>
                        <input type="number" class="form-control" id="vit_a_jml" name="vit_a_jml" min="0">
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <a href="{{ route('input_data.ibu_hamil_bersalin.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </div>
            </form>
            
        </div>
    </div>
</div>
@endsection