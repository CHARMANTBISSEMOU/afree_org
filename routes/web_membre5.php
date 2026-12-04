<?php

declare(strict_types=1);

use Afree\Organisation\Http\Controllers\DepartementController;
use Afree\Organisation\Http\Controllers\EquipeController;
use Afree\Organisation\Http\Controllers\ProfilOrganisationController;
use Afree\Organisation\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('organisation')->name('organisation.')->group(function (): void {
    Route::get('profil', [ProfilOrganisationController::class, 'afficher'])->middleware('can:org.profil.lire')->name('profil');
    Route::put('profil', [ProfilOrganisationController::class, 'modifier'])->middleware('can:org.profil.modifier')->name('profil.modifier');
    Route::get('departements', [DepartementController::class, 'index'])->middleware('can:org.profil.lire')->name('departements');
    Route::post('departements', [DepartementController::class, 'creer'])->middleware('can:org.departement.gerer')->name('departements.creer');
    Route::delete('departements/{id}', [DepartementController::class, 'supprimer'])->middleware('can:org.departement.gerer')->name('departements.supprimer');
    Route::get('sites', [SiteController::class, 'index'])->middleware('can:org.profil.lire')->name('sites');
    Route::post('sites', [SiteController::class, 'creer'])->middleware('can:org.site.gerer')->name('sites.creer');
    Route::put('sites/{id}', [SiteController::class, 'modifier'])->middleware('can:org.site.gerer')->name('sites.modifier');
    Route::delete('sites/{id}', [SiteController::class, 'supprimer'])->middleware('can:org.site.gerer')->name('sites.supprimer');
    Route::get('equipes', [EquipeController::class, 'index'])->middleware('can:org.profil.lire')->name('equipes');
    Route::post('equipes', [EquipeController::class, 'creer'])->middleware('can:org.equipe.gerer')->name('equipes.creer');
    Route::delete('equipes/{id}', [EquipeController::class, 'supprimer'])->middleware('can:org.equipe.gerer')->name('equipes.supprimer');
    Route::get('equipes/{id}/membres', [EquipeController::class, 'membres'])->middleware('can:org.equipe.gerer')->name('equipes.membres');
    Route::post('equipes/{id}/membres', [EquipeController::class, 'ajouterMembre'])->middleware('can:org.equipe.gerer')->name('equipes.membres.ajouter');
    Route::delete('equipes/{id}/membres/{utilisateurId}', [EquipeController::class, 'retirerMembre'])->middleware('can:org.equipe.gerer')->name('equipes.membres.retirer');
});
