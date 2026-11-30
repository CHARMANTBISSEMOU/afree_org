<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts\Services;

use Afree\Organisation\Contracts\Dto\RoleDisponible;
use Afree\Organisation\Contracts\Dto\UtilisateurAnnuaire;

/** Port à relier au UserService et au RbacService fournis par afree_base. */
interface GestionIdentite
{
    public function activer(string $organisationId, string $utilisateurId): void;
    public function desactiver(string $organisationId, string $utilisateurId, string $acteurId): void;
    public function attribuerRole(string $organisationId, string $utilisateurId, string $roleId, string $acteurId): void;
    /** @return list<RoleDisponible> */
    public function rolesDisponibles(): array;
    public function utilisateur(string $organisationId, string $utilisateurId): UtilisateurAnnuaire;
    public function nombreAdministrateursActifs(string $organisationId): int;
}
