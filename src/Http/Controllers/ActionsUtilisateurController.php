<?php

declare(strict_types=1);

namespace Afree\Organisation\Http\Controllers;

use Afree\Organisation\Application\ContexteOrganisationCourante;
use Afree\Organisation\Contracts\Services\GestionIdentite;
use Afree\Organisation\Http\Requests\ChangerRoleUtilisateurRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

final class ActionsUtilisateurController
{
    public function index(Request $requete, string $utilisateurId, ContexteOrganisationCourante $contexte, GestionIdentite $identite): View
    {
        return view('org::organisation.utilisateur_actions', [
            'utilisateur' => $identite->utilisateur($contexte->identifiant($requete), $utilisateurId),
            'roles' => $identite->rolesDisponibles(),
        ]);
    }

    public function activer(Request $requete, string $utilisateurId, ContexteOrganisationCourante $contexte, GestionIdentite $identite): RedirectResponse
    {
        $identite->activer($contexte->identifiant($requete), $utilisateurId);
        return redirect()->route('organisation.utilisateurs.lister')->with('succes', 'Le compte a été activé.');
    }

    public function desactiver(Request $requete, string $utilisateurId, ContexteOrganisationCourante $contexte, GestionIdentite $identite): RedirectResponse
    {
        $acteurId = $requete->user()?->getAuthIdentifier();
        if (! is_string($acteurId) && ! is_int($acteurId)) {
            throw new AccessDeniedHttpException('Utilisateur connecté introuvable.');
        }
        $organisationId = $contexte->identifiant($requete);
        if ((string) $acteurId === $utilisateurId) {
            throw new AccessDeniedHttpException('Tu ne peux pas désactiver ton propre compte.');
        }
        $cible = $identite->utilisateur($organisationId, $utilisateurId);
        if ($cible->role === 'admin' && $identite->nombreAdministrateursActifs($organisationId) <= 1) {
            throw new AccessDeniedHttpException('Le dernier administrateur actif ne peut pas être désactivé.');
        }
        $identite->desactiver($organisationId, $utilisateurId, (string) $acteurId);
        return redirect()->route('organisation.utilisateurs.lister')->with('succes', 'Le compte a été désactivé.');
    }

    public function changerRole(ChangerRoleUtilisateurRequest $requete, string $utilisateurId, ContexteOrganisationCourante $contexte, GestionIdentite $identite): RedirectResponse
    {
        $acteurId = $requete->user()?->getAuthIdentifier();
        if (! is_string($acteurId) && ! is_int($acteurId)) {
            throw new AccessDeniedHttpException('Utilisateur connecté introuvable.');
        }
        $organisationId = $contexte->identifiant($requete);
        if ((string) $acteurId === $utilisateurId) {
            throw new AccessDeniedHttpException('Tu ne peux pas modifier ton propre rôle.');
        }
        $cible = $identite->utilisateur($organisationId, $utilisateurId);
        $roleId = $requete->validated('role_id');
        $role = collect($identite->rolesDisponibles())->firstWhere('id', $roleId);
        if ($role === null) {
            throw new AccessDeniedHttpException('Le rôle sélectionné est introuvable.');
        }
        if ($cible->role === 'admin' && $role->nom !== 'admin' && $identite->nombreAdministrateursActifs($organisationId) <= 1) {
            throw new AccessDeniedHttpException('Le dernier administrateur actif ne peut pas être rétrogradé.');
        }
        $identite->attribuerRole($organisationId, $utilisateurId, $roleId, (string) $acteurId);
        return redirect()->route('organisation.utilisateurs.lister')->with('succes', 'Le rôle a été attribué.');
    }
}
