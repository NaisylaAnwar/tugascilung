@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="fw-bold">Import data</h4>
        <div class="small">
            <span class="text-muted">Data Master</span> &nbsp;>&nbsp; <span>Import data</span>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            {{-- Form Atas --}}
            <form action="{{ route('import_data.preview') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-2 align-items-center">
                    <div class="col-md-2">
                        <input type="text" name="tahun" class="form-control" value="{{ $tahun ?? '2023' }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="program" class="form-control" value="{{ $program ?? 'Ibu Hamil Dan Bersalin' }}" readonly>
                    </div>
                    <div class="col-md-4">
                        <input type="file" name="file" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn text-white px-4" style="background-color: #5E50F1;">Import</button>
                        <button type="button" class="btn btn-success px-4" style="background-color: #2DCE89; border: none;">Template</button>
                    </div>
                </div>
            </form>

            <h3 class="fw-bold mt-5 mb-4">Import Preview</h3>

            @if(isset($preview))
                <form action="{{ route('import_data.confirm') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success px-4 mb-4" style="background-color: #2DCE89; border: none;">
                        Confirm Import
                    </button>
                    
                    {{-- Di sini tempat tabel preview data muncul --}}
                    <div class="table-responsive border rounded p-5 text-center text-muted">
                        Tabel preview data dari file kamu akan muncul di sini...
                    </div>
                </form>
            @else
                <div class="border rounded p-5 text-center text-muted bg-light">
                    Belum ada data untuk ditampilkan. Silahkan pilih file dan klik Import.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection