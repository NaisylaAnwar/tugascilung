@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Data Hipertensi</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('hipertensi.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Puskesmas</label>
                        <input type="text" name="puskesmas" class="form-control" required>
                    </div>
                </div>

                <hr>
                <h6>Jumlah Penderita Hipertensi (>15 Thn)</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Laki-Laki</label>
                        <input type="number" name="penderita_laki" class="form-control" value="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Perempuan</label>
                        <input type="number" name="penderita_perempuan" class="form-control" value="0">
                    </div>
                </div>

                <hr>
                <h6>Mendapat Pelayanan Kesehatan</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Laki-Laki (Jml)</label>
                        <input type="number" name="skrining_laki" class="form-control" value="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Perempuan (Jml)</label>
                        <input type="number" name="skrining_perempuan" class="form-control" value="0">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                    <a href="{{ route('hipertensi.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection