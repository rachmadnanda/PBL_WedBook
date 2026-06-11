<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventApprovalController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\ScannerManagementController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\InvitationTemplateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Gallery Page
Route::get('/gallery', [LandingController::class, 'gallery'])->name('gallery');

// Help Page (public)
Route::view('/help', 'help.index')->name('help.index');

// Redirect ke landing jika user belum login, ke dashboard jika sudah
Route::redirect('/home', '/dashboard');

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Settings (profile)
    Route::get('/settings', [ProfileController::class, 'edit'])->name('settings');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Event & Guest Management (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('events', EventController::class);
        Route::resource('guests', GuestController::class);

        // Guest Import
        Route::get('/guests/import/form', [GuestController::class, 'importForm'])->name('guests.import-form');
        Route::post('/guests/import', [GuestController::class, 'import'])->name('guests.import');
        
        Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

        // Monitoring dashboard
        Route::get('/events/{event}/monitor', function ($id) {
            $event = \App\Models\Event::findOrFail($id);
            if ($event->user_id !== \Illuminate\Support\Facades\Auth::id()) {
                abort(403);
            }
            return view('dashboard.monitor', compact('event'));
        })->name('event.monitor');

        // Invitation Templates
        Route::get('/invitation-templates', [InvitationTemplateController::class, 'home'])->name('invitation-templates.home');

        Route::prefix('events/{event}/templates')->group(function () {
            Route::get('/', [InvitationTemplateController::class, 'index'])->name('invitation-templates.index');
            Route::get('/create', [InvitationTemplateController::class, 'create'])->name('invitation-templates.create');
            Route::post('/', [InvitationTemplateController::class, 'store'])->name('invitation-templates.store');
            Route::get('/{template}/edit', [InvitationTemplateController::class, 'edit'])->name('invitation-templates.edit');
            Route::put('/{template}', [InvitationTemplateController::class, 'update'])->name('invitation-templates.update');
            Route::delete('/{template}', [InvitationTemplateController::class, 'destroy'])->name('invitation-templates.destroy');
            Route::get('/{template}/preview', [InvitationTemplateController::class, 'preview'])->name('invitation-templates.preview');
            Route::post('/{template}/send-whatsapp', [InvitationTemplateController::class, 'sendBulkWhatsApp'])->name('invitation-templates.send-whatsapp');
            Route::get('/{template}/pdf/{guest}', [InvitationTemplateController::class, 'downloadPdf'])->name('invitation-templates.pdf');
            
            // Simple Builder API endpoints
            Route::get('/simple/presets', [InvitationTemplateController::class, 'getSimplePresets'])->name('invitation-templates.simple-presets');
            Route::post('/simple/preview', [InvitationTemplateController::class, 'previewSimple'])->name('invitation-templates.simple-preview');
        });

        // Scanner Management (Admin/Super Admin only)
        Route::prefix('scanners')->name('scanners.')->group(function () {
            Route::get('/', [ScannerManagementController::class, 'index'])->name('index');
            Route::get('/create', [ScannerManagementController::class, 'create'])->name('create');
            Route::post('/', [ScannerManagementController::class, 'store'])->name('store');
            Route::get('/{scanner}', [ScannerManagementController::class, 'show'])->name('show');
            Route::get('/{scanner}/edit', [ScannerManagementController::class, 'edit'])->name('edit');
            Route::put('/{scanner}', [ScannerManagementController::class, 'update'])->name('update');
            Route::delete('/{scanner}', [ScannerManagementController::class, 'destroy'])->name('destroy');
            Route::post('/{scanner}/reassign', [ScannerManagementController::class, 'reassign'])->name('reassign');
        });
    });

    // Export routes accessible to both Admin and Super Admin
    Route::middleware('role:admin,super_admin')->group(function () {
        // Export routes - Guests
        Route::get('/guests/export/excel', [ExportController::class, 'allGuestsExcel'])->name('export.all-guests-excel');
        Route::get('/guests/export/excel/{event}', [ExportController::class, 'guestsByEventExcel'])->name('export.guests-by-event-excel');
        Route::get('/guests/export/template', [ExportController::class, 'guestTemplateExcel'])->name('export.guests-template-excel');

        // Export routes - Events
        Route::get('/events/{event}/export/guest-list', [ExportController::class, 'guestListCsv'])->name('export.guest-list');
        Route::get('/events/{event}/export/guest-list-excel', [ExportController::class, 'guestListExcel'])->name('export.guest-list-excel');
        Route::get('/events/{event}/export/checkin-report', [ExportController::class, 'checkInReportCsv'])->name('export.checkin-report');
        Route::get('/events/{event}/export/checkin-report/pdf', [ExportController::class, 'checkInReportPdf'])->name('export.checkin-report-pdf');
        Route::get('/events/{event}/export/souvenir-report', [ExportController::class, 'souvenirReportCsv'])->name('export.souvenir-report');
        Route::get('/events/{event}/export/comprehensive', [ExportController::class, 'comprehensiveReportCsv'])->name('export.comprehensive');
        Route::get('/events/{event}/export/comprehensive/pdf', [ExportController::class, 'comprehensiveReportPdf'])->name('export.comprehensive-pdf');
    });

    // SuperAdmin Interface
    Route::middleware('role:super_admin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/events/pending', [SuperAdminDashboardController::class, 'pendingEvents'])->name('pending-events');
        Route::post('/events/{event}/approve', [SuperAdminDashboardController::class, 'approveEvent'])->name('approve-event');
        Route::post('/events/{event}/reject', [SuperAdminDashboardController::class, 'rejectEvent'])->name('reject-event');

        // Admin Management
        Route::prefix('admins')->name('admins.')->group(function () {
            Route::get('/', [AdminManagementController::class, 'index'])->name('index');
            Route::get('/create', [AdminManagementController::class, 'create'])->name('create');
            Route::post('/', [AdminManagementController::class, 'store'])->name('store');
            Route::get('/{admin}', [AdminManagementController::class, 'show'])->name('show');
            Route::get('/{admin}/edit', [AdminManagementController::class, 'edit'])->name('edit');
            Route::put('/{admin}', [AdminManagementController::class, 'update'])->name('update');
            Route::delete('/{admin}', [AdminManagementController::class, 'destroy'])->name('destroy');
        });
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

// Guest Invitation page (public)
Route::get('/invitation/{eventSlug}/{guestId}', [InvitationTemplateController::class, 'showInvitation'])->name('invitation.show');
Route::post('/invitation/{eventSlug}/{guestId}/rsvp', [InvitationTemplateController::class, 'submitRsvp'])->name('invitation.rsvp');

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/admin/pending-events', [EventApprovalController::class, 'index'])->name('admin.pending-events');
    Route::post('/admin/pending-events/{id}/approve', [EventApprovalController::class, 'approve'])->name('admin.pending-events.approve');
    Route::post('/admin/pending-events/{id}/reject', [EventApprovalController::class, 'reject'])->name('admin.pending-events.reject');
});

require __DIR__.'/auth.php';

// Laporan
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
