<?php

declare(strict_types=1);

use Afree\Organisation\Http\Controllers\Api\OrganisationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('v1/org')->group(function (): void {
    Route::get('profil', [OrganisationController::class, 'profil'])->middleware('can:org.profil.lire');
    Route::put('profil', [OrganisationController::class, 'modifierProfil'])->middleware('can:org.profil.modifier');
    Route::get('departements', [OrganisationController::class, 'departements'])->middleware('can:org.profil.lire');
    Route::post('departements', [OrganisationController::class, 'creerDepartement'])->middleware('can:org.departement.gerer');
    Route::delete('departements/{id}', [OrganisationController::class, 'supprimerDepartement'])->middleware('can:org.departement.gerer');
    Route::get('sites', [OrganisationController::class, 'sites'])->middleware('can:org.profil.lire');
    Route::post('sites', [OrganisationController::class, 'creerSite'])->middleware('can:org.site.gerer');
    Route::put('sites/{id}', [OrganisationController::class, 'modifierSite'])->middleware('can:org.site.gerer');
    Route::patch('sites/{id}/etat', [OrganisationController::class, 'changerEtatSite'])->middleware('can:org.site.gerer');
    Route::delete('sites/{id}', [OrganisationController::class, 'supprimerSite'])->middleware('can:org.site.gerer');
    Route::get('equipes', [OrganisationController::class, 'equipes'])->middleware('can:org.profil.lire');
    Route::post('equipes', [OrganisationController::class, 'creerEquipe'])->middleware('can:org.equipe.gerer');
    Route::delete('equipes/{id}', [OrganisationController::class, 'supprimerEquipe'])->middleware('can:org.equipe.gerer');
    Route::get('equipes/{id}/membres', [OrganisationController::class, 'membresEquipe'])->middleware('can:org.equipe.gerer');
    Route::post('equipes/{id}/membres', [OrganisationController::class, 'ajouterMembre'])->middleware('can:org.equipe.gerer');
    Route::delete('equipes/{id}/membres/{utilisateurId}', [OrganisationController::class, 'retirerMembre'])->middleware('can:org.equipe.gerer');
});
