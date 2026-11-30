<?php

declare(strict_types=1);

use Afree\Organisation\Http\Controllers\ActionsUtilisateurController;
use Illuminate\Support\Facades\Route;

Route::get('/utilisateurs/{utilisateurId}/actions', [ActionsUtilisateurController::class, 'index'])
    ->middleware('can:org.utilisateur.modifier')
    ->name('utilisateurs.actions');
Route::patch('/utilisateurs/{utilisateurId}/activer', [ActionsUtilisateurController::class, 'activer'])
    ->middleware('can:org.utilisateur.modifier')
    ->name('utilisateurs.activer');
Route::patch('/utilisateurs/{utilisateurId}/desactiver', [ActionsUtilisateurController::class, 'desactiver'])
    ->middleware('can:org.utilisateur.desactiver')
    ->name('utilisateurs.desactiver');
Route::post('/utilisateurs/{utilisateurId}/role', [ActionsUtilisateurController::class, 'changerRole'])
    ->middleware('can:org.role.attribuer')
    ->name('utilisateurs.role');
