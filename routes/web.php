<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\InscriptionController;

Route::get('/', fn() => redirect('/login'));

// Routes auth (login, register, logout) — générées par Breeze
require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {

    // Dashboard selon rôle
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Admin seulement
    Route::middleware('role:admin')->group(function () {
        Route::resource('etudiants', EtudiantController::class);
        Route::resource('professeurs', \App\Http\Controllers\ProfesseurController::class);
    });

    // Admin + Professeur
    Route::middleware('role:admin,professeur')->group(function () {
        Route::resource('cours', CoursController::class);
        Route::resource('notes', NoteController::class)
        ->except(['show', 'edit', 'update']);
    });

    // Professeur + Étudiant - Peut voir inscriptions (Professeur gère, Étudiant voit les siennes)
    Route::resource('inscriptions', InscriptionController::class)
        ->only(['index', 'store', 'destroy']);

    // Tous les rôles connectés
    Route::get('/mon-profil', fn() => view('profil.index'))
        ->name('profil');
});