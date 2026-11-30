<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts;

interface AnnuaireUtilisateurs
{
    public function departementUtilise(string $organizationId, string $departmentId): bool;
    public function appartientAOrganisation(string $organizationId, string $userId): bool;
}
