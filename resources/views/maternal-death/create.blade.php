@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Tambah Data Kematian Ibu</h3>
        <a href="{{ route('maternal-death.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('maternal-death.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control @error('kecamatan') is-invalid @enderror" placeholder="Masukkan nama kecamatan" required>
                        @error('kecamatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Puskesmas</label>
                        <input type="text" name="puskesmas" class="form-control @error('puskesmas') is-invalid @enderror" placeholder="Masukkan nama puskesmas" required>
                    </div>

                    <hr class="my-4">

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Jumlah Lahir Hidup</label>
                        <input type="number" name="lahir_hidup" class="form-control" value="0" min="0">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kematian Hamil</label>
                        <input type="number" name="kematian_hamil" id="hamil" class="form-control input-hitung" value="0" min="0">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kematian Bersalin</label>
                        <input type="number" name="kematian_bersalin" id="bersalin" class="form-control input-hitung" value="0" min="0">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kematian Nifas</label>
                        <input type="number" name="kematian_nifas" id="nifas" class="form-control input-hitung" value="0" min="0">
                    </div>

                    <div class="col-12 mt-3">
                        <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Estimasi Total Kematian:</span>
                            <h4 class="mb-0 fw-bold text-primary" id="total-display">0</h4>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="reset" class="btn btn-light px-4 me-2">Reset</button>
                    <button type="submit" class="btn btn-success px-5">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Script buat menghitung total otomatis di tampilan
    $('.input-hitung').on('input', function() {
        let hamil = parseInt($('#hamil').val()) || 0;
        let bersalin = parseInt($('#bersalin').val()) || 0;
        let nifas = parseInt($('#nifas').val()) || 0;
        
        let total = hamil + bersalin + nifas;
        $('#total-display').text(total);
    });
</script>
@endpush
@endsection