<?php

use App\Http\Controllers\Admin\ScanUndanganController;
use App\Http\Controllers\Admin\UndanganController as AdminUndanganController;
use App\Http\Controllers\User\UndanganController as UserUndanganController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman welcome
Route::get('/', function () {
    return view('auth.login');
});

// Auth routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [InvitationController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | USER
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {

        Route::get('/invite/{token}', [InvitationController::class, 'showForm'])->name('invite.form');
        Route::post('/invite/{token}', [InvitationController::class, 'submitForm'])->name('invite.submit');

        Route::get('/undangan/edit', [UserUndanganController::class, 'edit'])
            ->name('undangan.edit');
        Route::get('/undangan/undnagan_saya', [UserUndanganController::class, 'undnagan_saya'])
            ->name('undangan.undnagan_saya');

        Route::put('/undangan/update', [UserUndanganController::class, 'update'])
            ->name('undangan.update');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // Route::get('/scan/{token}', [InvitationController::class, 'scan'])->name('scan.form');
        // Route::post('/scan/{token}', [InvitationController::class, 'checkIn'])->name('scan.checkin');
        Route::get('/scan/{token}', [ScanUndanganController::class, 'scan'])->name('scan.form');
        Route::post('/checkIn/{token}', [ScanUndanganController::class, 'checkIn'])->name('checkIn.form');
        Route::post('/scan/{token}/reset', [ScanUndanganController::class, 'reset']);
        Route::get('/scan_now', [ScanUndanganController::class, 'scan_now'])->name('scan_now');
        Route::resource('undangan', AdminUndanganController::class);
    });
});

require __DIR__ . '/auth.php';
