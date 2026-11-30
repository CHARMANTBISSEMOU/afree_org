<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts\Dto;

final readonly class RoleDisponible
{
    public function __construct(public string $id, public string $nom) {}
}
