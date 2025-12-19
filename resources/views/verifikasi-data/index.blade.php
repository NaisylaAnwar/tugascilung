@extends('layouts.app')

@section('content')
    {{-- CONTENT --}}
    <div class="flex-grow-1">

        {{-- TOPBAR --}}
        <nav class="navbar bg-white shadow-sm px-4">
            <div class="d-flex align-items-center gap-3">
                <i class="fa fa-bars fs-5"></i>
                <input type="text" class="form-control" value="2023" style="width: 120px;">
            </div>

            <div class="d-flex align-items-center gap-2">
                <img src="https://via.placeholder.com/35" class="rounded-circle">
                <span class="fw-semibold">dalevadmin</span>
            </div>
        </nav>

        {{-- PAGE CONTENT --}}
        <div class="content">

            {{-- BREADCRUMB --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">Verifikasi Data</h5>
                <small class="text-muted">
                    Input Data &nbsp;›&nbsp; Verifikasi Data
                </small>
            </div>

            {{-- EMPTY CARD --}}
            <div class="card card-empty shadow-sm">
                <div class="card-body">
                    {{-- Kosong sesuai permintaan --}}
                </div>
            </div>

        </div>

        {{-- FOOTER --}}
        <footer class="text-center py-3 text-muted">
            2025 © Green Nusa.
        </footer>

    </div>

</div>
@endsection