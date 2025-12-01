<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\InfoSekolahController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\EkstrakulikulerController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanAbsensiController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\LaporanKinerjaController;
use App\Http\Controllers\PengaturanController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// PSB Online - public
Route::get('/pendaftaran', [PendaftarController::class, 'form'])->name('pendaftar.form');
Route::post('/pendaftaran', [PendaftarController::class, 'register'])->name('pendaftar.register');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        // Data Master
        Route::resource('users', UserManagementController::class);
        Route::get('/info-sekolah', [InfoSekolahController::class, 'index'])->name('info-sekolah.index');
        Route::put('/info-sekolah', [InfoSekolahController::class, 'update'])->name('info-sekolah.update');
        Route::resource('guru', GuruController::class);
        Route::resource('jurusan', JurusanController::class);
        Route::resource('kelas', KelasController::class);
        
        // Data Akademik
        Route::resource('mata-pelajaran', MataPelajaranController::class);
        Route::resource('prestasi', PrestasiController::class);
        
        // Laporan
        Route::get('/laporan/absensi', [LaporanAbsensiController::class, 'index'])->name('laporan.absensi');
        Route::resource('dokumen', DokumenController::class);
        Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
        Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
        Route::get('/rapor/{siswa}', [RaporController::class, 'show'])->name('rapor.show');
        Route::get('/rapor/{siswa}/download-pdf', [RaporController::class, 'downloadPdf'])->name('rapor.download-pdf');
        Route::get('/laporan/kinerja', [LaporanKinerjaController::class, 'index'])->name('laporan.kinerja');
        Route::resource('keuangan', KeuanganController::class);
        Route::get('/keuangan/laporan', [KeuanganController::class, 'laporan'])->name('keuangan.laporan');
        
        // Pengaturan
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan/tahun-ajaran', [PengaturanController::class, 'storeTahunAjaran'])->name('pengaturan.tahun-ajaran.store');
        Route::post('/pengaturan/tahun-ajaran/{tahunAjaran}/set-active', [PengaturanController::class, 'setActiveTahunAjaran'])->name('pengaturan.tahun-ajaran.set-active');
        
        // PSB Management
        Route::get('/pendaftar', [PendaftarController::class, 'index'])->name('pendaftar.index');
        Route::post('/pendaftar/{pendaftar}/approve', [PendaftarController::class, 'approve'])->name('pendaftar.approve');
        Route::post('/pendaftar/{pendaftar}/reject', [PendaftarController::class, 'reject'])->name('pendaftar.reject');
    });

    // Admin & Guru routes
    Route::middleware(['role:admin,guru'])->group(function () {
        Route::resource('siswa', SiswaController::class);
        
        // Jadwal
        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
        Route::get('/jadwal/kelas/{kelas}', [JadwalController::class, 'show'])->name('jadwal.show');
        Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
        Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
        
        // Absensi
        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
        Route::get('/absensi/input', [AbsensiController::class, 'input'])->name('absensi.input');
        Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
        
        // Nilai
        Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
        Route::get('/nilai/create', [NilaiController::class, 'create'])->name('nilai.create');
        Route::get('/nilai/input', [NilaiController::class, 'input'])->name('nilai.input');
        Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
        
        // Jurnal Pembelajaran
        Route::resource('jurnal', JurnalController::class);
        
        // Quiz Management (Guru)
        Route::get('/quiz/create', [QuizController::class, 'create'])->name('quiz.create');
        Route::post('/quiz', [QuizController::class, 'store'])->name('quiz.store');
        Route::get('/quiz/{quiz}/add-question', [QuizController::class, 'addQuestion'])->name('quiz.add-question');
        Route::post('/quiz/{quiz}/add-question', [QuizController::class, 'storeQuestion'])->name('quiz.store-question');
    });

    // Ekstrakurikuler - accessible by admin, guru, siswa
    Route::middleware(['role:admin,guru,siswa'])->group(function () {
        Route::resource('ekstrakurikuler', EkstrakulikulerController::class);
        Route::post('/ekstrakurikuler/{ekstrakurikuler}/daftar', [EkstrakulikulerController::class, 'daftar'])->name('ekstrakurikuler.daftar');
        
        // Forum Diskusi
        Route::resource('forum', ForumController::class);
        Route::post('/forum/{forum}/post', [ForumController::class, 'storePost'])->name('forum.post');
        
        // Quiz (Siswa view & attempt)
        Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
        Route::get('/quiz/{quiz}/attempt', [QuizController::class, 'attempt'])->name('quiz.attempt');
        Route::post('/quiz/{attempt}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
        Route::get('/quiz/{attempt}/results', [QuizController::class, 'results'])->name('quiz.results');
    });

    // Rapor - accessible by siswa, ortu, guru, admin
    Route::get('/nilai/rapor/{siswa}', [NilaiController::class, 'rapor'])->name('nilai.rapor');
});

require __DIR__.'/auth.php';


