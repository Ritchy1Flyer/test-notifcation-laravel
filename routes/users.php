<?php

use App\Http\Controllers\PharmacyRequestController;
use App\Http\Controllers\Admin\PharmacyRequestController as AdminPharmacyRequestController;
use Illuminate\Support\Facades\Route;

// Routes utilisateur (authentifiées)
//Route::middleware(['auth'])->group(function () {
Route::get('pharmacy-requests/create', [PharmacyRequestController::class, 'create'])->name('pharmacy-requests-users.create');
Route::get('pharmacy-requests', [PharmacyRequestController::class, 'index'])->name('pharmacy-requests-users.index');
Route::get('pharmacy-requests/{pharmacyRequest}', [PharmacyRequestController::class, 'show'])->name('pharmacy-requests-users.show');
Route::get('pharmacy-requests/{pharmacyRequest}/download-approved', [PharmacyRequestController::class, 'downloadApprovedMedications'])->name('pharmacy-requests-users.download-approved');//});
