<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Controllers;

use Afree\Organisation\Application\GestionOrganisation;
use Illuminate\Http\Request;

final class DepartementController
{
    public function index(GestionOrganisation $gestion) { return view('afree_org::organisation.departements', ['departements' => $gestion->listerDepartements()]); }
    public function creer(Request $request, GestionOrganisation $gestion) { $data = $request->validate(['nom' => ['required','string','max:100']]); $gestion->ajouterDepartement($data['nom']); return back()->with('success', 'Département ajouté.'); }
    public function supprimer(string $id, GestionOrganisation $gestion) { $gestion->supprimerDepartement($id); return back()->with('success', 'Département supprimé.'); }
}
