<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PharmacyRequestController as AdminPharmacyRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PasswordResetRequestController;
use App\Http\Controllers\Admin\MedicationController;




Route::name('admin.')->group(function () {
    // Dashboard admin
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Gestion des utilisateurs
    Route::resource('users', AdminUserController::class);
    Route::patch('users/{user}/verify', [AdminUserController::class, 'verify'])->name('users.verify');

    // // Gestion des demandes de pharmacie
    // Route::resource('pharmacy-requests', AdminPharmacyRequestController::class)
    //     ->only(['index', 'show']);

    // Route spécifique pour la mise à jour du statut
    // Route::patch(
    //     'pharmacy-requests/{pharmacyRequest}/status',
    //     [AdminPharmacyRequestController::class, 'updateStatus']
    // )
    //     ->name('pharmacy-requests.update-status');

    Route::get('password-requests', [PasswordResetRequestController::class, 'index'])
        ->name('password-requests.index');
    Route::get('password-requests/{passwordRequest}', [PasswordResetRequestController::class, 'show'])
        ->name('password-requests.show');
    Route::post('password-requests/{passwordRequest}/process', [PasswordResetRequestController::class, 'process'])
        ->name('password-requests.process');

    // Gestion des médicaments
    Route::resource('medications', MedicationController::class);
    Route::get('medications-import', [MedicationController::class, 'import'])->name('medications.import');
    Route::post('medications-import', [MedicationController::class, 'processImport'])->name('medications.process-import');

    // Rapports
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');

    //  /// pharmacie
    //  ********************Routes administrateur Pharmacie*********************************************
    Route::resource('pharmacy-requests', AdminPharmacyRequestController::class);

    // Routes pour la gestion individuelle des médicaments dans les demandes
    Route::put(
        'pharmacy-requests/{pharmacyRequest}/medications/{medicationId}',
        [AdminPharmacyRequestController::class, 'updateMedication']
    )
        ->name('pharmacy-requests.update-medication');

    Route::put(
        'pharmacy-requests/{pharmacyRequest}/medications-bulk',
        [AdminPharmacyRequestController::class, 'bulkUpdate']
    )
        ->name('pharmacy-requests.bulk-update');
});
