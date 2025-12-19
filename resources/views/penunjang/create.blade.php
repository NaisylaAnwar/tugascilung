@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h4>Tambah Data Tenaga Penunjang dan Pendukung</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('penunjang.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangatta Selatan" required>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <h6 class="fw-bold text-secondary">Pejabat Struktural</h6>
                        <div class="mb-2">
                            <label class="small">Laki-laki (L)</label>
                            <input type="number" name="struktural_l" class="form-control form-control-sm" value="0" min="0">
                        </div>
                        <div class="mb-4">
                            <label class="small">Perempuan (P)</label>
                            <input type="number" name="struktural_p" class="form-control form-control-sm" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <h6 class="fw-bold text-secondary">Tenaga Pendidik</h6>
                        <div class="mb-2">
                            <label class="small">Laki-laki (L)</label>
                            <input type="number" name="pendidik_l" class="form-control form-control-sm" value="0" min="0">
                        </div>
                        <div class="mb-4">
                            <label class="small">Perempuan (P)</label>
                            <input type="number" name="pendidik_p" class="form-control form-control-sm" value="0" min="0">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <h6 class="fw-bold text-secondary">Tenaga Pendukung Manajemen</h6>
                        <div class="mb-2">
                            <label class="small">Laki-laki (L)</label>
                            <input type="number" name="manajemen_l" class="form-control form-control-sm" value="0" min="0">
                        </div>
                        <div class="mb-4">
                            <label class="small">Perempuan (P)</label>
                            <input type="number" name="manajemen_p" class="form-control form-control-sm" value="0" min="0">
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('penunjang.index') }}" class="btn btn-warning">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection