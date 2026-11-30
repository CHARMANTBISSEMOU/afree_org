<?php

declare(strict_types=1);
namespace Afree\Organisation\Infrastructure;
use Afree\Base\Identity\UserService;
use Afree\Base\Security\RbacService;
use Afree\Organisation\Contracts\Dto\RoleDisponible;
use Afree\Organisation\Contracts\Dto\UtilisateurAnnuaire;
use Afree\Organisation\Contracts\Services\GestionIdentite;
final class GestionIdentiteAfreeBase implements GestionIdentite
{
    public function __construct(private readonly UserService $utilisateurs, private readonly RbacService $rbac) {}
    public function activer(string $organisationId, string $utilisateurId): void { $this->utilisateurs->activer($organisationId, $utilisateurId); }
    public function desactiver(string $organisationId, string $utilisateurId, string $acteurId): void { $this->utilisateurs->desactiver($organisationId, $utilisateurId, $acteurId); }
    public function attribuerRole(string $organisationId, string $utilisateurId, string $roleId, string $acteurId): void { $this->rbac->attribuerRole($organisationId, $utilisateurId, $roleId, $acteurId); }
    public function rolesDisponibles(): array { return array_map(static fn(array $r): RoleDisponible => new RoleDisponible((string)$r['id'], (string)$r['nom']), $this->rbac->roles()); }
    public function utilisateur(string $organisationId, string $utilisateurId): UtilisateurAnnuaire
    {
        $u=$this->utilisateurs->trouverPourOrganisation($organisationId,$utilisateurId);
        return new UtilisateurAnnuaire((string)$u['id'],(string)$u['nom'],(string)$u['adresse_courriel'],(bool)$u['actif'],$u['role']??null,$u['departement']??null);
    }
    public function nombreAdministrateursActifs(string $organisationId): int { return $this->rbac->nombreAdministrateursActifs($organisationId); }
}
