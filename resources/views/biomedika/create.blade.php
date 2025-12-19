@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-white">
            <h4>Tambah Data Tenaga Biomedika</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('biomedika.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Unit Kerja (Nama Puskesmas/RS)</label>
                    <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangatta Selatan" required>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-3">
                        <h6 class="fw-bold text-success">Ahli Teknologi Lab Medik</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="lab_medik_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="lab_medik_p" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <h6 class="fw-bold text-success">Teknik Biomedika Lainnya</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="biomedika_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="biomedika_p" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <h6 class="fw-bold text-success">Keterapian Fisik</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="terapi_fisik_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="terapi_fisik_p" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <h6 class="fw-bold text-success">Keteknisan Medik</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="teknis_medik_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="teknis_medik_p" class="form-control" value="0" min="0">
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('biomedika.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection