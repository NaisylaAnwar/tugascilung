@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white"> <h4>Tambah Data: Kesehatan Masyarakat, Lingkungan & Gizi</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('kesmas_gizi.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Unit Kerja</label>
                    <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangkulirang" required>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <h6 class="fw-bold text-success">Tenaga Kesehatan Masyarakat</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="kesmas_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="kesmas_p" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <h6 class="fw-bold text-success">Tenaga Kesehatan Lingkungan</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="kesling_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="kesling_p" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <h6 class="fw-bold text-success">Tenaga Gizi</h6>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="gizi_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-2">
                            <label>Perempuan (P)</label>
                            <input type="number" name="gizi_p" class="form-control" value="0" min="0">
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('kesmas_gizi.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection