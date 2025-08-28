<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PemeriksaanController;

// Landing page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Home route (redirects to dashboard for authenticated users)
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');

// Test route for storage (remove in production)
Route::get('/test-storage', function () {
    $users = \App\Models\User::whereNotNull('photo')->get(['name', 'photo']);
    $storagePath = storage_path('app/public/photos');
    $publicPath = public_path('storage/photos');
    
    return response()->json([
        'users_with_photos' => $users,
        'storage_path_exists' => file_exists($storagePath),
        'public_path_exists' => file_exists($publicPath),
        'storage_files' => file_exists($storagePath) ? scandir($storagePath) : [],
        'public_files' => file_exists($publicPath) ? scandir($publicPath) : []
    ]);
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Operator-only management routes
    Route::middleware('can:operator')->group(function () {
        // Dokter routes
        Route::get('/dokters', [DokterController::class, 'index'])->name('dokters.index');
        Route::get('/dokters/create', [DokterController::class, 'create'])->name('dokters.create');
        Route::post('/dokters', [DokterController::class, 'store'])->name('dokters.store');
        Route::get('/dokters/{dokter}', [DokterController::class, 'show'])->name('dokters.show');
        Route::get('/dokters/{dokter}/edit', [DokterController::class, 'edit'])->name('dokters.edit');
        Route::put('/dokters/{dokter}', [DokterController::class, 'update'])->name('dokters.update');
        Route::delete('/dokters/{dokter}', [DokterController::class, 'destroy'])->name('dokters.destroy');

        // Ruangan routes
        Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
        Route::get('/ruangan/create', [RuanganController::class, 'create'])->name('ruangan.create');
        Route::post('/ruangan', [RuanganController::class, 'store'])->name('ruangan.store');
        Route::get('/ruangan/{ruangan}', [RuanganController::class, 'show'])->name('ruangan.show');
        Route::get('/ruangan/{ruangan}/edit', [RuanganController::class, 'edit'])->name('ruangan.edit');
        Route::put('/ruangan/{ruangan}', [RuanganController::class, 'update'])->name('ruangan.update');
        Route::delete('/ruangan/{ruangan}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');

        // Pasien routes
        Route::get('/pasiens', [PasienController::class, 'index'])->name('pasiens.index');
        Route::get('/pasiens/create', [PasienController::class, 'create'])->name('pasiens.create');
        Route::post('/pasiens', [PasienController::class, 'store'])->name('pasiens.store');
        Route::get('/pasiens/{pasien}', [PasienController::class, 'show'])->name('pasiens.show');
        Route::get('/pasiens/{pasien}/edit', [PasienController::class, 'edit'])->name('pasiens.edit');
        Route::put('/pasiens/{pasien}', [PasienController::class, 'update'])->name('pasiens.update');
        Route::delete('/pasiens/{pasien}', [PasienController::class, 'destroy'])->name('pasiens.destroy');
    });

    // Dependent doctors by spesialisasi
    Route::get('/ajax/doctors/{spesialisasi}', [PasienController::class, 'doctorsBySpesialisasi'])->name('ajax.doctors.bySpesialisasi');

    // User kunjungan
    Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::post('/kunjungan/{kunjungan}/cancel', [KunjunganController::class, 'cancel'])->name('kunjungan.cancel');

    // Operator actions
    Route::middleware('can:operator')->group(function () {
        Route::get('/kunjungan/manage', [KunjunganController::class, 'manage'])->name('kunjungan.manage');
        Route::post('/kunjungan/{kunjungan}/assign', [KunjunganController::class, 'assign'])->name('kunjungan.assign');
        Route::post('/kunjungan/{kunjungan}/close', [KunjunganController::class, 'close'])->name('kunjungan.close');
    });

    // Dokter pemeriksaan
    Route::middleware('can:dokter')->group(function () {
        Route::get('/pemeriksaan/create', [PemeriksaanController::class, 'create'])->name('pemeriksaan.create');
        Route::post('/pemeriksaan', [PemeriksaanController::class, 'store'])->name('pemeriksaan.store');
    });
});

