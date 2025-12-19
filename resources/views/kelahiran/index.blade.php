@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    {{-- Judul Halaman dan Breadcrumb (sesuai screenshot) --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 text-gray-800">Kelahiran</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 m-0">
                <li class="breadcrumb-item"><a href="#">Input Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kelahiran</li>
            </ol>
        </nav>
    </div>

    {{-- Form Pencarian Tahun --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('kelahiran.index') }}" method="GET" class="d-flex align-items-center">
                <input type="number" name="tahun" value="{{ $tahun }}" min="2000" max="{{ date('Y') }}" class="form-control mr-2" style="width: 100px;">
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
            <hr>
            
            {{-- Bagian Upload, Report, dan Add --}}
            <div class="d-flex justify-content-start align-items-center mb-3">
                <input type="file" name="file_upload" id="file_upload" class="form-control-file mr-2">
                <label for="file_upload" class="btn btn-secondary mr-2">Choose File</label>
                <button class="btn btn-success mr-2">Upload</button>
                <button class="btn btn-warning mr-2">Report</button>
{{-- Di file resources/views/kelahiran/index.blade.php --}}
<a href="{{ route('kelahiran.create') }}" class="btn btn-info">+ Add</a>
            </div>

            <h5 class="font-weight-bold mt-4 mb-3">Jumlah Kelahiran</h5>

            {{-- Tabel Data Kelahiran --}}
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Kecamatan</th>
                            <th rowspan="2">Puskesmas</th>
                            <th colspan="3">Laki Laki</th>
                            <th colspan="3">Perempuan</th>
                            <th colspan="3">Laki Laki + Perempuan</th>
                            <th rowspan="2">Loc. Upload</th>
                            <th rowspan="2">File Download</th>
                            <th rowspan="2">Detail Desa</th>
                        </tr>
                        <tr>
                            <th>Hidup</th>
                            <th>Mati</th>
                            <th>Hidup + Mati</th>
                            <th>Hidup</th>
                            <th>Mati</th>
                            <th>Hidup + Mati</th>
                            <th>Hidup</th>
                            <th>Mati</th>
                            <th>Hidup + Mati</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_kelahiran as $data)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $data->kecamatan_nama }}</td>
                                <td>{{ $data->puskesmas_nama }}</td>
                                
                                {{-- Data Laki-laki --}}
                                <td class="text-center">{{ $data->lk_hidup }}</td>
                                <td class="text-center">{{ $data->lk_mati }}</td>
                                <td class="text-center font-weight-bold">{{ $data->lk_tp }}</td>
                                
                                {{-- Data Perempuan --}}
                                <td class="text-center">{{ $data->pr_hidup }}</td>
                                <td class="text-center">{{ $data->pr_mati }}</td>
                                <td class="text-center font-weight-bold">{{ $data->pr_tp }}</td>
                                
                                {{-- Data Total Laki-laki + Perempuan --}}
                                <td class="text-center font-weight-bold">{{ $data->tp_hidup }}</td>
                                <td class="text-center font-weight-bold">{{ $data->tp_mati }}</td>
                                <td class="text-center font-weight-bold">{{ $data->tp_total }}</td>
                                
                                {{-- Status Aksi --}}
                                <td class="text-center">
                                    <input type="checkbox" {{ $data->lokasi_upload ? 'checked' : '' }} disabled>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" {{ $data->file_download ? 'checked' : '' }} disabled>
                                </td>
                                
                                {{-- Detail Desa --}}
                                <td class="text-center">
                                    <a href="#" class="btn btn-sm btn-info">Detail desa</a> {{-- Ganti # dengan route detail --}}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="16" class="text-center">Data kelahiran untuk tahun {{ $tahun }} tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection