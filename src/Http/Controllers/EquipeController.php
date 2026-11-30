<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Controllers;

use Afree\Organisation\Application\GestionOrganisation;
use Illuminate\Http\Request;

final class EquipeController
{
    public function index(GestionOrganisation $gestion) { return view('afree_org::organisation.equipes', ['equipes' => $gestion->listerEquipes()]); }
    public function creer(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100']]); $gestion->creerEquipe($data['nom']); return back()->with('success', 'Équipe créée.'); }
    public function membres(string $id, GestionOrganisation $gestion) { return response()->json($gestion->membresEquipe($id)); }
    public function ajouterMembre(string $id, Request $request, GestionOrganisation $gestion) { $data = $request->validate(['utilisateur_id' => ['required','uuid']]); $gestion->ajouterMembreEquipe($id, $data['utilisateur_id']); return back()->with('success', 'Membre ajouté à l’équipe.'); }
    public function retirerMembre(string $id, string $utilisateurId, GestionOrganisation $gestion) { $gestion->retirerMembreEquipe($id, $utilisateurId); return back()->with('success', 'Membre retiré de l’équipe.'); }
    public function supprimer(string $id, GestionOrganisation $gestion) { $gestion->supprimerEquipe($id); return back()->with('success', 'Équipe supprimée.'); }
}
