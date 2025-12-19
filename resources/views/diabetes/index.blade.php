@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Diabetes (2023)</h5>
            <div>
                <button class="btn btn-success btn-sm">Upload</button>
                <button class="btn btn-warning btn-sm text-white">Report</button>
                <a href="{{ route('diabetes.create') }}" class="btn btn-primary btn-sm">+ Add</a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Kecamatan</th>
                        <th rowspan="2">Puskesmas</th>
                        <th rowspan="2">Jumlah Penderita DM</th>
                        <th colspan="2">Penderita DM yang mendapatkan pelayanan sesuai standar</th>
                        <th rowspan="2">Lock data</th>
                        <th rowspan="2">Lock Upload</th>
                        <th rowspan="2">File Download</th>
                        <th rowspan="2">Detail Desa</th>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="text-left">{{ $item->kecamatan }}</td>
                        <td class="text-left">{{ $item->puskesmas }}</td>
                        <td>{{ $item->jumlah_penderita_dm }}</td>
                        <td>{{ $item->mendapat_pelayanan }}</td>
                        <td class="small">{{ $item->jumlah_penderita_dm > 0 ? number_format(($item->mendapat_pelayanan / $item->jumlah_penderita_dm) * 100, 2) : 0 }}</td>
                        <td><input type="checkbox" {{ $item->lock_data ? 'checked' : '' }}></td>
                        <td><input type="checkbox" {{ $item->lock_upload ? 'checked' : '' }}></td>
                        <td>-</td>
                        <td><button class="btn btn-sm btn-success">Detail desa</button></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-light font-weight-bold">
                    <tr>
                        <td colspan="3">TOTAL KABUPATEN</td>
                        <td>{{ $total['penderita'] }}</td>
                        <td>{{ $total['pelayanan'] }}</td>
                        <td>{{ $total['penderita'] > 0 ? number_format(($total['pelayanan'] / $total['penderita']) * 100, 2) : 0 }}</td>
                        <td colspan="4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection