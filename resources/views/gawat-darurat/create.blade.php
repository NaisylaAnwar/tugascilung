@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold">Tambah Data RS Gawat Darurat</div>
        <div class="card-body">
            <form action="{{ route('gawat-darurat.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Rumah Sakit</label>
                    <input type="text" name="nama_rs" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Seluruh Pasien</label>
                        <input type="number" name="jumlah_total" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Pasien Level I</label>
                        <input type="number" name="jumlah_level_1" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="background-color: #6f42c1; border-color: #6f42c1;">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection