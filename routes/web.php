<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\DataMasterController;

// Pastikan semua Controller yang digunakan di-import
use App\Http\Controllers\TenagaBiomedikaController;
use App\Http\Controllers\TenagaKesmasGiziController;
use App\Http\Controllers\TenagaPerawatBidanController;
use App\Http\Controllers\TenagaMedisController;
use App\Http\Controllers\TenagaKefarmasianController;
use App\Http\Controllers\TenagaPenunjangController;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PuskesmasController;
use App\Http\Controllers\SaranaPelayananLainController;
use App\Http\Controllers\SaranaProduksiFarmasiController;
use App\Http\Controllers\SasaranIbuHamilController;
use App\Http\Controllers\IbuHamilBersalinController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VerifikasiDataController;
use App\Http\Controllers\MaternalDeathController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Utama
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Menu Controller (Jika digunakan)
Route::get('/menu', [MenuController::class, 'getMenu'])->name('menu.index');

// Data Master (Individual/Legacy Routes)
Route::get('/resume', [DataMasterController::class, 'resume'])->name('resume');
Route::get('/biomedika', [DataMasterController::class, 'biomedika'])->name('biomedika'); // Duplicate, better remove this if TenagaBiomedikaController is the main one

// --- 1. DATA MASTER (BERDASARKAN TENAGA) ---
Route::get('/biomedika', [TenagaBiomedikaController::class, 'index'])->name('biomedika.index');
Route::get('/biomedika/tambah', [TenagaBiomedikaController::class, 'create'])->name('biomedika.create');
Route::post('/biomedika/simpan', [TenagaBiomedikaController::class, 'store'])->name('biomedika.store');

Route::get('/kesmas-gizi', [TenagaKesmasGiziController::class, 'index'])->name('kesmas_gizi.index');
Route::get('/kesmas-gizi/tambah', [TenagaKesmasGiziController::class, 'create'])->name('kesmas_gizi.create');
Route::post('/kesmas-gizi/simpan', [TenagaKesmasGiziController::class, 'store'])->name('kesmas_gizi.store');

Route::get('/perawat-bidan', [TenagaPerawatBidanController::class, 'index'])->name('perawat_bidan.index');
Route::get('/perawat-bidan/tambah', [TenagaPerawatBidanController::class, 'create'])->name('perawat_bidan.create');
Route::post('/perawat-bidan/simpan', [TenagaPerawatBidanController::class, 'store'])->name('perawat_bidan.store');

Route::get('/tenaga-medis', [TenagaMedisController::class, 'index'])->name('tenaga_medis.index');
Route::get('/tenaga-medis/tambah', [TenagaMedisController::class, 'create'])->name('tenaga_medis.create');
Route::post('/tenaga-medis/simpan', [TenagaMedisController::class, 'store'])->name('tenaga_medis.store');

Route::get('/kefarmasian', [TenagaKefarmasianController::class, 'index'])->name('kefarmasian.index');
Route::get('/kefarmasian/tambah', [TenagaKefarmasianController::class, 'create'])->name('kefarmasian.create');
Route::post('/kefarmasian/simpan', [TenagaKefarmasianController::class, 'store'])->name('kefarmasian.store');

Route::get('/penunjang', [TenagaPenunjangController::class, 'index'])->name('penunjang.index');
Route::get('/penunjang/tambah', [TenagaPenunjangController::class, 'create'])->name('penunjang.create');
Route::post('/penunjang/simpan', [TenagaPenunjangController::class, 'store'])->name('penunjang.store');

// --- 2. FASILITAS ---
Route::prefix('rumah-sakit')->name('rs.')->group(function () {
    Route::get('/', [RumahSakitController::class, 'index'])->name('index'); 
    Route::get('/tambah', [RumahSakitController::class, 'create'])->name('create'); 
    Route::post('/simpan', [RumahSakitController::class, 'store'])->name('store'); 
});

Route::prefix('puskesmas')->name('puskesmas.')->group(function () {
    Route::get('/', [PuskesmasController::class, 'index'])->name('index'); 
    Route::get('/tambah', [PuskesmasController::class, 'create'])->name('create'); 
    Route::post('/simpan', [PuskesmasController::class, 'store'])->name('store'); 
});

Route::prefix('sarana-pelayanan-lainnya')->name('pelayanan_lain.')->group(function () {
    Route::get('/', [SaranaPelayananLainController::class, 'index'])->name('index'); 
});

Route::prefix('sarana-produksi-farmasi')->name('produksi_farmasi.')->group(function () {
    Route::get('/', [SaranaProduksiFarmasiController::class, 'index'])->name('index'); 
});

// --- 3. SASARAN ---
Route::prefix('sasaran')->name('sasaran.')->group(function () {
    Route::prefix('ibu-hamil')->name('ibu_hamil.')->group(function () {
        Route::get('/', [SasaranIbuHamilController::class, 'index'])->name('index'); 
    });
});
Route::get('/sasaran/ibu-hamil/create', [App\Http\Controllers\SasaranIbuHamilController::class, 'create'])->name('sasaran.ibu_hamil.create');
// --- 4. INPUT DATA ---
Route::prefix('input-data')->name('input_data.')->group(function () {
    Route::prefix('ibu-hamil-bersalin')->name('ibu_hamil_bersalin.')->group(function () {
        Route::get('/', [IbuHamilBersalinController::class, 'index'])->name('index'); 
        Route::get('/create', [IbuHamilBersalinController::class, 'create'])->name('create'); 
        Route::post('/', [IbuHamilBersalinController::class, 'store'])->name('store'); 
    });
});

// --- 5. VERIFIKASI DATA (SINGLE LINK) ---
// Menggunakan VerifikasiDataController
Route::get('/verifikasi-data', [VerifikasiDataController::class, 'index'])->name('verifikasi-data.index');

// --- 6. USER PROFIL/MANAJEMEN (MEMPERBAIKI ERROR 'user.index') ---
// Menggunakan prefix 'user' dan memberi nama 'user.index'
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index'); // user.index
    Route::get('/create', [UserController::class, 'create'])->name('create'); // user.create
    Route::post('/store', [UserController::class, 'store'])->name('store'); // user.store
});
// --- 5. VERIFIKASI DATA (SINGLE LINK) ---
Route::get('/verifikasi-data', [VerifikasiDataController::class, 'index'])->name('verifikasi-data.index');

// --- 6. USER PROFIL/MANAJEMEN ---
Route::prefix('user')->name('user.')->group(function () {
    // URL: /user | Nama: user.index
    Route::get('/', [UserController::class, 'index'])->name('index'); 
    
    // URL: /user/create | Nama: user.create
    Route::get('/create', [UserController::class, 'create'])->name('create'); 
    
    // URL: /user/store | Nama: user.store
    Route::post('/store', [UserController::class, 'store'])->name('store'); 
});
use App\Http\Controllers\KelahiranController;

Route::prefix('input-data/kelahiran')->name('kelahiran.')->group(function () {
    // Menampilkan daftar data
    Route::get('/', [KelahiranController::class, 'index'])->name('index');
    
    // [BARU] Menampilkan form penambahan data
    Route::get('/create', [KelahiranController::class, 'create'])->name('create');
    
    // [BARU] Menyimpan data yang di-submit
    Route::post('/', [KelahiranController::class, 'store'])->name('store');
});

use App\Http\Controllers\NeonatalController;

Route::prefix('input-data/neonatal')->name('neonatal.')->group(function () {
    Route::get('/', [NeonatalController::class, 'index'])->name('index');
    
    // [BARU] Menampilkan form penambahan data
    Route::get('/create', [NeonatalController::class, 'create'])->name('create');
    
    // [BARU] Menyimpan data yang di-submit
    Route::post('/', [NeonatalController::class, 'store'])->name('store');
    
    // Route untuk interaksi Checkbox
    Route::post('/{neonatal}/toggle-lock-data', [NeonatalController::class, 'toggleLockData'])->name('toggle.lock_data');
    Route::post('/{neonatal}/toggle-lock-upload', [NeonatalController::class, 'toggleLockUpload'])->name('toggle.lock_upload');
});

use App\Http\Controllers\KesehatanBalitaController;

// ... (routes sebelumnya) ...

Route::prefix('input-data/kesehatan-balita')->name('kesehatan_balita.')->group(function () {
    Route::get('/', [KesehatanBalitaController::class, 'index'])->name('index');
    Route::get('/create', [KesehatanBalitaController::class, 'create'])->name('create');
    Route::post('/', [KesehatanBalitaController::class, 'store'])->name('store');
    
    // Routes untuk Checkbox Toggle
    Route::post('/{kesehatanBalita}/toggle-lock-data', [KesehatanBalitaController::class, 'toggleLockData'])->name('toggle.lock_data');
    Route::post('/{kesehatanBalita}/toggle-lock-upload', [KesehatanBalitaController::class, 'toggleLockUpload'])->name('toggle.lock_upload');
});
use App\Http\Controllers\PelayananProduktifController;

Route::get('/pelayanan-produktif', [PelayananProduktifController::class, 'index'])->name('pelayanan-produktif.index');
// Route untuk menampilkan form tambah data
Route::get('/pelayanan-produktif/create', [PelayananProduktifController::class, 'create'])->name('pelayanan-produktif.create');

// Route untuk menyimpan data baru
Route::post('/pelayanan-produktif', [PelayananProduktifController::class, 'store'])->name('pelayanan-produktif.store');

use App\Http\Controllers\PelayananLansiaController;

// Route untuk Pelayanan Lansia
Route::get('/pelayanan-lansia', [PelayananLansiaController::class, 'index'])->name('pelayanan-lansia.index');

// Route untuk update status lock (sama seperti sebelumnya)
Route::post('/pelayanan-lansia/{id}/update-lock', [PelayananLansiaController::class, 'updateLockStatus'])->name('pelayanan-lansia.update-lock');
Route::get('/pelayanan-lansia/create', [PelayananLansiaController::class, 'create'])->name('pelayanan-lansia.create');
Route::post('/pelayanan-lansia', [PelayananLansiaController::class, 'store'])->name('pelayanan-lansia.store');

use App\Http\Controllers\PesertaDidikController;

// Route untuk Peserta Didik
Route::get('/peserta-didik', [PesertaDidikController::class, 'index'])->name('peserta-didik.index');

// Route untuk update status lock (sama seperti sebelumnya)
Route::post('/peserta-didik/{id}/update-lock', [PesertaDidikController::class, 'updateLockStatus'])->name('peserta-didik.update-lock');
Route::get('/peserta-didik/create', [PesertaDidikController::class, 'create'])->name('peserta-didik.create');
Route::post('/peserta-didik', [PesertaDidikController::class, 'store'])->name('peserta-didik.store');

Route::get('/tuberkulosis', [App\Http\Controllers\TuberkulosisController::class, 'index'])->name('tuberkulosis.index');
Route::get('/tuberkulosis', [App\Http\Controllers\TuberkulosisController::class, 'index'])->name('tuberkulosis.index');

use App\Http\Controllers\HipertensiController;

Route::get('/hipertensi', [HipertensiController::class, 'index'])->name('hipertensi.index');
Route::get('/hipertensi/create', [HipertensiController::class, 'create'])->name('hipertensi.create');
Route::post('/hipertensi/store', [HipertensiController::class, 'store'])->name('hipertensi.store');

Route::get('/diabetes', [App\Http\Controllers\DiabetesController::class, 'index'])->name('diabetes.index');
Route::get('/diabetes/create', [App\Http\Controllers\DiabetesController::class, 'create'])->name('diabetes.create');
Route::post('/diabetes/store', [App\Http\Controllers\DiabetesController::class, 'store'])->name('diabetes.store');

use App\Http\Controllers\PosyanduController;
  // Langsung saja tanpa middleware auth
Route::get('/posyandu', [PosyanduController::class, 'index'])->name('posyandu.index');
Route::get('/posyandu/create', [PosyanduController::class, 'create'])->name('posyandu.create');
Route::post('/posyandu/store', [PosyanduController::class, 'store'])->name('posyandu.store');
Route::post('/posyandu/upload', [PosyanduController::class, 'upload'])->name('posyandu.upload');

use App\Http\Controllers\PengelolaProgramController;

Route::get('/pengelola-program', [PengelolaProgramController::class, 'index'])->name('pengelola_program.index');
Route::post('/pengelola-program', [PengelolaProgramController::class, 'store'])->name('pengelola_program.store');
Route::delete('/pengelola-program/{id}', [PengelolaProgramController::class, 'destroy'])->name('pengelola_program.destroy');
Route::get('/pengelola-program/create', [PengelolaProgramController::class, 'create'])->name('pengelola_program.create');

use App\Http\Controllers\ImportDataController;

Route::get('/import-data', [ImportDataController::class, 'index'])->name('import_data.index');
Route::post('/import-data/preview', [ImportDataController::class, 'preview'])->name('import_data.preview');
Route::post('/import-data/confirm', [ImportDataController::class, 'confirm'])->name('import_data.confirm');

use App\Http\Controllers\UnitKerjaController;

Route::get('/unit-kerja', [UnitKerjaController::class, 'index'])->name('unit_kerja.index');
Route::put('/unit-kerja/{id}', [UnitKerjaController::class, 'update'])->name('unit_kerja.update');
Route::delete('/unit-kerja/{id}', [UnitKerjaController::class, 'destroy'])->name('unit_kerja.destroy');
Route::get('/unit-kerja/create', [UnitKerjaController::class, 'create'])->name('unit_kerja.create');
Route::post('/unit-kerja', [UnitKerjaController::class, 'store'])->name('unit_kerja.store');

use App\Http\Controllers\DetailWilayahController; // Pastikan ini ada di paling atas web.php

// Penulisan route yang benar:
Route::get('/detail-wilayah', [DetailWilayahController::class, 'index'])->name('detail_wilayah.index');
Route::get('/detail-wilayah/create', [DetailWilayahController::class, 'create'])->name('detail_wilayah.create');
Route::post('/detail-wilayah', [DetailWilayahController::class, 'store'])->name('detail_wilayah.store');

Route::get('/jumlah-kematian-ibu', [MaternalDeathController::class, 'index'])->name('maternal-death.index');
Route::get('/jumlah-kematian-ibu/create', [MaternalDeathController::class, 'create'])->name('maternal-death.create');
Route::post('/jumlah-kematian-ibu', [MaternalDeathController::class, 'store'])->name('maternal-death.store');

use App\Http\Controllers\KunjunganController;

Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
Route::get('/kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create'); // Route baru
Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
Route::post('/kunjungan/upload', [KunjunganController::class, 'upload'])->name('kunjungan.upload');
Route::post('/kunjungan/update-lock/{id}', [KunjunganController::class, 'updateLock']);

use App\Http\Controllers\OdgjBeratController;

Route::get('/odgj-berat', [OdgjBeratController::class, 'index'])->name('odgj-berat.index');
Route::get('/odgj-berat/create', [OdgjBeratController::class, 'create'])->name('odgj-berat.create');
Route::post('/odgj-berat', [OdgjBeratController::class, 'store'])->name('odgj-berat.store');
Route::post('/odgj-berat/upload', [OdgjBeratController::class, 'upload'])->name('odgj-berat.upload');
Route::post('/odgj-berat/update-lock/{id}', [OdgjBeratController::class, 'updateLock']);

use App\Http\Controllers\ObatEsensialController;
Route::get('/obat-esensial', [ObatEsensialController::class, 'index'])->name('obat-esensial.index');
Route::post('/obat-esensial/update-checkbox', [ObatEsensialController::class, 'updateCheckbox'])->name('obat-esensial.update-checkbox');

use App\Http\Controllers\KelompokUmurController;

Route::get('/kelompok-umur', [KelompokUmurController::class, 'index'])->name('kelompok-umur.index');
Route::get('/kelompok-umur/create', [KelompokUmurController::class, 'create'])->name('kelompok-umur.create');
Route::post('/kelompok-umur', [KelompokUmurController::class, 'store'])->name('kelompok-umur.store');

use App\Http\Controllers\FasilitasKesehatanController;

Route::get('/fasilitas-kesehatan', [FasilitasKesehatanController::class, 'index'])->name('fasilitas-kesehatan.index');
Route::get('/fasilitas-kesehatan/create', [FasilitasKesehatanController::class, 'create'])->name('fasilitas-kesehatan.create');
Route::post('/fasilitas-kesehatan', [FasilitasKesehatanController::class, 'store'])->name('fasilitas-kesehatan.store');

use App\Http\Controllers\GawatDaruratController;

Route::resource('gawat-darurat', GawatDaruratController::class);
