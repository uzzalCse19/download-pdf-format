<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admissions.index');
});

// Add these routes
use App\Http\Controllers\AdmissionController;
Route::prefix('admissions')->group(function () {
    Route::get('/', [AdmissionController::class, 'index'])->name('admissions.index');
    Route::get('/create', [AdmissionController::class, 'create'])->name('admissions.create');
    Route::post('/', [AdmissionController::class, 'store'])->name('admissions.store');
    Route::get('/{id}', [AdmissionController::class, 'show'])->name('admissions.show');
    Route::get('/{id}/download-pdf', [AdmissionController::class, 'downloadPDF'])->name('admissions.download-pdf');
    Route::get('/{id}/view-pdf', [AdmissionController::class, 'viewPDF'])->name('admissions.view-pdf');
});