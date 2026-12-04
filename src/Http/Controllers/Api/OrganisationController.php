<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Controllers\Api;

use Afree\Organisation\Application\GestionOrganisation;
use Illuminate\Http\Request;

final class OrganisationController
{
    public function profil(GestionOrganisation $gestion) { return response()->json($gestion->lireProfil()); }
    public function modifierProfil(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['raison_sociale' => ['required','string','max:150'], 'numero_identification' => ['nullable','string','max:50'], 'adresse' => ['nullable','string','max:255'], 'devise' => ['required','in:XAF,EUR,USD'], 'logo' => ['nullable','image','mimes:jpg,jpeg,png','max:2048']]); return response()->json($gestion->enregistrerProfil($data, $request->file('logo'))); }
    public function departements(GestionOrganisation $gestion) { return response()->json($gestion->listerDepartements()); }
    public function creerDepartement(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100']]); return response()->json($gestion->ajouterDepartement($data['nom']), 201); }
    public function sites(GestionOrganisation $gestion) { return response()->json($gestion->listerSites()); }
    public function creerSite(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100'], 'adresse' => ['nullable','string','max:255']]); return response()->json($gestion->enregistrerSite(null, $data), 201); }
    public function modifierSite(string $id, Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100'], 'adresse' => ['nullable','string','max:255'], 'actif' => ['sometimes','boolean']]); return response()->json($gestion->enregistrerSite($id, $data)); }
    public function equipes(GestionOrganisation $gestion) { return response()->json($gestion->listerEquipes()); }
    public function creerEquipe(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100']]); return response()->json($gestion->creerEquipe($data['nom']), 201); }
    public function membresEquipe(string $id, GestionOrganisation $gestion) { return response()->json($gestion->membresEquipe($id)); }
    public function ajouterMembre(string $id, Request $request, GestionOrganisation $gestion) { $data = $request->validate(['utilisateur_id' => ['required','uuid']]); $gestion->ajouterMembreEquipe($id, $data['utilisateur_id']); return response()->json(['message' => 'Membre ajouté.'], 201); }
    public function retirerMembre(string $id, string $utilisateurId, GestionOrganisation $gestion) { $gestion->retirerMembreEquipe($id, $utilisateurId); return response()->noContent(); }
    public function supprimerDepartement(string $id, GestionOrganisation $gestion) { $gestion->supprimerDepartement($id); return response()->noContent(); }
    public function supprimerSite(string $id, GestionOrganisation $gestion) { $gestion->supprimerSite($id); return response()->noContent(); }
    public function supprimerEquipe(string $id, GestionOrganisation $gestion) { $gestion->supprimerEquipe($id); return response()->noContent(); }
    public function changerEtatSite(string $id, Request $request, GestionOrganisation $gestion) { $data = $request->validate(['actif' => ['required','boolean']]); return response()->json($gestion->changerEtatSite($id, $data['actif'])); }
}
