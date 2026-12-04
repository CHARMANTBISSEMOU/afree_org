<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Controllers;

use Afree\Organisation\Application\GestionOrganisation;
use Illuminate\Http\Request;

final class SiteController
{
    public function index(GestionOrganisation $gestion) { return view('afree_org::organisation.sites', ['sites' => $gestion->listerSites()]); }
    public function creer(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100'], 'adresse' => ['nullable','string','max:255']]); $gestion->enregistrerSite(null, $data); return back()->with('success', 'Site créé.'); }
    public function modifier(string $id, Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100'], 'adresse' => ['nullable','string','max:255'], 'actif' => ['sometimes','boolean']]); $gestion->enregistrerSite($id, $data); return back()->with('success', 'Site modifié.'); }
    public function supprimer(string $id, GestionOrganisation $gestion) { $gestion->supprimerSite($id); return back()->with('success', 'Site supprimé.'); }
}
