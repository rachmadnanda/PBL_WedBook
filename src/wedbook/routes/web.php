<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ScannerController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Event & Guest Management (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('events', EventController::class);
        Route::resource('guests', GuestController::class);

        // Export routes
        Route::get('/events/{event}/export/guest-list', [ExportController::class, 'guestListCsv'])->name('export.guest-list');
        Route::get('/events/{event}/export/checkin-report', [ExportController::class, 'checkInReportCsv'])->name('export.checkin-report');
        Route::get('/events/{event}/export/souvenir-report', [ExportController::class, 'souvenirReportCsv'])->name('export.souvenir-report');
        Route::get('/events/{event}/export/comprehensive', [ExportController::class, 'comprehensiveReportCsv'])->name('export.comprehensive');

        // Monitoring dashboard
        Route::get('/events/{event}/monitor', function ($id) {
            $event = \App\Models\Event::findOrFail($id);
            if ($event->user_id !== \Illuminate\Support\Facades\Auth::id()) {
                abort(403);
            }
            return view('dashboard.monitor', compact('event'));
        })->name('event.monitor');
    });

    // Scanner Interface (Scanner role)
    Route::middleware('role:scanner')->group(function () {
        Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
        Route::post('/scanner/checkin', [ScannerController::class, 'checkIn']);
        Route::post('/scanner/souvenir', [ScannerController::class, 'souvenir']);
        Route::post('/scanner/scan', [ScannerController::class, 'scan']);
    });
});

// Guest QR Code page (public)
Route::get('/guest/{code}', [GuestController::class, 'showByQr'])->name('guest.show');

require __DIR__.'/auth.php';