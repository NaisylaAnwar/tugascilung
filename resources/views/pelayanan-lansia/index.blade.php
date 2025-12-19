@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb dan Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Pelayanan Lansia</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Input Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pelayanan Lansia</li>
            </ol>
        </nav>
    </div>

    {{-- Form Upload dan Actions --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <input type="file" id="file_upload" class="form-control-file">
                </div>
                <div class="col-md-8 text-right">
                    <button class="btn btn-success">Upload</button>
                    <button class="btn btn-warning">Report</button>
                    {{-- Tombol +Add --}}
<a href="{{ route('pelayanan-lansia.create') }}" class="btn btn-primary">+ Add</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Pelayanan Lansia --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
                <table class="table table-bordered table-striped text-center mb-0" style="min-width: 1500px;">
                    <thead class="thead-light sticky-top" style="background-color: #f8f9fa;">
                        <tr>
                            <th rowspan="3">No</th>
                            <th rowspan="3">Kecamatan</th>
                            <th rowspan="3">Puskesmas</th>
                            <th colspan="3">Penduduk Usia 60+ tahun (Sasaran)</th>
                            <th colspan="6">Mendapat Pelayanan Kesehatan Skrining sesuai standar</th>
                            <th rowspan="3">Lock Data</th>
                            <th rowspan="3">Lock Upload</th>
                            <th rowspan="3">File Download</th>
                            <th rowspan="3">Detail Desa</th>
                        </tr>
                        <tr>
                            <th rowspan="2">Laki Laki</th>
                            <th rowspan="2">Perempuan</th>
                            <th rowspan="2">Laki Laki + Perempuan</th>
                            <th colspan="2">Laki Laki</th>
                            <th colspan="2">Perempuan</th>
                            <th colspan="2">Laki Laki + Perempuan</th>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                            <th>Jumlah</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataLansia as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->kecamatan }}</td>
                            <td>{{ $data->puskesmas }}</td>
                            
                            {{-- Sasaran --}}
                            <td>{{ $data->sasaran_laki }}</td>
                            <td>{{ $data->sasaran_perempuan }}</td>
                            <td>{{ $data->sasaran_total }}</td>
                            
                            {{-- Layanan Laki-laki --}}
                            <td>{{ $data->layanan_laki }}</td>
                            <td>{{ number_format($data->layanan_laki_persen, 2) }}%</td>
                            
                            {{-- Layanan Perempuan --}}
                            <td>{{ $data->layanan_perempuan }}</td>
                            <td>{{ number_format($data->layanan_perempuan_persen, 2) }}%</td>

                            {{-- Layanan Total --}}
                            <td>{{ $data->layanan_total }}</td>
                            <td>{{ number_format($data->layanan_total_persen, 2) }}%</td>

                            {{-- LOCK DATA --}}
                            <td>
                                <input type="checkbox" 
                                       class="lock-checkbox" 
                                       data-id="{{ $data->id }}" 
                                       data-kolom="lock_data"
                                       {{ $data->lock_data ? 'checked' : '' }}>
                            </td>
                            
                            {{-- LOCK UPLOAD --}}
                            <td>
                                <input type="checkbox" 
                                       class="lock-checkbox" 
                                       data-id="{{ $data->id }}" 
                                       data-kolom="lock_upload"
                                       {{ $data->lock_upload ? 'checked' : '' }}>
                            </td>
                            
                            {{-- File Download --}}
                            <td>-</td>

                            {{-- Detail Desa --}}
                            <td>
                                <a href="#" class="btn btn-sm btn-info">Detail desa</a>
                            </td>
                        </tr>
                        @endforeach
                        
                        {{-- Baris Total --}}
                        <tr class="table-info font-weight-bold">
                            <td colspan="3">TOTAL</td>
                            <td>{{ $totals['sasaran_laki'] }}</td>
                            <td>{{ $totals['sasaran_perempuan'] }}</td>
                            <td>{{ $totals['sasaran_laki'] + $totals['sasaran_perempuan'] }}</td>
                            <td>{{ $totals['layanan_laki'] }}</td>
                            <td>{{ $totals['sasaran_laki'] > 0 ? number_format(($totals['layanan_laki'] / $totals['sasaran_laki']) * 100, 2) : 0.00 }}%</td>
                            <td>{{ $totals['layanan_perempuan'] }}</td>
                            <td>{{ $totals['sasaran_perempuan'] > 0 ? number_format(($totals['layanan_perempuan'] / $totals['sasaran_perempuan']) * 100, 2) : 0.00 }}%</td>
                            <td>{{ $totals['layanan_laki'] + $totals['layanan_perempuan'] }}</td>
                            <td>{{ ($totals['sasaran_laki'] + $totals['sasaran_perempuan']) > 0 ? number_format(($totals['layanan_laki'] + $totals['layanan_perempuan']) / ($totals['sasaran_laki'] + $totals['sasaran_perempuan']) * 100, 2) : 0.00 }}%</td>
                            <td colspan="4"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Skrip AJAX untuk lock status (sama seperti sebelumnya)
$(document).ready(function() {
    $('.lock-checkbox').on('change', function() {
        const id = $(this).data('id');
        const kolom = $(this).data('kolom');
        const status = $(this).is(':checked') ? 1 : 0;
        const token = '{{ csrf_token() }}'; 

        $.ajax({
            url: `/pelayanan-lansia/${id}/update-lock`, 
            type: 'POST',
            data: {
                _token: token,
                kolom: kolom,
                status: status
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(xhr) {
                console.error("Error updating lock status:", xhr.responseText);
                alert('Gagal mengupdate status.');
                $(this).prop('checked', !status); 
            }
        });
    });
});
</script>
@endpush

@endsection