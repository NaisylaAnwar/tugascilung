@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Penderita Hipertensi Berusia > 15 Tahun (2023)</h5>
            <div>
                <button class="btn btn-success btn-sm">Upload</button>
                <button class="btn btn-warning btn-sm text-white">Report</button>
                <a href="{{ route('hipertensi.create') }}" class="btn btn-primary btn-sm">+ Add Data</a>
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered text-center align-middle">
                <thead class="bg-light">
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Kecamatan</th>
                        <th rowspan="2">Puskesmas</th>
                        <th colspan="3">Jumlah Penderita Hipertensi</th>
                        <th colspan="6">Mendapat Pelayanan Kesehatan</th>
                        <th rowspan="2">Lock Data</th>
                        <th rowspan="2">Lock Upload</th>
                        <th rowspan="2">Detail Desa</th>
                    </tr>
                    <tr>
                        <th>L</th>
                        <th>P</th>
                        <th>L+P</th>
                        <th>L (Jml)</th>
                        <th>%</th>
                        <th>P (Jml)</th>
                        <th>%</th>
                        <th>L+P</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="text-left">{{ $item->kecamatan }}</td>
                        <td class="text-left">{{ $item->puskesmas }}</td>
                        <td>{{ $item->penderita_laki }}</td>
                        <td>{{ $item->penderita_perempuan }}</td>
                        <td class="bg-light font-weight-bold">{{ $item->total_penderita }}</td>
                        <td>{{ $item->skrining_laki }}</td>
                        <td class="small">{{ $item->penderita_laki > 0 ? number_format(($item->skrining_laki / $item->penderita_laki) * 100, 2) : 0 }}%</td>
                        <td>{{ $item->skrining_perempuan }}</td>
                        <td class="small">{{ $item->penderita_perempuan > 0 ? number_format(($item->skrining_perempuan / $item->penderita_perempuan) * 100, 2) : 0 }}%</td>
                        <td class="font-weight-bold">{{ $item->skrining_total }}</td>
                        <td class="small">{{ $item->total_penderita > 0 ? number_format(($item->skrining_total / $item->total_penderita) * 100, 2) : 0 }}%</td>
                        <td><input type="checkbox" {{ $item->lock_data ? 'checked' : '' }}></td>
                        <td><input type="checkbox" {{ $item->lock_upload ? 'checked' : '' }}></td>
                        <td><button class="btn btn-sm btn-success px-3">Detail desa</button></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-secondary text-white font-weight-bold">
                    <tr>
                        <td colspan="3">TOTAL KABUPATEN</td>
                        <td>{{ $total['laki'] }}</td>
                        <td>{{ $total['perempuan'] }}</td>
                        <td>{{ $total['total_penderita'] }}</td>
                        <td>{{ $total['scr_laki'] }}</td>
                        <td>-</td>
                        <td>{{ $total['scr_perempuan'] }}</td>
                        <td>-</td>
                        <td>{{ $total['scr_total'] }}</td>
                        <td>-</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection