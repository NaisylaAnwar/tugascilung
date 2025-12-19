<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Tambahkan CSRF Token untuk AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <title>Dashboard | {{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        :root {
            --sidebar-color: #39C85C; /* Hijau cerah */
            --link-color: white;
            --link-hover-color: #f0f0f0;
            --active-bg: #29A548; /* Hijau lebih gelap untuk active */
        }

        .sidebar {
            width: 250px;
            background-color: var(--sidebar-color);
            position: fixed;
            height: 100vh;
            padding-top: 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar a, .sidebar .menu-label, .sidebar .collapse-toggle {
            color: var(--link-color);
            padding: 10px 15px;
            text-decoration: none;
            display: block;
            font-size: 1rem;
            transition: background-color 0.3s;
        }
        
        .sidebar a:hover, .sidebar .collapse-toggle:hover {
            background-color: var(--active-bg);
            color: var(--link-hover-color);
            cursor: pointer;
        }

        .sidebar .active {
            background-color: var(--active-bg);
            font-weight: bold;
        }
        
        .sidebar .menu-label {
            padding-bottom: 5px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            padding-left: 15px;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }
        
        /* Gaya untuk dropdown */
        .sidebar .collapse-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sidebar .collapse-item {
            padding-left: 45px;
            font-size: 0.95rem;
        }
        
        .nav-item .collapse-toggle {
            padding-left: 15px;
        }
    </style>
</head>
<body>

    <div id="wrapper">
        
        {{-- SIDEBAR MENU --}}
        <nav class="sidebar">
            <div class="menu-label mb-2">MENU</div>
            
            @php
                // Logika Active Data Master (Termasuk Fasilitas Kesehatan & Kelompok Umur)
                $isDataMasterActive = request()->is([
                    'biomedika*', 'kesmas-gizi*', 'perawat-bidan*', 'tenaga-medis*', 
                    'kefarmasian*', 'penunjang*', 'pengelola-program*', 'import-data*', 
                    'unit-kerja*', 'detail-wilayah*', 'obat-esensial*', 'kelompok-umur*',
                    'fasilitas-kesehatan*', 'gawat-darurat*',
                ]);
                
                // Logika Active Fasilitas (Kategori Lain)
                $isFasilitasActive = request()->is(['rumah-sakit*', 'puskesmas*', 'sarana-pelayanan-lainnya*', 'sarana-produksi-farmasi*']);
                
                // Logika Active Sasaran
                $isSasaranActive = request()->is(['sasaran/ibu-hamil*']);
                
                // Logika Active Input Data
                $isInputDataActive = request()->is([
                    'input-data/ibu-hamil-bersalin*', 
                    'input-data/kelahiran*', 
                    'input-data/neonatal*', 
                    'input-data/kesehatan-balita*', 
                    'peserta-didik*',
                    'pelayanan-produktif*',
                    'pelayanan-lansia*',
                    'tuberkulosis*',
                    'hipertensi*',
                    'diabetes*',
                    'jumlah-kematian-ibu*',
                    'kunjungan*',
                    'odgj-berat*'
                ]);
            @endphp
            
            {{-- 1. BERANDA --}}
            <a href="{{ route('beranda') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="fas fa-home me-3"></i> Beranda
            </a>

            {{-- 2. DATA MASTER --}}
            <div class="nav-item">
                <a class="collapse-toggle {{ $isDataMasterActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#dataMasterMenu" role="button" aria-expanded="{{ $isDataMasterActive ? 'true' : 'false' }}">
                    <div><i class="fas fa-database me-3"></i> Data Master</div>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="collapse {{ $isDataMasterActive ? 'show' : '' }}" id="dataMasterMenu">
                    <a href="{{ route('biomedika.index') }}" class="collapse-item {{ request()->is('biomedika*') ? 'active' : '' }}">Jumlah Tenaga Biomedika, Keterapian Fisik, dan KeteknisanMedik</a>
                    <a href="{{ route('kesmas_gizi.index') }}" class="collapse-item {{ request()->is('kesmas-gizi*') ? 'active' : '' }}">Tenaga Kesehatan Masyarakat Lingkungan dan Gizi</a>
                    <a href="{{ route('perawat_bidan.index') }}" class="collapse-item {{ request()->is('perawat-bidan*') ? 'active' : '' }}"> Keperawatan dan Kebidanan</a>
                    <a href="{{ route('tenaga_medis.index') }}" class="collapse-item {{ request()->is('tenaga-medis*') ? 'active' : '' }}">Jumlah Tenaga Medis di Fasilitas Kesehatan</a>
                    <a href="{{ route('kefarmasian.index') }}" class="collapse-item {{ request()->is('kefarmasian*') ? 'active' : '' }}">Jumlah Tenaga Kefarmasian</a>
                    <a href="{{ route('penunjang.index') }}" class="collapse-item {{ request()->is('penunjang*') ? 'active' : '' }}">Jumlah Tenaga Penunjang dan Pendukung</a>
                    <a href="{{ route('pengelola_program.index') }}" class="collapse-item {{ request()->is('pengelola-program*') ? 'active' : '' }}">Pengelola Program</a>
                    <a href="{{ route('unit_kerja.index') }}" class="collapse-item {{ request()->is('unit-kerja*') ? 'active' : '' }}">Unit Kerja</a>
                    <a href="{{ route('detail_wilayah.index') }}" class="collapse-item {{ request()->is('detail-wilayah*') ? 'active' : '' }}">Detail Wilayah</a>
                    <a href="{{ route('kelompok-umur.index') }}" class="collapse-item {{ request()->is('kelompok-umur*') ? 'active' : '' }}">Kelompok Umur</a>
                    {{-- Menu Baru Pesanan Kamu --}}
                    <a href="{{ route('fasilitas-kesehatan.index') }}" class="collapse-item {{ request()->is('fasilitas-kesehatan*') ? 'active' : '' }}">Fasilitas Kesehatan</a>
                    <a href="{{ route('obat-esensial.index') }}" class="collapse-item {{ request()->is('obat-esensial*') ? 'active' : '' }}">Obat Esensial</a>
                    <a href="{{ route('import_data.index') }}" class="collapse-item {{ request()->is('import-data*') ? 'active' : '' }}">Import Data</a>
                    <a href="{{ route('gawat-darurat.index') }}" class="collapse-item {{ request()->is('gawat-darurat*') ? 'active' : '' }}">RS Gawat Darurat</a>
                </div>
            </div>
            
            {{-- 3. FASILITAS --}}
            <div class="nav-item">
                <a class="collapse-toggle {{ $isFasilitasActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#fasilitasMenu" role="button" aria-expanded="{{ $isFasilitasActive ? 'true' : 'false' }}">
                    <div><i class="fas fa-hospital me-3"></i> Fasilitas</div>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="collapse {{ $isFasilitasActive ? 'show' : '' }}" id="fasilitasMenu">
                    <a href="{{ route('rs.index') }}" class="collapse-item {{ request()->is('rumah-sakit*') ? 'active' : '' }}">Rumah Sakit</a>
                    <a href="{{ route('puskesmas.index') }}" class="collapse-item {{ request()->is('puskesmas*') ? 'active' : '' }}">Puskesmas</a>
                    <a href="{{ route('pelayanan_lain.index') }}" class="collapse-item {{ request()->is('sarana-pelayanan-lainnya*') ? 'active' : '' }}">Pelayanan Lain</a>
                    <a href="{{ route('produksi_farmasi.index') }}" class="collapse-item {{ request()->is('sarana-produksi-farmasi*') ? 'active' : '' }}">Produksi Farmasi</a>
                </div>
            </div>
            
            {{-- 4. SASARAN --}}
            <div class="nav-item">
                <a class="collapse-toggle {{ $isSasaranActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#sasaranMenu" role="button" aria-expanded="{{ $isSasaranActive ? 'true' : 'false' }}">
                    <div><i class="fas fa-bullseye me-3"></i> Sasaran</div>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="collapse {{ $isSasaranActive ? 'show' : '' }}" id="sasaranMenu">
                    <a href="{{ route('sasaran.ibu_hamil.index') }}" class="collapse-item {{ request()->is('sasaran/ibu-hamil*') ? 'active' : '' }}">Ibu Hamil</a>
                </div>
            </div>
            
            {{-- 5. INPUT DATA --}}
            <div class="nav-item">
                <a class="collapse-toggle {{ $isInputDataActive ? 'active' : '' }}" data-bs-toggle="collapse" href="#inputDataMenu" role="button" aria-expanded="{{ $isInputDataActive ? 'true' : 'false' }}">
                    <div><i class="fas fa-edit me-3"></i> Input Data</div>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="collapse {{ $isInputDataActive ? 'show' : '' }}" id="inputDataMenu">
                    <a href="{{ route('input_data.ibu_hamil_bersalin.index') }}" class="collapse-item {{ request()->is('input-data/ibu-hamil-bersalin*') ? 'active' : '' }}">Ibu Hamil & Bersalin</a> 
                    <a href="{{ route('kelahiran.index') }}" class="collapse-item {{ request()->is('input-data/kelahiran*') ? 'active' : '' }}">Kelahiran</a>
                    <a href="{{ route('neonatal.index') }}" class="collapse-item {{ request()->is('input-data/neonatal*') ? 'active' : '' }}">Neonatal</a>
                    <a href="{{ route('kesehatan_balita.index') }}" class="collapse-item {{ request()->is('input-data/kesehatan-balita*') ? 'active' : '' }}">Kesehatan Balita</a>
                    <a href="{{ route('peserta-didik.index') }}" class="collapse-item {{ request()->is('peserta-didik*') ? 'active' : '' }}">Peserta Didik</a>
                    <a href="{{ route('pelayanan-produktif.index') }}" class="collapse-item {{ request()->is('pelayanan-produktif*') ? 'active' : '' }}">Pelayanan Produktif</a>
                    <a href="{{ route('pelayanan-lansia.index') }}" class="collapse-item {{ request()->is('pelayanan-lansia*') ? 'active' : '' }}">Pelayanan Lansia</a>
                    
                    <a href="{{ route('maternal-death.index') }}" class="collapse-item {{ request()->is('jumlah-kematian-ibu*') ? 'active' : '' }}">Jumlah Kematian Ibu</a>
                    <a href="{{ route('kunjungan.index') }}" class="collapse-item {{ request()->is('kunjungan*') ? 'active' : '' }}">Kunjungan</a>
                    <a href="{{ route('odgj-berat.index') }}" class="collapse-item {{ request()->is('odgj-berat*') ? 'active' : '' }}">Gangguan Jiwa (ODGJ)</a>

                    <a href="{{ route('tuberkulosis.index') }}" class="collapse-item {{ request()->is('tuberkulosis*') ? 'active' : '' }}">Tuberculosis</a>
                    <a href="{{ route('hipertensi.index') }}" class="collapse-item {{ request()->is('hipertensi*') ? 'active' : '' }}">Hipertensi</a>
                    <a href="{{ route('diabetes.index') }}" class="collapse-item {{ request()->is('diabetes*') ? 'active' : '' }}">Diabetes</a>
                </div>
            </div>

            {{-- 6. VERIFIKASI DATA --}}
            <a href="{{ route('verifikasi-data.index') }}" class="mt-2 {{ request()->is('verifikasi-data*') ? 'active' : '' }}">
                <i class="fas fa-check-circle me-3"></i> Verifikasi Data
            </a>
            
            {{-- 7. USER PROFIL --}}
            <a href="{{ route('user.index') }}" class="{{ request()->is('user*') ? 'active' : '' }}">
                <i class="fas fa-user-circle me-3"></i> User Profil
            </a>
        </nav>

        {{-- MAIN CONTENT --}}
        <div class="content">
            <header class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <button class="btn btn-outline-secondary me-3 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                    <i class="fas fa-bars"></i>
                </button>
                <h3 class="m-0">2023</h3> 
                <div>
                    <span class="me-3">dalevadmin</span>
                    <i class="fas fa-user-circle fa-lg"></i>
                </div>
            </header>
            
            @yield('content')
            
            <footer class="mt-5 pt-3 border-top text-muted text-center">
                2025 © Green Nusa.
            </footer>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>