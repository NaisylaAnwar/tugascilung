@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Detail Wilayah</h4>
        <div class="small text-muted">Input Data &nbsp;>&nbsp; Detail Wilayah</div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 400px;">
                        <input type="file" class="form-control" id="inputGroupFile04">
                        <button class="btn btn-success px-3" type="button">Upload</button>
                    </div>
                    <a href="{{ route('detail_wilayah.create') }}" class="btn btn-primary px-4">+ Add</a>
                </div>
                
                <button class="btn btn-warning text-white px-4">
                    <i class="fas fa-file-alt me-1"></i> Report
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Unit Kerja</th>
                            <th rowspan="2">Luas Wilayah (km2)</th>
                            <th colspan="3">Jumlah</th>
                            <th rowspan="2">Jumlah penduduk</th>
                            <th rowspan="2">Jumlah rumah tangga</th>
                            <th rowspan="2">rata rata jiwa/rumah tangga</th>
                            <th rowspan="2">Kepadatan Penduduk per km2</th>
                        </tr>
                        <tr>
                            <th>Desa</th>
                            <th>Kelurahan</th>
                            <th>Desa + Kelurahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="text-start ps-3">{{ $item->unit_kerja }}</td>
                            <td>{{ $item->luas_wilayah }}</td>
                            <td>{{ $item->desa }}</td>
                            <td>{{ $item->kelurahan }}</td>
                            <td class="bg-light fw-bold">{{ $item->desa + $item->kelurahan }}</td>
                            <td>{{ number_format($item->jumlah_penduduk) }}</td>
                            <td>{{ number_format($item->jumlah_rumah_tangga) }}</td>
                            <td>
                                {{ $item->jumlah_rumah_tangga > 0 ? number_format($item->jumlah_penduduk / $item->jumlah_rumah_tangga, 2) : 0 }}%
                            </td>
                            <td>
                                {{ $item->luas_wilayah > 0 ? number_format($item->jumlah_penduduk / $item->luas_wilayah, 2) : 0 }}%
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection