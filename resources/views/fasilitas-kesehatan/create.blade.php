@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold">Tambah Fasilitas Kesehatan</div>
        <div class="card-body">
            <form action="{{ route('fasilitas-kesehatan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Fasilitas</label>
                    <input type="text" name="fasilitas_kesehatan" class="form-control" placeholder="Contoh: Rumah Sakit Umum" required>
                </div>
                <div class="row row-cols-2">
                    <div class="mb-3"><label>Kemenkes</label><input type="number" name="kemenkes" class="form-control" value="0"></div>
                    <div class="mb-3"><label>Pem.Prov</label><input type="number" name="pem_prov" class="form-control" value="0"></div>
                    <div class="mb-3"><label>Pem.Kab/Kota</label><input type="number" name="pem_kab_kota" class="form-control" value="0"></div>
                    <div class="mb-3"><label>TNI/POLRI</label><input type="number" name="tni_polri" class="form-control" value="0"></div>
                    <div class="mb-3"><label>BUMN</label><input type="number" name="bumn" class="form-control" value="0"></div>
                    <div class="mb-3"><label>Swasta</label><input type="number" name="swasta" class="form-control" value="0"></div>
                    <div class="mb-3"><label>Ormas</label><input type="number" name="ormas" class="form-control" value="0"></div>
                </div>
                <button type="submit" class="btn btn-primary mt-3" style="background-color: #6f42c1; border-color: #6f42c1;">Simpan Data</button>
            </form>
        </div>
    </div>
</div>
@endsection