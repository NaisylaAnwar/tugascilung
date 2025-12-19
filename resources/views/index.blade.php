@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <h1 class="mb-4">Selamat Datang di Dashboard DINKES</h1>
    <p class="lead">
        Sistem Informasi Data Tenaga Kesehatan dan Fasilitas Kesehatan
    </p>

    <hr>
    
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Unit Kerja</h5>
                            <p class="card-text fs-3">50</p> 
                        </div>
                        <i class="fas fa-building fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Tenaga Medis</h5>
                            <p class="card-text fs-3">158</p> 
                        </div>
                        <i class="fas fa-user-md fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Data Input Hari Ini</h5>
                            <p class="card-text fs-3">12</p> 
                        </div>
                        <i class="fas fa-chart-line fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Informasi Cepat</div>
        <div class="card-body">
            <p>Gunakan menu di samping kiri untuk mengakses Data Master, Fasilitas, Sasaran, dan Form Input Data.</p>
        </div>
    </div>

</div>
@endsection