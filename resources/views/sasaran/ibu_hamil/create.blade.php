@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Tambah Data Sasaran Ibu Hamil</h4>
        <a href="{{ route('sasaran.ibu_hamil.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="#" method="POST"> {{-- Ganti action dengan route store kamu nanti --}}
                @csrf
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Desa</label>
                        <input type="text" name="desa" class="form-control" placeholder="Nama Desa" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="2024" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Total Sasaran Tahunan</label>
                        <input type="number" name="sasaran_tahunan" class="form-control" placeholder="0" required>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3 text-success"><i class="fas fa-calendar-alt me-2"></i>Data Bulanan</h5>
                
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="200">Bulan</th>
                                <th>Sasaran</th>
                                <th>Capaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $bulans = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                          'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            @foreach($bulans as $bulan)
                            <tr>
                                <td class="fw-bold">{{ $bulan }}</td>
                                <td>
                                    <input type="number" name="sasaran_{{ strtolower($bulan) }}" class="form-control form-control-sm" value="0">
                                </td>
                                <td>
                                    <input type="number" name="capaian_{{ strtolower($bulan) }}" class="form-control form-control-sm" value="0">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success px-5">
                        <i class="fas fa-save me-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection