@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Unit Kerja</h4>
        <div class="small text-muted">
            Data Master &nbsp;>&nbsp; Unit Kerja
        </div>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-end mb-4">
                {{-- Tombol Tambah --}}
                <a href="{{ route('unit_kerja.create') }}" class="btn btn-primary px-4 py-2" style="background-color: #5E50F1; border: none;">
                    + Tambah
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light text-center border-top">
                        <tr>
                            <th class="py-3">Unit Kerja</th>
                            <th class="py-3">Kecamatan</th>
                            <th class="py-3" width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr class="border-bottom">
                            <td class="ps-4 text-muted">{{ $item->unit_kerja }}</td>
                            <td class="text-muted">{{ $item->kecamatan }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    {{-- Tombol Edit Kuning --}}
                                    <button class="btn btn-warning btn-sm text-white border-0" 
                                            style="background-color: #FFB300;" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEdit{{ $item->id }}">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>

                                    {{-- Tombol Hapus Merah --}}
                                    <form action="{{ route('unit_kerja.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm border-0" 
                                                style="background-color: #FF4747;" 
                                                onclick="return confirm('Yakin ingin menghapus unit kerja {{ $item->unit_kerja }}?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Unit Kerja</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('unit_kerja.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Unit Kerja (Puskesmas)</label>
                                                <input type="text" name="unit_kerja" class="form-control" value="{{ $item->unit_kerja }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Kecamatan</label>
                                                <input type="text" name="kecamatan" class="form-control" value="{{ $item->kecamatan }}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary" style="background-color: #5E50F1; border: none;">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection