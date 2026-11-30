<?php

declare(strict_types=1);

namespace Afree\Organisation\DTO;

final readonly class DepartementDisponible
{
    public function __construct(public string $id, public string $nom) {}
}
