@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between mb-4">
        <h3 class="fw-bold">Kunjungan Gangguan Jiwa</h3>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('kunjungan.upload') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 mb-4">
                @csrf
                <input type="file" name="file_kunjungan" class="form-control form-control-sm" style="width: 250px;">
                <button type="submit" class="btn btn-success btn-sm">Upload</button>
                <a href="{{ route('kunjungan.create') }}" class="btn btn-primary btn-sm">+ Add</a>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle" style="font-size: 0.8rem;">
                    <thead class="table-light">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Kecamatan</th>
                            <th rowspan="2">Puskesmas</th>
                            <th colspan="3">Rawat Jalan</th>
                            <th colspan="3">Rawat Inap</th>
                            <th colspan="3">Jumlah</th>
                            <th rowspan="2">Lock Data</th>
                            <th rowspan="2">Lock Upload</th>
                            <th rowspan="2">Aksi</th>
                        </tr>
                        <tr>
                            <th>L</th><th>P</th><th>Total</th>
                            <th>L</th><th>P</th><th>Total</th>
                            <th>L</th><th>P</th><th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataKunjungan as $i => $row)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $row->kecamatan }}</td>
                            <td>{{ $row->puskesmas }}</td>
                            <td>{{ $row->rj_laki }}</td><td>{{ $row->rj_perempuan }}</td><td class="fw-bold">{{ $row->rj_total }}</td>
                            <td>{{ $row->ri_laki }}</td><td>{{ $row->ri_perempuan }}</td><td class="fw-bold">{{ $row->ri_total }}</td>
                            <td>{{ $row->total_laki }}</td><td>{{ $row->total_perempuan }}</td><td class="bg-light fw-bold">{{ $row->total_semua }}</td>
                            <td><input type="checkbox" class="lock-check" data-id="{{ $row->id }}" data-type="lock_data" {{ $row->lock_data ? 'checked' : '' }}></td>
                            <td><input type="checkbox" class="lock-check" data-id="{{ $row->id }}" data-type="lock_upload" {{ $row->lock_upload ? 'checked' : '' }}></td>
                            <td><button class="btn btn-success btn-xs" style="font-size: 0.7rem;">Detail desa</button></td>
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
        $.post(`/kunjungan/update-lock/${id}`, { _token: '{{ csrf_token() }}', type: type, status: status });
    });
</script>
@endpush
@endsection