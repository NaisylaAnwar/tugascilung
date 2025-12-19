@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Tambah Data ODGJ Berat</h3>
        <a href="{{ route('odgj-berat.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('odgj-berat.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Puskesmas</label>
                        <input type="text" name="puskesmas" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-primary">Sasaran ODGJ Berat</label>
                        <input type="number" name="sasaran_odgj_berat" class="form-control border-primary" value="0" required>
                    </div>

                    <div class="col-12"><hr></div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-success">Skizofrenia</h6>
                        <div class="row">
                            <div class="col-4"><label class="small">0-14 th</label><input type="number" name="skizo_0_14" class="form-control" value="0"></div>
                            <div class="col-4"><label class="small">15-59 th</label><input type="number" name="skizo_15_59" class="form-control" value="0"></div>
                            <div class="col-4"><label class="small">>60 th</label><input type="number" name="skizo_60_up" class="form-control" value="0"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-danger">Psikotik Akut</h6>
                        <div class="row">
                            <div class="col-4"><label class="small">0-14 th</label><input type="number" name="psikotik_0_14" class="form-control" value="0"></div>
                            <div class="col-4"><label class="small">15-59 th</label><input type="number" name="psikotik_15_59" class="form-control" value="0"></div>
                            <div class="col-4"><label class="small">>60 th</label><input type="number" name="psikotik_60_up" class="form-control" value="0"></div>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-primary px-5">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection