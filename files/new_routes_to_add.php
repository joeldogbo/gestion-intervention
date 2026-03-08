<?php
// =============================================================
// AJOUTS À FAIRE dans routes/web.php — dans le bloc auth
// Copier ces routes dans le middleware auth existant
// =============================================================

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// ----- Routes déjà existantes (référence) -----
Route::middleware('auth')->group(function () {

    // ... vos routes existantes (dashboard, tickets, interventions, etc.) ...

    // =========================================================
    // NOUVELLES ROUTES — PROFIL
    // =========================================================
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // =========================================================
    // NOUVELLES ROUTES — NOTIFICATIONS
    // =========================================================
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/',               [NotificationController::class, 'index'])->name('index');
        Route::get('/count',          [NotificationController::class, 'count'])->name('count');
        Route::patch('/{id}/read',    [NotificationController::class, 'markAsRead'])->name('read');
        Route::patch('/read-all',     [NotificationController::class, 'markAllAsRead'])->name('read-all');
    });

    // =========================================================
    // NOUVELLES ROUTES — RAPPORTS (admin + technicien seulement)
    // =========================================================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',        [ReportController::class, 'index'])->name('index');
        Route::get('/export',  [ReportController::class, 'exportCsv'])->name('export-csv');
    });
});

// =========================================================
// NOUVELLES ROUTES — RÉINITIALISATION MOT DE PASSE
// (hors middleware auth — utilisateurs non connectés)
// =========================================================
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password',         [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password',        [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}',  [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password',         [NewPasswordController::class, 'store'])->name('password.store');
});
