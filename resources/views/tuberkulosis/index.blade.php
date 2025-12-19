@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tuberkulosis</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Input Data</a></li>
                <li class="breadcrumb-item active">Tuberkulosis</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="inputGroupFile04">
                            <label class="custom-file-label" for="inputGroupFile04">Choose File</label>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 text-right">
                    <button class="btn btn-success px-4">Upload</button>
                    <button class="btn btn-warning text-white px-4">Report</button>
                    <button class="btn btn-primary px-4">+ Add</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Kecamatan</th>
                            <th rowspan="2">Puskesmas</th>
                            <th rowspan="2">Jumlah Terduga Tuberkulosis</th>
                            <th colspan="2">Laki Laki</th>
                            <th colspan="2">Perempuan</th>
                            <th rowspan="2">Laki Laki + Perempuan</th>
                            <th rowspan="2">Kasus TB Anak 0-14 Thn</th>
                            <th rowspan="2">Lock data</th>
                            <th rowspan="2">Lock Upload</th>
                            <th rowspan="2">File Download</th>
                            <th rowspan="2">Detail Desa</th>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <th>%</th>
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
                            <td>{{ $item->jumlah_terduga }}</td>
                            <td>{{ $item->kasus_laki }}</td>
                            <td>{{ $item->jumlah_terduga > 0 ? number_format(($item->kasus_laki / $item->jumlah_terduga) * 100, 2) : 0 }}%</td>
                            <td>{{ $item->kasus_perempuan }}</td>
                            <td>{{ $item->jumlah_terduga > 0 ? number_format(($item->kasus_perempuan / $item->jumlah_terduga) * 100, 2) : 0 }}%</td>
                            <td class="bg-light font-weight-bold">{{ $item->kasus_total }}</td>
                            <td>{{ $item->kasus_anak }}</td>
                            <td><input type="checkbox" {{ $item->lock_data ? 'checked' : '' }}></td>
                            <td><input type="checkbox" {{ $item->lock_upload ? 'checked' : '' }}></td>
                            <td>-</td>
                            <td><button class="btn btn-sm btn-success">Detail desa</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="font-weight-bold bg-light">
                        <tr>
                            <td colspan="3">TOTAL KABUPATEN</td>
                            <td>{{ $total['terduga'] }}</td>
                            <td>{{ $total['laki'] }}</td>
                            <td>{{ $total['terduga'] > 0 ? number_format(($total['laki'] / $total['terduga']) * 100, 2) : 0 }}%</td>
                            <td>{{ $total['perempuan'] }}</td>
                            <td>{{ $total['terduga'] > 0 ? number_format(($total['perempuan'] / $total['terduga']) * 100, 2) : 0 }}%</td>
                            <td>{{ $total['keseluruhan'] }}</td>
                            <td>{{ $total['anak'] }}</td>
                            <td colspan="4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection