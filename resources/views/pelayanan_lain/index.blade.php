@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item">Fasilitas</li> 
        <li class="breadcrumb-item active" aria-current="page">Sarana Pelayanan yang lainnya</li>
      </ol>
    </nav>
    
    <h2>Sarana Pelayanan yang lainnya</h2>

    <div class="card mt-3">
        <div class="card-body">
            <!-- <p class="text-center text-muted">Halaman ini akan diisi dengan data Sarana Pelayanan yang lainnya.</p> -->
        </div>
    </div>
</div>
@endsection