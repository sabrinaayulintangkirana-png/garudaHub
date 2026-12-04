<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\RatingController;

// ==========================================
// LOGIN
// ==========================================

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// ==========================================
// HALAMAN YANG MEMBUTUHKAN LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Halaman utama
    Route::get('/', function () {
        return redirect()->route('projects.index');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ======================================
    // PROJECT
    // ======================================

    // Semua role boleh melihat daftar project
    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    // Admin dan klien boleh mengelola project
    Route::middleware('role:admin,klien')->group(function () {

        // Tambah project
        Route::get('/projects/create', [ProjectController::class, 'create'])
            ->name('projects.create');

        // Simpan project
        Route::post('/projects', [ProjectController::class, 'store'])
            ->name('projects.store');

        // Form edit project
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])
            ->name('projects.edit');

        // Update project
        Route::put('/projects/{project}', [ProjectController::class, 'update'])
            ->name('projects.update');

        Route::patch('/projects/{project}', [ProjectController::class, 'update']);

        // Hapus project
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])
            ->name('projects.destroy');
    });

    // Detail project
    // Diletakkan setelah route /projects/create
    Route::get('/projects/{project}', [ProjectController::class, 'show'])
        ->name('projects.show');


    // ======================================
    // BID / PENAWARAN
    // ======================================

    // Semua role yang login boleh melihat daftar penawaran.
    // Data ditampilkan sesuai role melalui BidController.
    Route::get('/bids', [BidController::class, 'index'])
        ->name('bids.index');

    // Admin dan developer boleh mengelola penawaran
    Route::middleware('role:admin,developer')->group(function () {

        // Tambah penawaran
        Route::get('/bids/create', [BidController::class, 'create'])
            ->name('bids.create');

        // Simpan penawaran
        Route::post('/bids', [BidController::class, 'store'])
            ->name('bids.store');

        // Form edit penawaran
        Route::get('/bids/{bid}/edit', [BidController::class, 'edit'])
            ->name('bids.edit');

        // Update penawaran
        Route::put('/bids/{bid}', [BidController::class, 'update'])
            ->name('bids.update');

        Route::patch('/bids/{bid}', [BidController::class, 'update']);

        // Hapus penawaran
        Route::delete('/bids/{bid}', [BidController::class, 'destroy'])
            ->name('bids.destroy');
    });

    // Detail penawaran
    // Diletakkan setelah route /bids/create
    Route::get('/bids/{bid}', [BidController::class, 'show'])
        ->name('bids.show');


    // ======================================
    // RATING
    // ======================================

    // Hanya klien yang boleh memberikan rating
    Route::post('/ratings', [RatingController::class, 'store'])
        ->middleware('role:klien')
        ->name('ratings.store');

});
