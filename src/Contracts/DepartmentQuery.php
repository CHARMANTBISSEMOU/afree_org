<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts;

use Afree\Organisation\DTO\DepartementDisponible;

interface DepartmentQuery
{
    /** @return list<DepartementDisponible> */
    public function pourOrganisationCourante(): array;
}
