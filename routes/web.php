<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\DemandeSeanceController;
use App\Http\Controllers\LienVideoController;
use App\Http\Controllers\AdminController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Routes etudiant (connecte)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $seances  = \App\Models\Seance::with('matiere')
            ->where('statut', 'active')
            ->where('date_seance', '>=', now())
            ->orderBy('date_seance')
            ->take(6)
            ->get();

        $matieres = \App\Models\Matiere::take(8)->get();

        return view('dashboard', compact('seances', 'matieres'));
    })->name('dashboard');

    Route::resource('matieres', MatiereController::class)->only(['index', 'show']);
    Route::resource('seances', SeanceController::class)->only(['index', 'show', 'create', 'store', 'destroy']);
    Route::resource('demandes', DemandeSeanceController::class)->only(['index', 'create', 'store', 'destroy']);
});

// Routes admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('matieres', MatiereController::class);
    Route::resource('seances', SeanceController::class)->except('edit');
    Route::resource('demandes', DemandeSeanceController::class)->only(['index', 'update']);
    Route::resource('liens-videos', LienVideoController::class)->only(['index', 'store', 'destroy']);
});

require __DIR__.'/auth.php';