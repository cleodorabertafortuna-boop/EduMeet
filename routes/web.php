<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\User;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/seminar', [PublicController::class, 'index'])->name('seminars.index');
Route::get('/seminar/{seminar:slug}', [PublicController::class, 'show'])->name('seminars.show');
Route::get('/tentang-kami', [PublicController::class, 'about'])->name('about');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Profil (semua role) ----------
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// ---------- Peserta ----------
Route::middleware(['auth', RoleMiddleware::class . ':user'])->prefix('peserta')->name('user.')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran', [User\RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/pendaftaran/{registration}', [User\RegistrationController::class, 'show'])->name('registrations.show');
    Route::get('/riwayat', [User\RegistrationController::class, 'history'])->name('history');
    Route::get('/seminar/{seminar:slug}/daftar', [User\RegistrationController::class, 'create'])->name('registrations.create');
    Route::post('/seminar/{seminar:slug}/daftar', [User\RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/sertifikat', [User\CertificateController::class, 'index'])->name('certificates.index');
});

// Unduh sertifikat: pemilik atau admin (dijaga oleh CertificatePolicy)
Route::get('/sertifikat/{certificate}/unduh', [User\CertificateController::class, 'download'])
    ->middleware('auth')->name('certificates.download');

// ---------- Admin ----------
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('seminars', Admin\SeminarController::class)->except('show');

    Route::get('/pendaftaran', [Admin\RegistrationController::class, 'index'])->name('registrations.index');
    Route::patch('/pendaftaran/{registration}', [Admin\RegistrationController::class, 'update'])->name('registrations.update');

    Route::get('/sertifikat', [Admin\CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/sertifikat/{registration}', [Admin\CertificateController::class, 'store'])->name('certificates.store');
    Route::delete('/sertifikat/{certificate}', [Admin\CertificateController::class, 'destroy'])->name('certificates.destroy');

    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [Admin\ReportController::class, 'export'])->name('reports.export');
});
