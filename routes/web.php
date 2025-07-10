<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PharmacyRequestController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PharmacyRequestController as AdminPharmacyRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PasswordResetRequestController;
use App\Http\Controllers\Auth\ForgotPasswordController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;



// Routes publiques
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return view('welcome');
});


// Routes authentifiées
//Route::middleware('auth')->group(function () {
// Dashboard utilisateur
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Profil utilisateur
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

// Demandes de pharmacie Users
Route::resource('pharmacy-requests-users', PharmacyRequestController::class);
Route::get('pharmacy-requests/{pharmacyRequest}/download-approved', [PharmacyRequestController::class, 'downloadApprovedMedications'])->name('pharmacy-requests-users.download-approved'); //});

// Route::get('/mes-demandes/{pharmacyRequest}', [PharmacyRequestController::class, 'show'])
//     ->name('mes-demandes.show');



//Routes utilisateur (authentifiées)
//Route::middleware(['auth'])->group(function () {
// //Route::resource('pharmacy-requests', PharmacyRequestController::class);
// Route::get(
//     'pharmacy-requests/{pharmacyRequest}/download-prescription',
//     [PharmacyRequestController::class, 'downloadPrescription']
// )->name('pharmacy-requests.download-prescription');
// //});





//Route::middleware('guest')->group(function () {
Route::get('register', [RegisteredUserController::class, 'create'])
    ->name('register');

Route::post('register', [RegisteredUserController::class, 'store']);

Route::get('login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('login', [AuthenticatedSessionController::class, 'store']);

// Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
//     ->name('password.request');

// Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
//     ->name('password.email');

// Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
//     ->name('password.reset');

// Route::post('reset-password', [NewPasswordController::class, 'store'])
//     ->name('password.store');
//});

//Route::middleware('auth')->group(function () {
// Route::get('verify-email', EmailVerificationPromptController::class)
//     ->name('verification.notice');

// Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
//     ->middleware(['signed', 'throttle:6,1'])
//     ->name('verification.verify');

// Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
//     ->middleware('throttle:6,1')
//     ->name('verification.send');

// Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
//     ->name('password.confirm');

// Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
//});
// Routes d'authentification (Laravel Breeze/Jetstream)
// require __DIR__ . '/auth.php';



// Mot de passe oublié - Utiliser notre contrôleur personnalisé
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

require __DIR__ . '/admin.php';
