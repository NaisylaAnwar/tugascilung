@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-gray-800">Neonatal</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="#">Input Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Neonatal</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            {{-- Form Pencarian Tahun --}}
            <form action="{{ route('neonatal.index') }}" method="GET" class="d-flex align-items-center mb-3">
                <input type="number" name="tahun" value="{{ $tahun }}" min="2000" max="{{ date('Y') }}" class="form-control mr-2" style="width: 100px;">
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
            <hr>
            
            {{-- Bagian Aksi Global --}}
            <div class="d-flex justify-content-start align-items-center mb-4">
                <input type="file" name="file_upload" id="file_upload" class="form-control-file mr-2">
                <label for="file_upload" class="btn btn-secondary mr-2">Choose File</label>
                <button class="btn btn-success mr-2">Upload</button>
                <button class="btn btn-warning mr-2">Report</button>
                <button class="btn btn-danger mr-2">PDF Report</button>
                <a href="{{ route('neonatal.create') }}" class="btn btn-info">+ Add</a>        
                </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                    <thead class="text-center bg-light">
                        <tr>
                            <th rowspan="4">No</th>
                            <th rowspan="4">Kecamatan</th>
                            <th rowspan="4">Puskesmas</th>
                            <th colspan="3" rowspan="2" style="vertical-align: middle;">Jumlah Lahir Hidup</th>
                            <th colspan="9">Kunjungan Neonatal 1 kali (KN1)</th>
                            <th colspan="9">Kunjungan Neonatal 3 kali (KN lengkap)</th>
                            <th colspan="9">Bayi baru lahir yang diberikan Screening Hipotiroid Kongenital (SHK)</th>
                            <th colspan="3" rowspan="3" style="vertical-align: middle;">Aksi</th>
                        </tr>
                        <tr>
                            <th colspan="3">Laki Laki</th>
                            <th colspan="3">Perempuan</th>
                            <th colspan="3">Laki Laki + Perempuan</th>
                            <th colspan="3">Laki Laki</th>
                            <th colspan="3">Perempuan</th>
                            <th colspan="3">Laki Laki + Perempuan</th>
                            <th colspan="3">Laki Laki</th>
                            <th colspan="3">Perempuan</th>
                            <th colspan="3">Laki Laki + Perempuan</th>
                        </tr>
                        <tr>
                            {{-- Jumlah Lahir Hidup --}}
                            <th rowspan="2">Laki Laki</th>
                            <th rowspan="2">Perempuan</th>
                            <th rowspan="2">Laki Laki + Perempuan</th>
                            
                            {{-- KN1 --}}
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>

                            {{-- KN Lengkap --}}
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>

                            {{-- SHK --}}
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                            <th rowspan="2">Jumlah</th><th rowspan="2">%</th><th rowspan="2">Jlh + %</th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-center">Lock Data</th>
                            <th colspan="3" class="text-center">Lock Upload</th>
                            <th colspan="3" class="text-center">File Download</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_neonatal as $data)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $data->kecamatan_nama }}</td>
                                <td>{{ $data->puskesmas_nama }}</td>
                                
                                {{-- Jumlah Lahir Hidup (Total dihitung di bawah) --}}
                                <td class="text-center">{{ $data->jlh_lk_hidup }}</td>
                                <td class="text-center">{{ $data->jlh_pr_hidup }}</td>
                                <td class="text-center font-weight-bold">{{ $data->jlh_lk_hidup + $data->jlh_pr_hidup }}</td>
                                
                                {{-- Kunjungan Neonatal 1 kali --}}
                                <td class="text-center">{{ $data->kn1_lk_jumlah }}</td>
                                <td class="text-center">{{ $data->kn1_lk_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->kn1_lk_jumlah }}+{{ $data->kn1_lk_persen }}%</td>
                                
                                <td class="text-center">{{ $data->kn1_pr_jumlah }}</td>
                                <td class="text-center">{{ $data->kn1_pr_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->kn1_pr_jumlah }}+{{ $data->kn1_pr_persen }}%</td>
                                
                                <td class="text-center">{{ $data->kn1_lp_jumlah }}</td>
                                <td class="text-center">{{ $data->kn1_lp_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->kn1_lp_jumlah }}+{{ $data->kn1_lp_persen }}%</td>

                                {{-- Kunjungan Neonatal Lengkap --}}
                                <td class="text-center">{{ $data->knl_lk_jumlah }}</td>
                                <td class="text-center">{{ $data->knl_lk_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->knl_lk_jumlah }}+{{ $data->knl_lk_persen }}%</td>
                                
                                <td class="text-center">{{ $data->knl_pr_jumlah }}</td>
                                <td class="text-center">{{ $data->knl_pr_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->knl_pr_jumlah }}+{{ $data->knl_pr_persen }}%</td>

                                <td class="text-center">{{ $data->knl_lp_jumlah }}</td>
                                <td class="text-center">{{ $data->knl_lp_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->knl_lp_jumlah }}+{{ $data->knl_lp_persen }}%</td>
                                
                                {{-- SHK --}}
                                <td class="text-center">{{ $data->shk_lk_jumlah }}</td>
                                <td class="text-center">{{ $data->shk_lk_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->shk_lk_jumlah }}+{{ $data->shk_lk_persen }}%</td>
                                
                                <td class="text-center">{{ $data->shk_pr_jumlah }}</td>
                                <td class="text-center">{{ $data->shk_pr_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->shk_pr_jumlah }}+{{ $data->shk_pr_persen }}%</td>

                                <td class="text-center">{{ $data->shk_lp_jumlah }}</td>
                                <td class="text-center">{{ $data->shk_lp_persen }}%</td>
                                <td class="text-center font-weight-bold">{{ $data->shk_lp_jumlah }}+{{ $data->shk_lp_persen }}%</td>
                                
                                {{-- Aksi Checkbox & Link --}}
                                <td colspan="3" class="text-center">
                                    {{-- Checkbox Lock Data --}}
                                    <input type="checkbox" class="toggle-checkbox" 
                                           data-id="{{ $data->id }}" 
                                           data-type="lock_data"
                                           {{ $data->lock_data ? 'checked' : '' }}>
                                </td>
                                <td colspan="3" class="text-center">
                                    {{-- Checkbox Lock Upload --}}
                                    <input type="checkbox" class="toggle-checkbox" 
                                           data-id="{{ $data->id }}" 
                                           data-type="lock_upload"
                                           {{ $data->lokasi_upload ? 'checked' : '' }}>
                                </td>
                                <td colspan="3" class="text-center">
                                    <a href="#" class="btn btn-sm btn-success">Download pdf file</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="39" class="text-center">Data Neonatal untuk tahun {{ $tahun }} tidak ditemukan.</td>
                            </tr>
                        @endforelse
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
        // Logika untuk menangani klik pada checkbox Lock Data dan Lock Upload
        $('.toggle-checkbox').change(function() {
            var checkbox = $(this);
            var id = checkbox.data('id');
            var type = checkbox.data('type'); // 'lock_data' atau 'lock_upload'
            var isChecked = checkbox.is(':checked');
            var url = '';

            if (type === 'lock_data') {
                url = "{{ url('input-data/neonatal') }}/" + id + "/toggle-lock-data";
            } else if (type === 'lock_upload') {
                url = "{{ url('input-data/neonatal') }}/" + id + "/toggle-lock-upload";
            } else {
                return; 
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    is_checked: isChecked 
                },
                success: function(response) {
                    if (response.success) {
                        console.log(type + ' berhasil diubah menjadi: ' + (isChecked ? 'ON' : 'OFF'));
                        // Optional: Tampilkan pesan sukses ke pengguna
                    } else {
                        alert('Gagal mengubah status ' + type + '. Silakan coba lagi.');
                        // Kembalikan status checkbox jika gagal
                        checkbox.prop('checked', !isChecked); 
                    }
                },
                error: function(xhr) {
                    alert('Terjadi kesalahan server saat mengubah status ' + type + '.');
                    // Kembalikan status checkbox jika ada error
                    checkbox.prop('checked', !isChecked);
                }
            });
        });
    });
</script>
@endpush