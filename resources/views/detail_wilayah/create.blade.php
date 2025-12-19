@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="fw-bold mb-4">Tambah Data Detail Wilayah</h4>
    
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('detail_wilayah.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Unit Kerja</label>
                        <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangatta Selatan" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Luas Wilayah (km2)</label>
                        <input type="number" step="0.01" name="luas_wilayah" class="form-control" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jumlah Desa</label>
                        <input type="number" name="desa" class="form-control" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jumlah Kelurahan</label>
                        <input type="number" name="kelurahan" class="form-control" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jumlah Penduduk</label>
                        <input type="number" name="jumlah_penduduk" class="form-control" value="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jumlah Rumah Tangga</label>
                        <input type="number" name="jumlah_rumah_tangga" class="form-control" value="0">
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <a href="{{ route('detail_wilayah.index') }}" class="btn btn-light px-4 me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-5" style="background-color: #5E50F1; border: none;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection