@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Tambah Data Keperawatan dan Kebidanan</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('perawat_bidan.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Unit Kerja (Nama Puskesmas/RS)</label>
                    <input type="text" name="unit_kerja" class="form-control" placeholder="Contoh: Sangatta Selatan" required>
                </div>

                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-success">Tenaga Keperawatan</h6>
                        <p class="text-muted small">Input jumlah Laki-laki dan Perempuan</p>
                        <div class="mb-2">
                            <label>Laki-laki (L)</label>
                            <input type="number" name="perawat_l" class="form-control" value="0" min="0">
                        </div>
                        <div class="mb-4">
                            <label>Perempuan (P)</label>
                            <input type="number" name="perawat_p" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-success">Tenaga Kebidanan</h6>
                        <p class="text-muted small">Input jumlah total Tenaga Kebidanan</p>
                        <div class="mb-2">
                            <label>Jumlah Total</label>
                            <input type="number" name="kebidanan_total" class="form-control" value="0" min="0">
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('perawat_bidan.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection