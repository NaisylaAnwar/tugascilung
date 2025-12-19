@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Tambah Data Kunjungan</h3>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('kunjungan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" required placeholder="Contoh: Sangatta Selatan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Puskesmas</label>
                        <input type="text" name="puskesmas" class="form-control" required placeholder="Contoh: Sangatta Selatan">
                    </div>

                    <div class="col-12"><hr></div>

                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h6 class="fw-bold text-primary mb-3">Rawat Jalan</h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="small text-muted">Laki-laki</label>
                                        <input type="number" name="rj_laki" id="rj_laki" class="form-control hitung" value="0" min="0">
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="small text-muted">Perempuan</label>
                                        <input type="number" name="rj_perempuan" id="rj_perempuan" class="form-control hitung" value="0" min="0">
                                    </div>
                                    <div class="col-12">
                                        <div class="alert alert-primary py-1 px-2 mb-0 text-center small">
                                            Total Rawat Jalan: <strong id="show_rj_total">0</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h6 class="fw-bold text-success mb-3">Rawat Inap</h6>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <label class="small text-muted">Laki-laki</label>
                                        <input type="number" name="ri_laki" id="ri_laki" class="form-control hitung" value="0" min="0">
                                    </div>
                                    <div class="col-6 mb-2">
                                        <label class="small text-muted">Perempuan</label>
                                        <input type="number" name="ri_perempuan" id="ri_perempuan" class="form-control hitung" value="0" min="0">
                                    </div>
                                    <div class="col-12">
                                        <div class="alert alert-success py-1 px-2 mb-0 text-center small">
                                            Total Rawat Inap: <strong id="show_ri_total">0</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <div class="p-3 bg-dark text-white rounded text-center">
                            <h5 class="mb-0">Total Keseluruhan (L+P): <span id="show_grand_total" class="fw-bold text-warning">0</span></h5>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-primary px-5">Simpan Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.hitung').on('input', function() {
            // Ambil nilai input
            let rj_l = parseInt($('#rj_laki').val()) || 0;
            let rj_p = parseInt($('#rj_perempuan').val()) || 0;
            let ri_l = parseInt($('#ri_laki').val()) || 0;
            let ri_p = parseInt($('#ri_perempuan').val()) || 0;

            // Hitung sub-total
            let total_rj = rj_l + rj_p;
            let total_ri = ri_l + ri_p;
            let grand_total = total_rj + total_ri;

            // Tampilkan ke layar
            $('#show_rj_total').text(total_rj);
            $('#show_ri_total').text(total_ri);
            $('#show_grand_total').text(grand_total);
        });
    });
</script>
@endpush
@endsection