<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\SuiviController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

/*
|--------------------------------------------------------------------------
| Routes Web - Moov Africa ITSM
|--------------------------------------------------------------------------
*/

// Redirection de l'accueil vers le dashboard ou login
Route::get('/', function () {
     return auth()->check()
          ? redirect()->route('dashboard')
          : redirect()->route('login');
});

// ---- Routes authentifiées ----
Route::middleware(['auth'])->group(function () {

     // Dashboard
     Route::get('/dashboard', [DashboardController::class, 'index'])
          ->name('dashboard');

     // ---- Tickets ----
     Route::resource('tickets', TicketController::class);
     // Mise à jour du statut uniquement
     Route::patch('/tickets/{ticket}/statut', [TicketController::class, 'updateStatut'])
          ->name('tickets.statut');

     // ---- Interventions ----
     Route::resource('interventions', InterventionController::class)
          ->middleware('role:admin,technicien');

     // ---- Suivis (commentaires) ----
     Route::post('/tickets/{ticket}/suivis', [SuiviController::class, 'store'])
          ->name('suivis.store');
     Route::delete('/suivis/{suivi}', [SuiviController::class, 'destroy'])
          ->name('suivis.destroy');

     // ---- Agences - Admin seulement ----
     Route::resource('agences', AgenceController::class)
          ->middleware('role:admin');

     // ---- Utilisateurs - Admin seulement ----
     Route::resource('users', UserController::class)
          ->middleware('role:admin');
});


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

Route::middleware('guest')->group(function () {
     Route::get('/forgot-password',         [PasswordResetLinkController::class, 'create'])->name('password.request');
     Route::post('/forgot-password',        [PasswordResetLinkController::class, 'store'])->name('password.email');
     Route::get('/reset-password/{token}',  [NewPasswordController::class, 'create'])->name('password.reset');
     Route::post('/reset-password',         [NewPasswordController::class, 'store'])->name('password.store');
});

// Routes d'authentification (Breeze)
require __DIR__ . '/auth.php';
