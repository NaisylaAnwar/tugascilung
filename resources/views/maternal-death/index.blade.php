@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Jumlah Kematian Ibu</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item text-secondary">Input Data</li>
                <li class="breadcrumb-item active" aria-current="page">Jumlah Kematian Ibu</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="file" class="form-control" id="inputGroupFile02">
                </div>
                <button class="btn btn-success btn-sm px-4">Upload</button>
                <button class="btn btn-warning btn-sm px-4 text-white">
                    <i class="fas fa-file-alt me-1"></i> Report
                </button>
<a href="{{ route('maternal-death.create') }}" class="btn btn-primary btn-sm px-4" style="background-color: #5d59f0;">
    <i class="fas fa-plus me-1"></i> Add
</a>
</button>                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center" style="font-size: 0.85rem;">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle">Kecamatan</th>
                            <th rowspan="2" class="align-middle">Puskesmas</th>
                            <th rowspan="2" class="align-middle">Jumlah Lahir Hidup</th>
                            <th colspan="4" class="text-center">Kematian Ibu</th>
                            <th rowspan="2" class="align-middle">Lock data</th>
                            <th rowspan="2" class="align-middle">Lock upload</th>
                            <th rowspan="2" class="align-middle">File Download</th>
                        </tr>
                        <tr>
                            <th>Hamil</th>
                            <th>Bersalin</th>
                            <th>Nifas</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deaths as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $data->kecamatan }}</td>
                            <td class="text-start">{{ $data->puskesmas }}</td>
                            <td>{{ $data->lahir_hidup }}</td>
                            <td>{{ $data->kematian_hamil }}</td>
                            <td>{{ $data->kematian_bersalin }}</td>
                            <td>{{ $data->kematian_nifas }}</td>
                            <td class="fw-bold">{{ $data->total_kematian }}</td>
                            <td>
                                <input type="checkbox" class="lock-checkbox" 
                                    data-id="{{ $data->id }}" 
                                    data-type="lock_data" 
                                    {{ $data->lock_data ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="checkbox" class="lock-checkbox" 
                                    data-id="{{ $data->id }}" 
                                    data-type="lock_upload" 
                                    {{ $data->lock_upload ? 'checked' : '' }}>
                            </td>
                            <td>{{ $data->file_path ?? '-' }}</td>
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
    $(document).ready(function() {
        // CSRF Token setup untuk AJAX Laravel
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.lock-checkbox').on('change', function() {
            const id = $(this).data('id');
            const type = $(this).data('type');
            const status = $(this).is(':checked') ? 1 : 0;
            const $this = $(this);

            $.ajax({
                url: `/update-lock/${id}`,
                method: 'POST',
                data: {
                    type: type,
                    status: status
                },
                success: function(response) {
                    // Notifikasi sukses (bisa pakai Toastr/Swal jika ada)
                    console.log('Update Berhasil');
                },
                error: function(err) {
                    // Kembalikan centang jika gagal
                    $this.prop('checked', !status);
                    alert('Terjadi kesalahan saat menyimpan data.');
                }
            });
        });
    });
</script>
@endpush
@endsection