<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts;

interface ContexteOrganisationCourante
{
    /** Identifiant de l'organisation résolu depuis l'identité authentifiée. */
    public function identifiant(): string;
}
