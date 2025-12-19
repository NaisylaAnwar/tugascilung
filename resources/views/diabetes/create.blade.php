@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Data Diabetes</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('diabetes.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" placeholder="Masukkan Kecamatan" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Puskesmas</label>
                        <input type="text" name="puskesmas" class="form-control" placeholder="Masukkan Puskesmas" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Penderita DM</label>
                        <input type="number" name="jumlah_penderita_dm" class="form-control" value="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mendapat Pelayanan Sesuai Standar</label>
                        <input type="number" name="mendapat_pelayanan" class="form-control" value="0" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    <a href="{{ route('diabetes.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection