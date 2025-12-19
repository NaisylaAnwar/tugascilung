@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-gray-800">Kesehatan Balita</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item">Input Data</li>
                <li class="breadcrumb-item active" aria-current="page">Kesehatan Balita</li>
            </ol>
        </nav>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Data Kesehatan Balita</h6>
            <div class="d-flex align-items-center">
                {{-- Form Upload (dummy) --}}
                <form action="#" method="POST" enctype="multipart/form-data" class="d-flex me-2">
                    <input type="file" class="form-control form-control-sm" name="file" id="chooseFile" style="width: auto;">
                    <button type="submit" class="btn btn-success btn-sm ms-2">Upload</button>
                </form>
                {{-- Tombol Report (dummy) --}}
                <a href="#" class="btn btn-warning btn-sm me-2">Report</a>
                {{-- Tombol Add --}}
                <a href="{{ route('kesehatan_balita.create') }}" class="btn btn-primary btn-sm">+ Add</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                    <thead class="bg-light text-center">
                        <tr>
                            <th rowspan="3" style="vertical-align: middle;">No</th>
                            <th rowspan="3" style="vertical-align: middle;">Kecamatan</th>
                            <th rowspan="3" style="vertical-align: middle;">Puskesmas</th>
                            <th colspan="2">Sasaran</th>
                            <th colspan="8">Balita Dipantau Perkembangan</th>
                            <th rowspan="3" style="vertical-align: middle;">Lock Data</th>
                            <th rowspan="3" style="vertical-align: middle;">Lock Upload</th>
                            <th rowspan="3" style="vertical-align: middle;">File Download</th>
                            <th rowspan="3" style="vertical-align: middle;">Detail Desa</th>
                        </tr>
                        <tr>
                            <th rowspan="2" style="vertical-align: middle;">Balita (usia 0-59 bulan)</th>
                            <th rowspan="2" style="vertical-align: middle;">Anak (usia 12-59 bulan)</th>
                            <th colspan="2">Balita Memiliki Buku KIA lengkap</th>
                            <th colspan="2">Balita Dipantau Pertumbuhan dan Perkembangan</th>
                            <th colspan="2">Balita Dilayani SDIDTK</th>
                            <th colspan="2">Balita Dilayani MTBS</th>
                        </tr>
                        <tr>
                            <th>jumlah</th>
                            <th>%</th>
                            <th>jumlah</th>
                            <th>%</th>
                            <th>jumlah</th>
                            <th>%</th>
                            <th>jumlah</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_balita as $data)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $data->kecamatan_nama }}</td>
                            <td>{{ $data->puskesmas_nama }}</td>
                            <td class="text-center">{{ $data->sasaran_balita_0_59 }}</td>
                            <td class="text-center">{{ $data->sasaran_anak_12_59 }}</td>

                            {{-- Balita Memiliki Buku KIA lengkap --}}
                            <td class="text-center">{{ $data->balita_buku_kia_jumlah }}</td>
                            <td class="text-center">{{ number_format($data->balita_buku_kia_persen, 2) }}%</td>
                            
                            {{-- Balita Dipantau Pertumbuhan dan Perkembangan --}}
                            <td class="text-center">{{ $data->balita_dipantau_tumbang_jumlah }}</td>
                            <td class="text-center">{{ number_format($data->balita_dipantau_tumbang_persen, 2) }}%</td>
                            
                            {{-- Balita Dilayani SDIDTK --}}
                            <td class="text-center">{{ $data->balita_dilayani_sdidtk_jumlah }}</td>
                            <td class="text-center">{{ number_format($data->balita_dilayani_sdidtk_persen, 2) }}%</td>

                            {{-- Balita Dilayani MTBS --}}
                            <td class="text-center">{{ $data->balita_dilayani_mtbs_jumlah }}</td>
                            <td class="text-center">{{ number_format($data->balita_dilayani_mtbs_persen, 2) }}%</td>

                            {{-- Checkbox Lock Data --}}
                            <td class="text-center">
                                <input type="checkbox" class="lock-data-toggle" data-id="{{ $data->id }}" 
                                       data-url="{{ route('kesehatan_balita.toggle.lock_data', $data) }}"
                                       {{ $data->lock_data ? 'checked' : '' }}>
                            </td>
                            {{-- Checkbox Lock Upload --}}
                            <td class="text-center">
                                <input type="checkbox" class="lock-upload-toggle" data-id="{{ $data->id }}" 
                                       data-url="{{ route('kesehatan_balita.toggle.lock_upload', $data) }}"
                                       {{ $data->lock_upload ? 'checked' : '' }}>
                            </td>

                            <td class="text-center">
                                <button class="btn btn-outline-secondary btn-sm" disabled>-</button>
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn btn-info btn-sm">Detail desa</a>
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

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Skrip untuk Lock Data
    $('.lock-data-toggle').change(function() {
        let itemId = $(this).data('id');
        let url = $(this).data('url');
        let isChecked = $(this).prop('checked');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                lock_data: isChecked ? 1 : 0
            },
            success: function(response) {
                console.log('Lock Data updated successfully');
            },
            error: function(xhr) {
                alert('Gagal mengupdate Lock Data.');
                // Kembalikan checkbox ke status semula jika gagal
                $(this).prop('checked', !isChecked);
            }
        });
    });

    // Skrip untuk Lock Upload
    $('.lock-upload-toggle').change(function() {
        let itemId = $(this).data('id');
        let url = $(this).data('url');
        let isChecked = $(this).prop('checked');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                lock_upload: isChecked ? 1 : 0
            },
            success: function(response) {
                console.log('Lock Upload updated successfully');
            },
            error: function(xhr) {
                alert('Gagal mengupdate Lock Upload.');
                // Kembalikan checkbox ke status semula jika gagal
                $(this).prop('checked', !isChecked);
            }
        });
    });
</script>
@endpush