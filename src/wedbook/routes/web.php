<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ScannerController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('events', EventController::class);
    Route::resource('guests', GuestController::class);
    
    // Scanner routes
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/checkin', [ScannerController::class, 'checkIn']);
    Route::post('/scanner/souvenir', [ScannerController::class, 'souvenir']);
    Route::post('/scanner/scan', [ScannerController::class, 'scan']);
});

// Guest QR Code page (public)
Route::get('/guest/{code}', [GuestController::class, 'showByQr'])->name('guest.show');

require __DIR__.'/auth.php';