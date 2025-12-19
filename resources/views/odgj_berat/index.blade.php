@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Orang Dalam Gangguan Jiwa (ODGJ) Berat</h3>
        <nav aria-label="breadcrumb">
             <ol class="breadcrumb">
                <li class="breadcrumb-item text-secondary">Input Data</li>
                <li class="breadcrumb-item active">Gangguan Jiwa</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
                 <form action="{{ route('odgj-berat.upload') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                    @csrf
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="file" name="file_upload" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm px-4">Upload</button>
                </form>
                <button class="btn btn-warning btn-sm px-4 text-white"><i class="fas fa-file-alt me-1"></i> Report</button>
                <a href="{{ route('odgj-berat.create') }}" class="btn btn-primary btn-sm px-4" style="background-color: #5d59f0;">
                    <i class="fas fa-plus me-1"></i> Add
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle" style="font-size: 0.8rem;">
                    <thead class="table-light text-secondary fw-bold">
                        <tr>
                            <th rowspan="3" class="align-middle">No</th>
                            <th rowspan="3" class="align-middle">Kecamatan</th>
                            <th rowspan="3" class="align-middle">Puskesmas</th>
                            <th rowspan="3" class="align-middle">Sasaran<br>ODGJ Berat</th>
                            <th colspan="9">Pelayanan Kesehatan ODGJ Berat</th>
                            <th colspan="2" rowspan="2">Mendapat Pelayanan Kesehatan</th>
                            <th rowspan="3">Lock Data</th>
                            <th rowspan="3">Lock Upload</th>
                            <th rowspan="3">File Download</th>
                            <th rowspan="3">Detail Desa</th>
                        </tr>
                        <tr>
                            <th colspan="3">Skizofrenia</th>
                            <th colspan="3">Psikotik Akut</th>
                            <th colspan="3">Total</th>
                        </tr>
                        <tr>
                            <th>0-14 th</th><th>15-59 th</th><th>>60 th</th>
                            <th>0-14 th</th><th>15-59 th</th><th>>60 th</th>
                            <th>0-14 th</th><th>15-59 th</th><th>>60 th</th>
                            <th>Jumlah</th><th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datas as $index => $item)
                        @php
                            // Perhitungan Persentase sesuai math di data (Menggunakan Total 15-59 sebagai Jumlah)
                            $persen = $item->sasaran_odgj_berat > 0 
                                      ? ($item->total_15_59 / $item->sasaran_odgj_berat) * 100 
                                      : 0;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $item->kecamatan }}</td>
                            <td class="text-start">{{ $item->puskesmas }}</td>
                            <td class="fw-bold bg-light">{{ $item->sasaran_odgj_berat }}</td>
                            
                            <td>{{ $item->skizo_0_14 }}</td>
                            <td>{{ $item->skizo_15_59 }}</td>
                            <td>{{ $item->skizo_60_up }}</td>
                            
                            <td>{{ $item->psikotik_0_14 }}</td>
                            <td>{{ $item->psikotik_15_59 }}</td>
                            <td>{{ $item->psikotik_60_up }}</td>
                            
                            <td class="bg-light fw-bold">{{ $item->total_0_14 }}</td>
                            <td class="bg-light fw-bold">{{ $item->total_15_59 }}</td>
                            <td class="bg-light fw-bold">{{ $item->total_60_up }}</td>
                            
                            <td class="bg-info bg-opacity-10 fw-bold">{{ $item->total_15_59 }}</td>
                            <td class="bg-info bg-opacity-10 fw-bold">{{ number_format($persen, 2) }}</td>

                            <td><input type="checkbox" class="lock-check" data-id="{{ $item->id }}" data-type="lock_data" {{ $item->lock_data ? 'checked' : '' }}></td>
                            <td><input type="checkbox" class="lock-check" data-id="{{ $item->id }}" data-type="lock_upload" {{ $item->lock_upload ? 'checked' : '' }}></td>
                            <td>-</td>
                            <td><button class="btn btn-success btn-xs px-2" style="font-size: 0.7rem;">Detail desa</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $('.lock-check').on('change', function() {
        let id = $(this).data('id');
        let type = $(this).data('type');
        let status = $(this).is(':checked') ? 1 : 0;
        $.post(`/odgj-berat/update-lock/${id}`, { _token: '{{ csrf_token() }}', type: type, status: status });
    });
</script>
@endpush
@endsection