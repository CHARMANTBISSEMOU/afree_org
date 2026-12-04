<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Controllers;

use Afree\Organisation\Application\GestionOrganisation;
use Illuminate\Http\Request;

final class ProfilOrganisationController
{
    public function afficher(GestionOrganisation $gestion) { return view('afree_org::organisation.profil', ['profil' => $gestion->lireProfil(), 'modifiable' => request()->user()->can('org.profil.modifier')]); }
    public function modifier(Request $request, GestionOrganisation $gestion)
    {
        $donnees = $request->validate(['raison_sociale' => ['required','string','max:150'], 'numero_identification' => ['nullable','string','max:50'], 'adresse' => ['nullable','string','max:255'], 'devise' => ['required','in:XAF,EUR,USD'], 'logo' => ['nullable','image','mimes:jpg,jpeg,png','max:2048']]);
        $gestion->enregistrerProfil($donnees, $request->file('logo'));
        return back()->with('success', 'Le profil de l’organisation a été enregistré.');
    }
}
