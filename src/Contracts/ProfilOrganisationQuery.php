<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts;

use Afree\Organisation\DTO\ProfilOrganisationDTO;

interface ProfilOrganisationQuery
{
    public function lire(): ProfilOrganisationDTO;
}
