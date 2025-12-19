@extends('layouts.app') 

@section('content')
<form action="{{ route('posyandu.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Puskesmas</label>
            <input type="text" name="puskesmas" class="form-control" required>
        </div>
        <div class="col-md-3 mb-3"><label>Pratama</label><input type="number" name="pratama" class="form-control" value="0"></div>
        <div class="col-md-3 mb-3"><label>Madya</label><input type="number" name="madya" class="form-control" value="0"></div>
        <div class="col-md-3 mb-3"><label>Purnama</label><input type="number" name="purnama" class="form-control" value="0"></div>
        <div class="col-md-3 mb-3"><label>Mandiri</label><input type="number" name="mandiri" class="form-control" value="0"></div>
        <div class="col-md-6 mb-3"><label>Posyandu Aktif</label><input type="number" name="posyandu_aktif" class="form-control" value="0"></div>
        <div class="col-md-6 mb-3"><label>Posbindu PTM</label><input type="number" name="posbindu_ptm" class="form-control" value="0"></div>
    </div>
    <button type="submit" class="btn btn-success">Simpan Data</button>
</form>
@endsection