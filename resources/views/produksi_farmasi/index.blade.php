@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li> 
        <li class="breadcrumb-item">Fasilitas</li> 
        <li class="breadcrumb-item active" aria-current="page">Sarana Produksi dan distribusi kefarmasian</li>
      </ol>
    </nav>
    
    <h2>Sarana Produksi dan distribusi kefarmasian</h2>

    <div class="card mt-3">
        <div class="card-body">
            <!-- <p class="text-center text-muted">Halaman ini akan diisi dengan data Sarana Produksi dan distribusi kefarmasian.</p> -->
        </div>
    </div>
</div>
@endsection