<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    ProfileController,
    KategoriController,
    BarangController,
    RuanganController,
    KondisiController,
    AsetController,
    BarangMasukController,
    BarangKeluarController,
    LaporanController,
    UserController,
    QrCodeController,
    MaintenanceController,
    BarcodeController,
    ImportController,
    SearchController,
    AuditTrailController,
    ReportController
};

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.uploadPhoto');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.deletePhoto');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | ADMIN + STAFF (Core Operations)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,staff')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('ruangan', RuanganController::class);
        Route::resource('kondisi', KondisiController::class);
        Route::resource('aset', AsetController::class);
        Route::resource('barang', BarangController::class);
        Route::resource('barang-masuk', BarangMasukController::class);
        Route::resource('barang-keluar', BarangKeluarController::class);
        
        // Import - NOW ACCESSIBLE TO STAFF TOO!
        Route::get('/import/aset', [ImportController::class, 'create'])->name('import.create');
        Route::post('/import/aset', [ImportController::class, 'store'])->name('import.store');
        Route::get('/import/template', [ImportController::class, 'template'])->name('import.template');

        // Search
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/search', [SearchController::class, 'index'])->name('search.index');
        Route::get('/api/search', [SearchController::class, 'api'])->name('search.api');

        // QR Code
        Route::get('/qrcode/scanner', [QrCodeController::class, 'scanner'])
            ->name('qrcode.scanner');
        Route::get('/qrcode/{id}/generate', [QrCodeController::class, 'generate'])
            ->name('qrcode.generate');
        Route::get('/qrcode/{id}/download', [QrCodeController::class, 'download'])
            ->name('qrcode.download');
        Route::get('/qrcode/{id}/scan-result', [QrCodeController::class, 'scan'])
            ->name('qrcode.scan');

        // Laporan
        Route::get('/laporan/aset', [LaporanController::class, 'aset'])
            ->name('laporan.aset');
        Route::get('/laporan/aset/cetak', [LaporanController::class, 'cetakAset'])
            ->name('laporan.aset.cetak');
        Route::get('/laporan/aset/export', [LaporanController::class, 'exportAset'])
            ->name('laporan.aset.export');
        Route::get('/laporan/barang-masuk/export', [LaporanController::class, 'exportBarangMasuk'])
            ->name('laporan.barang-masuk.export');
        Route::get('/laporan/barang-keluar/export', [LaporanController::class, 'exportBarangKeluar'])
            ->name('laporan.barang-keluar.export');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);

        // Audit Trail
        Route::get('/audit-trail', [AuditTrailController::class, 'index'])->name('audit-trail.index');
        Route::post('/audit-trail/filter', [AuditTrailController::class, 'filter'])->name('audit-trail.filter');
        Route::get('/audit-trail/{id}', [AuditTrailController::class, 'show'])->name('audit-trail.show');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('report.index');
        Route::post('/reports/aset-by-location', [ReportController::class, 'asetByLocation'])->name('report.aset-by-location');
        Route::post('/reports/condition-distribution', [ReportController::class, 'conditionReport'])->name('report.condition-distribution');

        // Maintenance
        Route::get('/maintenance', [MaintenanceController::class, 'index'])
            ->name('maintenance.index');
        Route::get('/maintenance/schedule', [MaintenanceController::class, 'schedule'])
            ->name('maintenance.schedule');
        Route::post('/maintenance/{id}/schedule', [MaintenanceController::class, 'updateSchedule'])
            ->name('maintenance.update-schedule');
        Route::post('/maintenance/{id}/complete', [MaintenanceController::class, 'complete'])
            ->name('maintenance.complete');
        Route::get('/maintenance/alerts', [MaintenanceController::class, 'getAlerts'])
            ->name('maintenance.alerts');

        // Barcode
        Route::get('/barcode', [BarcodeController::class, 'index'])
            ->name('barcode.index');
        Route::get('/barcode/{id}/preview', [BarcodeController::class, 'preview'])
            ->name('barcode.preview');
        Route::post('/barcode/generate-pdf', [BarcodeController::class, 'generatePdf'])
            ->name('barcode.generate-pdf');
        Route::post('/barcode/download-zip', [BarcodeController::class, 'downloadZip'])
            ->name('barcode.download-zip');
        Route::get('/barcode/label-template', [BarcodeController::class, 'labelTemplate'])
            ->name('barcode.label-template');
        Route::get('/barcode/export-csv', [BarcodeController::class, 'exportCsv'])
            ->name('barcode.export-csv');
    });

    // Public aset detail
    Route::get('/aset/{id}/detail', [AsetController::class, 'detail'])
        ->name('aset.detail');
});

/*
|--------------------------------------------------------------------------
| PUBLIC API ROUTES (QR Code Scanner)
|--------------------------------------------------------------------------
*/
Route::get('/api/aset/search', function(\Illuminate\Http\Request $request) {
    $code = $request->query('code');
    $aset = \App\Models\Aset::where('kode_aset', $code)->first();
    
    if (!$aset) {
        return response()->json([
            'success' => false,
            'message' => 'Aset tidak ditemukan'
        ], 404);
    }

    $aset->load(['barang', 'ruangan', 'kondisi']);

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $aset->id,
            'kode_aset' => $aset->kode_aset,
            'barang' => $aset->barang->nama_barang ?? '-',
            'ruangan' => $aset->ruangan->nama_ruangan ?? '-',
            'kondisi' => $aset->kondisi->nama_kondisi ?? '-',
            'jumlah' => $aset->jumlah,
            'status' => $aset->status,
            'url' => route('aset.detail', $aset->id)
        ]
    ]);
});
