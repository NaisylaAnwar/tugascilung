@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Tambah Data Pelayanan Lansia</h4>
    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('pelayanan-lansia.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="2023" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Puskesmas</label>
                        <input type="text" name="puskesmas" class="form-control" required>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>Sasaran (Penduduk 60+)</h5>
                        <div class="form-group">
                            <label>Laki-Laki</label>
                            <input type="number" name="sasaran_laki" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label>Perempuan</label>
                            <input type="number" name="sasaran_perempuan" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5>Mendapat Pelayanan Skrining</h5>
                        <div class="form-group">
                            <label>Laki-Laki</label>
                            <input type="number" name="layanan_laki" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label>Perempuan</label>
                            <input type="number" name="layanan_perempuan" class="form-control" value="0">
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                    <a href="{{ route('pelayanan-lansia.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection