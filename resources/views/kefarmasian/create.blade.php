@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h4>Tambah Data Tenaga Kefarmasian</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('kefarmasian.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangatta Selatan" required>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6 border-end">
                        <h5 class="fw-bold text-info mb-3">Tenaga Teknis Farmasi</h5>

                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <label class="small">Laki-laki (L)</label>
                                <input type="number" name="teknis_farmasi_l" class="form-control" value="0" min="0">
                            </div>
                            <div class="col-sm-6">
                                <label class="small">Perempuan (P)</label>
                                <input type="number" name="teknis_farmasi_p" class="form-control" value="0" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5 class="fw-bold text-info mb-3">Apoteker</h5>

                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <label class="small">Laki-laki (L)</label>
                                <input type="number" name="apoteker_l" class="form-control" value="0" min="0">
                            </div>
                            <div class="col-sm-6">
                                <label class="small">Perempuan (P)</label>
                                <input type="number" name="apoteker_p" class="form-control" value="0" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('kefarmasian.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection