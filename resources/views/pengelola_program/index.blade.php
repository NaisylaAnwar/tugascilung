@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Unit Kerja</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Data Master</li>
                <li class="breadcrumb-item active">Unit Kerja</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-end mb-4">
                {{-- Tombol Ungu + Tambah --}}
<a href="{{ route('pengelola_program.create') }}" class="btn btn-primary px-4 py-2" style="background-color: #5E50F1; border: none;">
    + Tambah
</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="bg-light text-center">
                        <tr>
                            <th width="15%">Nip</th>
                            <th width="20%">Nama</th>
                            <th width="40%">Program</th>
                            <th width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td class="ps-3">{{ $item->nip }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->program }}</td>
                            <td class="text-center">
                                {{-- Tombol Edit Kuning --}}
                                <button class="btn btn-warning btn-sm text-white me-1" style="background-color: #FFC107; border: none;">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                {{-- Tombol Hapus Merah --}}
                                <form action="{{ route('pengelola_program.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" style="background-color: #FF4747; border: none;" onclick="return confirm('Yakin mau hapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data unit kerja.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengelola Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pengelola_program.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Program</label>
                        <select name="program" class="form-control" required>
                            <option value="Ibu Hamil Dan Bersalin">Ibu Hamil Dan Bersalin</option>
                            <option value="Kelahiran">Kelahiran</option>
                            <option value="Diabetes">Diabetes</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
