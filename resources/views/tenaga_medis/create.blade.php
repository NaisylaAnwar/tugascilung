@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Tambah Data Tenaga Medis di Fasilitas Kesehatan</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('tenaga_medis.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangatta Selatan" required>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 border-end">
                        <h5 class="fw-bold text-primary mb-3">Dokter (Medis)</h5>

                        <div class="row mb-3">
                            <label class="col-sm-12 fw-bold">Dr. Spesialis</label>
                            <div class="col-sm-6">
                                <label class="small">Laki-laki (L)</label>
                                <input type="number" name="dr_spesialis_l" class="form-control form-control-sm" value="0" min="0">
                            </div>
                            <div class="col-sm-6">
                                <label class="small">Perempuan (P)</label>
                                <input type="number" name="dr_spesialis_p" class="form-control form-control-sm" value="0" min="0">
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <label class="col-sm-12 fw-bold">Dokter Umum</label>
                            <div class="col-sm-6">
                                <label class="small">Laki-laki (L)</label>
                                <input type="number" name="dokter_l" class="form-control form-control-sm" value="0" min="0">
                            </div>
                            <div class="col-sm-6">
                                <label class="small">Perempuan (P)</label>
                                <input type="number" name="dokter_p" class="form-control form-control-sm" value="0" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5 class="fw-bold text-primary mb-3">Dokter Gigi</h5>

                        <div class="row mb-3">
                            <label class="col-sm-12 fw-bold">Dr. Gigi Spesialis</label>
                            <div class="col-sm-6">
                                <label class="small">Laki-laki (L)</label>
                                <input type="number" name="drg_spesialis_l" class="form-control form-control-sm" value="0" min="0">
                            </div>
                            <div class="col-sm-6">
                                <label class="small">Perempuan (P)</label>
                                <input type="number" name="drg_spesialis_p" class="form-control form-control-sm" value="0" min="0">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <label class="col-sm-12 fw-bold">Dokter Gigi Umum</label>
                            <div class="col-sm-6">
                                <label class="small">Laki-laki (L)</label>
                                <input type="number" name="dokter_gigi_l" class="form-control form-control-sm" value="0" min="0">
                            </div>
                            <div class="col-sm-6">
                                <label class="small">Perempuan (P)</label>
                                <input type="number" name="dokter_gigi_p" class="form-control form-control-sm" value="0" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('tenaga_medis.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection