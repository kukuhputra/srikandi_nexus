<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return \Illuminate\Support\Facades\Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
    })->name('dashboard');

    Route::get('/hardware-noc', [App\Http\Controllers\NocController::class, 'index'])->name('hardware-noc');
    Route::get('/api/infrastructure', [App\Http\Controllers\NocController::class, 'infrastructure']);
    Route::get('/api/sla-report', [App\Http\Controllers\NocController::class, 'slaReport']);
    Route::get('/api/export-sla-csv', [App\Http\Controllers\NocController::class, 'exportSlaCsv']);
    Route::get('/api/latency-matrix', [App\Http\Controllers\NocController::class, 'latencyMatrix']);
    Route::get('/api/audit-logs', [App\Http\Controllers\NocController::class, 'auditLogs']);
    Route::get('/api/device-history', [App\Http\Controllers\NocController::class, 'deviceHistory']);
    Route::get('/api/diagnose', [App\Http\Controllers\NocController::class, 'diagnose']);

    Route::get('/cluster-gpu', function () {
        return view('pages.pages.blank', ['title' => 'Cluster & GPU']);
    })->name('cluster-gpu');

    // SHIPPING
    Route::get('/shipping/vessel-status', function () {
        return view('pages.pages.blank', ['title' => 'Vessel Status']);
    })->name('shipping.vessel-status');
    Route::get('/shipping/fleet-overview', function () {
        return view('pages.pages.blank', ['title' => 'Fleet Overview']);
    })->name('shipping.fleet-overview');
    Route::get('/shipping/speed-performances', function () {
        return view('pages.pages.blank', ['title' => 'Speed & Performances']);
    })->name('shipping.speed-performances');

    Route::get('/shipping/report-dailys', function () {
        return view('pages.pages.blank', ['title' => 'Report Dailys']);
    })->name('shipping.report-dailys');
    Route::get('/shipping/engine-analytics', function () {
        return view('pages.pages.blank', ['title' => 'Engine Analytics']);
    })->name('shipping.engine-analytics');
    Route::get('/shipping/bungker-details', function () {
        return view('pages.pages.blank', ['title' => 'Bungker Details']);
    })->name('shipping.bungker-details');

    Route::get('/shipping/certificates', function () {
        return view('pages.pages.blank', ['title' => 'Certificates']);
    })->name('shipping.certificates');

    Route::get('/shipping/crew-actives', function () {
        return view('pages.pages.blank', ['title' => 'Crew Actives']);
    })->name('shipping.crew-actives');
    Route::get('/shipping/crew-histories', function () {
        return view('pages.pages.blank', ['title' => 'Crew Histories']);
    })->name('shipping.crew-histories');
    Route::get('/shipping/salaries', function () {
        return view('pages.pages.blank', ['title' => 'Salaries']);
    })->name('shipping.salaries');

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

    // RETAIL
    Route::get('/retail/sppb', function () {
        return view('pages.pages.blank', ['title' => 'SPPB']);
    })->name('retail.sppb');
    Route::get('/retail/penawaran', function () {
        return view('pages.pages.blank', ['title' => 'Penawaran']);
    })->name('retail.penawaran');
    Route::get('/retail/po', function () {
        return view('pages.pages.blank', ['title' => 'PO']);
    })->name('retail.po');
    Route::get('/retail/delivery-status', function () {
        return view('pages.pages.blank', ['title' => 'Delivery Status']);
    })->name('retail.delivery-status');

    // SHRIMP
    Route::get('/shrimp', function () {
        return view('pages.pages.blank', ['title' => 'Shrimp Monitoring']);
    })->name('shrimp');

    // OTHERS
    Route::get('/surat-jalan-khusus', function () {
        return view('pages.pages.blank', ['title' => 'Surat Jalan Khusus']);
    })->name('surat-jalan-khusus');
    Route::get('/pertanggung-jawaban', function () {
        return view('pages.pages.blank', ['title' => 'Pertanggung Jawaban']);
    })->name('pertanggung-jawaban');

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
