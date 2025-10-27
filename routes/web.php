<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssetController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceRequestController;

// Route untuk Super Admin (tanpa middleware)
Route::get('maintenance', [MaintenanceRequestController::class, 'index'])->name('maintenance.index');
Route::put('maintenance/{maintenanceRequest}/status', [MaintenanceRequestController::class, 'updateStatus'])->name('maintenance.updateStatus');

// Route untuk Karyawan (hanya bisa add dan edit pengajuan)
Route::get('maintenance/create', [MaintenanceRequestController::class, 'create'])->name('maintenance.create');
Route::post('maintenance', [MaintenanceRequestController::class, 'store'])->name('maintenance.store');
Route::get('maintenance/{maintenanceRequest}/edit', [MaintenanceRequestController::class, 'edit'])->name('maintenance.edit');
Route::put('maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])->name('maintenance.update');
Route::delete('/maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'destroy'])->name('maintenance.destroy');


Route::get('/', function () {
    return view('welcome');
});
Route::get('/assets/export-pdf', [AssetController::class, 'exportPdf'])->name('assets.exportPdf');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Asset routes
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

    Route::resource('assets', AssetController::class);
});

require __DIR__ . '/auth.php';
