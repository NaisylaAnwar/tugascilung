@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Wilayah</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Input Data</li>
                <li class="breadcrumb-item active">Obat Esensial</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-start gap-2 mb-4">
                <input type="file" class="form-control w-25">
                <button class="btn btn-success"><i class="fas fa-upload"></i> Upload</button>
                <button class="btn btn-warning text-white"><i class="fas fa-file-alt"></i> Report</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="50">No</th>
                            <th class="text-center">Unit Kerja</th>
                            <th class="text-center">Ketersediaan obat esensial</th>
                            <th class="text-center" width="100">Lock data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $key => $item)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $item->unit_kerja }}</td>
                            <td>
                                <div class="form-check mb-2">
                                    <input class="form-check-input update-check" type="checkbox" 
                                           data-id="{{ $item->id }}" data-field="lebih_80" 
                                           {{ $item->lebih_80 ? 'checked' : '' }} {{ $item->lock_data ? 'disabled' : '' }}>
                                    <label class="form-check-label">> 80%</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input update-check" type="checkbox" 
                                           data-id="{{ $item->id }}" data-field="kurang_80" 
                                           {{ $item->kurang_80 ? 'checked' : '' }} {{ $item->lock_data ? 'disabled' : '' }}>
                                    <label class="form-check-label">< 80%</label>
                                </div>
                            </td>
                            <td class="text-center">
                                <input class="form-check-input update-check" type="checkbox" 
                                       data-id="{{ $item->id }}" data-field="lock_data" 
                                       {{ $item->lock_data ? 'checked' : '' }}>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-light fw-bold">
                        <tr>
                            <td colspan="2">JUMLAH PUSKESMAS YANG MEMILIKI 80% OBAT DAN VAKSIN ESENSIAL</td>
                            <td colspan="2" class="text-center">{{ $jml_memiliki_80 }}</td>
                        </tr>
                        <tr>
                            <td colspan="2">JUMLAH PUSKESMAS YANG MELAPOR</td>
                            <td colspan="2" class="text-center">{{ $jml_melapor }}</td>
                        </tr>
                        <tr>
                            <td colspan="2">% KABUPATEN/KOTA DENGAN KETERSEDIAAN OBAT ESENSIAL</td>
                            <td colspan="2" class="text-center text-primary">{{ number_format($persentase, 2) }}%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).on('change', '.update-check', function() {
    let id = $(this).data('id');
    let field = $(this).data('field');
    let value = $(this).is(':checked') ? 1 : 0;
    let row = $(this).closest('tr');

    $.ajax({
        url: "{{ route('obat-esensial.update-checkbox') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id,
            field: field,
            value: value
        },
        success: function(response) {
            location.reload(); // Reload untuk update footer jumlah & disable pilihan jika dilock
        }
    });
});
</script>
@endpush
@endsection