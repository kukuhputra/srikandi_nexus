<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NocController;
use App\Http\Controllers\AisController;
use App\Http\Controllers\CertificatesController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\MasterItemController;
use App\Http\Controllers\PenawaranController;
use App\Http\Controllers\PertanggungJawabanController;
use App\Http\Controllers\SppbController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return \Illuminate\Support\Facades\Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
    })->name('dashboard');

    Route::get('/hardware-noc', [NocController::class, 'index'])->name('hardware-noc');
    Route::get('/api/infrastructure', [NocController::class, 'infrastructure']);
    Route::get('/api/sla-report', [NocController::class, 'slaReport']);
    Route::get('/api/export-sla-csv', [NocController::class, 'exportSlaCsv']);
    Route::get('/api/latency-matrix', [NocController::class, 'latencyMatrix']);
    Route::get('/api/audit-logs', [NocController::class, 'auditLogs']);
    Route::get('/api/device-history', [NocController::class, 'deviceHistory']);
    Route::get('/api/diagnose', [NocController::class, 'diagnose']);

    Route::get('/cluster-gpu', function () {
        return view('pages.pages.blank', ['title' => 'Cluster & GPU']);
    })->name('cluster-gpu');

    // SHIPPING / AIS / CREW / LOGISTICS
    Route::get('/shipping/vessel-status', [AisController::class, 'vesselStatus'])->name('shipping.vessel-status');
    Route::get('/shipping/fleet-overview', [AisController::class, 'fleetOverview'])->name('shipping.fleet-overview');
    Route::get('/shipping/speed-performances', [AisController::class, 'speedPerformances'])->name('shipping.speed-performances');
    Route::post('/shipping/reset-metric', [AisController::class, 'resetMetric'])->name('shipping.reset-metric');
    Route::get('/shipping/export-voyage', [AisController::class, 'exportVoyage'])->name('shipping.export-voyage');
    Route::get('/shipping/api-latest', [AisController::class, 'apiLatest'])->name('shipping.api-latest');

    Route::get('/shipping/report-dailys', function () {
        return view('pages.pages.blank', ['title' => 'Report Dailys']);
    })->name('shipping.report-dailys');
    Route::get('/shipping/engine-analytics', function () {
        return view('pages.pages.blank', ['title' => 'Engine Analytics']);
    })->name('shipping.engine-analytics');
    Route::get('/shipping/bungker-details', function () {
        return view('pages.pages.blank', ['title' => 'Bungker Details']);
    })->name('shipping.bungker-details');

    Route::get('/shipping/certificates', [CertificatesController::class, 'index'])->name('shipping.certificates');

    Route::get('/shipping/crew-actives', [CrewController::class, 'crewActives'])->name('shipping.crew-actives');
    Route::get('/shipping/crew-histories', [CrewController::class, 'crewHistories'])->name('shipping.crew-histories');
    Route::get('/shipping/salaries', [CrewController::class, 'salaries'])->name('shipping.salaries');
    Route::get('/shipping/crew-export-pdf', [CrewController::class, 'exportPdf'])->name('shipping.crew-export-pdf');
    Route::get('/shipping/salary-export-pdf', [CrewController::class, 'exportSalaryPdf'])->name('shipping.salary-export-pdf');

    Route::get('/shipping/api/crew', [CrewController::class, 'apiGetCrew']);
    Route::post('/shipping/api/crew', [CrewController::class, 'apiSaveCrew']);
    Route::delete('/shipping/api/crew/{id}', [CrewController::class, 'apiDeleteCrew']);
    Route::get('/shipping/api/crew-history', [CrewController::class, 'apiGetHistory']);
    Route::post('/shipping/api/salary', [CrewController::class, 'apiSaveSalary']);
    Route::post('/shipping/api/period-expense', [CrewController::class, 'apiSavePeriodExpense']);
    Route::post('/shipping/api/period-expense-delete', [CrewController::class, 'apiDeletePeriodExpense']);
    Route::post('/shipping/api/salary-delete', [CrewController::class, 'apiDeleteSalary']);
    Route::post('/shipping/api/operational-costs', [CrewController::class, 'apiSaveOperationalCosts']);
    Route::post('/shipping/api/salary-toggle', [CrewController::class, 'apiToggleSalaryStatus']);
    Route::post('/shipping/api/period-toggle', [CrewController::class, 'apiTogglePeriodStatus']);

    Route::get('/shipping/monitoring-tikets', function () {
        return view('pages.pages.blank', ['title' => 'Monitoring Tikets']);
    })->name('shipping.monitoring-tikets');
    Route::get('/shipping/delivery-items', function () {
        return view('pages.pages.blank', ['title' => 'Delivery Items']);
    })->name('shipping.delivery-items');
    Route::get('/shipping/receive-status', function () {
        return view('pages.pages.blank', ['title' => 'Receive Status']);
    })->name('shipping.receive-status');
    Route::get('/shipping/stock-updates', function () {
        return view('pages.pages.blank', ['title' => 'Stock Updates']);
    })->name('shipping.stock-updates');
    Route::get('/shipping/master-catalogs', function () {
        return view('pages.pages.blank', ['title' => 'Master Catalogs']);
    })->name('shipping.master-catalogs');

    // RETAIL / SPPB / PENAWARAN / DELIVERY / MASTER ITEMS
    Route::get('/retail/sppb', [SppbController::class, 'index'])->name('retail.sppb.index');
    Route::post('/retail/sppb', [SppbController::class, 'store'])->name('retail.sppb.store');
    Route::put('/retail/sppb/{id}', [SppbController::class, 'update'])->name('retail.sppb.update');
    Route::delete('/retail/sppb/{id}', [SppbController::class, 'destroy'])->name('retail.sppb.destroy');
    Route::post('/retail/sppb/{id}/lock', [SppbController::class, 'toggleLock'])->name('retail.sppb.lock');
    Route::get('/retail/sppb/{id}/document', [SppbController::class, 'viewDocument'])->name('retail.sppb.document');

    Route::get('/retail/penawaran', [PenawaranController::class, 'index'])->name('retail.penawaran.index');
    Route::post('/retail/penawaran', [PenawaranController::class, 'store'])->name('retail.penawaran.store');
    Route::put('/retail/penawaran/{id}', [PenawaranController::class, 'update'])->name('retail.penawaran.update');
    Route::delete('/retail/penawaran/{id}', [PenawaranController::class, 'destroy'])->name('retail.penawaran.destroy');
    Route::get('/retail/penawaran/sppb-details/{id}', [PenawaranController::class, 'getSppbDetails'])->name('retail.penawaran.sppb-details');

    Route::get('/retail/po', function () {
        return view('pages.pages.blank', ['title' => 'Purchase Order (PO)']);
    })->name('retail.po');

    Route::get('/retail/delivery-status', [DeliveryController::class, 'index'])->name('retail.delivery-status');
    Route::post('/retail/delivery', [DeliveryController::class, 'store'])->name('retail.delivery.store');
    Route::delete('/retail/delivery/{id}', [DeliveryController::class, 'destroy'])->name('retail.delivery.destroy');
    Route::post('/retail/delivery/sppb-data', [DeliveryController::class, 'getSppbsData'])->name('retail.delivery.sppb-data');

    Route::get('/retail/master-items', [MasterItemController::class, 'index'])->name('retail.master-items.index');
    Route::post('/retail/master-items', [MasterItemController::class, 'store'])->name('retail.master-items.store');
    Route::delete('/retail/master-items/{id}', [MasterItemController::class, 'destroy'])->name('retail.master-items.destroy');

    // SHRIMP
    Route::get('/shrimp', function () {
        return view('pages.pages.blank', ['title' => 'Shrimp Monitoring']);
    })->name('shrimp');

    // OTHERS / PERTANGGUNG JAWABAN
    Route::get('/surat-jalan-khusus', function () {
        return view('pages.pages.blank', ['title' => 'Surat Jalan Khusus']);
    })->name('surat-jalan-khusus');
    
    Route::get('/pertanggung-jawaban', [PertanggungJawabanController::class, 'index'])->name('pertanggung-jawaban');
    Route::post('/pertanggung-jawaban', [PertanggungJawabanController::class, 'store'])->name('pertanggung-jawaban.store');
    Route::delete('/pertanggung-jawaban/{id}', [PertanggungJawabanController::class, 'destroy'])->name('pertanggung-jawaban.destroy');
    Route::post('/pertanggung-jawaban/{id}/close', [PertanggungJawabanController::class, 'closeReport'])->name('pertanggung-jawaban.close');
    Route::post('/pertanggung-jawaban/{id}/unlock', [PertanggungJawabanController::class, 'unlockReport'])->name('pertanggung-jawaban.unlock');
    Route::post('/pertanggung-jawaban/{id}/transaction', [PertanggungJawabanController::class, 'storeTransaction'])->name('pertanggung-jawaban.transaction.store');
    Route::post('/pertanggung-jawaban/{id}/transaction', [PertanggungJawabanController::class, 'storeTransaction'])->name('pertanggung-jawaban.transactions.store');
    Route::put('/pertanggung-jawaban/transaction/{id}', [PertanggungJawabanController::class, 'updateTransaction'])->name('pertanggung-jawaban.transaction.update');
    Route::delete('/pertanggung-jawaban/transaction/{id}', [PertanggungJawabanController::class, 'destroyTransaction'])->name('pertanggung-jawaban.transaction.destroy');
    Route::delete('/pertanggung-jawaban/transaction/{id}', [PertanggungJawabanController::class, 'destroyTransaction'])->name('pertanggung-jawaban.transactions.destroy');
    Route::get('/pertanggung-jawaban/transaction/{id}/nota', [PertanggungJawabanController::class, 'viewNota'])->name('pertanggung-jawaban.transaction.nota');
    Route::get('/pertanggung-jawaban/transaction/{id}/nota', [PertanggungJawabanController::class, 'viewNota'])->name('pertanggung-jawaban.nota');
    Route::get('/pertanggung-jawaban/{id}/print', [PertanggungJawabanController::class, 'printReport'])->name('pertanggung-jawaban.print');

    // Template routes
    Route::get('/calendar', function () {
        return view('pages.calendar', ['title' => 'Calendar']);
    })->name('calendar');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/form-elements', function () {
        return view('pages.forms.form-elements', ['title' => 'Form Elements']);
    })->name('form-elements');

    Route::get('/basic-tables', function () {
        return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
    })->name('basic-tables');

    Route::get('/blank', function () {
        return view('pages.pages.blank', ['title' => 'Blank']);
    })->name('blank');

    Route::get('/error-404', function () {
        return view('pages.errors.error-404', ['title' => 'Error 404']);
    })->name('error-404');

    Route::get('/line-chart', function () {
        return view('pages.chart.line-chart', ['title' => 'Line Chart']);
    })->name('line-chart');

    Route::get('/bar-chart', function () {
        return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
    })->name('bar-chart');

    Route::get('/alerts', function () {
        return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
    })->name('alerts');

    Route::get('/avatars', function () {
        return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
    })->name('avatars');

    Route::get('/badge', function () {
        return view('pages.ui-elements.badge', ['title' => 'Badges']);
    })->name('badge');

    Route::get('/buttons', function () {
        return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
    })->name('buttons');

    Route::get('/images', function () {
        return view('pages.ui-elements.images', ['title' => 'Images']);
    })->name('images');

    Route::get('/videos', function () {
        return view('pages.ui-elements.videos', ['title' => 'Videos']);
    })->name('videos');

    Route::redirect('/badges', '/badge');
});
