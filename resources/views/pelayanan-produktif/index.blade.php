@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    {{-- Breadcrumb dan Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 font-weight-bold">Pelayanan Kesehatan Penduduk Usia Produktif</h4>
            <p class="text-muted">Data Skrining Kesehatan (15-59 Tahun)</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Input Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pelayanan Produktif</li>
            </ol>
        </nav>
    </div>

    {{-- Form Upload dan Actions --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <form action="#" method="POST" enctype="multipart/form-data" class="form-inline">
                        @csrf
                        <div class="form-group mb-0 mr-2">
                            <input type="file" name="file" class="form-control-file border p-1 rounded">
                        </div>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-upload mr-1"></i> Upload
                        </button>
                    </form>
                </div>
                <div class="col-md-6 text-md-right mt-3 mt-md-0">
                    <button class="btn btn-outline-warning mr-1">
                        <i class="fas fa-file-pdf mr-1"></i> Report
                    </button>
                    <a href="{{ route('pelayanan-produktif.create') }}" class="btn btn-primary px-4">
                        <i class="fas fa-plus mr-1"></i> Add Data
                    </a>        
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Tahun --}}
    <div class="mb-3">
        <form class="form-inline">
            <label class="mr-2 font-weight-bold" for="filter_tahun">Tahun Analisis:</label>
            <select id="filter_tahun" class="form-control form-control-sm w-auto shadow-sm">
                <option value="2023">2023</option>
                <option value="2024">2024</option>
            </select>
        </form>
    </div>

    {{-- Tabel Data --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 75vh; overflow-y: auto;">
                <table class="table table-bordered table-hover text-center mb-0" style="min-width: 2200px;">
                    <thead class="bg-light sticky-top">
                        <tr>
                            <th rowspan="3" class="align-middle">No</th>
                            <th rowspan="3" class="align-middle">Kecamatan</th>
                            <th rowspan="3" class="align-middle border-right">Puskesmas</th>
                            <th colspan="3" class="bg-white border-bottom-0">Penduduk Usia 15+ (Sasaran)</th>
                            <th colspan="6" class="bg-white border-bottom-0">Mendapat Pelayanan Kesehatan Sesuai Standar</th>
                            <th colspan="6" class="bg-white border-bottom-0">Ditemukan Berisiko</th>
                            <th rowspan="3" class="align-middle">Lock Data</th>
                            <th rowspan="3" class="align-middle">Lock Upload</th>
                            <th rowspan="3" class="align-middle">File</th>
                            <th rowspan="3" class="align-middle">Aksi</th>
                        </tr>
                        <tr>
                            {{-- Sasaran --}}
                            <th rowspan="2" class="align-middle">L</th>
                            <th rowspan="2" class="align-middle">P</th>
                            <th rowspan="2" class="align-middle border-right">L+P</th>
                            {{-- Standar --}}
                            <th colspan="2">Laki Laki</th>
                            <th colspan="2">Perempuan</th>
                            <th colspan="2" class="border-right">Total (L+P)</th>
                            {{-- Berisiko --}}
                            <th colspan="2">Laki Laki</th>
                            <th colspan="2">Perempuan</th>
                            <th colspan="2">Total (L+P)</th>
                        </tr>
                        <tr>
                            {{-- Standar sub --}}
                            <th>Jml</th><th>%</th>
                            <th>Jml</th><th>%</th>
                            <th class="bg-light">Jml</th><th class="bg-light border-right">%</th>
                            {{-- Berisiko sub --}}
                            <th>Jml</th><th>%</th>
                            <th>Jml</th><th>%</th>
                            <th class="bg-light">Jml</th><th class="bg-light">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataProduktif as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-left font-weight-bold text-uppercase">{{ $data->kecamatan }}</td>
                            <td class="text-left border-right">{{ $data->puskesmas }}</td>
                            
                            {{-- SASARAN --}}
                            <td>{{ number_format($data->sasaran_laki ?? 0) }}</td>
                            <td>{{ number_format($data->sasaran_perempuan ?? 0) }}</td>
                            <td class="bg-light font-weight-bold border-right">{{ number_format($data->sasaran_total ?? 0) }}</td>
                            
                            {{-- STANDAR (Pelayanan) --}}
                            <td>{{ number_format($data->standar_laki ?? 0) }}</td>
                            <td class="small text-muted">{{ number_format($data->standar_laki_persen ?? 0, 2) }}%</td>
                            <td>{{ number_format($data->standar_perempuan ?? 0) }}</td>
                            <td class="small text-muted">{{ number_format($data->standar_perempuan_persen ?? 0, 2) }}%</td>
                            <td class="bg-light font-weight-bold">{{ number_format($data->standar_total ?? 0) }}</td>
                            <td class="bg-light border-right">{{ number_format($data->standar_total_persen ?? 0, 2) }}%</td>

                            {{-- BERISIKO --}}
                            <td>{{ number_format($data->berisiko_laki ?? 0) }}</td>
                            <td class="small text-muted">{{ number_format($data->berisiko_laki_persen ?? 0, 2) }}%</td>
                            <td>{{ number_format($data->berisiko_perempuan ?? 0) }}</td>
                            <td class="small text-muted">{{ number_format($data->berisiko_perempuan_persen ?? 0, 2) }}%</td>
                            <td class="bg-light font-weight-bold">{{ number_format($data->berisiko_total ?? 0) }}</td>
                            <td class="bg-light">{{ number_format($data->berisiko_total_persen ?? 0, 2) }}%</td>

                            {{-- LOCK --}}
                            <td>
                                <input type="checkbox" class="lock-checkbox" data-id="{{ $data->id }}" data-kolom="lock_data" {{ $data->lock_data ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="checkbox" class="lock-checkbox" data-id="{{ $data->id }}" data-kolom="lock_upload" {{ $data->lock_upload ? 'checked' : '' }}>
                            </td>
                            <td>-</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-info rounded-pill px-3 shadow-sm">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="23" class="text-center py-4">Data tidak ditemukan untuk tahun ini.</td>
                        </tr>
                        @endforelse
                        
                        {{-- Baris Total --}}
                        <tr class="table-secondary font-weight-bold border-top" style="font-size: 1.1em;">
                            <td colspan="3" class="text-right border-right">TOTAL KABUPATEN</td>
                            
                            {{-- Total Sasaran --}}
                            <td>{{ number_format($totals['sasaran_laki'] ?? 0) }}</td>
                            <td>{{ number_format($totals['sasaran_perempuan'] ?? 0) }}</td>
                            <td class="border-right">{{ number_format($totals['sasaran_total'] ?? 0) }}</td>
                            
                            {{-- Total Standar --}}
                            <td>{{ number_format($totals['standar_laki'] ?? 0) }}</td>
                            <td>{{ ($totals['sasaran_laki'] ?? 0) > 0 ? number_format(($totals['standar_laki'] / $totals['sasaran_laki']) * 100, 2) : 0 }}%</td>
                            <td>{{ number_format($totals['standar_perempuan'] ?? 0) }}</td>
                            <td>{{ ($totals['sasaran_perempuan'] ?? 0) > 0 ? number_format(($totals['standar_perempuan'] / $totals['sasaran_perempuan']) * 100, 2) : 0 }}%</td>
                            <td>{{ number_format($totals['standar_total'] ?? 0) }}</td>
                            <td class="border-right">{{ ($totals['sasaran_total'] ?? 0) > 0 ? number_format(($totals['standar_total'] / $totals['sasaran_total']) * 100, 2) : 0 }}%</td>

                            {{-- Total Berisiko --}}
                            <td>{{ number_format($totals['berisiko_laki'] ?? 0) }}</td>
                            <td>{{ ($totals['standar_laki'] ?? 0) > 0 ? number_format(($totals['berisiko_laki'] / $totals['standar_laki']) * 100, 2) : 0 }}%</td>
                            <td>{{ number_format($totals['berisiko_perempuan'] ?? 0) }}</td>
                            <td>{{ ($totals['standar_perempuan'] ?? 0) > 0 ? number_format(($totals['berisiko_perempuan'] / $totals['standar_perempuan']) * 100, 2) : 0 }}%</td>
                            <td>{{ number_format($totals['berisiko_total'] ?? 0) }}</td>
                            <td>{{ ($totals['standar_total'] ?? 0) > 0 ? number_format(($totals['berisiko_total'] / $totals['standar_total']) * 100, 2) : 0 }}%</td>

                            <td colspan="4"></td>
                        </tr>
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
$(document).ready(function() {
    // Event listener untuk checkbox lock data dan lock upload
    $('.lock-checkbox').on('change', function() {
        const id = $(this).data('id');
        const kolom = $(this).data('kolom');
        const status = $(this).is(':checked') ? 1 : 0; // 1 (true) atau 0 (false)
        const token = '{{ csrf_token() }}'; // CSRF Token untuk Laravel

        // Kirim permintaan AJAX
        $.ajax({
            url: `/pelayanan-produktif/${id}/update-lock`, 
            type: 'POST',
            data: {
                _token: token,
                kolom: kolom,
                status: status
            },
            success: function(response) {
                // Tampilkan notifikasi sukses (gunakan library notifikasi jika ada)
                console.log(response.message);
                alert(response.message); 
            },
            error: function(xhr) {
                // Tampilkan notifikasi error
                console.error("Error updating lock status:", xhr.responseText);
                alert('Gagal mengupdate status: ' + xhr.responseJSON.message);
                // Kembalikan status checkbox jika gagal
                $('#' + kolom + '-' + id).prop('checked', !status); 
            }
        });
    });
});
</script>
@endpush