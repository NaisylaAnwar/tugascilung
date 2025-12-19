@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb dan Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Tambah Data Peserta Didik</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('peserta-didik.index') }}">Peserta Didik</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
            </ol>
        </nav>
    </div>

    {{-- Form Tambah Data --}}
    <div class="card">
        <div class="card-body">
            <form action="{{ route('peserta-didik.store') }}" method="POST">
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
                        <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', '2023') }}" required>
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
                
                {{-- KELAS 1 SD/MI --}}
                <h4>Kelas 1 SD/MI</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="sdmi_kelas1_jml_peserta">Jumlah Peserta Didik</label>
                        <input type="number" name="sdmi_kelas1_jml_peserta" class="form-control" value="{{ old('sdmi_kelas1_jml_peserta', 0) }}" required min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sdmi_kelas1_mendapat_pelayanan">Mendapat Pelayanan</label>
                        <input type="number" name="sdmi_kelas1_mendapat_pelayanan" class="form-control" value="{{ old('sdmi_kelas1_mendapat_pelayanan', 0) }}" required min="0">
                    </div>
                </div>

                <hr>

                {{-- KELAS 7 SMP/MTs --}}
                <h4>Kelas 7 SMP/MTs</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="smpmts_kelas7_jml_peserta">Jumlah Peserta Didik</label>
                        <input type="number" name="smpmts_kelas7_jml_peserta" class="form-control" value="{{ old('smpmts_kelas7_jml_peserta', 0) }}" required min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="smpmts_kelas7_mendapat_pelayanan">Mendapat Pelayanan</label>
                        <input type="number" name="smpmts_kelas7_mendapat_pelayanan" class="form-control" value="{{ old('smpmts_kelas7_mendapat_pelayanan', 0) }}" required min="0">
                    </div>
                </div>
                
                <hr>

                {{-- KELAS 10 SMA/MA --}}
                <h4>Kelas 10 SMA/MA</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="smama_kelas10_jml_peserta">Jumlah Peserta Didik</label>
                        <input type="number" name="smama_kelas10_jml_peserta" class="form-control" value="{{ old('smama_kelas10_jml_peserta', 0) }}" required min="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="smama_kelas10_mendapat_pelayanan">Mendapat Pelayanan</label>
                        <input type="number" name="smama_kelas10_mendapat_pelayanan" class="form-control" value="{{ old('smama_kelas10_mendapat_pelayanan', 0) }}" required min="0">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                    <a href="{{ route('peserta-didik.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection