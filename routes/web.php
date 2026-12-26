<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    AuthController,
    DashboardController,
    UserController,
    EquipmentController,
    MaintenanceController,
    SparepartController,
    MaintenanceRecapController,
    DirectorDashboardController,
    MaintenanceSettingsController,
    SparepartUsageController,
    TicketController,
    PreventiveMaintenanceController,
    PreventiveSessionController,
    ActivityLogController,
    EquipmentDowntimeController,
    NotificationController,
    MaintenanceEvidenceController,
    WorkOrderController,
    MaintenanceRequestController,
    OperatorReportController,
    ReportReviewController,
    InspectionController,
    CostValidationController,
    MaintenanceAttachmentController,
    FcmTokenController,
    FirebaseWebController,
};

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});


/*
|--------------------------------------------------------------------------
| Firebase Web Push (publik)
|--------------------------------------------------------------------------
| Dimuat oleh service worker (importScripts) -> TIDAK boleh di balik login.
*/

Route::get('/firebase-messaging-config.js', [FirebaseWebController::class, 'messagingConfig'])
    ->name('firebase.messaging-config');


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::redirect('/', '/dashboard');

    Route::get('/select-role', [AuthController::class, 'selectRole'])
        ->name('select-role');


    /*
    |--------------------------------------------------------------------------
    | Activity Logs
    |--------------------------------------------------------------------------
    */

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->name('activity-logs.index');


    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard')
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/notifications',
        [NotificationController::class, 'index']
    )->name('notifications.index');

    Route::get(
        '/notifications/summary',
        [NotificationController::class, 'summary']
    )->middleware('throttle:120,1')->name('notifications.summary');

    Route::post(
        '/notifications/{id}/read',
        [NotificationController::class, 'read']
    )->name('notifications.read');

    Route::post(
        '/notifications/read-all',
        [NotificationController::class, 'markAllRead']
    )->name('notifications.read-all');


    /*
    |--------------------------------------------------------------------------
    | Tickets
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:tickets')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Ticket Resource
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'tickets',
            TicketController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Ticket Evidence
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/tickets/{ticket}/evidence',
            [MaintenanceEvidenceController::class, 'store']
        )->name('tickets.evidence.store');

        Route::delete(
            '/tickets/{ticket}/evidence/{evidence}',
            [MaintenanceEvidenceController::class, 'destroy']
        )->name('tickets.evidence.destroy');


        /*
        |--------------------------------------------------------------------------
        | Ticket Actions
        |--------------------------------------------------------------------------
        */

        Route::prefix('tickets/{ticket}')
            ->name('tickets.')
            ->group(function () {

                Route::patch(
                    '/assign',
                    [TicketController::class, 'assignTechnician']
                )->name('assign');

                Route::patch(
                    '/status',
                    [TicketController::class, 'updateStatus']
                )->name('status');

                Route::post(
                    '/logs',
                    [TicketController::class, 'addLog']
                )->name('addLog');


                /*
                |--------------------------------------------------------------------------
                | Spareparts inside Ticket
                |--------------------------------------------------------------------------
                */

                Route::post(
                    '/spareparts',
                    [TicketController::class, 'addSparepart']
                )->name('spareparts.store');

                Route::delete(
                    '/spareparts/{sparepart}',
                    [TicketController::class, 'removeSparepart']
                )->name('spareparts.destroy');
            });

    });

    /*
    |--------------------------------------------------------------------------
    | Downtime Equipment (operator boleh melapor langsung)
    |--------------------------------------------------------------------------
    */
    Route::middleware('permission:downtime')->group(function () {

        Route::get('/downtime', [EquipmentDowntimeController::class, 'index'])->name('downtime.index');
        Route::get('/downtime/create', [EquipmentDowntimeController::class, 'create'])->name('downtime.create');
        Route::post('/downtime', [EquipmentDowntimeController::class, 'store'])->name('downtime.store');

        // Harus sebelum /downtime/{downtime}
        Route::get('/downtime/recap', [EquipmentDowntimeController::class, 'recap'])->name('downtime.recap');

        Route::get('/downtime/{downtime}', [EquipmentDowntimeController::class, 'show'])->name('downtime.show');
        Route::get('/downtime/{downtime}/edit', [EquipmentDowntimeController::class, 'edit'])->name('downtime.edit');
        Route::put('/downtime/{downtime}', [EquipmentDowntimeController::class, 'update'])->name('downtime.update');
        Route::patch('/downtime/{downtime}/assign', [EquipmentDowntimeController::class, 'assign'])->name('downtime.assign');
        Route::patch('/downtime/{downtime}/start', [EquipmentDowntimeController::class, 'start'])->name('downtime.start');
        Route::patch('/downtime/{downtime}/complete', [EquipmentDowntimeController::class, 'complete'])->name('downtime.complete');
        Route::delete('/downtime/{downtime}', [EquipmentDowntimeController::class, 'destroy'])->name('downtime.destroy');
    });

    // Dashboard Direktur
    Route::middleware('permission:director')
        ->get('/director', [DirectorDashboardController::class, 'index'])
        ->name('director.dashboard');

    // Pengaturan alur persetujuan (batas biaya); otorisasi per role di controller
    Route::get('/settings/maintenance', [MaintenanceSettingsController::class, 'index'])->name('settings.maintenance');
    Route::put('/settings/maintenance', [MaintenanceSettingsController::class, 'update'])->name('settings.maintenance.update');


    /*
    |--------------------------------------------------------------------------
    | Maintenance (Request -> Approval -> Work Order) + Preventive
    |--------------------------------------------------------------------------
    |
    | Akses modul dilindungi permission "maintenance". Hak aksi per-record
    | (siapa boleh approve / assign / start / dst.) diperiksa di Policy:
    | MaintenanceRequestPolicy dan WorkOrderPolicy.
    |
    */

    Route::middleware('permission:maintenance')->group(function () {

        /*
        |----------------------------------------------------------------------
        | Work Orders
        |----------------------------------------------------------------------
        | destroy tidak disediakan: Work Order dibatalkan (cancel), bukan dihapus.
        */

        Route::resource('work-orders', WorkOrderController::class)
            ->except(['destroy']);

        Route::prefix('work-orders/{workOrder}')
            ->name('work-orders.')
            ->where(['workOrder' => '[0-9]+'])
            ->group(function () {
                Route::post('/assign', [WorkOrderController::class, 'assign'])->name('assign');
                Route::post('/start', [WorkOrderController::class, 'start'])->name('start');
                Route::post('/hold', [WorkOrderController::class, 'hold'])->name('hold');
                Route::post('/resume', [WorkOrderController::class, 'resume'])->name('resume');
                Route::post('/complete', [WorkOrderController::class, 'complete'])->name('complete');
                Route::post('/cancel', [WorkOrderController::class, 'cancel'])->name('cancel');
            });


        /*
        |----------------------------------------------------------------------
        | Maintenance Request
        |----------------------------------------------------------------------
        */

        Route::prefix('maintenance')
            ->name('maintenance.')
            ->group(function () {

                Route::get('/', [MaintenanceRequestController::class, 'index'])->name('index');
                Route::post('/', [MaintenanceRequestController::class, 'store'])->name('store');

                /*
                | Preventive Maintenance
                | (didaftarkan SEBELUM route {maintenanceRequest} agar tidak tertabrak)
                */
                Route::prefix('preventive')
                    ->name('preventive.')
                    ->where(['preventive' => '[0-9]+'])
                    ->group(function () {
                        Route::get('/', [PreventiveMaintenanceController::class, 'index'])->name('index');
                        Route::post('/', [PreventiveMaintenanceController::class, 'store'])->name('store');
                        Route::get('/sessions', [PreventiveSessionController::class, 'index'])->name('sessions');
                        Route::post('/sessions', [PreventiveSessionController::class, 'store'])->name('sessions.store');
                        Route::get('/{preventive}', [PreventiveMaintenanceController::class, 'show'])->name('show');
                        Route::get('/{preventive}/edit', [PreventiveMaintenanceController::class, 'edit'])->name('edit');
                        Route::put('/{preventive}', [PreventiveMaintenanceController::class, 'update'])->name('update');
                        Route::patch('/{preventive}/complete', [PreventiveMaintenanceController::class, 'complete'])->name('complete');
                        Route::post('/{preventive}/work-order', [PreventiveMaintenanceController::class, 'generateWorkOrder'])->name('work-order');
                    });

                Route::where(['maintenanceRequest' => '[0-9]+'])->group(function () {
                    Route::get('/{maintenanceRequest}', [MaintenanceRequestController::class, 'show'])->name('show');
                    Route::post('/{maintenanceRequest}/approve', [MaintenanceRequestController::class, 'approve'])->name('approve');
                    Route::post('/{maintenanceRequest}/reject', [MaintenanceRequestController::class, 'reject'])->name('reject');
                });
            });
    });


    /*
    |--------------------------------------------------------------------------
    | Alur Laporan Kerusakan
    |--------------------------------------------------------------------------
    |
    | Operator -> Admin (review) -> Teknisi (inspeksi) -> Admin (validasi biaya)
    |          -> Supervisor -> Manager -> Work Order
    |
    | Middleware hanya memeriksa akses modul. Hak per-record (siapa boleh apa pada
    | laporan tertentu) diperiksa di MaintenanceRequestPolicy, dan transisi status
    | divalidasi di MaintenanceWorkflow.
    |
    */

    // Foto laporan / inspeksi (otorisasi per file di controller)
    Route::get('/attachments/{attachment}', [MaintenanceAttachmentController::class, 'show'])
        ->whereNumber('attachment')
        ->name('attachments.show');

    // --- Operator -------------------------------------------------------
    Route::middleware('permission:reports')
        ->prefix('reports')
        ->name('reports.')
        ->group(function () {
            Route::get('/', [OperatorReportController::class, 'index'])->name('index');
            Route::get('/create', [OperatorReportController::class, 'create'])->name('create');
            Route::post('/', [OperatorReportController::class, 'store'])->name('store');
            Route::get('/{maintenanceRequest}', [OperatorReportController::class, 'show'])
                ->whereNumber('maintenanceRequest')->name('show');
            Route::post('/{maintenanceRequest}/respond', [OperatorReportController::class, 'respond'])
                ->whereNumber('maintenanceRequest')->name('respond');
        });

    Route::middleware('permission:maintenance')->group(function () {

        // --- Admin: antrean laporan masuk --------------------------------
        Route::prefix('report-queue')
            ->name('report-queue.')
            ->where(['maintenanceRequest' => '[0-9]+'])
            ->group(function () {
                Route::get('/', [ReportReviewController::class, 'index'])->name('index');
                Route::get('/{maintenanceRequest}', [ReportReviewController::class, 'show'])->name('show');
                Route::post('/{maintenanceRequest}/assign', [ReportReviewController::class, 'assign'])->name('assign');
                Route::post('/{maintenanceRequest}/request-info', [ReportReviewController::class, 'requestInfo'])->name('request-info');
                Route::post('/{maintenanceRequest}/reject', [ReportReviewController::class, 'reject'])->name('reject');
                Route::post('/{maintenanceRequest}/reopen', [ReportReviewController::class, 'reopen'])->name('reopen');
            });

        // --- Teknisi: inspeksi -------------------------------------------
        Route::prefix('inspections')
            ->name('inspections.')
            ->where(['maintenanceRequest' => '[0-9]+'])
            ->group(function () {
                Route::get('/', [InspectionController::class, 'index'])->name('index');
                Route::get('/{maintenanceRequest}', [InspectionController::class, 'show'])->name('show');
                Route::post('/{maintenanceRequest}/accept', [InspectionController::class, 'accept'])->name('accept');
                Route::put('/{maintenanceRequest}', [InspectionController::class, 'save'])->name('save');
                Route::post('/{maintenanceRequest}/submit', [InspectionController::class, 'submit'])->name('submit');
            });

        // --- Admin: validasi estimasi biaya ------------------------------
        Route::prefix('cost-validation')
            ->name('cost-validation.')
            ->where(['maintenanceRequest' => '[0-9]+'])
            ->group(function () {
                Route::get('/', [CostValidationController::class, 'index'])->name('index');
                Route::get('/{maintenanceRequest}', [CostValidationController::class, 'show'])->name('show');
                Route::put('/{maintenanceRequest}/correct', [CostValidationController::class, 'correct'])->name('correct');
                Route::post('/{maintenanceRequest}/revision', [CostValidationController::class, 'requestRevision'])->name('revision');
                Route::post('/{maintenanceRequest}/validate', [CostValidationController::class, 'validateCost'])->name('validate');
            });
    });


    /*
    |--------------------------------------------------------------------------
    | History & Export
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:history')
        ->prefix('history')
        ->name('history.')
        ->group(function () {

            Route::get(
                '/',
                [MaintenanceController::class, 'history']
            )->name('index');

            Route::match(
                ['GET', 'POST'],
                '/export/pdf',
                [MaintenanceController::class, 'exportPdf']
            )->name('export.pdf');

            Route::match(
                ['GET', 'POST'],
                '/export/excel',
                [MaintenanceController::class, 'exportExcel']
            )->name('export.excel');

            Route::get('/recap', [MaintenanceRecapController::class, 'index'])->name('recap');
        });


    /*
    |--------------------------------------------------------------------------
    | Spareparts
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:spareparts')
        ->resource(
            'spareparts',
            SparepartController::class
        )->only(['index', 'store', 'destroy']);

    Route::middleware('permission:spareparts')
        ->post('spareparts/{sparepart}/adjust', [SparepartController::class, 'adjust'])
        ->whereNumber('sparepart')
        ->name('spareparts.adjust');


    /*
    |--------------------------------------------------------------------------
    | Riwayat Pemakaian Sparepart
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:spareparts')->group(function () {

        Route::get(
            '/sparepart-usages',
            [SparepartUsageController::class, 'index']
        )->name('sparepart-usages.index');

        Route::get(
            '/sparepart-usages/create',
            [SparepartUsageController::class, 'create']
        )->name('sparepart-usages.create');

        Route::post(
            '/sparepart-usages',
            [SparepartUsageController::class, 'store']
        )->name('sparepart-usages.store');
    });


    /*
    |--------------------------------------------------------------------------
    | Equipment
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:equipment')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Equipment List
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/equipment',
            [EquipmentController::class, 'index']
        )->name('equipment.index');

        Route::get('/equipment/export/pdf', [EquipmentController::class, 'exportPdf'])->name('equipment.export.pdf');

        // Harus sebelum /equipment/{equipment}
        Route::get('/equipment/lokasi', [EquipmentController::class, 'locations'])->name('equipment.locations');
        Route::put('/equipment/lokasi', [EquipmentController::class, 'updateLocations'])->name('equipment.locations.update');


        /*
        |--------------------------------------------------------------------------
        | Equipment Detail
        |--------------------------------------------------------------------------
        |
        | Ini menjadi tujuan ketika QR Code equipment di-scan.
        |
        */

        Route::get(
            '/equipment/{equipment}',
            [EquipmentController::class, 'show']
        )->name('equipment.show');


        /*
        |--------------------------------------------------------------------------
        | Generate QR Code Equipment
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /equipment/1/qr
        |
        */

        Route::get(
            '/equipment/{equipment}/qr',
            [EquipmentController::class, 'qr']
        )->name('equipment.qr');

        Route::post('/equipment/{equipment}/photo', [EquipmentController::class, 'uploadPhoto'])->name('equipment.photo.upload');
        Route::delete('/equipment/{equipment}/photo', [EquipmentController::class, 'deletePhoto'])->name('equipment.photo.delete');
        Route::post('/equipment/{equipment}/documents', [EquipmentController::class, 'uploadDocument'])->name('equipment.documents.upload');
        Route::get('/equipment/{equipment}/documents/{document}/download', [EquipmentController::class, 'downloadDocument'])->name('equipment.documents.download');
        Route::delete('/equipment/{equipment}/documents/{document}', [EquipmentController::class, 'deleteDocument'])->name('equipment.documents.delete');


        /*
        |--------------------------------------------------------------------------
        | Tambah Equipment
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/equipment',
            [EquipmentController::class, 'store']
        )->name('equipment.store');


        /*
        |--------------------------------------------------------------------------
        | Edit / Update Equipment
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/equipment/{equipment}/edit',
            [EquipmentController::class, 'edit']
        )->name('equipment.edit');

        Route::put(
            '/equipment/{equipment}',
            [EquipmentController::class, 'update']
        )->name('equipment.update');


        /*
        |--------------------------------------------------------------------------
        | Hapus Equipment
        |--------------------------------------------------------------------------
        */

        Route::delete(
            '/equipment/{equipment}',
            [EquipmentController::class, 'destroy']
        )->name('equipment.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:users')->group(function () {

        Route::resource(
            'users',
            UserController::class
        )->only([
            'index',
            'store',
            'destroy',
        ]);

        Route::put(
            '/users/{user}/permissions',
            [UserController::class, 'updatePermissions']
        )->name('users.permissions');

        Route::post(
            '/users/{user}/reset-password',
            [UserController::class, 'resetPassword']
        )->name('users.password.reset');

        Route::post(
            '/users/{user}/change-password',
            [UserController::class, 'changePassword']
        )->name('users.password.change');
        });

        Route::middleware('auth')->group(function () {
        Route::post('/fcm/token', [
            FcmTokenController::class,
            'store'
        ])->name('fcm.token.store');

        Route::delete('/fcm/token', [
            FcmTokenController::class,
            'destroy'
        ])->name('fcm.token.destroy');

        Route::post('/fcm/test', [
            FcmTokenController::class,
            'test'
        ])->middleware('throttle:5,1')->name('fcm.test');
    });
});
// Layar monitor TV (diperbarui otomatis tiap 30 detik)
\Illuminate\Support\Facades\Route::get('/monitor', function () {
    return view('monitor.index', [
        'downtimes' => \App\Models\EquipmentDowntime::with(['equipment', 'assignee'])
            ->whereNull('ended_at')->orderBy('started_at')->get(),
        'tickets' => \App\Models\MaintenanceTicket::with(['device', 'technician'])
            ->whereIn('status', ['open', 'in_progress', 'pending_sparepart'])->oldest()->get(),
    ]);
})->middleware(['auth', 'permission:downtime'])->name('monitor');
