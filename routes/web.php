<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\MemoirController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValidationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MemoirController::class, 'landing'])->name('landing');
Route::get('/catalogue', [MemoirController::class, 'index'])->name('catalogue');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');

    Route::get('/mot-de-passe/oublie', [PasswordController::class, 'requestForm'])->name('password.request');
    Route::post('/mot-de-passe/e-mail', [PasswordController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/mot-de-passe/reinitialiser/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/mot-de-passe/reinitialiser', [PasswordController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/memoires/{memoir}', [MemoirController::class, 'show'])->name('memoires.show');
    Route::get('/memoires/{memoir}/fichier', [MemoirController::class, 'file'])->name('memoires.file');
    Route::get('/memoires/{memoir}/telecharger', [MemoirController::class, 'download'])->name('memoires.download');
    Route::get('/lecteur/{memoir}', [MemoirController::class, 'read'])->name('memoires.read');
    Route::post('/lecteur/{memoir}/progression', [MemoirController::class, 'updateReadingProgress'])->name('memoires.progress');
    Route::post('/memoires/{memoir}/favori', [MemoirController::class, 'toggleFavorite'])->middleware('role:etudiant')->name('memoires.favorite');
    Route::get('/favoris-historique', [MemoirController::class, 'favoritesHistory'])->middleware('role:etudiant')->name('favorites.history');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/lire-tout', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::post('/notifications/{notification}/lire', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::middleware('role:etudiant')->group(function () {
        Route::get('/mes-depots', [DepositController::class, 'index'])->name('deposits.index');
        Route::get('/mes-depots/nouveau', [DepositController::class, 'create'])->name('deposits.create');
        Route::post('/mes-depots', [DepositController::class, 'store'])->name('deposits.store');
        Route::get('/mes-depots/{memoir}/confirmation', [DepositController::class, 'confirmation'])->name('deposits.confirmation');
        Route::get('/mes-depots/{memoir}/recu', [DepositController::class, 'receipt'])->name('deposits.receipt');
    });

    Route::middleware('role:bibliothecaire')->group(function () {
        Route::get('/validation', [ValidationController::class, 'index'])->name('validation.index');
        Route::post('/validation/recherche', [ValidationController::class, 'findByReference'])->name('validation.find');
        Route::get('/validation/{memoir}', [ValidationController::class, 'show'])->name('validation.show');
        Route::get('/validation/{memoir}/pdf', [ValidationController::class, 'file'])->name('validation.file');
        Route::post('/validation/{memoir}/en-cours', [ValidationController::class, 'start'])->name('validation.start');
        Route::post('/validation/{memoir}', [ValidationController::class, 'decide'])->name('validation.decide');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/utilisateurs', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/utilisateurs/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
        Route::put('/utilisateurs/{user}/activation', [AdminController::class, 'updateActive'])->name('users.active');

        Route::post('/filieres', [AdminController::class, 'storeFiliere'])->name('filieres.store');
        Route::put('/filieres/{filiere}', [AdminController::class, 'updateFiliere'])->name('filieres.update');
        Route::delete('/filieres/{filiere}', [AdminController::class, 'destroyFiliere'])->name('filieres.destroy');
        Route::post('/annees', [AdminController::class, 'storeYear'])->name('years.store');
        Route::put('/annees/{academicYear}', [AdminController::class, 'updateYear'])->name('years.update');
        Route::delete('/annees/{academicYear}', [AdminController::class, 'destroyYear'])->name('years.destroy');

        Route::post('/matricules/importer', [AdminController::class, 'importRegistry'])->name('registry.import');
        Route::get('/memoires/nouveau', [AdminController::class, 'createDirectMemoir'])->name('memoirs.create');
        Route::post('/memoires', [AdminController::class, 'storeDirectMemoir'])->name('memoirs.store');
    });
});
