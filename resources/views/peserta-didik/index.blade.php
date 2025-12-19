@extends('layouts.app') 
{{-- Ganti 'layouts.app' sesuai layout yang Anda gunakan --}}

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb dan Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Peserta Didik</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Input Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Peserta Didik</li>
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
                    {{-- Tombol +Add akan mengarah ke form tambah data --}}
<a href="{{ route('peserta-didik.create') }}" class="btn btn-primary">+ Add</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Peserta Didik --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
                <table class="table table-bordered table-striped text-center mb-0" style="min-width: 2000px;">
                    <thead class="thead-light sticky-top" style="background-color: #f8f9fa;">
                        <tr>
                            <th rowspan="3">No</th>
                            <th rowspan="3">Kecamatan</th>
                            <th rowspan="3">Puskesmas</th>
                            <th colspan="3">Kelas 1 SD/MI</th>
                            <th colspan="3">Kelas 7 SMP/MTs</th>
                            <th colspan="3">Kelas 10 SMA/MA</th>
                            <th rowspan="3">Lock Data</th>
                            <th rowspan="3">Lock Upload</th>
                            <th rowspan="3">File Download</th>
                            <th rowspan="3">Detail Desa</th>
                        </tr>
                        <tr>
                            <th rowspan="2">Jumlah Peserta Didik</th>
                            <th colspan="2">Mendapat Pelayanan</th>
                            <th rowspan="2">Jumlah Peserta Didik</th>
                            <th colspan="2">Mendapat Pelayanan</th>
                            <th rowspan="2">Jumlah Peserta Didik</th>
                            <th colspan="2">Mendapat Pelayanan</th>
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
                        @foreach ($dataPeserta as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->kecamatan }}</td>
                            <td>{{ $data->puskesmas }}</td>
                            
                            {{-- SD/MI --}}
                            <td>{{ $data->sdmi_kelas1_jml_peserta }}</td>
                            <td>{{ $data->sdmi_kelas1_mendapat_pelayanan }}</td>
                            <td>{{ number_format($data->sdmi_kelas1_persen, 2) }}%</td>
                            
                            {{-- SMP/MTs --}}
                            <td>{{ $data->smpmts_kelas7_jml_peserta }}</td>
                            <td>{{ $data->smpmts_kelas7_mendapat_pelayanan }}</td>
                            <td>{{ number_format($data->smpmts_kelas7_persen, 2) }}%</td>

                            {{-- SMA/MA --}}
                            <td>{{ $data->smama_kelas10_jml_peserta }}</td>
                            <td>{{ $data->smama_kelas10_mendapat_pelayanan }}</td>
                            <td>{{ number_format($data->smama_kelas10_persen, 2) }}%</td>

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
                                {{-- Kita arahkan ke route detail desa yang akan dibuat selanjutnya --}}
                                <a href="#" class="btn btn-sm btn-info">Detail desa</a>
                            </td>
                        </tr>
                        @endforeach
                        
                        {{-- Baris Total (Bisa dikembangkan lebih lanjut di controller) --}}
                        {{-- Saya akan membuat baris total sederhana di sini --}}
                        <tr class="table-info font-weight-bold">
                            <td colspan="3">TOTAL</td>
                            <td>{{ $totals['sdmi_kelas1_jml_peserta'] }}</td>
                            <td>{{ $totals['sdmi_kelas1_mendapat_pelayanan'] }}</td>
                            <td colspan="10"></td> {{-- Kolom persentase dan lainnya --}}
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
$(document).ready(function() {
    // Event listener untuk checkbox lock data dan lock upload
    $('.lock-checkbox').on('change', function() {
        const id = $(this).data('id');
        const kolom = $(this).data('kolom');
        const status = $(this).is(':checked') ? 1 : 0;
        const token = '{{ csrf_token() }}'; 

        $.ajax({
            url: `/peserta-didik/${id}/update-lock`, 
            type: 'POST',
            data: {
                _token: token,
                kolom: kolom,
                status: status
            },
            success: function(response) {
                console.log(response.message);
                // Tambahkan kode notifikasi sukses di sini
            },
            error: function(xhr) {
                console.error("Error updating lock status:", xhr.responseText);
                alert('Gagal mengupdate status.');
                // Kembalikan status checkbox jika gagal
                $(this).prop('checked', !status); 
            }
        });
    });
});
</script>
@endpush

@endsection